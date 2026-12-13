# Sistem Cerdas Deteksi Varietas Mangga Multi-Objek Berbasis Web

Aplikasi web untuk mendeteksi dan mengklasifikasikan beberapa buah mangga sekaligus dalam satu citra digital menggunakan arsitektur **MobileNetV2 (Transfer Learning)** dan **OpenCV**. Proyek ini dikembangkan sebagai tugas akhir saya (Skripsi) S1 Teknik Informatika, Universitas Nusantara PGRI Kediri (2026).

## Fitur Utama
- **Deteksi Multi-Objek Otomatis:** Mendeteksi lebih dari satu objek mangga dalam satu gambar menggunakan segmentasi kontur OpenCV.
- **Klasifikasi 5 Kelas:** Mengenali varietas **Mangga Apel**, **Gadung**, **Manalagi**, **Podang**, serta kategori **Bukan Mangga (Other)**.
- **Test-Time Augmentation (TTA):** Mengevaluasi 7 variasi augmentasi citra (flip horizontal, rotasi ±15°, penyesuaian kecerahan dan kontras) sebelum menghitung rata-rata probabilitas prediksi.
- **Antarmuka Web & Kamera:** Mendukung unggah gambar (*drag & drop*) maupun pengambilan foto langsung melalui webcam laptop dan kamera ponsel.

## Teknologi yang Digunakan
- **Machine Learning & Computer Vision:** Python, TensorFlow/Keras (MobileNetV2), OpenCV, NumPy, Pillow (PIL).
- **Web Development:** PHP, HTML5, CSS3, Bootstrap 5, JavaScript (WebRTC Camera API).

## Alur Kerja Sistem
1. Pengguna mengunggah foto atau mengambil gambar melalui antarmuka web (`index.php`).
2. PHP mengeksekusi skrip pemrosesan citra (`predict_multi.py`).
3. OpenCV melakukan *preprocessing* (grayscale, Gaussian Blur, Otsu Thresholding, operasi morfologi) untuk memisahkan objek dari latar belakang dan menemukan kontur buah.
4. Setiap potongan objek (*bounding box*) dinormalisasi ukurannya (*smart resize patch*) dan diklasifikasikan menggunakan model **MobileNetV2** dengan metode TTA.
5. Sistem menyimpan gambar hasil anotasi dan menampilkan daftar varietas beserta persentase *confidence* di halaman web.
