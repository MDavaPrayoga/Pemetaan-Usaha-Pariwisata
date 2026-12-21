# WebGIS Pemetaan dan Klasterisasi Usaha Pariwisata Kota Palembang

Sistem informasi geografis berbasis web untuk memetakan usaha pariwisata di Kota Palembang dan menemukan kawasan pusat usaha wisata dengan algoritma DBSCAN. Data usaha bersumber dari perizinan OSS-RBA DPMPTSP Kota Palembang.

Dikembangkan sebagai penelitian tugas akhir Sarjana Terapan (D4) Manajemen Informatika, Politeknik Negeri Sriwijaya.

## Fitur

**Halaman publik**

- Beranda: ringkasan statistik, grafik tren izin, komposisi bidang usaha (KBLI), dan direktori tempat usaha dengan pencarian, filter, serta paginasi.
- Peta Sebaran (`/peta`): titik usaha pada peta Leaflet dengan mode klaster atau titik, serta peta kepadatan usaha per kecamatan.
- Pusat Usaha Wisata (`/zonasi`): simulasi DBSCAN dengan parameter jarak (epsilon) dan minimal titik (MinPts) yang bisa diatur, lengkap dengan nilai Silhouette.
- Kepadatan lokasi saat ini: menghitung kepadatan usaha di sekitar posisi pengguna (GPS atau titik pilihan di peta).
- Laporan pemutakhiran data: masyarakat dapat melaporkan usaha yang tutup, pindah, atau berganti nama.

**Panel administrator**

- Dashboard mutu data dan kesiapan koordinat.
- Kelola data usaha: tambah, ubah, hapus, impor Excel, dan penentuan titik koordinat lewat peta.
- Validasi laporan masuk dari masyarakat.
- Kelola akun pengguna.

**Ruang pimpinan**

- Dashboard eksekutif.
- Penetapan sentra resmi: simulasi parameter DBSCAN lalu pengesahan konfigurasi yang dipakai sebagai acuan dinas.
- Cetak laporan pemetaan dan situasi perizinan.

## Teknologi

- PHP 8.2 atau lebih baru, Laravel 12
- MySQL
- Tailwind CSS 4 dan Vite 7
- Leaflet 1.9 (dimuat dari `public/vendor/leaflet`) dan Leaflet.markercluster
- Chart.js 4 (dimuat dari CDN)
- PhpSpreadsheet untuk impor dan template Excel

## Menjalankan di komputer lokal

1. Pasang dependensi.

   ```bash
   composer install
   npm install
   ```

2. Salin berkas lingkungan, lalu buat kunci aplikasi.

   ```bash
   copy .env.example .env
   php artisan key:generate
   ```

3. Atur koneksi database di `.env`: `DB_CONNECTION=mysql`, `DB_DATABASE=pemetaan_usaha_pariwisata`, serta `DB_USERNAME` dan `DB_PASSWORD` sesuai MySQL Anda.

4. Impor database lewat phpMyAdmin atau klien MySQL, urut:
   1. `database_schema.sql` untuk membuat tabel.
   2. `database_seed.sql` untuk mengisi data awal. Berkas ini membuat ulang tabel `usaha_pariwisata`, jadi jalankan hanya pada database baru atau saat ingin mengganti isinya.

   Berkas seed membuat dua akun awal (admin dan pimpinan). Ganti kata sandinya sebelum aplikasi dipakai di luar komputer pengembangan.

5. Bangun aset, lalu jalankan server.

   ```bash
   npm run build
   php artisan serve
   ```

   Jika port 8000 ditolak Windows (Hyper-V atau Docker kadang mencadangkannya), pakai port lain: `php artisan serve --port=8888`.

## Pengujian

```bash
php artisan test
```

## Dokumen pendukung

- `DESIGN.md`: standar visual dan komponen antarmuka.
- `PRD.md`: kebutuhan produk.
- `database_schema.sql` dan `database_seed.sql`: struktur dan data awal database.
