<?php
session_start();

require_once __DIR__ . "/../models/courseModel.php";
require_once __DIR__ . "/../models/teacherModel.php";
require_once __DIR__ . "/utils/navbar.php";
require_once __DIR__ . "/utils/footer.php";
require_once __DIR__ . "/../config/error.php";

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// =============================
// VALIDASI PARAMETER
// =============================
if (!isset($_GET["course_id"])) {
  die("Missing course_id");
}

$course_id = intval($_GET["course_id"]);
$status = $_GET["status"] ?? "success";

// generate trx id kalau tidak ada
$trx_id = $_GET["trx"] ?? ("TRX-" . time());

// =============================
// LOAD DATA COURSE
// =============================
$courseModel = new courseModel();
$teacherModel = new teacherModel();

$course = $courseModel->selectCourseById($course_id);
if (!$course) die("Course not found.");

// FIX teacher model
$teacher = $teacherModel->getTeacherByUserId($course["teacher_id"]);

// =============================
// VIEW
// =============================
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <title>Struk Pembelian</title>
  <link rel="stylesheet" href="css/receipt.css">
</head>

<body>

  <?php renderNavbar("course"); ?>

  <div class="content-wrapper">
    <div class="receipt-container">

      <div class="receipt-header">
        <div class="success-icon">✓</div>
        <h1>Pembayaran Berhasil!</h1>
        <p>Terima kasih telah membeli course ini</p>
      </div>

      <div class="receipt-body">

        <div class="receipt-info">
          <div class="info-row">
            <span>No. Transaksi:</span>
            <span><?= $trx_id ?></span>
          </div>

          <div class="info-row">
            <span>Tanggal:</span>
            <span><?= date("d M Y H:i") ?> WIB</span>
          </div>

          <div class="info-row">
            <span>Status:</span>
            <span style="color:#10b981;font-weight:bold;">Lunas</span>
          </div>
        </div>

        <div class="course-details">
          <h3>Detail Course</h3>

          <div class="course-name"><?= htmlspecialchars($course["title"]) ?></div>
          <div class="course-instructor">👤 Instruktur: <?= htmlspecialchars($course["teacher_name"]) ?></div>
          <div class="course-schedule">📅 Jadwal: <?= htmlspecialchars($course["schedule"] ?? "Tidak ada") ?></div>

          <div class="course-price" style="margin-top:10px;font-size:16px;font-weight:700;">
            Rp <?= number_format($course["prices"], 0, ',', '.') ?>
          </div>
        </div>

        <div class="price-breakdown">
          <div class="info-row">
            <span>Total:</span>
            <span>Rp <?= number_format($course["prices"], 0, ',', '.') ?></span>
          </div>
        </div>

        <div class="action-buttons">
          <button class="btn btn-secondary" onclick="window.print()">🖨 Cetak Struk</button>
          <button class="btn btn-primary"
            onclick="window.location.href='insidecourse.php?id=<?= $course_id ?>'">
            📚 Akses Course
          </button>
        </div>

      </div>

      <div class="receipt-footer">
        Email konfirmasi telah dikirim.<br>
        Terima kasih telah belajar di GramCourse!
      </div>

    </div>
  </div>

  <?php renderFooter(); ?>
</body>

</html>
