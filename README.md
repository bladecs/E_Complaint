# E-Complaint Layanan Akademik

Sistem E-Complaint layanan akademik berbasis web untuk mendokumentasikan, mendistribusikan, memantau, dan mengevaluasi keluhan layanan akademik serta fasilitas kampus.

Project ini dibangun dengan:
- Laravel 12
- PHP 8.4
- Blade
- Tailwind CSS
- Vite
- Pest
- MySQL

## Gambaran Umum

Sistem ini disesuaikan dengan proposal TA "Implementasi Sistem E-Complaint Layanan Akademik Berbasis Web Untuk Peningkatan Kualitas Pelayanan". Fokus sistem adalah mengganti proses keluhan manual menjadi alur digital yang resmi, transparan, dan terdokumentasi.

Role utama:
- `Pelapor`
  Mengirim keluhan, mengunggah bukti pendukung, dan memantau status tiket.
- `Admin Unit`
  Melihat keluhan masuk, memberi tanggapan, memperbarui status, dan melakukan eskalasi.
- `Manajemen`
  Memantau dashboard analitik, tren status, performa unit, dan keluhan melewati SLA.
- `Super Admin`
  Mengakses ringkasan sistem, operasional keluhan, dan dashboard analitik.

## Fitur Utama

### Pelapor
- Dashboard ringkasan keluhan
- Buat keluhan akademik/fasilitas
- Upload bukti pendukung
- Riwayat keluhan
- Detail tiket, status, SLA, riwayat status, dan tanggapan unit layanan

### Admin Unit
- Dashboard keluhan masuk
- Filter keluhan berdasarkan status, unit, dan pencarian
- Detail keluhan
- Update status
- Tambah tanggapan publik atau catatan internal
- Eskalasi keluhan ke unit/personel lain

### Manajemen
- Total keluhan
- Keluhan aktif
- Keluhan selesai
- Resolution rate
- Keluhan melewati SLA
- Distribusi keluhan per unit layanan
- Ringkasan status keluhan

### Super Admin
- Ringkasan pengguna, unit layanan, kategori, dan keluhan
- Akses cepat ke operasional admin unit
- Akses cepat ke dashboard manajemen

## Alur Keluhan

1. Pelapor membuat keluhan dan memilih kategori.
2. Sistem membuat nomor tiket otomatis, misalnya `ECM-20260505-0001`.
3. Sistem melakukan routing otomatis ke unit layanan berdasarkan kategori.
4. Sistem menghitung SLA dari kategori keluhan.
5. Admin unit memberi tanggapan dan memperbarui status.
6. Jika perlu, admin unit melakukan eskalasi.
7. Manajemen memantau performa penyelesaian melalui dashboard analitik.

Status keluhan:
- `submitted`
- `routed`
- `in_progress`
- `waiting_response`
- `resolved`
- `closed`
- `rejected`
- `escalated`

## Database

Default `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=sistem_ecomplaint
DB_USERNAME=root
DB_PASSWORD=
```

Tabel domain utama:
- `service_units`
- `complaint_categories`
- `complaints`
- `complaint_attachments`
- `complaint_status_histories`
- `complaint_responses`
- `complaint_escalations`
- `notifications`

## Instalasi Lokal

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
php artisan storage:link
npm run build
php artisan serve
```

Jika memakai PowerShell:

```powershell
Copy-Item .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
php artisan storage:link
npm run build
php artisan serve
```

## Akun Default

Password semua akun: `password`

| Role | Email | Username |
| --- | --- | --- |
| Super Admin | `superadmin@ecomplaint.local` | `superadmin` |
| Admin Unit | `admin.unit@ecomplaint.local` | `admin.unit` |
| Pelapor | `pelapor@ecomplaint.local` | `pelapor` |
| Manajemen | `manajemen@ecomplaint.local` | `manajemen` |

## Route Utama

### Auth
- `GET /login`
- `POST /login`
- `GET /register`
- `POST /register`
- `POST /logout`

### Pelapor
- `GET /pelapor/dashboard`
- `GET /pelapor/complaints`
- `GET /pelapor/complaints/create`
- `POST /pelapor/complaints`
- `GET /pelapor/complaints/{complaint}`

### Admin Unit
- `GET /admin-unit/dashboard`
- `GET /admin-unit/complaints`
- `GET /admin-unit/complaints/{complaint}`
- `PATCH /admin-unit/complaints/{complaint}/status`
- `POST /admin-unit/complaints/{complaint}/responses`
- `POST /admin-unit/complaints/{complaint}/escalate`

### Manajemen
- `GET /manajemen/dashboard`

### Super Admin
- `GET /super-admin/dashboard`

## Testing

```bash
php artisan test
```

Test saat ini mencakup:
- Validasi payload keluhan
- Submit keluhan pelapor dan routing otomatis
- Response, update status, dan eskalasi admin unit
- Akses dashboard berbasis role
- Blokir akun nonaktif

## Catatan Pengembangan

Sistem sebelumnya berbasis K3L. Migration dan route utama sudah disesuaikan ke E-Complaint sesuai proposal. Beberapa file lama K3L masih ada sebagai sisa kode yang tidak lagi diroute-kan dan dapat dibersihkan lebih lanjut bila ingin merampingkan repository secara penuh.
