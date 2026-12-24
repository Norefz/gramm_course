# Product

<!-- impeccable:product-schema 1 -->

## Platform

web

## Users

- Primary: calon student yang sedang mencari kursus skill digital dan ingin memahami isi, jadwal, harga, serta cara mulai belajar.
- Secondary: teacher yang membuat kursus dan materi, serta admin yang mengelola platform.

## Product Purpose

GramCourse membantu student menemukan kursus skill digital, mendaftar, lalu mengakses materi belajar yang disusun per kursus.

## Positioning

Produk menyediakan katalog kursus dengan informasi pengajar, harga, jadwal, hasil belajar, dan materi terstruktur. Belum ada diferensiasi pasar yang dikonfirmasi; homepage tidak boleh membuat klaim keunggulan yang belum dibuktikan.

## Operating Context

Calon student menelusuri katalog untuk membandingkan topik dan detail kursus sebelum mendaftar. Teacher mengelola kursus, jadwal, dan materi. Admin mengelola semua kursus dan memantau enrollment.

## Capabilities and Constraints

- Katalog menampilkan kursus, deskripsi, tag, rating, harga, dan nama pengajar.
- Student dapat mendaftar melalui alur pembelian simulasi dan membuka materi kursus setelah terdaftar.
- Teacher mengelola kursus dan materi miliknya; admin memiliki akses pengelolaan seluruh kursus.
- Pembayaran gateway dan progress belajar tersimpan belum tersedia.
- Testimoni yang tampil saat ini belum diverifikasi dan harus diberi label sebagai contoh/demo.
- Akun dan kursus demo tersedia melalui seeder lokal.

## Brand Commitments

- Nama produk: GramCourse.
- Bahasa utama antarmuka: Bahasa Indonesia.

## Evidence on Hand

- Katalog dan data demo: `webcourse/database/seeders/mod.rs`.
- Implementasi halaman dan alur: `webcourse/resources/js/pages/Welcome.tsx`.
- Tiga testimoni saat ini adalah contoh yang belum memiliki sumber nyata; tampilkan sebagai demo jika dipertahankan.

## Product Principles

- Jelaskan isi dan hasil belajar kursus sebelum student mendaftar.
- Tampilkan jadwal, pengajar, dan harga dengan jelas.
- Bedakan demonstrasi dari bukti nyata.
- Akses materi mengikuti pendaftaran dan kepemilikan kursus.
