<?php
require_once __DIR__ . "/../autoload.php";
require_once "utils/navbar.php";
require_once "../config/error.php";
require_once "utils/footer.php";

if (!isset($_SESSION["user"]) || $_SESSION["user"]["role"] !== "teacher") {
  die("Unauthorized access.");
}

$teacherId = $_SESSION["user"]["teacher_id"];

require_once "../models/teacherModel.php";
require_once "../models/courseModel.php";
require_once "../models/enrollModel.php";
require_once "../models/courseLessonModel.php";

$teacherModel = new teacherModel();
$courseModel  = new courseModel();
$enrollModel  = new enrollModel();
$lessonModel  = new courseLessonModel();

$teachingSchedule = $lessonModel->getLessonsByTeacher($teacherId);
$courses = $courseModel->getCoursesByTeacherId($teacherId);

$totalCourses = count($courses);

$totalStudents = 0;
$totalEarnings = 0;

foreach ($courses as $c) {
  $count = $enrollModel->countStudents($c["course_id"]);
  $totalStudents += $count;
  $totalEarnings += ($count * $c["prices"]);
}

$schedule = $teacherModel->getTeachingSchedule($teacherId);
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>Manage Courses</title>
  <link rel="stylesheet" href="css/managecourse.css">
  <link rel="stylesheet" href="css/card_component.css">
  <link rel="stylesheet" href="css/style.css">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
</head>

<body>

  <?php renderNavbar("manageCourse"); ?>

  <div class="manage-container">

    <!-- =============================== -->
    <!--           WELCOME               -->
    <!-- =============================== -->
    <h1 class="welcome-title">Welcome Back, <?= htmlspecialchars($_SESSION["user"]["username"]) ?> 👋</h1>
    <p class="welcome-subtitle">Here’s your teaching dashboard overview.</p>


    <!-- =============================== -->
    <!--        SUMMARY CARDS            -->
    <!-- =============================== -->
    <div class="summary-grid">

      <div class="summary-card">
        <div class="summary-icon"><i class="fa-solid fa-book"></i></div>
        <div class="summary-info">
          <h3><?= $totalCourses ?></h3>
          <p>Total Courses</p>
        </div>
      </div>

      <div class="summary-card">
        <div class="summary-icon"><i class="fa-solid fa-users"></i></div>
        <div class="summary-info">
          <h3><?= $totalStudents ?></h3>
          <p>Total Students</p>
        </div>
      </div>

      <div class="summary-card">
        <div class="summary-icon"><i class="fa-solid fa-coins"></i></div>
        <div class="summary-info">
          <h3>Rp <?= number_format($totalEarnings, 0, ',', '.') ?></h3>
          <p>Total Earnings</p>
        </div>
      </div>

    </div>


    <!-- =============================== -->
    <!--        TEACHING SCHEDULE        -->
    <!-- =============================== -->
    <h2 class="section-title">Teaching Schedule</h2>

    <div class="schedule-grid">
      <?php if (!empty($schedule)): ?>
        <?php foreach ($schedule as $s): ?>
          <div class="schedule-card"
            onclick="window.location.href='insidecourse.php?id=<?= $s['course_id'] ?>'">

            <div class="schedule-left">
              <div class="schedule-day"><?= $s['schedule_day'] ?></div>
              <div class="schedule-time"><?= $s['schedule_time'] ?></div>
            </div>

            <div class="schedule-right">
              <div class="schedule-course"><?= htmlspecialchars($s['title']) ?></div>
              <div class="schedule-students">
                <i class="fa-solid fa-users"></i> <?= $s['student_count'] ?> siswa
              </div>
            </div>

          </div>
        <?php endforeach; ?>
      <?php else: ?>
        <p class="text-muted">No teaching schedule yet.</p>
      <?php endif; ?>
    </div>


    <!-- =============================== -->
    <!--           YOUR COURSES          -->
    <!-- =============================== -->
    <h2 class="section-title">Your Courses</h2>

    <div class="course-grid-wrapper">
      <div class="course-grid">
        <?php foreach ($courses as $course): ?>
          <div onclick="window.location.href='insidecourse.php?id=<?= $course['course_id'] ?>'">
            <?php include "utils/card_component.php"; ?>
          </div>
        <?php endforeach; ?>
      </div>
    </div>

  </div>

  <?php renderFooter(); ?>

</body>

</html>
