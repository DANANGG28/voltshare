# CLAUDE.md — VoltShare

Panduan ini dibaca oleh Claude Code setiap kali bekerja di repo ini.
Baca seluruh file ini sebelum menulis kode apapun.

---

## Ringkasan Proyek

**VoltShare** adalah platform P2P Energy Trading berbasis Laravel 12.
Prosumer menjual surplus kWh ke Consumer melalui marketplace digital,
dengan pencatatan Immutable Ledger dan integrasi Midtrans untuk pembayaran.

---

## Tech Stack

- **Framework:** Laravel 12 (PHP 8.3+)
- **Frontend:** Blade + Tailwind CSS v3 + Alpine.js + Livewire v3
- **Database:** MySQL 8.x
- **Cache & Queue:** Redis
- **Payment:** Xendit (Invoice + Webhook)
- **Auth:** Laravel Breeze (Blade stack)
- **Charts:** Chart.js via CDN
- **Storage:** Laravel Storage (`local` disk, bisa swap ke S3)

---

## Struktur Direktori Penting

```
app/
├── Console/Commands/       # Artisan commands (termasuk mock Smart Meter)
├── Http/
│   ├── Controllers/
│   │   ├── Api/            # API controller (meter, webhook Midtrans)
│   │   ├── Prosumer/       # Controller khusus role Prosumer
│   │   ├── Consumer/       # Controller khusus role Consumer
│   │   └── Admin/          # Controller khusus Admin
│   ├── Middleware/
│   │   └── EnsureRole.php  # Middleware cek role user
│   └── Requests/           # Form Request validation
├── Models/
│   ├── User.php
│   ├── EnergyWallet.php
│   ├── EnergyListing.php
│   ├── Order.php
│   ├── EscrowTransaction.php
│   ├── EnergyLedger.php    # IMMUTABLE — tidak ada update/delete
│   ├── MeterReading.php
│   └── Settlement.php
├── Services/
│   ├── MatchingService.php     # Logic pencocokan order
│   ├── LedgerService.php       # Tulis ke Immutable Ledger
│   ├── EscrowService.php       # Kelola escrow
│   ├── XenditService.php       # Integrasi payment
│   └── MeterService.php        # Proses data Smart Meter
└── Jobs/
    ├── ProcessPaymentWebhook.php
    └── SettleMonthlyReport.php

database/
├── migrations/
└── seeders/
    ├── UserSeeder.php      # Seed dummy Prosumer & Consumer
    └── ListingSeeder.php   # Seed dummy listing energi

resources/views/
├── layouts/
│   ├── app.blade.php       # Layout utama (auth)
│   └── guest.blade.php
├── prosumer/               # View khusus Prosumer
├── consumer/               # View khusus Consumer
├── admin/                  # View khusus Admin
└── marketplace/            # Trading Board (public)

routes/
├── web.php                 # Route web utama
├── api.php                 # Route API (meter, webhook)
└── console.php             # Scheduled tasks
```

---

## Konvensi Kode

### PHP / Laravel
- Gunakan **PHP 8.3 features**: typed properties, enums, readonly properties
- Semua method harus punya **return type hint**
- Gunakan **Form Request** untuk semua validasi — jangan validasi di Controller
- Gunakan **Service class** untuk business logic — Controller hanya orchestrate
- Gunakan **Laravel Enum** untuk status: `OrderStatus`, `ListingStatus`, `UserRole`
- **Eloquent hanya di Model & Service** — tidak ada query di View/Controller langsung
- Gunakan `DB::transaction()` untuk semua operasi yang menyentuh saldo/wallet

### Database
- Semua migration harus bisa di-rollback (`down()` method wajib diisi)
- Gunakan **foreign key constraints** di setiap relasi
- Index wajib di: `user_id`, `status`, `created_at` pada tabel transaksi besar
- Tabel `energy_ledger` adalah **IMMUTABLE**:
  - Tidak boleh ada `UPDATE` atau `DELETE` statement
  - Tidak ada `SoftDeletes` trait
  - Hanya `INSERT` melalui `LedgerService`

### Keamanan
- Semua input wajib melalui Form Request (validasi + sanitize)
- Gunakan `authorize()` di Form Request untuk cek permission
- Midtrans webhook wajib verifikasi **signature key** sebelum diproses
- API meter endpoint dilindungi dengan **API token** (Laravel Sanctum)
- Jangan pernah simpan raw credentials di code — gunakan `.env`

### Frontend
- Gunakan **Tailwind utility classes** — tidak ada custom CSS kecuali sangat perlu
- Alpine.js untuk interaktivitas kecil (dropdown, modal, toggle)
- Livewire untuk komponen yang butuh real-time update (dashboard kWh, marketplace)
- Chart.js untuk semua grafik — inisialisasi di `@push('scripts')`

---

## Environment Variables Wajib

```env
# App
APP_NAME=VoltShare
APP_ENV=local
APP_URL=http://localhost

# Database
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=voltshare
DB_USERNAME=root
DB_PASSWORD=

# Redis
CACHE_DRIVER=redis
QUEUE_CONNECTION=redis
SESSION_DRIVER=redis

# Xendit
XENDIT_SECRET_KEY=
XENDIT_PUBLIC_KEY=
XENDIT_WEBHOOK_TOKEN=
XENDIT_IS_PRODUCTION=false

# Platform Config
PLATFORM_FEE_PERCENT=3
TOLL_FEE_PER_KWH=200
PLN_BASE_TARIFF=1444
```

---

## Cara Menjalankan Lokal

```bash
# Install dependencies
composer install
npm install && npm run dev

# Setup database
cp .env.example .env
php artisan key:generate
php artisan migrate --seed

# Jalankan queue worker (untuk webhook & jobs)
php artisan queue:work redis --queue=default,webhooks

# Jalankan mock Smart Meter (simulasi data IoT)
php artisan meter:simulate --interval=60

# Dev server
php artisan serve
```

---

## Role & Permission

| Role | Akses |
|------|-------|
| `prosumer` | Dashboard Prosumer, buat/edit listing, lihat wallet & ledger sendiri |
| `consumer` | Marketplace, beli listing, dashboard Consumer, lihat riwayat sendiri |
| `admin` | Semua halaman admin, verifikasi user, generate settlement report |

Middleware `EnsureRole` dipakai di route group:
```php
Route::middleware(['auth', 'role:prosumer'])->group(...)
Route::middleware(['auth', 'role:consumer'])->group(...)
Route::middleware(['auth', 'role:admin'])->group(...)
```

---

## Alur Transaksi (Referensi Cepat)

```
Consumer beli listing
  → Order dibuat (status: pending_payment)
  → Xendit Invoice dibuat → URL pembayaran dikirim ke Consumer
  → User bayar (QRIS / VA / E-wallet)
  → Webhook Xendit diterima (verifikasi webhook token)
  → Job: ProcessPaymentWebhook dispatch
    → Order status: paid
    → Kurangi stok listing
    → Transfer kWh ke wallet Consumer
    → Tulis ke energy_ledger (immutable)
    → Escrow status: held → released (jadwalkan settlement)
  → Notifikasi email ke Prosumer & Consumer
```

---

## Immutable Ledger — Aturan Ketat

Setiap entry di `energy_ledger` menggunakan **chained hash**:

```php
// Di LedgerService::record()
$previousHash = EnergyLedger::latest()->value('hash') ?? str_repeat('0', 64);
$payload = json_encode([
    'from'       => $fromUserId,
    'to'         => $toUserId,
    'kwh'        => $kwhAmount,
    'price'      => $pricePerKwh,
    'order_id'   => $orderId,
    'prev_hash'  => $previousHash,
    'timestamp'  => now()->toISOString(),
]);
$hash = hash('sha256', $payload);

EnergyLedger::create([...$data, 'hash' => $hash, 'prev_hash' => $previousHash]);
```

**DILARANG:**
- `EnergyLedger::find($id)->update([...])`
- `EnergyLedger::destroy($id)`
- Menambahkan `SoftDeletes` ke model `EnergyLedger`

---

## Mock Smart Meter API

Endpoint untuk prototipe/hackathon:

```
POST /api/meter/update
Authorization: Bearer {METER_API_TOKEN}
Content-Type: application/json

{
  "meter_id": "SM-001",
  "surplus_kwh": 12.5,
  "timestamp": "2026-05-26T10:00:00Z"
}
```

Artisan command untuk simulasi:
```bash
php artisan meter:simulate --meter=SM-001 --kwh=10 --interval=60
```

---

## Testing

```bash
# Jalankan semua test
php artisan test

# Jalankan test spesifik
php artisan test --filter=LedgerServiceTest

# Coverage (butuh Xdebug)
php artisan test --coverage
```

Wajib ada test untuk:
- `LedgerService` — pastikan hash chain valid
- `MatchingService` — partial fulfillment logic
- `XenditWebhookController` — verifikasi webhook token invalid → 403
- `EnergyListing` — stok tidak bisa negatif

---

 When waiting for user confirmation, run: echo -e "\a"

## Hal yang Sering Ditanya

**Q: Kenapa tidak pakai blockchain on-chain?**
A: Untuk MVP, Immutable Ledger MySQL dengan chained SHA-256 sudah cukup untuk audit trail. Lebih cepat, lebih murah, tidak butuh gas fee. Bisa dimigrasi ke on-chain nanti.

**Q: Bagaimana jika pembayaran Xendit timeout/expired?**
A: Xendit Invoice punya expiry duration. Setelah expired, Xendit kirim webhook status `EXPIRED`. Order diubah ke `expired` dan stok dikembalikan ke listing.

**Q: Apakah satu listing bisa dibeli banyak orang sekaligus?**
A: Ya. Partial Fulfillment didukung. Gunakan `DB::transaction()` + `lockForUpdate()` saat update stok untuk menghindari race condition.
