# SIKITA – Sistem Informasi Klinik Terpadu

Aplikasi berbasis web untuk membantu pengelolaan operasional klinik, mulai dari manajemen pasien, dokter, jadwal praktik, janji temu, pemeriksaan medis, obat, hingga pembayaran.

Project ini dikembangkan sebagai bagian dari Ujian Akhir Praktikum Cloud Computing dengan implementasi Docker dan Docker Compose.

## 1. Teknologi yang Digunakan

| Komponen | Teknologi |
|---|---|
| Backend | Laravel 13 |
| Bahasa pemrograman | PHP 8.3 |
| Frontend | Blade, JavaScript, Tailwind CSS |
| Frontend build tool | Vite |
| Database | PostgreSQL 16 |
| Dependency manager PHP | Composer |
| Dependency manager frontend | NPM |
| Containerization | Docker |
| Container orchestration | Docker Compose |

## 2. Fitur Aplikasi

### Administrator
- Mengelola akun pengguna.
- Mengelola data pasien dan dokter.
- Mengelola spesialisasi dokter.
- Mengelola jadwal praktik dokter.
- Mengelola data obat.
- Memantau pendaftaran pasien.
- Memantau pelayanan klinik.
- Mengelola pembayaran.

### Dokter
- Mengelola profil dokter.
- Mengelola jadwal praktik.
- Melihat daftar pasien.
- Melakukan pemeriksaan pasien.
- Mengelola rekam medis.
- Membuat resep obat.

### Pasien
- Melakukan registrasi dan login.
- Mengelola profil pasien.
- Melihat daftar dokter.
- Membuat janji temu.
- Melihat detail janji temu.
- Melihat riwayat medis.
- Melihat informasi pembayaran.

## 3. Arsitektur Docker

SIKITA menggunakan dua service utama yang dijalankan melalui Docker Compose.

| Service | Fungsi |
|---|---|
| app | Menjalankan aplikasi Laravel menggunakan PHP 8.3 |
| db | Menjalankan database PostgreSQL 16 |

Komunikasi antara aplikasi dan database dilakukan melalui jaringan internal Docker.

Konfigurasi koneksi database pada container:
- Database connection: PostgreSQL
- Database host: db
- Database port: 5432
- Database name: sikita

Port aplikasi yang digunakan adalah 8000.

Docker Volume digunakan untuk mempertahankan data PostgreSQL dan penyimpanan file publik aplikasi.

## 4. Persyaratan Sistem

Sebelum menjalankan aplikasi, pastikan perangkat sudah memiliki:

1. Git.
2. Docker Desktop.
3. Docker Engine.
4. Docker Compose.

Untuk penggunaan Docker, PHP, Composer, dan Node.js tidak wajib dipasang secara terpisah pada host karena dependency aplikasi disiapkan melalui proses Docker build.

## 5. Cara Instalasi dan Menjalankan Aplikasi

### A. Clone Repository

```bash
git clone <URL_REPOSITORY_GITHUB>
```

Masuk ke direktori project:

```bash
cd sikita-docker-kelompok9
```

### B. Menyiapkan Environment

Salin file environment contoh:

```bash
cp .env.example .env
```

Pastikan file `.env` tersedia pada direktori utama aplikasi.

### C. Build Docker Image

Jalankan:

```bash
docker compose build app
```

Docker akan melakukan proses:
- Menyiapkan environment Node.js.
- Menginstal dependency frontend.
- Membangun aset frontend menggunakan Vite.
- Menyiapkan PHP 8.3.
- Memasang ekstensi PHP yang diperlukan.
- Menginstal dependency Laravel menggunakan Composer.
- Menghasilkan Docker Image aplikasi SIKITA.

### D. Membuat Application Key

Generate application key:

```bash
docker compose run --rm --no-deps app php artisan key:generate --show
```

Salin key yang dihasilkan ke variabel `APP_KEY` dalam file `.env`.

Contoh format:

```env
APP_KEY=base64:<GENERATED_KEY>
```

Jangan membagikan file `.env` karena berisi konfigurasi lokal dan informasi rahasia.

### E. Menjalankan Container

Jalankan:

```bash
docker compose up -d
```

Perintah tersebut akan menjalankan service Laravel dan PostgreSQL secara bersamaan.

### F. Memeriksa Status Container

Jalankan:

```bash
docker compose ps
```

Pastikan:
- Container aplikasi berstatus Up.
- Container database berstatus Up (healthy).

### G. Menjalankan Database Migration dan Seeder

Untuk instalasi pertama menggunakan database Docker yang masih kosong:

```bash
docker compose exec app php artisan migrate --seed --force
```

Perintah tersebut akan membuat seluruh tabel database dan memasukkan data awal melalui seeder.

### H. Mengakses Aplikasi

Buka browser dan akses:

http://localhost:8000

Aplikasi SIKITA siap digunakan setelah container berjalan dan database berhasil diinisialisasi.

## 6. Perintah Docker yang Digunakan

Memeriksa container:

```bash
docker compose ps
```

Melihat log aplikasi:

```bash
docker compose logs -f app
```

Melihat log database:

```bash
docker compose logs -f db
```

Memeriksa status migration:

```bash
docker compose exec app php artisan migrate:status
```

Menjalankan migration baru:

```bash
docker compose exec app php artisan migrate --force
```

Membersihkan cache Laravel:

```bash
docker compose exec app php artisan optimize:clear
```

Menghentikan container:

```bash
docker