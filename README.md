# VoltShare

Platform P2P Energy Trading berbasis Laravel 12. Prosumer (pemilik panel surya) menjual surplus kWh ke Consumer melalui marketplace digital, dengan pencatatan **Immutable Ledger** (chained SHA-256) dan integrasi **Xendit** untuk pembayaran.

> Status: **MVP / Hackathon prototype** — beberapa controller masih placeholder, lihat [Status Implementasi](#status-implementasi) di bawah sebelum mulai ngoding.

---

## Tech Stack

| Layer       | Teknologi                                       |
|-------------|-------------------------------------------------|
| Framework   | Laravel 12 (PHP 8.2+)                           |
| Frontend    | Blade + Tailwind v3 + Alpine.js + Livewire v3   |
| Database    | MySQL 8.x (default `.env` saat ini: SQLite)     |
| Cache/Queue | Redis (saat ini fallback ke `database`)         |
| Payment     | Xendit (Invoice + Webhook)                      |
| Auth        | Laravel Breeze (Blade) + Sanctum (API token)    |
| Charts      | Chart.js via CDN                                |

---

## Setup Cepat

### 1. Prasyarat
- PHP 8.2+ (cek `php -v`)
- Composer 2.x
- Node.js 20+ & npm
- MySQL 8.x **atau** SQLite (default `.env.example` pakai SQLite)
- Redis (opsional untuk dev)

### 2. Clone & install

```bash
git clone <repo-url> voltshare
cd voltshare

composer install
npm install
```

### 3. Environment

```bash
cp .env.example .env
php artisan key:generate
```

Edit `.env` sesuai kebutuhan. Untuk MySQL, set:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=voltshare
DB_USERNAME=root
DB_PASSWORD=

CACHE_STORE=redis
QUEUE_CONNECTION=redis
SESSION_DRIVER=redis
```

Tambahkan key Xendit (saat siap integrasi):

```env
XENDIT_SECRET_KEY=
XENDIT_PUBLIC_KEY=
XENDIT_WEBHOOK_TOKEN=
XENDIT_IS_PRODUCTION=false

PLATFORM_FEE_PERCENT=3
TOLL_FEE_PER_KWH=200
PLN_BASE_TARIFF=1444
```

> **Catatan**: `config/services.php` perlu ditambahkan blok `xendit` agar `XenditService` membaca key dari `.env`. Saat ini belum ada.

### 4. Database

```bash
php artisan migrate --seed
```

Seeder akan membuat user dummy (password semua: `password`):

| Email                    | Role     | Verified |
|--------------------------|----------|----------|
| admin@voltshare.test     | admin    | yes      |
| budi@voltshare.test      | prosumer | yes      |
| sari@voltshare.test      | prosumer | yes      |
| tani@voltshare.test      | prosumer | yes      |
| andi@voltshare.test      | consumer | yes      |
| rina@voltshare.test      | consumer | no       |

### 5. Jalankan dev

Cara cepat (semua barengan: serve, queue, log, vite):

```bash
composer dev
```

Atau manual di terminal terpisah:

```bash
php artisan serve
php artisan queue:listen
npm run dev
```

App di `http://localhost:8000`.

---

## Struktur Proyek

```
app/
├── Console/Commands/        # (kosong) — TODO: meter:simulate
├── Enums/
│   ├── ListingStatus.php    # active | partially_filled | closed
│   ├── OrderStatus.php      # pending_payment | paid | delivered | settled | expired | cancelled
│   └── UserRole.php         # prosumer | consumer | admin
├── Http/Controllers/
│   ├── Admin/               # Dashboard, User, Settlement (placeholder)
│   ├── Api/                 # (kosong) — TODO: MeterController, XenditWebhookController
│   ├── Auth/                # Breeze
│   ├── Consumer/            # Dashboard, Order (placeholder)
│   ├── Prosumer/            # Dashboard, Listing (placeholder)
│   └── MarketplaceController.php
├── Models/                  # User, EnergyWallet, EnergyListing, Order, EscrowTransaction,
│                            # EnergyLedger, MeterReading, Settlement, UserProfile
└── Services/
    ├── EscrowService.php
    ├── LedgerService.php    # chained SHA-256, IMMUTABLE
    ├── MatchingService.php  # buat order + lock stok listing
    ├── MeterService.php
    ├── WalletService.php
    └── XenditService.php    # createInvoice + verifyWebhookToken

database/
├── migrations/              # users, profiles, wallets, listings, orders, escrow, ledger, meter, settlements
└── seeders/                 # UserSeeder, ListingSeeder

resources/views/
├── prosumer/                # dashboard, listings (index/create) — view saja, belum interaktif
├── consumer/                # orders/index — placeholder
├── admin/                   # dashboard, users, settlements
├── marketplace/             # index, show
├── auth/                    # Breeze
└── layouts/

routes/
├── web.php                  # role-based: /prosumer/*, /consumer/*, /admin/*
├── api.php                  # POST /api/meter/update + /api/webhooks/xendit (KEDUANYA placeholder 501)
├── auth.php                 # Breeze
└── console.php
```

---

## Status Implementasi

Sudah ada:

- ✅ Migrasi tabel lengkap (users, wallets, listings, orders, escrow, ledger, meter_readings, settlements)
- ✅ Enums `OrderStatus`, `ListingStatus`, `UserRole`
- ✅ Model + relasi
- ✅ `LedgerService::record()` dengan chained SHA-256 + `verifyChain()`
- ✅ `MatchingService::createOrder()` dengan `lockForUpdate` & partial fulfillment
- ✅ `XenditService::createInvoice()` + `verifyWebhookToken()`
- ✅ Auth (Breeze) + role middleware
- ✅ Seeder user dummy + listing dummy
- ✅ Layout + view dashboard tiap role (statis)

Belum / placeholder — **prioritas teman lanjut**:

- ❌ `routes/api.php` — kedua endpoint masih return 501
  - `POST /api/meter/update` → bind ke `MeterService` (update saldo wallet prosumer + insert `meter_readings`)
  - `POST /api/webhooks/xendit` → verifikasi webhook token, dispatch `ProcessPaymentWebhook` job
- ❌ `app/Jobs/` — folder belum ada. Perlu `ProcessPaymentWebhook`, `SettleMonthlyReport`
- ❌ `app/Console/Commands/` — kosong. Perlu `meter:simulate` (lihat AGENT.md untuk format)
- ❌ `Prosumer\ListingController` — hanya return view, belum ada `store()`, `update()`, `destroy()`
- ❌ `Consumer\OrderController` — hanya return view, belum ada `store()` (panggil `MatchingService` + `XenditService::createInvoice`)
- ❌ `Admin\*` — semua hanya return view kosong
- ❌ `app/Http/Requests/` — folder belum ada. Wajib bikin Form Request untuk semua input (lihat aturan di AGENT.md)
- ❌ `app/Http/Middleware/EnsureRole.php` — file fisik belum ada, tapi route pakai `role:xxx`. Cek `bootstrap/app.php` apakah sudah didaftarkan; kalau belum, bikin middleware-nya
- ❌ `config/services.php` — blok `xendit` perlu ditambah agar `XenditService` baca dari `.env`
- ❌ Tests untuk `LedgerService`, `MatchingService`, webhook signature (folder `tests/` baru ada example bawaan + ProfileTest)
- ❌ View `prosumer/listings/index` & `create` belum punya form/data dinamis
- ❌ Marketplace controller masih `index`/`show` minimal

---

## Konvensi Kode (Wajib Baca)

Detail lengkap di **`AGENT.md`**. Ringkasan:

- **PHP 8.2+**: typed properties, enums, return type wajib di semua method
- **Form Request** untuk semua validasi — jangan validasi di Controller
- **Service class** untuk business logic — Controller hanya orchestrate
- **Eloquent hanya di Model & Service** — tidak ada query di View/Controller
- `DB::transaction()` untuk semua operasi yang menyentuh saldo / wallet
- Migration harus bisa di-rollback (`down()` wajib diisi)
- Foreign key constraint di setiap relasi
- Index di `user_id`, `status`, `created_at` pada tabel transaksi besar
- Tabel `energy_ledger` **IMMUTABLE**: hanya `INSERT` via `LedgerService`. Dilarang `update()`, `destroy()`, atau `SoftDeletes`.
- Tailwind utility classes — minimalkan custom CSS
- Alpine untuk interaksi kecil, Livewire untuk real-time (dashboard, marketplace)

---

## Alur Transaksi (Referensi)

```
Consumer pilih listing
  → MatchingService::createOrder() — lock stok, kurangi remaining_kwh, buat Order (status: pending_payment)
  → XenditService::createInvoice() — dapat invoice URL
  → User bayar (QRIS / VA / e-wallet)
  → Webhook Xendit (POST /api/webhooks/xendit)
    → verifikasi webhook token
    → dispatch ProcessPaymentWebhook job
      → Order status → paid
      → transfer kWh ke wallet Consumer
      → LedgerService::record() — entry baru di energy_ledger (chained hash)
      → Escrow: held → released
  → Notifikasi email
```

---

## Mock Smart Meter (target)

Endpoint:

```
POST /api/meter/update
Authorization: Bearer {METER_API_TOKEN}

{
  "meter_id": "SM-001",
  "surplus_kwh": 12.5,
  "timestamp": "2026-05-26T10:00:00Z"
}
```

Artisan command target:

```bash
php artisan meter:simulate --meter=SM-001 --kwh=10 --interval=60
```

Belum diimplementasi. Lihat `AGENT.md` bagian **Mock Smart Meter API** untuk spec.

---

## Immutable Ledger — Aturan Ketat

Setiap entry pakai chained hash. Sudah jalan di `app/Services/LedgerService.php`:

```php
$prevHash = EnergyLedger::latest('id')->value('hash') ?? GENESIS_HASH;
$payload  = [...$data, 'prev_hash' => $prevHash, 'timestamp' => now()->toISOString()];
$hash     = hash('sha256', json_encode($payload));
EnergyLedger::create([..., 'hash' => $hash, 'prev_hash' => $prevHash]);
```

Verifikasi rantai: `LedgerService::verifyChain()`.

**DILARANG**:
- `EnergyLedger::find($id)->update(...)`
- `EnergyLedger::destroy($id)`
- Menambahkan `SoftDeletes` ke model `EnergyLedger`

---

## Testing

```bash
php artisan test                          # semua
php artisan test --filter=LedgerService   # spesifik
php artisan test --coverage               # butuh Xdebug
```

Wajib bikin test untuk:
- `LedgerService` — hash chain valid setelah N insert; tampering terdeteksi
- `MatchingService` — partial fulfillment, race condition (lockForUpdate)
- `XenditWebhookController` — webhook token invalid → 403
- `EnergyListing` — `remaining_kwh` tidak bisa negatif

---

## Role & Akses

| Role     | Akses                                                                  |
|----------|------------------------------------------------------------------------|
| prosumer | Dashboard prosumer, kelola listing, wallet & ledger sendiri            |
| consumer | Marketplace, beli listing, dashboard consumer, riwayat sendiri         |
| admin    | Semua halaman admin, verifikasi user, settlement report                |

Login → `/dashboard` auto-redirect sesuai role.

---

## Dokumen Tambahan

- `AGENT.md` — panduan lengkap konvensi kode + aturan ketat (wajib baca sebelum nulis kode)
- `prd.md` — Product Requirements Document v1.0.0

---

## Kontak

Lanjutkan dari branch `main`. Buat feature branch per task: `feat/<nama>`, `fix/<nama>`. Commit message bahasa bebas, tapi imperative + jelas (`add: webhook xendit handler`).
