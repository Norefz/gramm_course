# GramCourse — Laravel Rust

Ini adalah aplikasi hasil migrasi GramCourse ke Laravel for Rust, React, Inertia, Tailwind CSS 4, dan MySQL.

Panduan instalasi, konfigurasi `db_course`, menjalankan server, akun demo, dan pembagian akses role ada di [README utama](../README.md).

## Perintah pengembangan

```sh
cargo run -- migrate
cargo run -- db:seed
npm install
npm run dev
```

`npm run dev` menjalankan server backend, queue worker, dan Vite. Aplikasi tersedia di `http://localhost:8000`.

## Perintah pemeriksaan

```sh
cargo check
npm run types:check
npm run build
```

## Struktur aplikasi

- `src/http/handlers/` — autentikasi, katalog, dashboard, enrollment, dan materi.
- `src/routes/web.rs` — route web dan API.
- `database/migrations/` — skema database MySQL.
- `database/seeders/` — akun serta kursus demo lokal.
- `resources/js/pages/Welcome.tsx` — halaman React/Inertia.
- `resources/css/app.css` — Tailwind CSS dan style aplikasi.
