# EduTest

EduTest adalah aplikasi ujian online untuk mengelola data sekolah, peserta, soal, sesi ujian, dan hasil ujian. Aplikasi menggunakan Laravel, Vue 3, dan Inertia.js.

## Fitur

- Dashboard administrator dengan statistik ujian.
- Pengelolaan mata pelajaran, kelas, dan siswa; data siswa dan soal dapat diimpor.
- Pembuatan ujian dengan deskripsi, durasi, pengacakan soal/jawaban, serta pengaturan hasil.
- Pengelolaan sesi ujian dan peserta sesuai kelas ujian.
- Login siswa menggunakan NISN, pengerjaan ujian berbatas waktu, dan tampilan hasil.
- Laporan nilai yang dapat diekspor.
- Pengaturan nama dan logo sekolah.

## Persyaratan

- PHP 8.2 atau lebih baru dan Composer.
- MySQL/MariaDB.
- Node.js dan npm.

## Menjalankan secara lokal

1. Pasang dependency PHP dan siapkan file environment:

   ```powershell
   composer install
   if (-not (Test-Path .env)) { Copy-Item .env.example .env }
   php artisan key:generate
   ```

2. Buat database MySQL, lalu atur `DB_DATABASE`, `DB_USERNAME`, dan `DB_PASSWORD` di `.env`.

3. Jalankan migrasi dan buat akun administrator awal:

   ```powershell
   php artisan migrate
   php artisan db:seed
   ```

4. Aktifkan penyimpanan publik untuk logo sekolah:

   ```powershell
   php artisan storage:link
   ```

5. Pasang dan build asset frontend:

   ```powershell
   npm install
   npm run build
   ```

6. Jalankan aplikasi:

   ```powershell
   php artisan serve
   ```

   Untuk pengembangan frontend dengan hot reload, jalankan `npm run dev` di terminal terpisah.

## Login awal

- Administrator: buka `/login`, gunakan email `admin@gmail.com` dan password `admin12345`.
- Siswa: buka `/`, lalu login menggunakan NISN dan password yang dibuat administrator.

Seeder hanya membuat atau memperbarui akun administrator; data sekolah, siswa, dan ujian diisi melalui aplikasi. Ganti kredensial bawaan sebelum aplikasi digunakan di lingkungan nyata.

## Alur penggunaan

1. Administrator membuat mata pelajaran dan kelas.
2. Tambahkan siswa ke kelas secara manual atau melalui impor.
3. Buat ujian, lalu tambahkan soal atau impor soal.
4. Buat sesi ujian. Siswa dari kelas yang dipilih akan mendapatkan sesi tersebut.
5. Atur nama dan logo sekolah melalui menu **Pengaturan Sekolah**.
6. Pantau nilai melalui menu **Laporan Nilai**.
