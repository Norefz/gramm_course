# GramCourse

Platform kursus digital berbasis Laravel for Rust, React, Inertia, Tailwind CSS, dan MySQL.

## Menjalankan aplikasi

Prasyarat: Rust toolchain yang didukung proyek, Node.js 22.18+ atau 24.11+, dan MySQL.

1. Jika `.env` belum ada, salin konfigurasi contoh:

   ```sh
   cp .env.example .env
   ```

2. Pastikan MySQL berjalan dan `DATABASE_URL` pada `.env` menunjuk ke database `db_course`. Contoh lokal:

   ```env
   DB_CONNECTION=mysql
   DATABASE_URL=mysql://root@127.0.0.1:3306/db_course
   ```

   Buat database `db_course` lebih dulu jika belum tersedia.

3. Migrasikan skema dan isi data demo:

   ```sh
   cargo run -- migrate
   cargo run -- db:seed
   ```

   Seeder demo hanya berjalan saat `APP_ENV=local`, aman dijalankan ulang, dan tidak mengganti password akun yang sudah ada.

4. Pasang dependency frontend dan jalankan aplikasi:

   ```sh
   npm ci
   npm run dev
   ```

   Perintah ini menjalankan server Laravel Rust, queue worker, dan Vite. Buka [http://localhost:8000](http://localhost:8000), lalu hentikan proses dengan `Ctrl+C`.

Untuk membuat build frontend production:

```sh
npm run build
```

## Akun demo lokal

Password akun demo: `CourseDemo123!`.

| Role | Username | Data demo |
| --- | --- | --- |
| Student | `demo_student` | Terdaftar pada tiga kursus |
| Teacher | `demo_teacher` | Memiliki empat kursus, materi, dan jadwal |
| Teacher kedua | `demo_teacher_other` | Memiliki kursus privat untuk memeriksa batas akses |
| Admin | `demo_admin` | Bisa mengelola semua kursus dan materi |

Pendaftaran publik hanya menerima role student dan teacher. Admin dibuat melalui seeder; akun admin tambahan dapat diatur lewat `ADMIN_USERNAME` dan `ADMIN_PASSWORD` pada `.env` lokal.

## Fitur

- Katalog kursus dari MySQL, pencarian, dan filter kategori berdasarkan tag.
- Detail kursus, jadwal, materi, dan simulasi enrollment tanpa payment gateway.
- CRUD kursus, materi, dan jadwal untuk teacher pemilik kursus serta admin.
- Dashboard student, teacher, dan admin.
- Aktivitas admin mencatat pendaftaran, kursus baru, dan respons HTTP 5xx; error dapat difilter dari halaman Aktivitas.
- Login, logout, serta pendaftaran student atau teacher.

## Akses berdasarkan role

| Role | Akses |
| --- | --- |
| Guest | Melihat katalog dan detail kursus; perlu login untuk enrollment atau materi. |
| Student | Melihat kursus yang diikuti serta materi kursus terdaftar. Tidak dapat mengelola kursus. |
| Teacher | Mengelola kursus, materi, dan jadwal miliknya; melihat student pada kursusnya. |
| Admin | Melihat dashboard dan aktivitas, memfilter error HTTP 5xx, serta mengelola seluruh kursus, materi, dan jadwal. |

API memeriksa role, kepemilikan kursus, atau enrollment; pembatasan akses tidak hanya bergantung pada menu frontend.

## Branch

- `main` berisi aplikasi Laravel Rust yang aktif.
- `oldweb` menyimpan versi PHP lama sebagai arsip.

## Pemeriksaan lokal

```sh
npm run types:check
cargo check
```

## Struktur penting

- `src/http/handlers/` — handler API dan autentikasi.
- `src/routes/` — route web dan API.
- `database/migrations/` — migrasi MySQL.
- `database/seeders/` — akun dan data demo lokal.
- `resources/js/pages/Welcome.tsx` — UI React/Inertia.
- `resources/css/app.css` — Tailwind CSS dan style GramCourse.
- `project-skills/` — panduan Laravel Rust khusus proyek.
