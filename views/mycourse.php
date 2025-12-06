<?php
require_once __DIR__ . "/../autoload.php";
require_once "utils/navbar.php";
require_once "../config/error.php";
require_once "utils/footer.php";

if (!isset($_SESSION["user"]) || $_SESSION["user"]["role"] !== "student") {
  die("Unauthorized access.");
}

$userId = $_SESSION["user"]["id"];

require_once "../models/courseModel.php";
require_once "../models/enrollModel.php";
require_once "../models/courseLessonModel.php";

$courseModel = new courseModel();
$enrollModel = new enrollModel();
$lessonModel = new courseLessonModel();

// Semua course yang student beli
$courses = $enrollModel->getStudentCourses($userId);

// Jadwal course student (SETIAP MINGGU)
$schedule = $enrollModel->getStudentSchedule($userId);

$totalActive = count($courses);
$totalCompleted = 0;
$avgProgress = 0;

?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>My Courses</title>

  <link rel="stylesheet" href="css/mycourse.css">
  <link rel="stylesheet" href="css/card_component.css">
  <link rel="stylesheet" href="css/style.css">

  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
</head>

<body>

  <?php renderNavbar("mycourse"); ?>

  <div class="mycourse-container">

    <!-- WELCOME CARD -->
    <div class="welcome-card">
      <h1 class="welcome-title">Welcome Back, <?= htmlspecialchars($_SESSION["user"]["username"]) ?> 👋</h1>
      <p class="welcome-subtitle">You are enrolled in <?= $totalActive ?> courses.</p>
    </div>

    <!-- SUMMARY CARDS -->
    <div class="summary-card-wrapper">

      <div class="summary-card">
        <div class="summary-icon"><i class="fa-solid fa-book"></i></div>
        <div class="summary-info">
          <h3><?= $totalActive ?></h3>
          <p>Active Courses</p>
        </div>
      </div>

      <div class="summary-card">
        <div class="summary-icon"><i class="fa-solid fa-check"></i></div>
        <div class="summary-info">
          <h3><?= $totalCompleted ?></h3>
          <p>Completed</p>
        </div>
      </div>

      <div class="summary-card">
        <div class="summary-icon"><i class="fa-solid fa-award"></i></div>
        <div class="summary-info">
          <h3><?= $avgProgress ?>%</h3>
          <p>Avg Progress</p>
        </div>
      </div>

    </div>


    <!-- =========================== -->
    <!--   STUDENT LEARNING SCHEDULE -->
    <!-- =========================== -->
    <div class="section-wrapper">
      <div class="schedule-card-big">
        <h2 class="schedule-title">
          <i class="fa-solid fa-calendar-days"></i> Weekly Learning Schedule
        </h2>

        <?php if (!empty($schedule)): ?>
          <?php foreach ($schedule as $s): ?>
            <div class="schedule-item"
              onclick="window.location='insidecourse.php?id=<?= $s['course_id'] ?>'">

              <div class="schedule-left">
                <div class="schedule-day"><?= $s['schedule_day'] ?></div>
                <div class="schedule-course"><?= htmlspecialchars($s['title']) ?></div>
                <div class="schedule-teacher"><?= $s['teacher_name'] ?></div>
              </div>

              <div class="schedule-time"><?= $s['schedule_time'] ?></div>

            </div>
          <?php endforeach; ?>
        <?php else: ?>
          <p class="text-muted">No schedule available.</p>
        <?php endif; ?>
      </div>
    </div>


    <!-- =========================== -->
    <!-- STUDENT COURSES LIST -->
    <!-- =========================== -->
    <h2 class="section-title">Your Courses</h2>
    <h2 class="section-title">Your Courses</h2>

    <div class="course-grid">
      <?php foreach ($courses as $course): ?>
        <div onclick="window.location='insidecourse.php?id=<?= $course['course_id'] ?>'">
          <?php include "utils/card_component.php"; ?>
        </div>
      <?php endforeach; ?>
    </div>

  </div>

  <?php renderFooter(); ?>

</body>

</html>
