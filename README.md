# Reservasi Meja Kafe — Case 15

> Asesmen Kompetensi Pengembang Web (Web Developer) | LSP UMDP | Batch 8
> Asesor: Ahmad Farisi, M.Kom.

## Identitas Asesi

| | |
|---|---|
| Nama | [Nama lengkap] |
| NPM | [NPM] |
| Case | 15 — Reservasi Meja Kafe |

## Deskripsi Aplikasi

Aplikasi web reservasi meja kafe untuk pelanggan dan admin. Pelanggan mendaftar, melihat status akun, dan menggunakan layanan reservasi setelah disetujui. Admin memeriksa pendaftaran pelanggan.

## Fitur Utama

**Pelanggan**
- [x] Pendaftaran akun dan melihat status pendaftaran
- [x] Login
- [ ] Reservasi meja
- [ ] Melihat status reservasi
- [ ] Konfirmasi pembayaran
- [ ] Melihat pengumuman

**Admin**
- [x] Login
- [x] Verifikasi pendaftaran akun (terima/tolak)
- [ ] Verifikasi reservasi (terima/tolak)
- [ ] Verifikasi pembayaran (terima/tolak)
- [ ] Kelola pengumuman (tambah, ubah, hapus)

## Spesifikasi Teknis

| Komponen | Versi / Keterangan |
|---|---|
| PHP | 8.3 atau lebih baru |
| Laravel | 13 |
| Database | MySQL 8.4 |
| Framework CSS | Bootstrap 5.3.9 |
| Library tambahan | Komponen bawaan Laravel untuk autentikasi dan otorisasi |

## Struktur Database

Tabel `users` menyimpan identitas, peran, dan status verifikasi akun. Laravel juga membuat tabel pendukung untuk sesi, reset kata sandi, cache, dan antrean.

## Instalasi

```bash
git clone [url-repo-ini]
cd [nama-folder]
composer install
cp .env.example .env
php artisan key:generate
# atur koneksi database di .env
php artisan migrate
php artisan serve
```

## Akun Demo

| Role | Email | Password |
|---|---|---|
| Admin | Tentukan saat membuat akun | Ditanyakan di terminal |
| Pelanggan | Daftar melalui halaman /daftar | Tentukan saat mendaftar |

Buat akun admin untuk demo dari direktori proyek. Perintah akan meminta kata sandi secara interaktif.

`php artisan cafe:create-admin admin@example.test`

## Dependensi

Composer memasang Laravel dan dependensi PHP. Tampilan akun memuat Bootstrap dari CDN dan menggunakan CSS lokal untuk tata letak dasar.

## Penggunaan AI

| Tools AI | Dipakai untuk | Link percakapan |
|---|---|---|
| ChatGPT/Codex | Panduan setup Laravel, MySQL, dan Git serta implementasi dan pengujian alur pendaftaran dan verifikasi akun. | [Tambahkan tautan percakapan yang digunakan] |

## Screenshot

[Tambahkan screenshot halaman utama aplikasi.]
