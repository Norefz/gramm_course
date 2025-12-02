<?php

require_once __DIR__ . "/../autoload.php";
require_once "utils/navbar.php";
require_once "utils/footer.php";
require_once "utils/auth.php";
require_once "../views/utils/tag_helper.php";

$data = new courseModel();
$courses = $data->selectCourse();
$no = 1;
$tags = [];

foreach ($courses as $course) {
  if (!empty($course['tags'])) {
    $decoded = json_decode($course['tags'], true);

    if (is_array($decoded)) {
      foreach ($decoded as $t) {
        $tags[] = ucfirst($t); // HTML -> Html
      }
    }
  }
}

$tags = array_unique($tags); // hapus duplikat
?>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <link rel="stylesheet" href="css/button_action.css">
  <link rel="stylesheet" href="css/card_component.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
  <link rel="stylesheet" href="css/style.css">
  <link rel="stylesheet" href="css/insidecourse.css">
  <link rel="stylesheet" href="css/search_tag.css">
  <link href="https://fonts.googleapis.com/css2?family=Urbanist:wght@600;700&family=Outfit:wght@300;400;500;600&display=swap" rel="stylesheet">
</head>

<body>

  <?php renderNavbar("viewCourse"); ?>

  <!-- Modal injected here -->
  <div id="auth-modal"></div>
  <div class="inside-container">

    <div class="insidecourse-wrapper">

      <!-- HERO SECTION -->
      <div class="hero-section">
        <div class="hero-image">
          <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRfgrJlNSBA262YmU_i-THDsrTZ9txrrrWgdQ&s" alt="Course Image">
        </div>

        <div class="hero-content">
          <h1 class="course-title">Full Stack Web Course</h1>

          <div class="instructor">
            <div class="instructor-avatar"></div>
            <div>
              <div class="instructor-name">Pak Eko</div>
              <div class="schedule">📅 monday-saturday</div>
            </div>
          </div>

          <p class="description">
            Disini kita akan belajar tentang webstack yang akan membuat anda bisa mendapatkan pekerjaan di zaman Ai Sekarang
          </p>

          <button class="booking-btn">Rp 300 Ribu 🛒</button>
        </div>
      </div>

      <!-- WHAT YOU WILL LEARN -->
      <div class="learning-section">
        <h2 class="section-title">What You Will Learn</h2>
        <ol class="learning-list">
          <li>1. Learn basic HTML</li>
          <li>2. Learn Basic CSS</li>
          <li>3. Learn Basic JavaScript</li>
          <li>4. Learn Basic PHP</li>
        </ol>
      </div>

      <!-- COURSE CONTENT -->
      <div class="learning-section">
        <h2 class="section-title"><i class="fa-solid fa-fire"></i> Course Content</h2>

        <div class="course-content">

          <div class="course-card">
            <div class="card-number"><i class="fa-solid fa-fire"></i></div>
            <h3 class="card-title">Introduction</h3>
            <p class="card-subtitle">learn how to make hello word</p>
            <span class="card-badge badge-progress">on progress</span>
          </div>

          <div class="course-card">
            <div class="card-number"><i class="fa-solid fa-fire"></i></div>
            <h3 class="card-title">Basic</h3>
            <p class="card-subtitle">learn how to make hello word</p>
            <span class="card-badge badge-complete">complete ✓</span>
          </div>

          <div class="course-card">
            <div class="card-number"><i class="fa-solid fa-fire"></i></div>
            <h3 class="card-title">Program</h3>
            <p class="card-subtitle">learn how to make hello word</p>
            <span class="card-badge badge-watch">watch</span>
          </div>

        </div>
      </div>

    </div>
  </div>


  <?php renderFooter(); ?>

  <script src="js/auth.js"></script>


</body>

</html>
