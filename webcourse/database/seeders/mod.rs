use laravel::db::seeder;
use laravel::{db, model::create};

use crate::models::User;

#[seeder(default, without_events)]
pub async fn database() -> laravel::Result<()> {
    seed_demo_accounts().await?;

    let Ok(username) = std::env::var("ADMIN_USERNAME") else {
        return Ok(());
    };
    let Ok(password) = std::env::var("ADMIN_PASSWORD") else {
        return Ok(());
    };
    if username.trim().is_empty() || password.len() < 12 {
        return Ok(());
    }
    let existing = db::query!("SELECT id FROM users WHERE username = {username}")
        .select_one()
        .await?;
    if existing.is_none() {
        let email = format!("{username}@gramcourse.local");
        create!(User {
            name: &username,
            username: &username,
            email: &email,
            role: "admin",
            password: &password
        })
        .await?;
    }

    Ok(())
}

async fn seed_demo_accounts() -> laravel::Result<()> {
    if std::env::var("APP_ENV").as_deref() != Ok("local") {
        return Ok(());
    }

    let password = "CourseDemo123!".to_string();
    for (username, role) in [
        ("demo_student", "student"),
        ("demo_teacher", "teacher"),
        ("demo_teacher_other", "teacher"),
        ("demo_admin", "admin"),
    ] {
        let username = username.to_string();
        let role = role.to_string();
        let user = db::query!("SELECT id FROM users WHERE username = {username}")
            .select_one()
            .await?;
        let user_id = match user {
            Some(user) => user.try_get::<u64>("id")?,
            None => {
                let email = format!("{username}@gramcourse.local");
                create!(User {
                    name: &username,
                    username: &username,
                    email: &email,
                    role: &role,
                    password: &password
                })
                .await?
                .id
            }
        };

        if role == "teacher" {
            let teacher = db::query!("SELECT id FROM teachers WHERE user_id = {user_id}")
                .select_one()
                .await?;
            if teacher.is_none() {
                db::query!("INSERT INTO teachers (user_id, bio, photo, expertise, created_at, updated_at) VALUES ({user_id}, '', NULL, '', NOW(), NOW())")
                    .insert()
                    .await?;
            }
        }
    }

    let student = db::query!("SELECT id FROM users WHERE username = 'demo_student'")
        .select_one()
        .await?
        .expect("demo student was seeded");
    let student_id = student.try_get::<u64>("id")?;
    let teacher = db::query!("SELECT id FROM users WHERE username = 'demo_teacher'")
        .select_one()
        .await?
        .expect("demo teacher was seeded");
    let teacher_user_id = teacher.try_get::<u64>("id")?;
    let teacher_profile = db::query!("SELECT id FROM teachers WHERE user_id = {teacher_user_id}")
        .select_one()
        .await?
        .expect("demo teacher profile was seeded");
    let teacher_id = teacher_profile.try_get::<u64>("id")?;

    seed_demo_courses(student_id, teacher_id).await?;

    let other_teacher = db::query!("SELECT id FROM users WHERE username = 'demo_teacher_other'")
        .select_one()
        .await?
        .expect("second demo teacher was seeded");
    let other_teacher_user_id = other_teacher.try_get::<u64>("id")?;
    let other_teacher_profile = db::query!("SELECT id FROM teachers WHERE user_id = {other_teacher_user_id}")
        .select_one()
        .await?
        .expect("second demo teacher profile was seeded");
    let other_teacher_id = other_teacher_profile.try_get::<u64>("id")?;
    seed_teacher_boundary_course(other_teacher_id).await?;

    Ok(())
}

async fn seed_teacher_boundary_course(teacher_id: u64) -> laravel::Result<()> {
    let title = "Materi Privat Teacher Kedua";
    let existing = db::query!("SELECT id FROM courses WHERE teacher_id = {teacher_id} AND title = {title}")
        .select_one()
        .await?;
    if existing.is_some() {
        return Ok(());
    }

    db::query!("INSERT INTO courses (teacher_id, title, thumbnail, description, price, rating, tags, created_at, updated_at) VALUES ({teacher_id}, {title}, 'photo-1515879218367-8466d910aaa4', 'Kursus demo privat untuk memeriksa batas akses antar teacher.', 99000, 4.8, '[\"python\"]', NOW(), NOW())")
        .insert()
        .await?;
    let course = db::query!("SELECT id FROM courses WHERE teacher_id = {teacher_id} AND title = {title}")
        .select_one()
        .await?
        .expect("boundary course was inserted");
    let course_id = course.try_get::<u64>("id")?;
    db::query!("INSERT INTO course_lessons (course_id, long_description, what_you_learn, schedule_day, schedule_time, created_at, updated_at) VALUES ({course_id}, 'Kursus terpisah untuk uji pembatasan akses.', 'Dasar Python dan struktur program.', 'Jumat', '10:00–11:00', NOW(), NOW())")
        .insert()
        .await?;
    db::query!("INSERT INTO course_contents (course_id, lesson_title, lesson_description, lesson_material, video_url, order_no, created_at, updated_at) VALUES ({course_id}, 'Materi privat', 'Hanya dapat dibaca pemilik course dan admin.', 'Konten uji akses teacher lintas pemilik.', NULL, 1, NOW(), NOW())")
        .insert()
        .await?;

    Ok(())
}

async fn seed_demo_courses(student_id: u64, teacher_id: u64) -> laravel::Result<()> {
    let courses = [
        (
            "Belajar HTML, CSS, dan JavaScript",
            "photo-1498050108023-c5249f4df085",
            "Bangun fondasi web dari struktur halaman sampai interaksi JavaScript.",
            159_000_i64,
            4.9_f64,
            r#"["html","css","js"]"#,
            "Sabtu",
            "09:00–11:00",
            "Kelas praktik membuat halaman web responsif untuk pemula.",
            "Struktur HTML, layout CSS, dan interaksi dasar JavaScript.",
            "Mengenal Struktur HTML",
            "Menyusun elemen halaman dengan struktur yang semantik.",
            "Buat halaman profil sederhana menggunakan heading, section, gambar, dan tautan.",
            "Layout dan Interaksi Web",
            "Mengatur layout dengan CSS dan menambahkan interaksi sederhana.",
            "Buat kartu profil responsif dan tombol yang mengubah teks menggunakan JavaScript.",
            true,
        ),
        (
            "Web Development dengan React",
            "photo-1633356122544-f134324a6cee",
            "Bangun UI React dengan komponen, props, dan state.",
            249_000_i64,
            4.8_f64,
            r#"["react","js"]"#,
            "Minggu",
            "13:00–15:00",
            "Buat antarmuka kecil dengan komponen, props, dan state React.",
            "Komponen React, props, state, dan pengambilan data.",
            "Komponen dan Props",
            "Memecah tampilan menjadi komponen yang mudah digunakan ulang.",
            "Buat komponen kartu kursus yang menerima judul, gambar, dan harga melalui props.",
            "State dan Interaksi",
            "Mengelola perubahan data pada antarmuka dengan state.",
            "Tambahkan fitur pencarian lokal dan tombol favorit ke daftar kartu kursus.",
            true,
        ),
        (
            "Data Analytics dengan SQL",
            "photo-1551288049-bebda4e38f71",
            "Gunakan query SQL untuk membaca, mengelompokkan, dan memahami data.",
            179_000_i64,
            4.7_f64,
            r#"["sql","data"]"#,
            "Rabu",
            "19:00–20:30",
            "Latihan memfilter, merangkum, dan menggabungkan data dengan SQL.",
            "Filter data, agregasi, join tabel, dan membaca hasil analisis.",
            "Filter dan Agregasi",
            "Memilih data yang relevan dan merangkum nilainya.",
            "Hitung jumlah transaksi dan rata-rata nilai transaksi per kategori.",
            "Menggabungkan Tabel",
            "Mengambil informasi dari beberapa tabel dengan join.",
            "Gabungkan data transaksi dengan data pelanggan, lalu cari pelanggan dengan pembelian terbanyak.",
            true,
        ),
        (
            "UI/UX Design dengan Figma",
            "photo-1586717791821-3f44a563fa4c",
            "Rancang alur dan antarmuka aplikasi dari wireframe sampai prototype.",
            189_000_i64,
            4.9_f64,
            r#"["figma","design"]"#,
            "Kamis",
            "16:00–17:30",
            "Rancang alur aplikasi, wireframe, dan prototype interaktif di Figma.",
            "User flow, wireframe, komponen visual, dan prototype interaktif.",
            "User Flow dan Wireframe",
            "Menyusun alur pengguna dan kerangka tampilan sebelum masuk ke visual.",
            "Buat user flow dan wireframe untuk aplikasi pemesanan kelas online.",
            "Prototype di Figma",
            "Menghubungkan beberapa layar menjadi alur prototype yang bisa dicoba.",
            "Buat prototype alur daftar, pilih kelas, dan konfirmasi pendaftaran.",
            false,
        ),
    ];

    for (
        title,
        thumbnail,
        description,
        price,
        rating,
        tags,
        day,
        time,
        long_description,
        what_you_learn,
        lesson_one,
        lesson_one_description,
        lesson_one_material,
        lesson_two,
        lesson_two_description,
        lesson_two_material,
        enrolled,
    ) in courses
    {
        let existing = db::query!("SELECT id FROM courses WHERE teacher_id = {teacher_id} AND title = {title}")
            .select_one()
            .await?;
        let course_id = match existing {
            Some(course) => course.try_get::<u64>("id")?,
            None => {
                db::query!("INSERT INTO courses (teacher_id, title, thumbnail, description, price, rating, tags, created_at, updated_at) VALUES ({teacher_id}, {title}, {thumbnail}, {description}, {price}, {rating}, {tags}, NOW(), NOW())")
                    .insert()
                    .await?;
                db::query!("SELECT id FROM courses WHERE teacher_id = {teacher_id} AND title = {title}")
                    .select_one()
                    .await?
                    .expect("demo course was inserted")
                    .try_get::<u64>("id")?
            }
        };

        let schedule = db::query!("SELECT id FROM course_lessons WHERE course_id = {course_id}")
            .select_one()
            .await?;
        if schedule.is_none() {
            db::query!("INSERT INTO course_lessons (course_id, long_description, what_you_learn, schedule_day, schedule_time, created_at, updated_at) VALUES ({course_id}, {long_description}, {what_you_learn}, {day}, {time}, NOW(), NOW())")
                .insert()
                .await?;
        }

        for (order, lesson_title, lesson_description, material) in [
            (1_i32, lesson_one, lesson_one_description, lesson_one_material),
            (2_i32, lesson_two, lesson_two_description, lesson_two_material),
        ] {
            let existing_lesson = db::query!(
                "SELECT id FROM course_contents WHERE course_id = {course_id} AND lesson_title = {lesson_title}"
            )
            .select_one()
            .await?;
            if existing_lesson.is_none() {
                db::query!("INSERT INTO course_contents (course_id, lesson_title, lesson_description, lesson_material, video_url, order_no, created_at, updated_at) VALUES ({course_id}, {lesson_title}, {lesson_description}, {material}, NULL, {order}, NOW(), NOW())")
                    .insert()
                    .await?;
            }
        }

        if enrolled {
            db::query!("INSERT IGNORE INTO enrolled_courses (user_id, course_id, purchase_date) VALUES ({student_id}, {course_id}, NOW())")
                .insert()
                .await?;
        }
    }

    Ok(())
}
