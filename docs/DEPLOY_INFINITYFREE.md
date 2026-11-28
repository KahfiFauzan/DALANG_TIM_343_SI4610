# DEPLOY DALANG - InfinityFree (Windows)

Domain: https://dalangprjkt.infinityfreeapp.com
Hosting account: if0_43554607
Status: deployment scripts prepared; live server not yet uploaded/configured.
InfinityFree free hosting PHP version: 8.4 as of September 2026.

## 1. Buat database melalui dashboard hosting

InfinityFree > MySQL Databases > Create Database. Nama pendek bisa dalang. Catat MySQL Hostname, Database Name dengan prefix, Database Username dan Password. Jangan kirim password ke orang lain atau GitHub.

## 2. Build di PC

Dalam VS Code PowerShell pada E:\DALANG_TIM_343_SI4610:

    git pull --ff-only origin main
    php artisan migrate
    powershell -ExecutionPolicy Bypass -File .\scripts\prepare-infinityfree.ps1

Composer, npm dan Artisan tidak tersedia pada server gratis InfinityFree. Script membuat folder deploy\infinityfree\htdocs dengan source, vendor produksi, aset Vite dan gambar katalog yang ada di local storage. Script tidak mengupload apa pun ke hosting dan tidak menyentuh database lokal. Menjalankan ulang akan membuat ulang hasil build di deploy\infinityfree, tetapi mempertahankan .env hasil build sebelumnya (termasuk APP_KEY dan konfigurasi database) bila ada. Hasil upload di hosting tidak diubah oleh script.

## 3. Konfigurasi .env produksi

Edit deploy\infinityfree\htdocs\.env, bukan .env project lokal.

Nilai APP_URL=https://dalangprjkt.infinityfreeapp.com, APP_ENV=production, APP_DEBUG=false, SESSION_DRIVER=file, CACHE_STORE=file, QUEUE_CONNECTION=sync sudah disiapkan. APP_KEY dibuat pada deployment awal dan dipertahankan script saat rebuild selama folder output lama masih ada. Jangan menimpa .env hosting yang sudah aktif.

Isi placeholder database dengan data dari InfinityFree MySQL Databases:

    DB_HOST=MYSQL_HOST_FROM_INFINITYFREE
    DB_DATABASE=MYSQL_DATABASE_FROM_INFINITYFREE
    DB_USERNAME=MYSQL_USERNAME_FROM_INFINITYFREE
    DB_PASSWORD="MYSQL_PASSWORD_FROM_INFINITYFREE"

Host database hosting tidak menggunakan 127.0.0.1.

Untuk email reset, gunakan Gmail App Password milik dalangprjkt@gmail.com yang sebelumnya sudah teruji di PC:

    MAIL_MAILER=smtp
    MAIL_HOST=smtp.gmail.com
    MAIL_PORT=587
    MAIL_USERNAME=dalangprjkt@gmail.com
    MAIL_PASSWORD="GOOGLE_APP_PASSWORD_FROM_USER_ACCOUNT"
    MAIL_FROM_ADDRESS=dalangprjkt@gmail.com

Ganti placeholder pada .env staging dengan nilai sebenarnya. Jangan mengunggah credential atau APP_KEY ke GitHub.

DEMO_QR_ENABLED=true berarti QR simulasi saja, bukan QRIS resmi atau pembayaran uang asli.

## 4. Import tabel dan data dari phpMyAdmin lokal

Setelah php artisan migrate sukses di PC, buka phpMyAdmin lokal > database dalang > Export > SQL > Go. Di InfinityFree buka MySQL Databases > phpMyAdmin > database hosting > Import > pilih berkas SQL tadi.

Pastikan tabel users, catalogs, orders, password_reset_tokens, migrations, user_addresses tersedia. Tabel orders harus mempunyai kolom payment_method untuk QR Demo. Jangan import berkas SQL ke dalam folder htdocs. Cek data pengguna sebelum dipublikasikan.

## 5. Upload dengan FileZilla FTP

Unduh FileZilla Client dari https://filezilla-project.org/. Di InfinityFree dashboard cari FTP Details pada hosting account if0_43554607. Gunakan Host, Username dan Password dari FTP Details; FileZilla protocol FTP port 21, bukan SFTP.

Local site: E:\DALANG_TIM_343_SI4610\deploy\infinityfree\htdocs
Remote site: /htdocs

Upload seluruh ISI folder local htdocs ke remote /htdocs. Jangan membuat /htdocs/htdocs. Pastikan .env, .htaccess, public/.htaccess, public/build, vendor, storage/app/public/catalogs ikut terupload. Jangan upload node_modules atau .git. FTP lebih andal untuk banyak file vendor daripada File Manager.

Root .htaccess menggunakan rekomendasi resmi InfinityFree: mengarahkan halaman ke Laravel public/ serta memetakan gambar /storage/... tanpa symlink. Jangan gunakan artisan storage:link di hosting.

## 6. Uji website online

Cek home, /login, /register, /forgot-password, dashboard user/admin, foto katalog, checkout QR Demo. QR Demo dapat di-scan kamera HP jika domain HTTPS berjalan dan request Laravel tidak diblokir oleh sistem keamanan hosting. Status pembayaran simulasi adalah demo_paid, bukan settlement (uang asli).

Pastikan URL /.env dan /storage/logs/laravel.log tidak pernah menampilkan isi file.

## 7. Jika ada error

500: cek kredensial database, vendor, PHP 8.4, file runtime dan log storage/logs/laravel.log.
404: cek htdocs/.htaccess dan htdocs/public/.htaccess.
CSS hilang: cek public/build/manifest.json.
Gambar hilang: cek storage/app/public/catalogs dan aturan .htaccess.
Lupa Password gagal: cek Gmail App Password dan link HTTPS dari APP_URL.
File PHP hilang: InfinityFree dapat menolak file PHP individu lebih besar dari 1 MB.
DNS domain baru bisa membutuhkan waktu sebelum merata.

Server tidak punya SSH, Artisan, Composer, cron, queue worker dan WebSocket server.

Jangan menimpa .env produksi dan gambar upload user ketika mengunggah revisi berikutnya.

Referensi:
https://forum.infinityfree.com/t/how-to-install-a-laravel-site-on-infinityfree/118578
https://forum.infinityfree.com/t/how-to-upload-files-with-ftp/49306
