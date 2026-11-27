# Besurek AI - ONNX Runtime Web

## Perubahan
- `public/models/best.onnx`: model ONNX hasil export dari checkpoint YOLOv11-CBAM.
- `public/models/classes.json`: 13 nama kelas dari notebook export.
- `resources/views/detection.blade.php`: mengganti request ke Flask localhost dengan inferensi browser menggunakan ONNX Runtime Web.
- Model dijalankan melalui WebGPU jika tersedia, dengan fallback WebAssembly.
- Preprocessing letterbox 640x640, normalisasi RGB, decoding output `[1,17,8400]`, confidence threshold 0.25, dan class-aware NMS IoU 0.45.

## Menjalankan Laravel secara lokal
1. Pastikan PHP 8.3+, Composer, Node.js tersedia.
2. Salin `.env.example` menjadi `.env`, lalu jalankan `composer install`.
3. Jalankan `php artisan key:generate`.
4. Jalankan `npm ci` lalu `npm run build`.
5. Jalankan `php artisan serve`.
6. Buka `/deteksi`. Model dimuat dari `/models/best.onnx`.

## Catatan penting
- Inferensi berlangsung di browser pengunjung; tidak ada Flask/PyTorch server yang dipanggil.
- File ONNX harus dapat diakses publik di `/models/best.onnx`.
- ONNX Runtime Web diambil dari jsDelivr CDN; browser membutuhkan koneksi internet saat pertama kali memuat runtime.
- Hasil output ONNX berasal dari model dengan shape `[1,17,8400]`, sesuai log export yang disediakan.
- Postprocessing JavaScript menerapkan class-aware NMS. Hasil perlu diuji terhadap beberapa gambar dan dataset validasi sebelum klaim kesetaraan akurasi.
- Laravel tetap membutuhkan hosting yang menjalankan PHP. Hugging Face Static hanya dapat meng-host frontend statis, bukan aplikasi Laravel secara langsung. Untuk Hugging Face Static, halaman deteksi perlu dipisahkan menjadi aplikasi HTML statis atau Laravel ditempatkan pada hosting PHP.
- `.env` tidak disertakan dalam paket. Jangan commit rahasia atau kredensial.
