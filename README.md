# SmartSchool v3 – Update Data Siswa

Aplikasi web Laravel untuk pembaruan data mandiri siswa, **sepenuhnya berbasis REST API** SmartSchool v3. Tidak menggunakan database lokal.

## Stack
- **Laravel 12** (Backend / Proxy)
- **Alpine.js** (Frontend reaktif)
- **Session Driver**: File (tidak perlu database)
- **Cache Driver**: File (tidak perlu database)
- **API Target**: `https://smartschoolv3-rev4-s1um9n.siswamusaba.my.id`

## Fitur
- Login siswa via API SmartSchool v3
- Update Data Pribadi siswa
- Update Data Orang Tua
- Update Data Wali
- Update Data Alamat
- Upload Foto Profil

## Instalasi Lokal

```bash
# 1. Clone repository
git clone https://github.com/kckdevelop/update-siswa.git
cd update-siswa

# 2. Install dependencies
composer install

# 3. Copy .env
cp .env.example .env

# 4. Generate app key
php artisan key:generate

# 5. Buat folder storage yang dibutuhkan
php artisan storage:link

# 6. Jalankan server
php artisan serve
```

> ⚠️ **TIDAK perlu menjalankan `php artisan migrate`** – aplikasi ini tidak menggunakan database lokal.

## Environment Variables

| Variable | Nilai Default | Keterangan |
|---|---|---|
| `SESSION_DRIVER` | `file` | Session disimpan di file |
| `CACHE_STORE` | `file` | Cache disimpan di file |
| `QUEUE_CONNECTION` | `sync` | Tidak ada queue |
| `SMARTSCHOOL_API_URL` | `https://...` | URL base API SmartSchool |

## Deployment

Saat deploy ke server, **jangan jalankan `php artisan migrate`**. Cukup:

```bash
composer install --no-dev --optimize-autoloader
php artisan key:generate
php artisan config:cache
php artisan route:cache
php artisan view:cache
```
