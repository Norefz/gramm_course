# Catatan Sisa Migrasi GramCourse

Tracker ini membandingkan fitur aktif aplikasi PHP dengan implementasi `webcourse/`. Status **Parsial** berarti sebagian alur sudah ada, tetapi belum setara dengan PHP.

## Fokus awal

### 1. Belajar materi — Implementasi selesai; verifikasi browser tersisa

Yang sudah ada:

- [x] API mengirim judul, deskripsi, isi materi, URL video, dan urutan materi.
- [x] Akses API dibatasi untuk admin, teacher pemilik kursus, atau student yang sudah terdaftar.
- [x] Teacher/admin dapat membuat, mengedit, dan menghapus materi lewat UI.

Yang perlu dibuat:

- [x] Halaman pembaca materi dengan navigasi/sidebar daftar materi.
- [x] Klik materi membuka konten yang dipilih; tampilkan isi materi lengkap.
- [x] Tampilkan video bila URL tersedia; dukung URL YouTube `watch?v=` dan URL embed.
- [x] Tombol kembali ke detail kursus serta navigasi materi sebelumnya/berikutnya.
- [x] Tampilkan keadaan kursus tanpa materi dan materi tanpa video.
- [x] Pertahankan akses melalui API: guest dan student yang belum enrollment tidak dapat membaca isi/video; teacher hanya untuk kursus miliknya; admin boleh mengakses semua. UI kelola hanya muncul bagi admin/teacher pemilik.
- [ ] Verifikasi alur sebagai guest, student belum terdaftar, student terdaftar, teacher pemilik, teacher lain, dan admin.

> Catatan: progress bar pada `views/insideCardContent.php` sedang dikomentari. Fitur progress belajar belum aktif di PHP, jadi belum perlu dianggap sebagai fitur yang tertinggal pada migrasi awal.

### 2. Pembelian — Implementasi selesai; verifikasi browser tersisa

Yang sudah ada:

- [x] Student dapat memulai enrollment dari detail kursus.
- [x] Backend menolak role selain student, mengecek kursus, dan mencegah enrollment ganda.
- [x] Kursus yang diikuti muncul di My Course; API materi memeriksa status enrollment.

Yang perlu dibuat agar alurnya menyamai simulasi PHP:

- [x] Halaman/modal konfirmasi dengan ringkasan kursus, pengajar, jadwal, dan total harga.
- [x] Pilihan metode simulasi: transfer bank, e-wallet, QRIS, dan virtual account.
- [x] Persetujuan syarat sebelum tombol konfirmasi dapat digunakan.
- [x] Setelah konfirmasi, tampilkan struk: kursus, harga, status simulasi, waktu, nomor transaksi, dan tombol cetak.
- [x] Tombol dari struk membuka pembaca kursus.
- [x] Keadaan bila student sudah terdaftar: tampilkan tombol lanjut belajar dan cegah checkout/enrollment ganda dari UI/backend.
- [ ] Verifikasi pembelian sebagai guest, student, teacher, dan admin.

> Batas simulasi PHP: `payment_method` dikirim ke controller, tetapi controller hanya menyimpan enrollment. Tidak ada payment gateway atau pencatatan pembayaran/metode transaksi yang persisten. Nomor transaksi struk dibuat untuk tampilan. Migrasi awal cukup mempertahankan simulasi tersebut; integrasi pembayaran nyata memerlukan cakupan terpisah.

## Fitur lain untuk pemerataan berikutnya

- [x] **Dashboard student:** ringkasan kursus diikuti dan jadwal mingguan sudah ditampilkan dari data enrollment. Progress/completed di PHP masih bernilai statis `0`, bukan progress belajar yang tersimpan.
- [x] **Dashboard teacher:** ringkasan jumlah kursus dan pendaftaran student, jadwal mengajar, dan daftar student per kursus sudah tampil. Nilai pendapatan belum ditampilkan karena checkout masih simulasi dan tidak menyimpan pembayaran.
- [ ] **Dashboard admin:** tabel enrollment, jadwal mengajar semua teacher, jumlah student terpisah, dan aktivitas terkini. Sebagian data aktivitas sudah disediakan API, namun UI belum merendernya.
- [ ] **Filter katalog:** PHP menyimpan filter tag di query URL; versi React saat ini memakai state lokal, jadi filter tidak bertahan saat URL dibagikan atau halaman dimuat ulang.

## Di luar cakupan aktif

- Tabel `bookings` dan `schedule` pada dump SQL lama tidak digunakan alur PHP aktif yang diperiksa; alur aktif memakai `enrolled_courses`, `course_lessons`, dan `course_contents`.
- Payment gateway, pencatatan pembayaran nyata, email receipt sungguhan, serta progress belajar tersimpan tidak terlihat sebagai fitur aktif pada implementasi PHP sekarang.
