<?php
require_once __DIR__ . "/../autoload.php";
require_once "utils/navbar.php";
require_once "utils/footer.php";
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <title>Tentang Kami — GramCourse</title>

  <!-- Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Urbanist:wght@300;400;600;700;800&family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">

  <!-- About CSS -->
  <link rel="stylesheet" href="css/about.css">
  <link rel="stylesheet" href="css/auth.css">
</head>

<body>

  <?php renderNavbar("about"); ?>

  <div id="auth-modal"></div>
  <div class="about-hero">
    <h1>Tentang GramCourse</h1>
    <p>Membantu kamu belajar skill digital dengan cara yang lebih mudah, modern, dan terstruktur.</p>
  </div>

  <section class="about-section">
    <h2>Visi Kami</h2>
    <p>
      GramCourse hadir dengan misi untuk membuat belajar teknologi menjadi lebih accessible,
      terarah, dan menyenangkan. Kami percaya setiap orang bisa belajar skill digital,
      asalkan diberikan panduan yang tepat.
    </p>
  </section>

  <section class="about-section">
    <h2>Cerita Kami</h2>
    <p>
      Berawal dari kesulitan banyak orang dalam menemukan course yang jelas, rapi, dan mudah dipahami,
      GramCourse dibuat untuk memberikan pengalaman belajar terbaik melalui materi terstruktur, contoh nyata,
      dan mentor profesional.
    </p>
  </section>

  <section class="about-features">
    <div class="feature-card">
      <h3>Materi Berkualitas</h3>
      <p>Setiap course dirancang oleh praktisi untuk memberikan wawasan yang relevan dengan industri.</p>
    </div>

    <div class="feature-card">
      <h3>Belajar Dimana Saja</h3>
      <p>Akses course kapan pun dan di perangkat apa pun dengan fleksibilitas penuh.</p>
    </div>

    <div class="feature-card">
      <h3>Dukungan Mentor</h3>
      <p>Kami menyediakan wadah belajar dengan bimbingan mentor berpengalaman.</p>
    </div>
  </section>

  <section class="team-section">
    <h2>Tim Kami</h2>
    <p>Kami adalah sekelompok kreator, developer, dan educator yang memiliki passion untuk mengajar.</p>

    <div class="team-grid">
      <div class="team-card">
        <img src="https://i.pravatar.cc/150?img=12">
        <h4>Rizal</h4>
        <p>Founder & Lead Instructor</p>
      </div>

      <div class="team-card">
        <img src="https://i.pravatar.cc/150?img=5">
        <h4>Sarah</h4>
        <p>UI/UX Mentor</p>
      </div>

      <div class="team-card">
        <img src="https://i.pravatar.cc/150?img=32">
        <h4>Budi</h4>
        <p>Full-Stack Developer</p>
      </div>
    </div>
  </section>

  <script src="../views/js/auth.js"></script>
  <?php renderFooter(); ?>

</body>

</html>
