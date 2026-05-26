# Product Requirements Document (PRD)
# VoltShare — Platform P2P Energy Trading Berbasis Blockchain

**Versi:** 1.0.0  
**Tanggal:** 2026-05-26  
**Stack:** Laravel 12, MySQL, Tailwind CSS, Livewire/Alpine.js  
**Status:** Draft

---

## 1. Overview

VoltShare adalah platform web aplikasi **Peer-to-Peer (P2P) Energy Trading** yang memungkinkan masyarakat (*Prosumer*) menjual surplus energi surya langsung kepada tetangga atau UMKM (*Consumer*) melalui jaringan listrik existing (PLN), tanpa perlu menarik kabel baru.

Platform berperan sebagai **Virtual Power Plant (VPP)** dan **Digital Marketplace** yang:
- Merekam aliran daya (kWh) dari Smart Meter via API/IoT
- Menangani transaksi finansial dalam Rupiah (Escrow)
- Mencatat setiap transaksi ke Immutable Ledger (tidak bisa dimodifikasi)
- Menyelesaikan settlement dengan PLN melalui skema *Power Wheeling*

---

## 2. Target Pengguna

| Role | Deskripsi |
|------|-----------|
| **Prosumer** | Pemilik panel surya dengan Smart Meter EXIM. Dapat menjual surplus kWh ke marketplace. |
| **Consumer** | Warga / UMKM yang membeli listrik dari Prosumer dengan harga lebih murah dari tarif PLN. |
| **Admin** | Operator platform yang memantau transaksi, verifikasi pengguna, dan manage settlement PLN. |

---

## 3. Fitur Utama & Scope MVP

### 3.1 Autentikasi & Profil Pengguna
- Register / Login dengan email & password
- Verifikasi email (Laravel built-in)
- Role selection saat register: `prosumer` | `consumer`
- Profil: nama, alamat, nomor meteran PLN, nomor rekening bank
- Upload dokumen KTP (untuk verifikasi Admin)

### 3.2 Dashboard (berbeda per role)

**Prosumer Dashboard:**
- Grafik real-time produksi & surplus kWh (dari Mock API / Smart Meter)
- Saldo "Daya Tersedia" (kWh siap dijual)
- Total pendapatan bulan ini
- Riwayat transaksi penjualan

**Consumer Dashboard:**
- Total kWh dibeli bulan ini
- Estimasi penghematan vs tarif PLN
- Riwayat transaksi pembelian

### 3.3 Marketplace Energi (Trading Board)
- Daftar penawaran (*listing*) dari semua Prosumer aktif
- Informasi per listing: Nama Prosumer, kWh tersedia, harga/kWh, lokasi (kecamatan)
- Filter: harga termurah, stok terbanyak, terdekat
- **Partial Fulfillment**: Consumer bebas beli sebagian (misal: 25 dari 50 kWh tersedia)
- Real-time update stok sisa setelah transaksi

### 3.4 Manajemen Listing (Prosumer)
- Buat penawaran baru: jumlah kWh + harga/kWh
- Edit / Tutup penawaran
- Validasi: jumlah kWh tidak boleh melebihi saldo Daya Tersedia
- Status listing: `active` | `partially_filled` | `closed`

### 3.5 Transaksi & Escrow
- Consumer memilih listing → input jumlah kWh yang ingin dibeli → klik Beli
- Ringkasan order: jumlah kWh × harga + fee platform (2–5%)
- Pembayaran via **Xendit** (QRIS, Transfer Bank, VA, E-wallet)
- Dana masuk ke Escrow (tabel `escrow_transactions`)
- Status transaksi: `pending_payment` → `paid` → `delivered` → `settled`

### 3.6 Automated Matching & Settlement
- Setelah pembayaran confirmed (webhook Midtrans), sistem otomatis:
  1. Update saldo kWh Prosumer (kurangi stok listing)
  2. Tambah saldo kWh Consumer
  3. Catat ke Immutable Ledger
- Settlement bulanan: generate laporan untuk potongan tagihan PLN
- Toll Fee (Rp 200/kWh) dihitung dan dicatat untuk PLN

### 3.7 Immutable Ledger
- Setiap transaksi energi dicatat ke tabel `energy_ledger` dengan kolom:
  - `hash` (SHA-256 dari data transaksi + hash sebelumnya — *chained*)
  - `from_user_id`, `to_user_id`, `kwh_amount`, `price_per_kwh`
  - `created_at` (tidak bisa diubah, no soft delete)
- Read-only: tidak ada endpoint UPDATE/DELETE untuk tabel ini

### 3.8 IoT / Smart Meter Integration (Mock untuk MVP)
- Endpoint `POST /api/meter/update` menerima data dari Smart Meter:
  ```json
  { "meter_id": "SM-001", "surplus_kwh": 12.5, "timestamp": "..." }
  ```
- Mock script (Artisan command) untuk simulasi data masuk setiap interval
- Saldo Daya Tersedia Prosumer diupdate otomatis

### 3.9 Tokenisasi Daya
- 1 kWh fisik = 1 unit token digital dalam saldo aplikasi
- Saldo token tersimpan di tabel `user_energy_wallets`
- Transfer token saat transaksi selesai (atomic DB transaction)

### 3.10 Admin Panel
- List semua pengguna + status verifikasi
- Verifikasi Prosumer (approve KTP + nomor meteran)
- Monitor semua transaksi aktif
- Generate laporan settlement bulanan (export CSV)
- Konfigurasi fee platform (%)

---

## 4. Alur Kerja End-to-End

```
[Prosumer Panel Surya]
      │ surplus kWh (fisik masuk ke jaringan PLN)
      ▼
[Smart Meter API] ──POST──▶ [VoltShare Backend]
                               │ update saldo kWh
                               ▼
                        [Energy Wallet Prosumer]
                               │ buat listing
                               ▼
                        [Marketplace / Trading Board]
                               │ Consumer pilih & beli
                               ▼
                        [Midtrans Payment Gateway]
                               │ webhook konfirmasi
                               ▼
                        [Escrow System]
                               │ matching selesai
                               ▼
                 ┌─────────────┴──────────────┐
                 ▼                            ▼
       [Energy Wallet Consumer]       [Immutable Ledger]
                 │
                 ▼
       [Settlement → PLN Toll Fee dipotong]
                 │
                 ▼
       [Dana cair ke Prosumer Wallet]
```

---

## 5. Model Data (Ringkasan Tabel Utama)

| Tabel | Keterangan |
|-------|-----------|
| `users` | Data pengguna (role: prosumer/consumer/admin) |
| `user_profiles` | Detail profil, dokumen KTP, nomor meteran |
| `energy_wallets` | Saldo kWh per user |
| `energy_listings` | Penawaran jual Prosumer (stok, harga, status) |
| `orders` | Order pembelian Consumer |
| `escrow_transactions` | Dana ditahan selama proses |
| `energy_ledger` | Immutable log transaksi energi (chained hash) |
| `meter_readings` | Log data masuk dari Smart Meter |
| `settlements` | Laporan bulanan untuk PLN |

---

## 6. Non-Functional Requirements

| Aspek | Target |
|-------|--------|
| **Performance** | Halaman utama < 2 detik, API response < 500ms |
| **Security** | HTTPS, Laravel Sanctum (API auth), CSRF protection, input validation |
| **Availability** | 99% uptime (production) |
| **Scalability** | Queue system (Laravel Queue + Redis) untuk proses matching & webhook |
| **Audit** | Semua aksi admin dicatat di `audit_logs` |
| **Mobile Responsive** | Tailwind CSS, prioritas mobile-first |

---

## 7. Tech Stack Detail

| Layer | Teknologi |
|-------|-----------|
| **Framework** | Laravel 12 |
| **Frontend** | Blade + Tailwind CSS + Alpine.js / Livewire |
| **Database** | MySQL 8.x |
| **Cache/Queue** | Redis |
| **Payment** | Xendit (Invoice + Webhook) |
| **IoT Mock** | Laravel Artisan Command + Scheduler |
| **Auth** | Laravel Breeze / Fortify |
| **Charts** | Chart.js (via CDN) |
| **File Storage** | Laravel Storage (local/S3) untuk dokumen KTP |

---

## 8. Model Bisnis

- **Transaction Fee:** 2%–5% dari setiap transaksi yang berhasil
- **Toll Fee:** Rp 200/kWh dibayarkan ke PLN sebagai biaya sewa jaringan
- **Sisa dana:** Langsung ke wallet Prosumer

**Contoh Kalkulasi:**
> Budi jual 50 kWh @ Rp 1.000/kWh  
> Agus beli 25 kWh = Rp 25.000  
> Platform fee (3%) = Rp 750  
> Toll Fee (Rp 200 × 25) = Rp 5.000  
> **Budi terima: Rp 19.250**

---

## 9. Out of Scope (MVP)

- Aplikasi mobile native (iOS/Android)
- Integrasi langsung dengan API PLN (disimulasikan)
- Smart contract blockchain on-chain (digantikan Immutable Ledger MySQL)
- Multi-bahasa (hanya Bahasa Indonesia)
- Notifikasi SMS (hanya email)

---

## 10. SDGs Alignment

| SDG | Implementasi di VoltShare |
|-----|--------------------------|
| **SDG 7** — Energi Bersih & Terjangkau | Insentif ekonomi bagi pemilik panel surya; listrik murah bagi Consumer |
| **SDG 9** — Inovasi Infrastruktur | Smart Grid digital, IoT integration, Microgrid management |
| **SDG 17** — Kemitraan | Ekosistem kolaborasi: masyarakat ↔ VoltShare ↔ PLN |
