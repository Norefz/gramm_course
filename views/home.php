<?php

require_once __DIR__ . "/../autoload.php";
require_once "utils/navbar.php";
require_once "utils/footer.php";
require_once "../views/utils/auth.php";
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <title>GramCourse — Learn Better</title>

  <!-- Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Urbanist:wght@300;400;600;700;800&family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">

  <link rel="stylesheet" href="css/auth.css">
  <!-- Home CSS -->
  <link rel="stylesheet" href="css/home.css">
</head>

<body>

  <?php renderNavbar("home"); ?>

  <div id="auth-modal"></div>

  <div class="hero">

    <div class="hero-text">
      <h1>Belajar Skill Digital Dengan Cara Lebih Mudah & Terstruktur</h1>

      <p>GramCourse membantu kamu menguasai skill populer seperti Web Development, UI/UX,
        dan Programming melalui course modern, interaktif, dan mentor berpengalaman.</p>

      <a href="../views/viewCourse.php" class="hero-cta">Mulai Belajar Sekarang</a>
    </div>

    <img
      src="https://www.waldenu.edu/media/4752/seo-1154-bs-online-teacher-on-tablet-monit-367694974-1200x675"
      class="hero-img">
  </div>

  <!-- BENEFITS SECTION       -->

  <h2 class="section-title">Kenapa GramCourse?</h2>

  <div class="benefit-grid">

    <div class="benefit-card">
      <h3 style="font-family:Urbanist;">Materi Terstruktur</h3>
      <p>Course tersusun rapi dari dasar hingga mahir. Cocok buat pemula.</p>
    </div>

    <div class="benefit-card">
      <h3 style="font-family:Urbanist;">Belajar Fleksibel</h3>
      <p>Akses materi di mana saja, kapan saja, tanpa batas.</p>
    </div>

    <div class="benefit-card">
      <h3 style="font-family:Urbanist;">Mentor Berpengalaman</h3>
      <p>Dibimbing langsung oleh pengajar profesional di bidangnya.</p>
    </div>

  </div>

  <!-- ===================== TESTIMONI ===================== -->
  <section class="testi-section">
    <h2 class="section-title-home">Apa Kata Mereka?</h2>

    <div class="testi-grid">

      <div class="testi-card">
        <p>“Belajarnya jelas, step-by-step, dan langsung bisa dipraktekkan. Recommended banget!”</p>
        <strong>— Andi, Front-End Developer</strong>
      </div>

      <div class="testi-card">
        <p>“Dari nggak bisa apa-apa sampai bisa bikin website sendiri. Materinya lengkap!”</p>
        <strong>— Sarah, Mahasiswa</strong>
      </div>

      <div class="testi-card">
        <p>“UI/UX course-nya sangat membantu. Penjelasannya runtut dan banyak contoh nyata.”</p>
        <strong>— Budi, Freelancer</strong>
      </div>

    </div>
  </section>


  <!-- ===================== CTA BANNER ===================== -->
  <section class="cta-banner">
    <h2>Mulai Langkah Pertama Menuju Karier Digital 🚀</h2>
    <p>Bergabung dengan ribuan pelajar yang sudah meningkatkan skill mereka lewat GramCourse.</p>

    <a href="../views/viewCourse.php" class="cta-btn">Lihat Semua Course</a>
  </section>

  <script src="../views/js/auth.js"></script>
  <?php renderFooter(); ?>

</body>

</html>
