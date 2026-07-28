# Panduan Go-Live (Deployment) Ganfall Barbershop

Dokumen ini berisi checklist dan panduan teknis untuk meluncurkan website Ganfall Barbershop ke production server (go-live).

## 1. Persiapan Environment (`.env`)

Pastikan file `.env` di server production menggunakan konfigurasi berikut:

```dotenv
APP_ENV=production
APP_DEBUG=false
APP_URL=https://ganfall.id

# Database harus menggunakan user dengan password yang kuat
DB_USERNAME=your_db_user
DB_PASSWORD=your_db_password

# Log level ubah ke error
LOG_LEVEL=error

# Queue Connection
QUEUE_CONNECTION=database
# Atau gunakan 'redis' jika tersedia
```

## 2. Instalasi & Build Aset

Jalankan perintah berikut di server untuk menginstall dependencies dan mem-build aset statis:

```bash
# Install PHP dependencies
composer install --optimize-autoloader --no-dev

# Install Node dependencies dan build aset (Tailwind & Vite)
npm install
npm run build
```

## 3. Storage Link

Karena website menggunakan penyimpanan foto barber/portofolio, Anda **wajib** membuat symlink untuk storage:

```bash
php artisan storage:link
```

## 4. Migrasi Database

Jalankan migrasi database di server production:

```bash
php artisan migrate --force
```

## 5. Menjalankan Queue Worker (SANGAT PENTING)

Website ini menggunakan sistem antrean (Queue) untuk mengirim pesan WhatsApp (melalui WatBiz) agar tidak membuat loading website menjadi lambat.
Pastikan worker berjalan di latar belakang secara permanen (gunakan **Supervisor** atau daemon manager lainnya):

```bash
php artisan queue:work --queue=default --tries=3 --timeout=90
```

*Contoh konfigurasi Supervisor (`/etc/supervisor/conf.d/ganfall-worker.conf`):*
```ini
[program:ganfall-worker]
process_name=%(program_name)s_%(process_num)02d
command=php /path/to/ganfall.id/artisan queue:work --tries=3
autostart=true
autorestart=true
user=www-data
numprocs=1
redirect_stderr=true
stdout_logfile=/path/to/ganfall.id/storage/logs/worker.log
```

## 6. Optimasi Cache

Jalankan perintah berikut untuk mengoptimalkan route, view, dan konfigurasi agar loading website jauh lebih cepat:

```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

## 7. Optimasi Gambar (Manual)

Untuk memastikan loading Landing Page super cepat:
1. Kompres semua gambar di dalam folder `public/images/`.
2. Gunakan format `.webp` atau `.jpg` yang dikompres (ukuran ideal < 200KB per file).
3. Jangan biarkan ada gambar berukuran Megabytes.

## 8. Setup Email (Opsional tapi Direkomendasikan)

Untuk mendukung fitur "Lupa Password", atur kredensial SMTP di `.env`:

```dotenv
MAIL_MAILER=smtp
MAIL_HOST=smtp.mailgun.org
MAIL_PORT=587
MAIL_USERNAME=your_smtp_user
MAIL_PASSWORD=your_smtp_password
```

---
**Catatan:** Testing route `/force-paid/{id}` telah DENGAN SENGAJA DIBUANG dari `routes/web.php` demi alasan keamanan.
