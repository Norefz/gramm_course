<?php
require_once __DIR__ . "/../autoload.php";
require_once "utils/navbar.php";
require_once "../config/error.php";

require_once "utils/footer.php";
require_once "utils/auth.php";
require_once "../views/utils/tag_helper.php";

// Ambil course_id dari URL
if (!isset($_GET['id']) || empty($_GET['id'])) {
  die("Course ID missing in URL");
}
$course_id = $_GET['id'];

// Ambil model
$lessonModel = new courseLessonModel();

// Ambil data utama course (FULL JOIN)
$course = $lessonModel->getFullCourseData($course_id);

if (!$course) die("Course not found!");

// Decode tags JSON
$tags = !empty($course['tags']) ? json_decode($course['tags'], true) : [];
?>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <link rel="stylesheet" href="css/button_action.css">
  <link rel="stylesheet" href="css/card_component.css">
  <link rel="stylesheet" href="css/style.css">
  <link rel="stylesheet" href="css/insidecourse.css">
  <link rel="stylesheet" href="css/search_tag.css">

  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Urbanist:wght@600;700&family=Outfit:wght@300;400;500;600&display=swap" rel="stylesheet">
</head>

<body>

  <?php renderNavbar("viewCourse"); ?>

  <div id="auth-modal"></div>

  <div class="inside-container">
    <div class="insidecourse-wrapper">

      <!-- HERO SECTION -->
      <div class="hero-section">

        <div class="hero-image">
          <img src="<?= $course['thumbnail'] ?>" alt="Course Image">
        </div>

        <div class="hero-content">

          <h1 class="course-title"><?= htmlspecialchars($course['title']) ?></h1>

          <div class="instructor">
            <div class="instructor-avatar">
              <img src="<?= $course['teacher_photo'] === 'no photos' ? 'https://via.placeholder.com/150' : $course['teacher_photo'] ?>">
            </div>

            <div>
              <div class="instructor-name">
                <?= htmlspecialchars($course['teacher_name']) ?>
              </div>
              <div class="schedule">
                📅 <?= htmlspecialchars($course['schedule'] ?? 'No schedule') ?>
              </div>
            </div>
          </div>

          <p class="description">
            <?= nl2br(htmlspecialchars($course['short_description'])) ?>
          </p>

          <button class="booking-btn">
            Rp <?= number_format($course['prices'], 0, ',', '.') ?> 🛒
          </button>

        </div>
      </div>

      <!-- WHAT YOU WILL LEARN -->
      <div class="learning-section">
        <h2 class="section-title">What You Will Learn</h2>

        <ol class="learning-list">
          <?php
          if (!empty($course['what_you_learn'])):
            $learn = explode("\n", $course['what_you_learn']);
            foreach ($learn as $index => $item):
              if (trim($item) !== ""):
          ?>
                <li><?= ($index + 1) . ". " . htmlspecialchars($item) ?></li>
            <?php
              endif;
            endforeach;
          else: ?>
            <p>No learning materials added yet.</p>
          <?php endif; ?>
        </ol>
      </div>

      <!-- COURSE CONTENT (DISABLED FOR NOW) -->
      <div class="learning-section">
        <h2 class="section-title"><i class="fa-solid fa-fire"></i> Course Content</h2>

        <div class="course-content">
          <p>No content added yet.</p>
        </div>
      </div>

    </div>
  </div>

  <?php renderFooter(); ?>

</body>

</html>
