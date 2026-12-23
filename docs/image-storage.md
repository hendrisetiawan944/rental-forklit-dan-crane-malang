# Penyimpanan gambar

Semua gambar layanan, artikel, dan berita memakai `ImageUrl` (`image_url` / `display_image_url`). Resolver mengembalikan URL `http://` atau `https://` apa adanya, membersihkan prefix path lama berulang (misalnya `storage/storage/` atau `images/images/`), lalu memeriksa aset repo pada `public/images/` atau file di disk media. Path kosong atau file lokal yang hilang diarahkan ke `public/images/image-placeholder.svg`; browser juga memakai fallback itu bila URL gambar eksternal gagal dimuat. Pastikan aset bawaan berada di Git agar tersedia pada build Vercel.

## Disk lokal persisten

Secara default, upload admin masuk ke disk `public` pada `storage/app/public/content`. Pastikan `public/storage` menunjuk ke folder tersebut (jalankan `php artisan storage:link`). Pada platform yang mendukung persistent volume, mount volume ke `storage/app/public`. Image Docker/container dan filesystem function Vercel bersifat sementara, sehingga upload lokal dapat hilang saat instance diganti.

## Vercel dan object storage

Jangan mengandalkan upload disk lokal `public` pada Vercel: `storage/app/public` berada di filesystem function yang sementara. Untuk production, pilih salah satu:

1. Di admin, isi kolom **URL foto eksternal** dengan URL publik permanen dari Supabase Storage atau Cloudinary.
2. Atur `MEDIA_DISK=s3` beserta kredensial S3-compatible pada environment Vercel.

Setelah mengubah environment Vercel, deploy ulang agar konfigurasi baru digunakan. Upload file admin tetap memakai disk `MEDIA_DISK`, jadi disk tersebut harus mendukung tulis dan URL publik.

## S3-compatible object storage

Isi kredensial disk `s3` yang sudah tersedia di `config/filesystems.php`, lalu set:

```dotenv
MEDIA_DISK=s3
AWS_ACCESS_KEY_ID=...
AWS_SECRET_ACCESS_KEY=...
AWS_DEFAULT_REGION=...
AWS_BUCKET=...
AWS_URL=https://alamat-publik-bucket
```

Bucket harus dapat menyajikan URL gambar ke pengunjung (public read atau CDN). Untuk Supabase Storage atau Cloudinary, admin juga dapat menyimpan URL publik langsung pada kolom **URL foto eksternal**; URL disimpan apa adanya dan tidak memerlukan filesystem lokal.
