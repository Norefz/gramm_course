<?php
// views/myadmin.php
// Harus dipanggil dari controllers/adminDashboard.php
require_once __DIR__ . "/../autoload.php";
require_once "utils/navbar.php";
require_once "utils/footer.php";

// pastikan session & role dicek di controller, tapi double-check safety:
if (!isset($_SESSION["user"]) || $_SESSION["user"]["role"] !== "admin") {
  die("Unauthorized access.");
}

// data yang disediakan oleh controller:
// $totalUsers, $totalTeachers, $totalStudents, $totalCourses, $totalEnrollments
// $allEnrollments, $teacherSchedules, $allCourses

?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <title>Admin Dashboard</title>

  <!-- reuse existing styles + admin specific -->
  <link rel="stylesheet" href="css/managecourse.css">
  <link rel="stylesheet" href="css/card_component.css">
  <link rel="stylesheet" href="css/myadmin.css">

  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
</head>

<body>
  <?php renderNavbar("dashboard"); ?>

  <div class="manage-container">

    <!-- WELCOME -->
    <div class="welcome-card">
      <h1 class="welcome-title">Welcome Back, Admin 👑</h1>
      <p class="welcome-subtitle">This is your administration overview.</p>
    </div>

    <!-- SUMMARY CARDS -->
    <div class="summary-card-wrapper">
      <div class="summary-card">
        <div class="summary-icon"><i class="fa-solid fa-users"></i></div>
        <div class="summary-info">
          <h3><?= intval($totalUsers) ?></h3>
          <p>Total Users</p>
        </div>
      </div>

      <div class="summary-card">
        <div class="summary-icon"><i class="fa-solid fa-user-tie"></i></div>
        <div class="summary-info">
          <h3><?= intval($totalTeachers) ?></h3>
          <p>Total Teachers</p>
        </div>
      </div>

      <div class="summary-card">
        <div class="summary-icon"><i class="fa-solid fa-graduation-cap"></i></div>
        <div class="summary-info">
          <h3><?= intval($totalStudents) ?></h3>
          <p>Total Students</p>
        </div>
      </div>

      <div class="summary-card">
        <div class="summary-icon"><i class="fa-solid fa-book"></i></div>
        <div class="summary-info">
          <h3><?= intval($totalCourses) ?></h3>
          <p>Total Courses</p>
        </div>
      </div>

      <div class="summary-card">
        <div class="summary-icon"><i class="fa-solid fa-file-invoice-dollar"></i></div>
        <div class="summary-info">
          <h3><?= intval($totalEnrollments) ?></h3>
          <p>Total Enrollments</p>
        </div>
      </div>
    </div>

    <!-- RECENT ACTIVITY / ENROLLMENT TABLE -->
    <div class="section-wrapper admin-section">
      <div class="schedule-card-big">
        <h2 class="schedule-title"><i class="fa-solid fa-list-check"></i> Student Enrollments</h2>

        <?php if (!empty($allEnrollments)): ?>
          <div class="table-wrapper">
            <table class="admin-table">
              <thead>
                <tr>
                  <th>#</th>
                  <th>Student</th>
                  <th>Course</th>
                  <th>Teacher</th>
                  <th>Joined At</th>
                  <th>Action</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($allEnrollments as $idx => $row): ?>
                  <tr>
                    <td><?= $idx + 1 ?></td>
                    <td><?= htmlspecialchars($row['student_name']) ?></td>
                    <td>
                      <a href="insidecourse.php?id=<?= htmlspecialchars($row['course_title'] ? $row['course_title'] : '') ?>">
                        <?= htmlspecialchars($row['course_title']) ?>
                      </a>
                    </td>
                    <td><?= htmlspecialchars($row['teacher_name'] ?? '-') ?></td>
                    <td><?= htmlspecialchars($row['purchase_date']) ?></td>
                    <td>
                      <!-- contoh action: lihat student detail atau remove enrollment -->
                      <a class="small-btn" href="../controllers/removeEnrollment.php?id=<?= $row['enroll_id'] ?>"
                        onclick="return confirm('Remove this enrollment?');">Remove</a>
                    </td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        <?php else: ?>
          <p>No enrollments yet.</p>
        <?php endif; ?>
      </div>
    </div>

    <!-- TEACHER SCHEDULE -->
    <div class="section-wrapper admin-section">
      <div class="schedule-card-big">
        <h2 class="schedule-title"><i class="fa-solid fa-chalkboard-user"></i> Teacher Teaching Schedule</h2>

        <?php if (!empty($teacherSchedules)): ?>
          <?php foreach ($teacherSchedules as $s): ?>
            <div class="schedule-item admin-schedule">
              <div>
                <div class="schedule-day"><?= htmlspecialchars($s['schedule_day'] ?? '-') ?></div>
                <div class="schedule-course"><?= htmlspecialchars($s['course_title'] ?? $s['course_title']) ?></div>
                <div class="schedule-students"><?= intval($s['student_count']) ?> students</div>
                <div class="schedule-teacher">By <?= htmlspecialchars($s['teacher_name'] ?? '-') ?></div>
              </div>
              <div class="schedule-time"><?= htmlspecialchars($s['schedule_time'] ?? '-') ?></div>
            </div>
          <?php endforeach; ?>
        <?php else: ?>
          <p>No schedules available.</p>
        <?php endif; ?>

      </div>
    </div>

    <!-- ALL COURSES GRID -->
    <h2 class="section-title">All Courses</h2>
    <div class="course-grid admin-course-grid">
      <?php if (!empty($allCourses)): ?>
        <?php foreach ($allCourses as $course): ?>
          <div>
            <?php
            // card_component expects $course variable
            // ensure $course is the array used inside include
            include __DIR__ . "/utils/card_component.php";
            ?>
          </div>
        <?php endforeach; ?>
      <?php else: ?>
        <p>No courses yet.</p>
      <?php endif; ?>
    </div>

  </div>

  <?php renderFooter(); ?>

  <!-- Optional small inline script for admin -->
  <script>
    function openEditCourse(course) {
      // redirect to edit page with course id (assuming exists)
      window.location = "editCourse.php?id=" + course.course_id;
    }
  </script>
</body>

</html>
