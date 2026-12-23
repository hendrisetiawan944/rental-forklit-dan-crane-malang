# Penyimpanan gambar

Semua gambar layanan, artikel, dan berita memakai `ImageUrl` (`image_url` / `display_image_url`). Resolver menerima URL `http://` atau `https://`, path repo seperti `images/nama-file.svg`, dan path pada disk media. Path kosong atau file lokal yang hilang diarahkan ke `public/images/image-placeholder.svg`; browser juga memakai fallback itu bila URL gambar eksternal gagal dimuat.

## Disk lokal persisten

Secara default, upload admin masuk ke disk `public` pada `storage/app/public/content`. Pastikan `public/storage` menunjuk ke folder tersebut (jalankan `php artisan storage:link`). Pada platform yang mendukung persistent volume, mount volume ke `storage/app/public`. Image Docker/container dan filesystem function Vercel bersifat sementara, sehingga upload lokal dapat hilang saat instance diganti.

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
