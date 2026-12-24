# GramCourse

Platform kursus digital. Migrasi Laravel Rust berada di `webcourse/`; aplikasi PHP lama masih ada di root sebagai referensi.

## Stack

- Backend: Laravel for Rust 0.4
- Frontend: React, TypeScript, Inertia, dan Tailwind CSS 4
- Database: MySQL, nama database `db_course`

## Menjalankan aplikasi

Prasyarat: Rust toolchain yang mendukung versi pada `webcourse/Cargo.toml`, Node.js 22.18+ atau 24.11+, dan MySQL.

1. Masuk ke aplikasi baru:

   ```sh
   cd webcourse
   ```

2. Siapkan environment dan database:

   ```sh
   cp .env.example .env
   ```

   Pastikan MySQL berjalan dan `DATABASE_URL` di `.env` menunjuk ke database `db_course`. Contoh lokal:

   ```env
   DB_CONNECTION=mysql
   DATABASE_URL=mysql://root@127.0.0.1:3306/db_course
   ```

   Jika database belum ada, buat `db_course` di MySQL terlebih dahulu.

3. Migrasikan skema dan isi data demo:

   ```sh
   cargo run -- migrate
   cargo run -- db:seed
   ```

   Seeder demo hanya berjalan saat `APP_ENV=local`, aman dijalankan ulang, dan tidak mengganti password akun yang sudah ada. Ia membuat akun student, admin, serta dua teacher; teacher kedua memiliki kursus privat untuk mengecek pembatasan akses antar teacher.

4. Pasang dependency frontend dan jalankan aplikasi:

   ```sh
   npm install
   npm run dev
   ```

   `npm run dev` menjalankan server Laravel Rust, queue worker, dan Vite. Buka [http://localhost:8000](http://localhost:8000). Hentikan semua proses dengan `Ctrl+C`.

Untuk membuat build frontend production:

```sh
npm run build
```

## Akun demo lokal

Ketiga akun menggunakan password `CourseDemo123!`:

| Role | Username | Data demo |
| --- | --- | --- |
| Student | `demo_student` | Terdaftar pada tiga kursus |
| Teacher | `demo_teacher` | Memiliki empat kursus, materi, dan jadwal |
| Teacher kedua | `demo_teacher_other` | Memiliki kursus privat untuk verifikasi batas akses |
| Admin | `demo_admin` | Bisa mengelola semua kursus dan materi |

Pendaftaran publik hanya menerima role student dan teacher. Admin dibuat melalui seeder; kredensial admin tambahan dapat diatur lewat `ADMIN_USERNAME` dan `ADMIN_PASSWORD` pada `.env` lokal.

## Fitur

- Katalog kursus dari MySQL, pencarian, dan filter kategori berdasarkan tag kursus.
- Detail kursus, jadwal, materi, dan simulasi enrollment/pembelian tanpa payment gateway.
- CRUD kursus, materi, dan jadwal untuk teacher pemilik kursus serta admin.
- Dashboard student, teacher, dan admin.
- Login, logout, dan pendaftaran student atau teacher.

## Akses berdasarkan role

| Role | Akses |
| --- | --- |
| Guest | Melihat katalog dan detail kursus; perlu login untuk enrollment atau materi. |
| Student | Melihat My Course, enrollment, serta materi dari kursus yang sudah diikuti. Tidak dapat mengelola kursus. |
| Teacher | Mengelola kursus, materi, dan jadwal miliknya; melihat student pada kursusnya. |
| Admin | Melihat dashboard admin dan mengelola semua kursus, materi, serta jadwal. |

API tetap memeriksa role, kepemilikan kursus, atau enrollment; pembatasan tidak hanya bergantung pada menu di frontend.

## Struktur penting

- `webcourse/src/http/handlers/` — handler API dan autentikasi.
- `webcourse/src/routes/web.rs` — route web dan API aplikasi.
- `webcourse/database/migrations/` — migrasi MySQL.
- `webcourse/database/seeders/` — akun dan data demo lokal.
- `webcourse/resources/js/pages/Welcome.tsx` — UI React/Inertia.
- `webcourse/resources/css/app.css` — styling Tailwind dan komponen GramCourse.

Pemeriksaan frontend: `npm run types:check`. Pemeriksaan Rust: `cargo check` dari folder `webcourse/`.
