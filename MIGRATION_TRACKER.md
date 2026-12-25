# Catatan Sisa Migrasi GramCourse

Tracker ini mencatat pemerataan fitur dari aplikasi PHP asal ke aplikasi Laravel Rust di root repository. Source PHP lama sudah dihapus dari branch migrasi ini. Status **Parsial** berarti sebagian alur belum setara dengan perilaku yang tercatat dari aplikasi asal.

## Fokus awal

### 1. Belajar materi — Implementasi selesai; verifikasi browser sebagian besar selesai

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
- [x] Verifikasi browser: guest dan student belum terdaftar menerima penolakan API materi; student terdaftar, teacher pemilik, dan admin dapat membuka materi.
- [ ] Verifikasi teacher non-pemilik. Database demo saat ini hanya menyediakan satu akun teacher, sehingga batas lintas-pemilik belum diuji melalui browser.

> Catatan: progress bar pada `views/insideCardContent.php` sedang dikomentari. Fitur progress belajar belum aktif di PHP, jadi belum perlu dianggap sebagai fitur yang tertinggal pada migrasi awal.

### 2. Pembelian — Implementasi selesai; verifikasi browser selesai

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
- [x] Verifikasi browser: guest diarahkan untuk login; student berhasil checkout simulasi; teacher/admin tidak mendapat tombol pembelian. Endpoint enrollment juga memeriksa role student.
- [x] Perbaiki insert enrollment agar hanya memakai kolom tabel aktif (`user_id`, `course_id`, `purchase_date`); skema ini sesuai migration dan PHP lama.

> Batas simulasi PHP: `payment_method` dikirim ke controller, tetapi controller hanya menyimpan enrollment. Tidak ada payment gateway atau pencatatan pembayaran/metode transaksi yang persisten. Nomor transaksi struk dibuat untuk tampilan. Migrasi awal cukup mempertahankan simulasi tersebut; integrasi pembayaran nyata memerlukan cakupan terpisah.

## Fitur lain untuk pemerataan berikutnya

- [x] **Dashboard student:** ringkasan kursus diikuti dan jadwal mingguan sudah ditampilkan dari data enrollment. Progress/completed di PHP masih bernilai statis `0`, bukan progress belajar yang tersimpan.
- [x] **Dashboard teacher:** ringkasan jumlah kursus, pendaftaran student, jadwal mengajar, daftar student per kursus, dan estimasi pendapatan (harga kursus × enrollment) sudah tampil. Nilai ini hanya estimasi karena checkout masih simulasi.
- [x] **Dashboard admin:** jumlah student terpisah, jadwal semua teacher, tabel semua enrollment beserta teacher, dan lima aktivitas terbaru gabungan enrollment/kursus baru sudah tersedia.
- [x] **Filter katalog:** pencarian menggunakan parameter `search`, pilihan kategori jamak menggunakan `tags`, dan keduanya dipulihkan dari URL serta sinkron dengan Back/Forward browser.

## Selisih parity yang masih perlu ditutup

- [x] **Data awal:** database baru diisi melalui seeder demo karena data PHP lama tidak perlu dipertahankan.
- [x] **Batas akses lintas teacher:** fixture demo `demo_teacher_other` memiliki kursus dan materi sendiri; tes HTTP memastikan teacher lain ditolak saat membaca materi, mengubah/menghapus kursus, membuat/mengubah/menghapus materi, dan menyimpan jadwal.
- [x] **Detail course:** tampilkan `long_description`, daftar `what_you_learn`, dan foto teacher seperti halaman PHP.
- [x] **My Course:** pulihkan kartu `Completed` dan `Avg Progress` yang di PHP bernilai statis `0`.
- [x] **Jadwal admin:** tampilkan jumlah student pada setiap jadwal kursus.
- [x] **Navbar:** tampilkan foto profil atau avatar default di samping username.
- [x] **API auth lama:** endpoint JSON `/Api/login.php` dan `/Api/register.php` kompatibel dengan bentuk respons PHP. Pendaftaran admin tetap privat sesuai keputusan migrasi.

## Di luar cakupan aktif

- Tabel `bookings` dan `schedule` pada dump SQL lama tidak digunakan alur PHP aktif yang diperiksa; alur aktif memakai `enrolled_courses`, `course_lessons`, dan `course_contents`.
- Payment gateway, pencatatan pembayaran nyata, email receipt sungguhan, serta progress belajar tersimpan tidak terlihat sebagai fitur aktif pada implementasi PHP sekarang.
