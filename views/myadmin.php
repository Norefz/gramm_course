<?php
require_once __DIR__ . "/../autoload.php";
require_once "utils/navbar.php";
require_once "utils/footer.php";
require_once "../views/utils/tag_helper.php";
$model = new adminModel();

// AMBIL DATA
$totalUsers       = $model->countUsers();
$totalTeachers    = $model->countTeachers();
$totalStudents    = $model->countStudents();
$totalCourses     = $model->countCourses();
$totalEnrollments = $model->countEnrollments();

$allEnrollments   = $model->getStudentEnrollments();
$teacherSchedules = $model->getTeachingSchedule();
$allCourses       = $model->getAllCourses();
if (!isset($_SESSION["user"]) || $_SESSION["user"]["role"] !== "admin") {
  die("Unauthorized");
}
//display time in recentActivities

$activities = $model->getCombinedActivities(5);
//look for the id in teaching schedule 
$lookup = [];
foreach ($allCourses as $c) {
  $lookup[$c['title']] = $c['course_id'];
}
$page = isset($_GET['page']) ? intval($_GET['page']) : 1;
if ($page < 1) $page = 1;

$limit = 5;
$offset = ($page - 1) * $limit;

$totalPurchases = $model->countTotalPurchases();
$totalPages = ceil($totalPurchases / $limit);
$recentActivities = $model->getRecentPurchases(5);
$recentPurchases = $model->getRecentPurchases($limit, $offset);
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <title>Admin Dashboard</title>

  <link rel="stylesheet" href="../views/css/button_action.css">
  <link rel="stylesheet" href="../views/css/managecourse.css">
  <link rel="stylesheet" href="../views/css/card_component.css">
  <link rel="stylesheet" href="../views/css/style.css">
  <link rel="stylesheet" href="../views/css/search_tag.css">
  <link rel="stylesheet" href="../views/css/myadmin.css">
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
          <h3><?= $totalUsers ?></h3>
          <p>Total Users</p>
        </div>
      </div>

      <div class="summary-card">
        <div class="summary-icon"><i class="fa-solid fa-user-tie"></i></div>
        <div class="summary-info">
          <h3><?= $totalTeachers ?></h3>
          <p>Total Teachers</p>
        </div>
      </div>

      <div class="summary-card">
        <div class="summary-icon"><i class="fa-solid fa-graduation-cap"></i></div>
        <div class="summary-info">
          <h3><?= $totalStudents ?></h3>
          <p>Total Students</p>
        </div>
      </div>

      <div class="summary-card">
        <div class="summary-icon"><i class="fa-solid fa-book"></i></div>
        <div class="summary-info">
          <h3><?= $totalCourses ?></h3>
          <p>Total Courses</p>
        </div>
      </div>

      <div class="summary-card">
        <div class="summary-icon"><i class="fa-solid fa-file-invoice-dollar"></i></div>
        <div class="summary-info">
          <h3><?= $totalEnrollments ?></h3>
          <p>Total Enrollments</p>
        </div>
      </div>

    </div>

    <!-- ENROLLMENTS -->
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
                </tr>
              </thead>
              <tbody>
                <?php foreach ($allEnrollments as $idx => $row): ?>
                  <tr>
                    <td><?= $idx + 1 ?></td>
                    <td><?= htmlspecialchars($row['student_name']) ?></td>
                    <td><?= htmlspecialchars($row['course_title']) ?></td>
                    <td><?= htmlspecialchars($row['teacher_name'] ?? '-') ?></td>
                    <td><?= htmlspecialchars($row['purchase_date']) ?></td>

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

        <?php foreach ($teacherSchedules as $s): ?>
          <div class="schedule-item admin-schedule"
            data-id="<?= $lookup[$s['course_title']] ?? '' ?>">
            <div>
              <div class="schedule-day"><?= $s['schedule_day'] ?></div>
              <div class="schedule-course"><?= $s['course_title'] ?></div>
              <div class="schedule-students"><?= $s['student_count'] ?> students</div>
              <div class="schedule-teacher">By <?= $s['teacher_name'] ?></div>
            </div>
            <div class="schedule-time"><?= $s['schedule_time'] ?></div>
          </div>
        <?php endforeach; ?>

      </div>
    </div>
    <!-- RECENT ACTIVITY -->
    <div class="activity-container">

      <div class="activity-title">
        <i class="fa-solid fa-bell" style="color:#f1c40f;"></i>
        Recent Activities
      </div>

      <div class="activity-list">

        <?php foreach ($activities as $a): ?>

          <div class="activity-row">

            <!-- Icon -->
            <div class="activity-icon-circle 
            <?= $a['type'] == 'student' ? 'icon-student' : 'icon-teacher' ?>">
              <?php if ($a['type'] == "student"): ?>
                <i class="fa-solid fa-cart-shopping"></i>
              <?php else: ?>
                <i class="fa-solid fa-book"></i>
              <?php endif; ?>
            </div>

            <!-- Text -->
            <div>
              <div class="activity-text-title">
                <?= $a['type'] == 'student' ? 'Buyying Course' : 'Course Just Added' ?>
              </div>

              <div class="activity-text-desc">
                <?php if ($a['type'] == 'student'): ?>
                  <strong><?= htmlspecialchars($a['name']) ?></strong> Buy
                  <strong><?= htmlspecialchars($a['course']) ?></strong>
                <?php else: ?>
                  <strong><?= htmlspecialchars($a['name']) ?></strong> create course
                  <strong><?= htmlspecialchars($a['course']) ?></strong>
                <?php endif; ?>
              </div>

              <div class="activity-text-time">
                <?= $model->timeAgo($a['time']) ?>
              </div>
            </div>

          </div>

        <?php endforeach; ?>

      </div>

    </div>

    <!-- ALL COURSES -->
    <h2 class="section-title">All Courses</h2>
    <h2 class="section-title">All Courses</h2>
    <div class="course-grid admin-course-grid">
      <?php foreach ($allCourses as $course): ?>
        <div>
          <?php $GLOBALS['course'] = $course;
          include "utils/card_component.php"; ?>
        </div>
      <?php endforeach; ?>
    </div>

  </div>
  <?php if (isset($_SESSION["user"]) && ($_SESSION["user"]["role"] === "admin" || $_SESSION["user"]["role"] === "teacher")): ?>
    <button class="btn-create-course" onclick="openCreateCourse()">+ Create Course</button>
  <?php endif; ?>
  <div class="spacer"></div>
  <?php renderFooter(); ?>
  <script>
    let selectedTags = [];

    function openCreateCourse() {

      // reset tags tiap buka modal baru
      selectedTags = [];

      document.body.insertAdjacentHTML(
        "beforeend",
        `
      <div class="modal-overlay" style="margin-top:36px;" id="modal-create">
        <div style="" class="modal-box">
          <h2>Create New Course</h2>

          <form action="../controllers/course_store.php" method="POST">

            <label style="color:white;">Teacher</label>
            <select name="teacher_id" required>
              <option value="">-- Select Teacher --</option>
              <?php
              $teachers = (new teacherModel())->getAllTeachers();
              foreach ($teachers as $t) {
                echo "<option value='{$t['teacher_id']}'> {$t['username']} </option>";
              }
              ?>
            </select>

            <label style="color:white; ">Title</label>
            <input type="text" style="width:93%;" name="title" required>

             <label style="color:white;">Rating</label>
             <input type="number" style="width:93%;" min="1" max="5" step="any" name="rating" required>

            <label style="color:white;">Thumbnail URL</label>
            <input type="text" style="width:93%;" name="thumbnail" required>

             

            <label style="color:white;">Description</label>
            <textarea name="description" rows="3" style="width:93%;" required></textarea>
             
             <label style="color:white;">Price</label>
            <input type="number" style="width:93%;" name="prices" required>
             
            <label style="color:white;" >Tech Stack:</label>

            <div style="color:white;" class="tag-select">
              <button type="button" class="tag-option" data-tag="html">HTML</button>
              <button type="button" class="tag-option" data-tag="css">CSS</button>
              <button type="button" class="tag-option" data-tag="js">JavaScript</button>
              <button type="button" class="tag-option" data-tag="php">PHP</button>
              <button type="button" class="tag-option" data-tag="react">React</button>
              <button type="button" class="tag-option" data-tag="vue">Vue</button>
            </div>

            <input type="hidden" name="tags" id="tags_json">

            <button  style="background-color:green; margin-bottom:15px;" type="submit">Save Course</button>

            <button style="background-color:red;"type="button" onclick="closeCreateCourse()" class="btn-cancel">Cancel</button>

          </form>

        </div>
      </div>
      `
      );

      attachTagEvents(); // pasang listener ke modal baru
    }


    function attachTagEvents() {

      const buttons = document.querySelectorAll("#modal-create .tag-option");

      buttons.forEach(btn => {

        btn.addEventListener("click", function() {

          const tag = this.dataset.tag;

          if (selectedTags.includes(tag)) {
            selectedTags = selectedTags.filter(t => t !== tag);
            this.classList.remove("active");
          } else {
            selectedTags.push(tag);
            this.classList.add("active");
          }

          document.getElementById("tags_json").value = JSON.stringify(selectedTags);
        });

      });
    }


    function closeCreateCourse() {
      document.getElementById("modal-create").remove();
    }
  </script>

  <script>
    // edit course script
    let editTags = [];

    function openEditCourse(course) {

      // Hapus modal sebelumnya
      const old = document.getElementById("modal-edit");
      if (old) old.remove();

      // Parse tags JSON
      try {
        editTags = JSON.parse(course.tags);
      } catch (e) {
        editTags = [];
      }

      const html = `
      <div class="modal-overlay" style="margin-top:44px;" id="modal-edit">
        <div class="modal-box">
          <h2>Edit Course</h2>

          <form action="../controllers/course_update.php" method="POST">

            <input type="hidden" name="course_id" value="${course.course_id}">

            <label style="color:white;">Teacher</label>
            <select name="teacher_id" id="edit_teacher_select" required>
              <option value="">-- Select Teacher --</option>
              ${generateTeacherOptions()}
            </select>

            <label style="color:white;">Title</label>
            <input type="text" style="width:93%;" name="title" value="${course.title}" required>
              
             <label style="color:white;">Rating</label>
             <input type="number" style="width:93%;" min="1" max="5" step="any" name="rating" value="${course.rating}" required>

            <label style="color:white;">Thumbnail URL</label>
            <input type="text" style="width:93%;" name="thumbnail" value="${course.thumbnail}" required>

               

            <label style="color:white;">Description</label>
            <textarea name="description" style="width:93%;" rows="3" required>${course.description}</textarea>
             
             <label style="color:white;">Price</label>
            <input type="number" style="width:93%;" name="prices" value="${course.prices}" required>

            <label style="color:white;">Tech Stack:</label>

            <div class="tag-select" id="edit-tag-select">
              ${generateTagButtons()}
            </div>

            <input type="hidden" name="tags" id="edit_tags_json">

            <button style="background-color:green; margin-bottom:15px;" type="submit">
              Update Course
            </button>

            <button style="background-color:red;" type="button"
              onclick="closeEditCourse()">
              Cancel
            </button>

          </form>
        </div>
      </div>
    `;

      document.body.insertAdjacentHTML("beforeend", html);

      document.getElementById("edit_teacher_select").value = course.teacher_id;

      activateEditTagButtons();
      highlightActiveTags();
    }

    function generateTeacherOptions() {
      return `<?php
              $teachers = (new teacherModel())->getAllTeachers();
              foreach ($teachers as $t) {
                echo "<option value='{$t['teacher_id']}'>{$t['username']}</option>";
              }
              ?>`;
    }

    function generateTagButtons() {
      const tags = ["html", "css", "js", "php", "react", "vue"];
      return tags.map(t => `
        <button type="button" class="tag-option" data-tag="${t}">
            ${t.toUpperCase()}
        </button>
    `).join("");
    }

    function activateEditTagButtons() {
      const buttons = document.querySelectorAll("#modal-edit .tag-option");

      buttons.forEach(btn => {
        btn.addEventListener("click", function() {
          const tag = this.dataset.tag;

          if (editTags.includes(tag)) {
            editTags = editTags.filter(t => t !== tag);
            this.classList.remove("active");
          } else {
            editTags.push(tag);
            this.classList.add("active");
          }

          document.getElementById("edit_tags_json").value = JSON.stringify(editTags);
        });
      });
    }

    function highlightActiveTags() {
      setTimeout(() => {
        document.querySelectorAll("#modal-edit .tag-option").forEach(btn => {
          if (editTags.includes(btn.dataset.tag)) {
            btn.classList.add("active");
          }
        });

        document.getElementById("edit_tags_json").value = JSON.stringify(editTags);
      }, 50);
    }

    function closeEditCourse() {
      const modal = document.getElementById("modal-edit");
      if (modal) modal.remove();
    }
  </script>
  <script>
    document.addEventListener("DOMContentLoaded", () => {
      document.querySelectorAll(".card").forEach(card => {

        card.addEventListener("click", function(e) {

          // Cegah klik pada tombol edit / delete
          if (e.target.closest(".btn-action")) return;

          const id = this.dataset.id;
          if (id) {
            window.location.href = `insidecourse.php?id=${id}`;
          }

        });

      });
    });
  </script>

  <script>
    document.querySelectorAll(".admin-schedule").forEach(item => {
      item.addEventListener("click", function() {

        const id = this.dataset.id;

        if (id) {
          window.location.href = `insidecourse.php?id=${id}`;
        }

      });
    });
  </script>


</body>

</html>
