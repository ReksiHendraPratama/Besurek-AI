# Panduan Deploy BesurekAI ke Render Free

Paket ini menambahkan konfigurasi Docker untuk project Laravel 13 + PHP 8.3 + Apache. Model ONNX tetap disajikan dari `public/models/best.onnx`; inferensi berjalan di browser melalui ONNX Runtime Web.

## 1. Upload ke GitHub

Repository: https://github.com/ReksiHendraPratama/Besurek-AI

Upload file dengan struktur berikut ke branch `main`:

```text
Besurek-AI/
├── Dockerfile
├── .dockerignore
├── RENDER_DEPLOYMENT_GUIDE.md
└── docker/
    ├── apache-vhost.conf
    └── render-entrypoint.sh
```

Langkah:
1. Buka repository GitHub.
2. Klik **Add file > Upload files**.
3. Upload `Dockerfile` dan `.dockerignore` ke root repository.
4. Buat file `docker/apache-vhost.conf` dan `docker/render-entrypoint.sh` melalui **Add file > Create new file**. Masukkan path lengkap seperti tertulis agar folder `docker` terbentuk.
5. Upload juga `RENDER_DEPLOYMENT_GUIDE.md`.
6. Commit perubahan ke branch `main`.

Jangan upload `.env`, `vendor`, atau `node_modules`.

## 2. Buat Web Service di Render

1. Login ke https://render.com/.
2. Pilih **New + > Web Service**.
3. Hubungkan GitHub dan pilih `ReksiHendraPratama/Besurek-AI`.
4. Atur:
   - Name: `besurek-ai`
   - Branch: `main`
   - Runtime: `Docker`
   - Instance Type: `Free`
   - Dockerfile Path: `./Dockerfile`
   - Docker Context Directory: `.`
5. Klik **Create Web Service**.

## 3. Environment Variables

Di Render, buka **Environment** dan tambahkan:

| Key | Value |
|---|---|
| `APP_ENV` | `production` |
| `APP_DEBUG` | `false` |
| `APP_KEY` | key Laravel yang valid |
| `APP_URL` | URL service Render, misalnya `https://besurek-ai.onrender.com` |
| `LOG_CHANNEL` | `stderr` |
| `SESSION_DRIVER` | `file` |
| `CACHE_STORE` | `file` |
| `QUEUE_CONNECTION` | `sync` |
| `DB_CONNECTION` | `sqlite` |
| `DB_DATABASE` | `/var/www/html/database/database.sqlite` |

Buat APP_KEY dari komputer dengan `php artisan key:generate --show`, atau PHP CLI:
`php -r "echo 'base64:'.base64_encode(random_bytes(32)).PHP_EOL;"`

Salin hasilnya ke Render sebagai `APP_KEY`. Jangan membagikan key ini atau mengunggahnya ke GitHub.

Konfigurasi SQLite ini hanya untuk deployment awal. Filesystem Render Free bersifat ephemeral, sehingga database lokal, file upload, dan perubahan file runtime dapat hilang ketika service dibuat ulang atau restart. Jangan menyimpan data penting secara permanen di sana.

## 4. Deploy dan uji

1. Simpan environment variables.
2. Pantau tab **Events** dan **Logs** sampai build dan deploy selesai.
3. Buka URL Render yang diberikan.
4. Uji halaman utama, edukasi, tentang, dan deteksi.
5. Pada halaman deteksi, uji unggah gambar dan pastikan `public/models/best.onnx` termuat.

## 5. Catatan

- Dockerfile menjalankan `npm ci` dan `npm run build`, lalu menyalin aset Vite ke image PHP.
- Apache diarahkan ke folder `public`.
- Port Apache mengikuti environment variable `PORT` dari Render.
- Inferensi ONNX berjalan di browser, bukan melalui Flask/Python server.
- Render Free dapat melakukan spin-down ketika tidak aktif; kunjungan pertama setelah idle dapat lebih lambat.
- Paket ini menyiapkan konfigurasi, tetapi belum membuktikan aplikasi berhasil berjalan. Periksa build log dan lakukan pengujian setelah deploy.
