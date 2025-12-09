<?php
require_once __DIR__ . "/../autoload.php";
require_once "utils/navbar.php";
require_once "../config/error.php";
require_once "utils/footer.php";

if (!isset($_GET["id"])) die("Lesson ID not provided");

$lesson_id = $_GET["id"];
$contentModel = new courseContentModel();

// Ambil content utama
$content = $contentModel->getContentById($lesson_id);
if (!$content) die("Content not found");

// Ambil semua konten dalam course ini (untuk sidebar)
$contents = $contentModel->getContentsByCourse($content["course_id"]);
?>
<html lang="id">

<head>
  <meta charset="UTF-8">

  <!-- CSS includes kamu -->
  <link rel="stylesheet" href="css/button_action.css">
  <link rel="stylesheet" href="css/card_component.css">
  <link rel="stylesheet" href="css/style.css">
  <link rel="stylesheet" href="css/insidecourse.css">
  <link rel="stylesheet" href="css/search_tag.css">
  <link rel="stylesheet" href="css/insidecardcontent.css">

  <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600&family=Urbanist:wght@600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

  <style>

  </style>
</head>

<body>

  <div id="scrollIndicator"></div>

  <?php renderNavbar("insideContent"); ?>

  <!-- SIDEBAR -->
  <div class="sidebar">
    <div class="course-logo"><i class="fa-solid fa-fire"></i> Course Lessons</div>

    <?php foreach ($contents as $c): ?>
      <a href="insideCardContent.php?id=<?= $c['lesson_id'] ?>" style="text-decoration:none; color:white;">
        <div class="lesson-item <?= $c['lesson_id'] == $lesson_id ? 'active' : '' ?>">
          <div class="lesson-title">
            <i class="fa-solid fa-fire"></i>
            <?= htmlspecialchars($c["lesson_title"]) ?>
          </div>
          <i class="fa-solid fa-play"></i>
        </div>
      </a>
    <?php endforeach; ?>
  </div>

  <!-- MAIN CONTENT -->
  <div class="main-content">

    <button class="back-btn" onclick="history.back()">
      <i class="fa-solid fa-arrow-left"></i> Back to Course
    </button>

    <!-- MAIN CONTENT 
    <div class="progress-bar">
      <div style="display:flex; justify-content:space-between; margin-bottom:10px;">
        <span>Progress Kursus</span>
        <span style="color:#3b82f6; font-weight:700;">40% Complete</span>
      </div>
      <div class="progress-track">
        <div class="progress-fill"></div>
      </div>
    </div>




 -->

    <!-- VIDEO -->
    <div class="video-container">
      <iframe src="<?php
                    $url = $content["video_url"];
                    if (strpos($url, 'watch?v=') !== false) {
                      $id = explode("v=", $url)[1];
                      echo "https://www.youtube.com/embed/" . $id;
                    } else echo $url;
                    ?>" allowfullscreen>
      </iframe>
    </div>

    <h1 class="content-title"><?= htmlspecialchars($content["lesson_title"]) ?></h1>

    <p class="content-description"><?= nl2br(htmlspecialchars($content["lesson_description"])) ?></p>

    <div class="content-material">
      <?= nl2br(htmlspecialchars($content["lesson_material"])) ?>
    </div>

  </div>

  <footer class="gc-footer">
    <div class="gc-footer-container">

      <div class="gc-footer-left">
        © <?= date('Y') ?> GRAMCOURSE — All rights reserved
      </div>

      <div class="gc-footer-socials">
        <a href="https://instagram.com" target="_blank"><i class="fa-brands fa-instagram"></i></a>
        <a href="https://facebook.com" target="_blank"><i class="fa-brands fa-facebook"></i></a>
        <a href="https://github.com" target="_blank"><i class="fa-brands fa-github"></i></a>
      </div>

    </div>
  </footer>

  <!-- Scroll Indicator Script -->
  <script>
    window.addEventListener("scroll", () => {
      let height = document.documentElement.scrollHeight - window.innerHeight;
      let scrolled = (window.scrollY / height) * 100;
      document.getElementById("scrollIndicator").style.width = scrolled + "%";
    });
  </script>

</body>

</html>
