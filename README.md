# Reservasi Meja Kafe — Case 15

> Asesmen Kompetensi Pengembang Web (Web Developer) | LSP UMDP | Batch 8
> Asesor: Ahmad Farisi, M.Kom.

## Identitas Asesi

| | |
|---|---|
| Nama | [Garcia Bryan Farrel] |
| NPM | [2327250026] |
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
- [ ] Melihat pengumuman

**Admin**
- [x] Login
- [x] Verifikasi pendaftaran akun (terima/tolak)
- [x] Verifikasi reservasi (terima/tolak)
- [x] Verifikasi pembayaran (terima/tolak)
- [ ] Kelola pengumuman (tambah, ubah, hapus)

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

Waktu reservasi ditampilkan dalam WIB. Durasi awal adalah 60 menit. Pengajuan menunggu dan reservasi diterima menahan meja pada rentang waktunya.

## Instalasi

```bash
git clone [url-repo-ini]
cd [nama-folder]
composer install
cp .env.example .env
php artisan key:generate
# atur koneksi database di .env
php artisan migrate --seed
npm ci
npm run build
php artisan serve
```

## Membuka database di phpMyAdmin

Jalankan Apache dan MySQL di Laragon. Bila phpMyAdmin belum tersedia, pilih **Menu → Tools → Quick add → phpmyadmin**.

Buka [phpMyAdmin lokal](http://127.0.0.1/phpmyadmin/) di browser, masuk dengan akun MySQL lokal, lalu pilih database `reservasi_kafe`. Pengaturan koneksi Laravel ada di `.env`.

## Konfirmasi pembayaran

Setelah reservasi diterima, buka **Reservasi saya** lalu pilih **Konfirmasi pembayaran**. Isi nama pengirim dan nominal, lalu unggah bukti JPG, PNG, atau PDF, maksimal 2 MB. Admin memeriksanya melalui **Verifikasi pembayaran**.

Bukti disimpan di penyimpanan privat Laravel. Jika admin menolak bukti, pelanggan bisa mengirim ulang. Riwayat pengajuan tersedia untuk admin.

## Akun Demo

| Role | Email | Password |
|---|---|---|
| Admin | Tentukan saat membuat akun | Ditanyakan di terminal |
| Pelanggan | Daftar melalui halaman /daftar | Tentukan saat mendaftar |

Buat akun admin untuk demo dari direktori proyek. Perintah akan meminta kata sandi secara interaktif.

`php artisan cafe:create-admin admin@example.test`

## Dependensi

Composer memasang dependensi Laravel. npm memasang Tailwind CSS dan Vite. Vite membangun aset dari resources/css/app.css untuk dipakai halaman Blade. Jalankan npm run dev di terminal terpisah jika ingin melihat perubahan CSS langsung saat mengedit.

## Penggunaan AI

| Tools AI | Dipakai untuk | Link percakapan |
|---|---|---|
| GPT | Panduan setup Laravel, MySQL, phpMyAdmin, dan Git serta implementasi dan pengujian alur pendaftaran dan verifikasi akun, migrasi tampilan ke Tailwind CSS, serta implementasi dan pengujian reservasi meja dan konfirmasi pembayaran. | [Tambahkan tautan percakapan yang digunakan] |

## Screenshot

[Tambahkan screenshot halaman utama aplikasi.]
