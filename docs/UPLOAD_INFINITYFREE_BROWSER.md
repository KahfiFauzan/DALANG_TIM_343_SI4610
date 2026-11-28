# Upload hasil build DALANG melalui InfinityFree File Manager (tanpa FileZilla)

Dari PowerShell di E:\DALANG_TIM_343_SI4610, **setelah** menjalankan prepare-infinityfree.ps1 dan mengisi .env staging:

    powershell -ExecutionPolicy Bypass -File .\scripts\pack-infinityfree-zips.ps1

Script memeriksa file wajib, memastikan placeholder MySQL dan Gmail tidak tertinggal, membuat paket ZIP dari isi folder deploy\infinityfree\htdocs. Paket dibuat di:

    E:\DALANG_TIM_343_SI4610\deploy\infinityfree\upload-zips

Paket bernama dalang-001.zip, dalang-002.zip, dan seterusnya, berukuran di bawah 10 MB. Isi tiap ZIP memiliki path relatif seperti vendor/... dan public/..., bukan htdocs/vendor/....

1. Login InfinityFree > File Manager > buka folder htdocs (jangan upload di Home).
2. Pilih menu **Upload & Unzip** pada sidebar kiri.
3. Pilih file dalang-001.zip dan upload. Tunggu hingga upload dan ekstraksi oleh File Manager **selesai**. Isi arsip diupload ke server, bukan diekstrak langsung di server.
4. Ulangi dalang-002.zip, dalang-003.zip, dan seterusnya. Tidak membuat folder tambahan.
5. Verifikasi di folder htdocs muncul app, bootstrap, config, public, resources, routes, storage, vendor, .htaccess, .env, artisan; dan public/build/manifest.json.
6. Pastikan MySQL sudah diimpor, dan tes https://dalangprjkt.infinityfreeapp.com.

**Penting:** File Manager adalah cara yang kurang andal untuk Laravel karena ribuan file dependency. Jika gagal, berhenti dan gunakan FileZilla Client. Jangan menjalankan installer .php dari internet untuk mengekstrak ZIP di server.

Jika ZIP dibuat ulang, jangan mengunggah ulang .env ke server produksi bila sudah punya APP_KEY/kredensial yang benar. Jangan menimpa foto user yang baru dihosting.

Panduan resmi InfinityFree: https://forum.infinityfree.com/t/unzip-files-in-the-new-file-manager/116215 dan https://forum.infinityfree.com/t/file-size-and-upload-limits/49308
