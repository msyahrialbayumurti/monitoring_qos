# Deploy NETMONITOR ke Rumahweb

## Path yang benar

Dari log produksi, app root ada di:

```text
/home/netz2389/monitoring_qos_new
```

Bukan `/home/net2389/...`. Cek lagi lewat cPanel File Manager sebelum mengubah apa pun.

`public_html/index.php` yang sekarang sudah bisa menampilkan login. Jangan diganti selama masih jalan.

## 1. File yang perlu disiapkan

Upload/perbarui file ini di app root hosting:

```text
.env.example
config/app.php
routes/api.php
app/Http/Controllers/OpsController.php
```

Jangan upload `.env` lokal. Buat `.env` baru di hosting dari `.env.example`.

## 2. Isi `.env` hosting

Buat file:

```text
/home/netz2389/monitoring_qos_new/.env
```

Isi minimal:

```dotenv
APP_NAME=NETMONITOR
APP_ENV=production
APP_KEY=
APP_DEBUG=false
APP_URL=https://netmonitor.click

DB_CONNECTION=mysql
DB_HOST=localhost
DB_PORT=3306
DB_DATABASE=
DB_USERNAME=
DB_PASSWORD=

SESSION_DRIVER=file
SESSION_DOMAIN=.netmonitor.click
SESSION_SECURE_COOKIE=true

CACHE_DRIVER=file
QUEUE_CONNECTION=sync

FONNTE_TOKEN=
OPS_TOKEN=
```

`APP_KEY` diambil dari lokal:

```bash
php artisan key:generate --show
```

Copy hasil `base64:...` ke `.env` hosting.

Kalau HTTPS bermasalah saat tes awal, sementara ubah:

```dotenv
SESSION_SECURE_COOKIE=false
```

Setelah HTTPS normal, kembalikan ke `true`.

## 3. Permission folder

Lewat cPanel File Manager, pastikan folder ini ada dan writable:

```text
storage/
storage/framework/sessions/
storage/framework/views/
storage/framework/cache/data/
bootstrap/cache/
```

Coba permission `755` untuk folder. Kalau Laravel masih menulis error permission, pakai `775`. Hindari `777`.

## 4. Clear cache tanpa SSH

Lewat cPanel File Manager, hapus file/folder cache berikut:

```text
bootstrap/cache/config.php
bootstrap/cache/routes-v7.php
storage/framework/views/*.php
storage/framework/cache/data/*
storage/framework/sessions/*
```

Jangan hapus `.gitignore` di dalam folder tersebut.

## 5. Endpoint ops sementara

Endpoint ini hanya untuk clear cache dari browser. Wajib pakai token panjang.

Tambahkan di `.env`:

```dotenv
OPS_TOKEN=GANTI_DENGAN_RANDOM_PANJANG_MINIMAL_40_KARAKTER
```

Upload file:

```text
app/Http/Controllers/OpsController.php
routes/api.php
config/app.php
```

Akses:

```text
https://netmonitor.click/api/ops/GANTI_TOKEN?action=status
https://netmonitor.click/api/ops/GANTI_TOKEN?action=clear
https://netmonitor.click/api/ops/GANTI_TOKEN?action=clear-sessions
```

Kalau `status` menghasilkan 404 padahal token benar, hapus dulu:

```text
bootstrap/cache/config.php
```

Setelah selesai, **hapus endpoint dari produksi**:

1. Hapus baris `Route::get('/ops/{token}', ...)` di `routes/api.php`.
2. Hapus `app/Http/Controllers/OpsController.php`.
3. Kosongkan `OPS_TOKEN` di `.env`.
4. Hapus `bootstrap/cache/config.php` lagi.

Jangan biarkan endpoint ini aktif permanen.

## 6. Database

Kalau database hosting belum ada:

1. Buat database + user lewat cPanel MySQL Databases.
2. Isi `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` di `.env`.
3. Import struktur/data lewat phpMyAdmin.
4. Kalau import manual, pastikan tabel `migrations`, `users`, `schools`, `qos_measurements`, dan tabel settings ada.

Jangan gunakan password MySQL yang sama dengan password login hosting.

## 7. Tes setelah deploy

1. Buka `https://netmonitor.click/login` di incognito.
2. DevTools → Application → Cookies.
3. Pastikan ada `laravel_session` dan `XSRF-TOKEN`.
4. Submit login.
5. Kalau masih 419:
   - cek `APP_KEY` tidak kosong
   - cek `SESSION_DOMAIN`
   - cek `storage/framework/sessions` writable
   - hapus cookie `netmonitor.click`
   - cek `storage/logs/laravel.log`

## 8. Cron opsional

Kalau butuh scheduler Laravel, cPanel Cron Jobs bisa menjalankan:

```bash
cd /home/netz2389/monitoring_qos_new && /usr/local/bin/php artisan schedule:run >> /dev/null 2>&1
```

Shared hosting biasanya membatasi cron minimal 15-30 menit. Untuk pengukuran QoS, agent tetap yang mengirim data setiap 5 menit, jadi keterlambatan cron tidak menghentikan pengukuran.
