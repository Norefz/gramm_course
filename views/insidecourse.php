<?php
require_once __DIR__ . "/../autoload.php";
require_once "utils/navbar.php";
require_once "../config/error.php";
require_once "utils/footer.php";
require_once "utils/auth.php";
require_once "../views/utils/tag_helper.php";

//   VALIDATE COURSE ID
if (!isset($_GET['id']) || empty($_GET['id'])) {
  die("Course ID missing in URL");
}

$course_id = intval($_GET['id']);

//   LOAD MODELS
require_once "../models/enrollModel.php";
$lessonModel = new courseLessonModel();
$contentModel = new courseContentModel();

// Full course info
$course = $lessonModel->getFullCourseData($course_id);
$lessons = $lessonModel->getLessonByCourseId($course_id);
$contents = $contentModel->getContentsByCourse($course_id);

if (!$course) die("Course not found!");

//   ROLE / ACCESS LOGIC
$canManage = false;   // teacher/admin
$canAccess = false;   // student purchased

if (isset($_SESSION["user"])) {
  $role = $_SESSION["user"]["role"];
  $userId = $_SESSION["user"]["id"];

  // Admin → full access
  if ($role === "admin") {
    $canManage = true;
    $canAccess = true;
  }

  // Teacher assigned → full access
  if ($role === "teacher" && isset($_SESSION["user"]["teacher_id"])) {
    if ($_SESSION["user"]["teacher_id"] == $course["teacher_id"]) {
      $canManage = true;
      $canAccess = true;
    }
  }

  // Student purchased course → access
  if ($role === "student") {
    $enroll = new enrollModel();
    $hasPurchased = $enroll->isEnrolled($userId, $course_id);

    if ($hasPurchased) {
      $canAccess = true;
    }
  }
}

// ================================
// WHAT YOU WILL LEARN
// ================================
$learnList = [];
$lessonExists = !empty($lessons) && !empty($lessons['long_description']);

if (!empty($course['what_you_learn'])) {
  $learnList = array_filter(array_map('trim', explode("\n", $course['what_you_learn'])));
} elseif (!empty($lessons['what_you_learn'])) {
  $learnList = array_filter(array_map('trim', explode("\n", $lessons['what_you_learn'])));
}

$tags = !empty($course['tags']) ? json_decode($course['tags'], true) : [];

?>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <!-- Flatpickr CSS -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
  <!-- Flatpickr Script -->
  <link rel="stylesheet" href="css/button_action.css">
  <link rel="stylesheet" href="css/card_component.css">
  <link rel="stylesheet" href="css/style.css">
  <link rel="stylesheet" href="css/insidecourse.css">
  <link rel="stylesheet" href="css/search_tag.css">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Urbanist:wght@600;700&family=Outfit:wght@300;400;500;600&display=swap" rel="stylesheet">
  <style>
    /* ================================
   DROPDOWN HARI (SCHEDULE DAY)
================================ */

    .form-modal select[name="schedule_day"] {
      width: 100%;
      padding: 12px 14px;

      background: #253449;
      /* Sama dengan input */
      color: white;

      border: 1px solid rgba(255, 255, 255, 0.15);
      border-radius: 12px;

      font-size: 14px;
      cursor: pointer;

      transition: 0.2s ease;
      appearance: none;

      /* custom arrow */
      background-image: url("data:image/svg+xml;utf8,<svg fill='white' xmlns='http://www.w3.org/2000/svg' width='18' height='18' viewBox='0 0 24 24'><path d='M7 10l5 5 5-5z'/></svg>");
      background-repeat: no-repeat;
      background-size: 16px;
      background-position: right 14px center;
    }

    .form-modal select[name="schedule_day"]:hover {
      border-color: #3e8bff;
      background: #2d3d55;
    }

    .form-modal select[name="schedule_day"]:focus {
      outline: none;
      border-color: #4a90ff;
      box-shadow: 0 0 0 3px rgba(62, 139, 255, 0.35);
    }


    /* OPTION style (untuk browser yang support) */
    .form-modal select[name="schedule_day"] option {
      background: #1f2937;
      color: white;
      padding: 12px;
    }

    /* WAKTU MULAI & WAKTU SELESAI */
    .form-modal input[name="schedule_start"],
    .form-modal input[name="schedule_end"] {
      width: 100%;
      padding: 12px;

      background: #253449;
      border: 1px solid rgba(255, 255, 255, 0.15);
      border-radius: 12px;

      color: white;
      font-size: 14px;

      transition: 0.2s ease;
      cursor: pointer;
    }

    .form-modal input[name="schedule_start"]:hover,
    .form-modal input[name="schedule_end"]:hover {
      border-color: #3e8bff;
      background: #2d3d55;
    }

    .form-modal input[name="schedule_start"]:focus,
    .form-modal input[name="schedule_end"]:focus {
      outline: none;
      border-color: #4a90ff;
      box-shadow: 0 0 0 3px rgba(62, 139, 255, 0.35);
    }
  </style>
</head>

<body>

  <?php renderNavbar("viewCourse"); ?>

  <div class="inside-container">
    <div class="insidecourse-wrapper">

      <!--              HERO SECTION              -->
      <div class="hero-section">

        <div class="hero-image">
          <img src="<?= $course['thumbnail'] ?>" alt="Course Image">
        </div>

        <div class="hero-content">

          <h1 class="course-title"><?= htmlspecialchars($course['title']) ?></h1>

          <div class="instructor">
            <div class="instructor-avatar">
              <img src="<?= $course['teacher_photo'] ?: '../views/img/Default_pfp.jpg' ?>">
            </div>
            <div>
              <div class="instructor-name">
                <?= htmlspecialchars($course['teacher_name']) ?>
              </div>
              <div class="schedule">
                📅
                <?php if (!empty($lessons['schedule_day']) && !empty($lessons['schedule_time'])): ?>
                  <?= htmlspecialchars($lessons['schedule_day']) ?> — <?= htmlspecialchars($lessons['schedule_time']) ?>
                <?php else: ?>
                  No schedule
                <?php endif; ?>
              </div>
            </div>
          </div>

          <p class="description">
            <?= nl2br(htmlspecialchars($course['long_description'])) ?>
          </p>

          <?php if ($role === "student" && !$canAccess): ?>
            <!-- User belum beli -->
            <button class="booking-btn"
              onclick="window.location.href='confirmBuy.php?course_id=<?= $course_id ?>'">
              Beli Course – Rp <?= number_format($course['prices'], 0, ',', '.') ?> 🛒
            </button>

          <?php elseif ($role === "student" && $canAccess): ?>
            <!-- User sudah beli -->
            <button class="booking-btn enrolled">
              ✓ Enrolled This Course
            </button>

          <?php else: ?>
            <!-- Teacher/Admin lihat harga-->
            <button class="booking-btn">
              Rp <?= number_format($course['prices'], 0, ',', '.') ?>
            </button>
          <?php endif; ?>
        </div>
      </div>

      <div class="learning-section">
        <h2 class="section-title">What You Will Learn</h2>

        <?php if ($lessonExists): ?>
          <ol class="learning-list">
            <?php foreach ($learnList as $i => $item): ?>
              <li><?= ($i + 1) . ". " . htmlspecialchars($item) ?></li>
            <?php endforeach; ?>
          </ol>

          <?php if ($canManage): ?>
            <button onclick="openEditLesson()" class="edit-lesson-btn">Edit Lesson</button>
          <?php endif; ?>

        <?php else: ?>

          <div class="lesson-overlay">
            <div class="lesson-modal">
              <h3>Lesson Not Created</h3>

              <?php if ($canManage): ?>
                <button class="create-btn" onclick="openCreateLesson()">Create Lesson</button>
              <?php endif; ?>

            </div>
          </div>

        <?php endif; ?>
      </div>

      <!-- ====================================== -->
      <!--            COURSE CONTENT              -->
      <!-- ====================================== -->
      <div class="learning-section">
        <h2 class="section-title"><i class="fa-solid fa-fire"></i> Course Content</h2>

        <div class="course-content-grid">

          <?php if (!empty($contents)): ?>
            <?php foreach ($contents as $c): ?>

              <div class="course-card" style="position:relative; cursor:pointer;"
                onclick="<?php if ($canAccess): ?>goToContent(<?= $c['lesson_id'] ?>)<?php endif; ?>">

                <?php if (!$canAccess): ?>
                  <!-- LOCKED OVERLAY (GRADIENT + BLUR + PADLOCK) -->
                  <div class="locked-overlay"
                    style="
                            position:absolute; inset:0;
                            background:rgba(0,0,0,0.45);
                            backdrop-filter:blur(6px);
                            display:flex; flex-direction:column;
                            align-items:center; justify-content:center;
                            color:white; font-size:18px; border-radius:12px;">
                    <i class="fa-solid fa-lock" style="font-size:32px; margin-bottom:8px;"></i>
                    <span>Buy course to see</span>
                  </div>
                <?php endif; ?>

                <div class="card-number">
                  <i class="fa-solid fa-fire"></i>
                </div>

                <h3 class="card-title"><?= htmlspecialchars($c['lesson_title']) ?></h3>
                <p class="card-subtitle"><?= htmlspecialchars($c['lesson_description']) ?></p>

                <span class="card-badge badge-watch">watch</span>

                <?php if ($canManage): ?>
                  <div class="content-actions" style="z-index:20;">
                    <button class="content-edit-btn"
                      onclick="event.stopPropagation(); openEditContent(<?= htmlspecialchars(json_encode($c)) ?>)">
                      <i class="fa-solid fa-pen"></i>
                    </button>

                    <a class="content-delete-btn"
                      href="../controllers/deleteCourseContent.php?lesson_id=<?= $c['lesson_id'] ?>&course_id=<?= $course_id ?>"
                      onclick="event.stopPropagation(); return confirm('Delete this content?')">
                      <i class="fa-solid fa-trash"></i>
                    </a>
                  </div>
                <?php endif; ?>

              </div>

            <?php endforeach; ?>
          <?php else: ?>
            <p>No content added yet.</p>
          <?php endif; ?>

        </div>
      </div>

    </div>
  </div>

  <script>
    function goToContent(id) {
      window.location.href = "insideCardContent.php?id=" + id;
    }
  </script>

  <!--            MODALS              -->

  <!-- CREATE LESSON -->
  <?php if ($canManage): ?>
    <div id="lessonModal" class="form-overlay hidden">
      <div class="form-modal">
        <h2>Create Lesson</h2>

        <form action="../controllers/createCourseLesson.php" method="POST">
          <input type="hidden" name="course_id" value="<?= $course_id ?>">

          <label>Long Description</label>
          <textarea name="long_description" required></textarea>

          <label>What You Will Learn</label>
          <textarea name="what_you_learn" required></textarea>

          <!-- NEW: Schedule Day -->
          <label>Hari</label>
          <select name="schedule_day" required>
            <option value="">-- Pilih Hari --</option>
            <option value="Senin">Senin</option>
            <option value="Selasa">Selasa</option>
            <option value="Rabu">Rabu</option>
            <option value="Kamis">Kamis</option>
            <option value="Jumat">Jumat</option>
            <option value="Sabtu">Sabtu</option>
            <option value="Minggu">Minggu</option>
          </select>

          <!-- NEW: Schedule Time -->
          <label>Waktu Mulai</label>
          <input type="text" name="schedule_start" id="start_time" placeholder="14:00" required>

          <label>Waktu Selesai</label>
          <input type="text" id="end_time" name="schedule_end" placeholder="16:00" required>

          <!-- Hidden untuk gabungan -->
          <input type="hidden" name="schedule_time" id="schedule_time">

          <div class="form-buttons">
            <button type="button" class="cancel-btn" onclick="closeLessonModal()">Cancel</button>
            <button type="submit" class="submit-btn">Save</button>
          </div>
        </form>
      </div>
    </div>
  <?php endif; ?>

  <!-- EDIT LESSON -->
  <?php if ($canManage): ?>
    <div id="editLessonModal" class="form-overlay hidden">
      <div class="form-modal">
        <h2>Edit Lesson</h2>

        <form action="../controllers/editCourseLesson.php" method="POST">
          <input type="hidden" name="course_id" value="<?= $course_id ?>">

          <label>Long Description</label>
          <textarea name="long_description" required><?= htmlspecialchars($lessons['long_description'] ?? '') ?></textarea>

          <label>What You Will Learn</label>
          <textarea name="what_you_learn" required><?= htmlspecialchars($lessons['what_you_learn'] ?? '') ?></textarea>

          <!-- NEW: Schedule Day -->
          <label>Hari</label>
          <select name="schedule_day" required>
            <?php $day = $lessons['schedule_day'] ?? ''; ?>
            <option value="Senin" <?= $day == 'Senin' ? 'selected' : '' ?>>Senin</option>
            <option value="Selasa" <?= $day == 'Selasa' ? 'selected' : '' ?>>Selasa</option>
            <option value="Rabu" <?= $day == 'Rabu' ? 'selected' : '' ?>>Rabu</option>
            <option value="Kamis" <?= $day == 'Kamis' ? 'selected' : '' ?>>Kamis</option>
            <option value="Jumat" <?= $day == 'Jumat' ? 'selected' : '' ?>>Jumat</option>
            <option value="Sabtu" <?= $day == 'Sabtu' ? 'selected' : '' ?>>Sabtu</option>
            <option value="Minggu" <?= $day == 'Minggu' ? 'selected' : '' ?>>Minggu</option>
          </select>

          <!-- NEW: Schedule Time -->
          <label>Waktu Mulai</label>
          <input type="text" id="edit_schedule_start" name="schedule_start"
            value="<?= $start ?>" required>

          <label>Waktu Selesai</label>
          <input type="text" id="edit_schedule_end" name="schedule_end"
            value="<?= $end ?>" required>

          <!-- Field final yang dikirim -->
          <input type="hidden" name="schedule_time" id="edit_schedule_time"
            value="<?= htmlspecialchars($lessons['schedule_time']) ?>">

          <div class="form-buttons">
            <button type="button" class="cancel-btn" onclick="closeEditLesson()">Cancel</button>
            <button type="submit" class="submit-btn">Save Changes</button>
          </div>

        </form>
      </div>
    </div>
  <?php endif; ?>

  <script>
    function openCreateLesson() {
      document.getElementById("lessonModal").classList.remove("hidden");
    }

    function closeLessonModal() {
      document.getElementById("lessonModal").classList.add("hidden");
    }

    function openEditLesson() {
      document.getElementById("editLessonModal").classList.remove("hidden");
    }

    function closeEditLesson() {
      document.getElementById("editLessonModal").classList.add("hidden");
    }
  </script>

  <!-- EDIT CONTENT -->
  <?php if ($canManage): ?>
    <div id="editContentModal" class="form-overlay hidden">
      <div class="form-modal">
        <h2>Edit Content</h2>

        <form action="../controllers/updateCourseContent.php" method="POST">
          <input type="hidden" name="lesson_id" id="edit_lesson_id">
          <input type="hidden" name="course_id" value="<?= $course_id ?>">

          <label>Lesson Title</label>
          <input type="text" name="lesson_title" id="edit_lesson_title" required>

          <label>Description</label>
          <textarea name="lesson_description" id="edit_lesson_description" required></textarea>

          <label>Lesson Materi</label>
          <textarea name="lesson_material" id="edit_lesson_material" required></textarea>

          <label>Video URL</label>
          <input type="text" name="video_url" id="edit_video_url">

          <label>Order Number</label>
          <input type="number" name="order_no" id="edit_order_no">

          <div class="form-buttons">
            <button type="button" class="cancel-btn" onclick="closeEditContent()">Cancel</button>
            <button type="submit" class="submit-btn">Save</button>
          </div>
        </form>
      </div>
    </div>
  <?php endif; ?>

  <script>
    function openEditContent(data) {
      document.getElementById("editContentModal").classList.remove("hidden");

      document.getElementById("edit_lesson_id").value = data.lesson_id;
      document.getElementById("edit_lesson_title").value = data.lesson_title;
      document.getElementById("edit_lesson_description").value = data.lesson_description;
      document.getElementById("edit_lesson_material").value = data.lesson_material;
      document.getElementById("edit_video_url").value = data.video_url ?? "";
      document.getElementById("edit_order_no").value = data.order_no ?? 1;
    }

    function closeEditContent() {
      document.getElementById("editContentModal").classList.add("hidden");
    }
  </script>

  <!-- CREATE CONTENT -->
  <?php if ($canManage): ?>
    <div id="createContentModal" class="form-overlay hidden">
      <div class="form-modal">
        <h2>Create New Content</h2>

        <form action="../controllers/createCourseContent.php" method="POST">
          <input type="hidden" name="course_id" value="<?= $course_id ?>">

          <label>Lesson Title</label>
          <input type="text" name="lesson_title" required>

          <label>Description</label>
          <textarea name="lesson_description" required></textarea>

          <label>Lesson Materi</label>
          <textarea name="lesson_material" required></textarea>

          <label>Video Course</label>
          <input type="text" name="video_url" required>

          <label>Order Number</label>
          <input type="number" name="order_no" value="1" required>

          <div class="form-buttons">
            <button type="button" class="cancel-btn" onclick="closeCreateContent()">Cancel</button>
            <button type="submit" class="submit-btn">Save</button>
          </div>

        </form>
      </div>
    </div>
  <?php endif; ?>

  <script>
    function openCreateContent() {
      document.getElementById("createContentModal").classList.remove("hidden");
    }

    function closeCreateContent() {
      document.getElementById("createContentModal").classList.add("hidden");
    }
  </script>

  <!-- CREATE CONTENT BUTTON -->
  <?php if ($canManage): ?>
    <button class="create-content-btn" onclick="openCreateContent()">
      + Add New Content
    </button>
  <?php endif; ?>

  <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
  <script>
    // ------------------------------
    //  UPDATE UNTUK EDIT LESSON
    // ------------------------------
    function updateEditSchedule() {
      let start = document.getElementById("edit_schedule_start").value;
      let end = document.getElementById("edit_schedule_end").value;

      if (start && end) {
        document.getElementById("edit_schedule_time").value = `${start} - ${end}`;
      }
    }

    // ------------------------------
    //  UPDATE UNTUK CREATE LESSON
    // ------------------------------
    function updateCreateSchedule() {
      let start = document.getElementById("create_schedule_start").value;
      let end = document.getElementById("create_schedule_end").value;

      if (start && end) {
        document.getElementById("create_schedule_time").value = `${start} - ${end}`;
      }
    }

    // ------------------------------
    //  OPTIONAL: FLATPICKR WAKTU
    // ------------------------------
    // Pastikan kamu sudah menambahkan CDN:
    // <script src="https://cdn.jsdelivr.net/npm/flatpickr">
    //
    document.addEventListener("DOMContentLoaded", function() {

      if (window.flatpickr) {

        // EDIT — time picker
        flatpickr("#edit_schedule_start", {
          enableTime: true,
          noCalendar: true,
          dateFormat: "H:i",
          time_24hr: true,
          onChange: updateEditSchedule
        });

        flatpickr("#edit_schedule_end", {
          enableTime: true,
          noCalendar: true,
          dateFormat: "H:i",
          time_24hr: true,
          onChange: updateEditSchedule
        });

        // CREATE — time picker
        flatpickr("#create_schedule_start", {
          enableTime: true,
          noCalendar: true,
          dateFormat: "H:i",
          time_24hr: true,
          onChange: updateCreateSchedule
        });

        flatpickr("#create_schedule_end", {
          enableTime: true,
          noCalendar: true,
          dateFormat: "H:i",
          time_24hr: true,
          onChange: updateCreateSchedule
        });
      }
    });
  </script>
  <script>
    function updateSchedule() {
      let start = document.getElementById("start_time").value;
      let end = document.getElementById("end_time").value;

      if (start && end) {
        document.getElementById("schedule_time").value = start + " - " + end;
      }
    }

    document.getElementById("start_time").addEventListener("change", updateSchedule);
    document.getElementById("end_time").addEventListener("change", updateSchedule);
  </script>

  <?php renderFooter(); ?>

</body>

</html>
