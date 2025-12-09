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

$teacherModel = new teacherModel();
$courseModel  = new courseModel();
$enrollModel  = new enrollModel();
$teacher_id = $_SESSION["user"]["teacher_id"];
$students = (new teacherModel())->getStudentsForTeacher($teacher_id);
$teachingSchedule = $teacherModel->getTeachingSchedule($teacherId);
$courses = $courseModel->getCoursesByTeacherId($teacherId);

$totalCourses = count($courses);
$totalStudents = 0;
$totalEarnings = 0;

foreach ($courses as $c) {
  $count = $enrollModel->countStudents($c["course_id"]);
  $totalStudents += $count;
  $totalEarnings += ($count * $c["prices"]);
}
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

    <!-- WELCOME CARD -->
    <div class="welcome-card">
      <h1 class="welcome-title">
        Welcome Back, <?= htmlspecialchars($_SESSION["user"]["username"]) ?> 👋
      </h1>
      <p class="welcome-subtitle">Here’s your teaching dashboard overview.</p>
    </div>

    <!-- SUMMARY CARDS -->
    <div class="summary-card-wrapper">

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

    <!-- TEACHING SCHEDULE SECTION -->
    <div class="section-wrapper">
      <div class="schedule-card-big">
        <h2 class="schedule-title">
          <i class="fa-solid fa-calendar-days"></i> Teaching Schedule
        </h2>

        <?php if (!empty($teachingSchedule)): ?>
          <?php foreach ($teachingSchedule as $s): ?>

            <div class="schedule-item"
              onclick="window.location='insidecourse.php?id=<?= $s['course_id'] ?>'">

              <div>
                <div class="schedule-day"><?= $s['schedule_day'] ?></div>
                <div class="schedule-course"><?= htmlspecialchars($s['title']) ?></div>
                <div class="schedule-students"><?= $s['student_count'] ?> students</div>
              </div>

              <div class="schedule-time"><?= $s['schedule_time'] ?></div>

            </div>

          <?php endforeach; ?>

        <?php else: ?>
          <p>No schedule available.</p>
        <?php endif; ?>
      </div>
    </div>

    <div class="teacher-student-section">
      <h2 class="student-title">
        <i class="fa-solid fa-user-graduate"></i> Your Students
      </h2>

      <?php if (!empty($students)): ?>

        <?php foreach ($students as $s): ?>
          <div class="student-card">

            <div class="student-left">
              <div class="student-avatar">
                <i class="fa-solid fa-user"></i>
              </div>

              <div>
                <div class="student-name"><?= htmlspecialchars($s['student_name']) ?></div>

                <div class="student-course">
                  <?= htmlspecialchars($s['course_title']) ?>
                </div>

                <div class="student-date">
                  Enrolled at <?= htmlspecialchars($s['purchase_date']) ?>
                </div>
              </div>
            </div>

          </div>
        <?php endforeach; ?>

      <?php else: ?>
        <p class="student-empty">No students enrolled yet.</p>
      <?php endif; ?>
    </div> <!-- COURSE LIST -->
    <h2 class="section-title">Courses You Teach</h2>
    <h2 class="section-title">Courses You Teach</h2>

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
