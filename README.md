# Kebun & Dapur — aplikasi toko sederhana

Project Laravel 12 ini mengadaptasi project kelas `laravel-web-project` menjadi toko kecil dengan halaman pelanggan dan panel penjual. Template dashboard Volt dan asetnya tetap disertakan. ZIP `laracom-master` adalah referensi/template terpisah; instruksi instalasinya tidak diperlukan untuk project ini.

## Fitur

- Halaman toko untuk memilih produk, mengatur jumlah, menulis catatan, dan memilih jadwal ambil/kirim.
- Halaman cek pesanan berdasarkan nomor WhatsApp; status pesanan: pending, diproses, selesai.
- Panel penjual untuk mengelola produk dan stok, daftar pelanggan, jadwal pesanan, status, dan catatan bon.
- Pesanan pelanggan yang memakai nomor telepon yang sama dikaitkan ke profil pelanggan yang sama.
- Histori serta total belanja menghitung pesanan selesai. Tombol bon baru tersedia setelah 5 pesanan selesai.
- Pembayaran bon dapat dicatat sebagian atau penuh.

## Menjalankan di Laragon

1. Ekstrak ZIP, buka folder project di terminal.
2. Jalankan `composer install`.
3. Salin `.env.example` menjadi `.env`, lalu atur koneksi database MySQL Laragon (`DB_DATABASE`, `DB_USERNAME`, dan `DB_PASSWORD`). Buat databasenya terlebih dahulu.
4. Jalankan `php artisan key:generate`.
5. Jalankan `php artisan migrate --seed` untuk membuat tabel dan tiga contoh produk.
6. Jalankan `php artisan serve` lalu buka URL yang ditampilkan.

Halaman pelanggan ada di `/`. Halaman masuk penjual ada di `/masuk`; panel penjual ada di `/penjual`.

Database seeder menyediakan akun demo `test@example.com` dengan kata sandi `password`. Ganti kata sandi akun tersebut sebelum aplikasi dipakai bersama orang lain.

## Catatan

Panel penjual meminta login. Pelanggan tidak perlu membuat akun; mereka melihat histori dengan memasukkan nomor telepon yang sama dengan nomor saat memesan.
