# Reservasi Meja Kafe — Case 15

> Asesmen Kompetensi Pengembang Web (Web Developer) | LSP UMDP | Batch 8
> Asesor: Ahmad Farisi, M.Kom.

## Identitas Asesi

| | |
|---|---|
| Nama | Garcia Bryan Farrel |
| NPM | 2327250026 |
| Case | 15 — Reservasi Meja Kafe |

## Deskripsi Aplikasi

Aplikasi web reservasi meja kafe untuk pelanggan dan admin. Pelanggan mendaftar, melihat status akun, dan menggunakan layanan reservasi setelah disetujui. Pelanggan dapat mengirim bukti pembayaran untuk reservasi yang diterima. Admin memeriksa pendaftaran, reservasi, dan pembayaran.

## Fitur Utama

**Pelanggan**
- [x] Pendaftaran akun dan melihat status pendaftaran
- [x] Login
- [x] Reservasi meja
- [x] Melihat status reservasi
- [x] Konfirmasi pembayaran
- [x] Melihat pengumuman

**Admin**
- [x] Login
- [x] Verifikasi pendaftaran akun (terima/tolak)
- [x] Verifikasi reservasi (terima/tolak)
- [x] Verifikasi pembayaran (terima/tolak)
- [x] Kelola pengumuman (tambah, ubah, hapus)

## Spesifikasi Teknis

| Komponen | Versi / Keterangan |
|---|---|
| PHP | 8.3 atau lebih baru |
| Laravel | 13 |
| Database | MySQL 8.4 |
| Administrasi database | phpMyAdmin 5.2.3 |
| Framework CSS | Tailwind CSS 4 |
| Frontend | Node.js 24 dan Vite |
| Library tambahan | Komponen bawaan Laravel untuk autentikasi dan otorisasi |

## Struktur Database

- `users` menyimpan identitas, peran, dan status verifikasi akun.
- `cafe_tables` menyimpan kode meja, kapasitas, dan status aktif.
- `reservations` menghubungkan pelanggan dengan meja serta menyimpan jadwal, jumlah tamu, dan status pengajuan.
- `payments` menyimpan konfirmasi pembayaran, pengirim, nominal rupiah, bukti, dan keputusan admin untuk setiap reservasi.
- `announcements` menyimpan judul, isi, dan lokasi gambar atau video pengumuman.

Waktu reservasi ditampilkan dalam WIB. Durasi awal adalah 60 menit. Pengajuan menunggu dan reservasi diterima menahan meja pada rentang waktunya.

## Instalasi

Siapkan PHP, Composer, Node.js, Git, dan server MySQL. Jika menggunakan Laragon, jalankan MySQL sebelum memulai.

```powershell
git clone https://github.com/garciabryanf/case-15-2327250026.git
cd case-15-2327250026
composer install
Copy-Item .env.example .env
php artisan key:generate
```

Buat database `reservasi_kafe` di phpMyAdmin. Aktifkan pengaturan `DB_*` di `.env` dan sesuaikan dengan akun MySQL lokal.

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=reservasi_kafe
DB_USERNAME=root
DB_PASSWORD=
```

```powershell
php artisan migrate --seed
npm.cmd ci
npm.cmd run build
php artisan serve
```

Buka [aplikasi Laravel lokal](http://127.0.0.1:8000/).

## Membuka database di phpMyAdmin

Jalankan Apache dan MySQL di Laragon. Bila phpMyAdmin belum tersedia, pilih **Menu → Tools → Quick add → phpmyadmin**.

Buka [phpMyAdmin lokal](http://127.0.0.1/phpmyadmin/) di browser, masuk dengan akun MySQL lokal, lalu pilih database `reservasi_kafe`. Pengaturan koneksi Laravel ada di `.env`.

## Konfirmasi pembayaran

Setelah reservasi diterima, buka **Reservasi saya** lalu pilih **Konfirmasi pembayaran**. Isi nama pengirim dan nominal, lalu unggah bukti JPG, PNG, atau PDF, maksimal 2 MB. Admin memeriksanya melalui **Verifikasi pembayaran**.

Bukti disimpan di penyimpanan privat Laravel. Jika admin menolak bukti, pelanggan bisa mengirim ulang. Riwayat pengajuan tersedia untuk admin.

## Pengumuman

Admin dapat menambah, mengubah, dan menghapus pengumuman dari menu **Kelola pengumuman**. Setiap pengumuman dapat memuat gambar JPG, PNG, atau WebP hingga 2 MB dan video MP4 atau WebM hingga 20 MB. Pengguna yang masuk dapat membaca pengumuman dan memutar video melalui menu **Pengumuman**.

Jika server mengatur batas unggahan PHP, gunakan `upload_max_filesize` minimal `20M` dan `post_max_size` minimal `24M` agar video dan gambar bisa dikirim bersamaan.

## Penanganan Kesalahan

Aplikasi menampilkan pemberitahuan untuk akses ditolak (403), halaman tidak ditemukan (404), gangguan server (500), dan pemeliharaan (503). Untuk melihat contoh, buka [halaman demo 404](http://127.0.0.1:8000/halaman-yang-tidak-ada).

Gunakan `APP_DEBUG=false` di `.env` saat demo atau produksi untuk menyembunyikan detail kesalahan internal. Jika konfigurasi tersimpan di cache, jalankan `php artisan config:clear`. Log tersedia di `storage/logs`. Pada server produksi, arahkan root web ke folder `public`.

## Akun Demo

| Role | Email | Password |
|---|---|---|
| Admin | Tentukan saat membuat akun | Ditanyakan di terminal |
| Pelanggan | Daftar melalui halaman /daftar | Tentukan saat mendaftar |

Buat akun admin untuk demo dari direktori proyek. Perintah akan meminta kata sandi secara interaktif.

`php artisan cafe:create-admin admin@example.test`

## Dependensi

Composer memasang Laravel. npm memasang Tailwind CSS dan Vite. Vite membangun aset dari `resources/css/app.css` untuk halaman Blade. Jalankan `npm.cmd run dev` di terminal terpisah untuk melihat perubahan CSS saat mengedit.

## Penggunaan AI

| Tools AI | Dipakai untuk | Link percakapan |
|---|---|---|
| GPT | Panduan setup Laravel, MySQL, phpMyAdmin, dan Git. Bantuan implementasi dan pengujian akun, reservasi, pembayaran, pengumuman, video, halaman kesalahan, dan tampilan Tailwind CSS. | Tambahkan tautan chat proyek utama. [Percakapan latihan Case 15](https://chatgpt.com/s/cx_6b0e6ba8645c8191833536f3c23ebd94) |

## Screenshot

![Beranda Reservasi Meja Kafe](docs/screenshots/beranda.jpg)
