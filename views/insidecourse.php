<?php
require_once __DIR__ . "/../autoload.php";
require_once "utils/tag_helper.php";
require_once "../config/error.php";

$lessonModel = new courseLessonModel();
$course_id = $_GET['id'] ?? null;

if (!$course_id) {
  die("Course ID missing");
}

$course = $lessonModel->getFullCourseData($course_id);

if (!$course) {
  die("Course not found");
}

// Decode tags JSON
$tags = [];
if (!empty($course['tags'])) {
  $tags = json_decode($course['tags'], true);
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <title><?= htmlspecialchars($course['title']) ?></title>
  <link rel="stylesheet" href="css/inside_course.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600&family=Urbanist:wght@600;700;800&display=swap" rel="stylesheet">
</head>

<body>

  <div class="inside-container">

    <!-- HERO SECTION -->
    <div class="hero-section">

      <div class="hero-image">
        <img src="<?= $course['thumbnail'] ?>" alt="Thumbnail">
      </div>

      <div class="hero-content">
        <h1 class="course-title"><?= htmlspecialchars($course['title']) ?></h1>

        <div class="rating-row">
          <span class="star">★</span>
          <span class="rating-value"><?= $course['rating'] ?> / 5</span>
        </div>

        <div class="instructor">
          <div class="instructor-avatar">
            <img src="<?= $course['teacher_photo'] === 'no photos' ? 'https://via.placeholder.com/150' : $course['teacher_photo'] ?>">
          </div>

          <div>
            <div class="instructor-name"><?= htmlspecialchars($course['teacher_name']) ?></div>
            <div class="schedule">Expert: <?= htmlspecialchars($course['expertise']) ?></div>
          </div>
        </div>

        <p class="short-description">
          <?= nl2br(htmlspecialchars($course['short_description'])) ?>
        </p>

        <div class="tag-row">
          <?php foreach ($tags as $t): ?>
            <?php $icon = getTagIcon(strtolower($t)); ?>
            <span class="tag-pill <?= strtolower($t) ?>">
              <i class="<?= $icon ?>"></i> <?= strtoupper($t) ?>
            </span>
          <?php endforeach; ?>
        </div>

        <button class="booking-btn">
          Rp <?= number_format($course['price'], 0, ',', '.') ?> 🛒
        </button>
      </div>

    </div>

    <!-- WHAT YOU LEARN -->
    <div class="section">
      <h2 class="section-title">What You Will Learn</h2>

      <?php if (!empty($course['what_you_learn'])): ?>
        <ul class="learning-list">
          <?php
          $learnList = explode("\n", $course['what_you_learn']);
          foreach ($learnList as $line):
            if (trim($line) !== ""):
          ?>
              <li><?= htmlspecialchars($line) ?></li>
          <?php endif;
          endforeach; ?>
        </ul>
      <?php else: ?>
        <p class="no-data">No learning material added yet.</p>
      <?php endif; ?>
    </div>

    <!-- LONG DESCRIPTION -->
    <div class="section">
      <h2 class="section-title">Course Description</h2>
      <p class="long-description">
        <?= nl2br(htmlspecialchars($course['long_description'])) ?>
      </p>
    </div>

    <!-- SCHEDULE -->
    <div class="section">
      <h2 class="section-title">Course Schedule</h2>
      <?php if (!empty($course['schedule'])): ?>
        <p class="schedule-text"><?= htmlspecialchars($course['schedule']) ?></p>
      <?php else: ?>
        <p class="no-data">No schedule added yet.</p>
      <?php endif; ?>
    </div>

    <!-- COURSE CONTENT CARDS (NEXT PART) -->
    <div class="section">
      <h2 class="section-title"><i class="fa-solid fa-fire"></i> Course Content</h2>

      <div class="course-content">
        <p class="no-data">No content added yet.</p>
        <!-- nanti diganti dengan looping course_content -->
      </div>
    </div>

  </div>

</body>

</html>
