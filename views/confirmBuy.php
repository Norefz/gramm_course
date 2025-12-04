<?php
require_once __DIR__ . "/../autoload.php";
require_once "utils/navbar.php";
require_once "utils/footer.php";

require_once "../models/courseModel.php";
require_once "../models/teacherModel.php";
require_once "../models/courseLessonModel.php";

if (!isset($_GET['course_id'])) {
  die("Missing course_id.");
}

$course_id = intval($_GET['course_id']);

$courseModel  = new courseModel();
$teacherModel = new teacherModel();
$lessonModel  = new courseLessonModel();

$course = $courseModel->selectCourseById($course_id);
if (!$course) die("Course not found.");

$teacher = $teacherModel->getTeacherByTeacherId($course['teacher_id'] ?? null);

// ambil schedule dari lesson
$lesson = $lessonModel->getLessonByCourseId($course_id);

$instructorName = $teacher['username'] ?? $course['teacher_name'] ?? 'teacher';
$schedule = $lesson['schedule'] ?? "Tidak ada";

$price = intval($course['prices'] ?? 0);
$formattedPrice = "Rp " . number_format($price, 0, ",", ".");

?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Konfirmasi Pembayaran</title>

  <link rel="stylesheet" href="css/navbar.css">
  <link rel="stylesheet" href="css/footer.css">
  <link rel="stylesheet" href="css/confirmbuy.css">
</head>

<body>

  <?php renderNavbar("course"); ?>

  <div class="content-wrapper">
    <div class="confirmation-container">

      <div class="confirmation-header">
        <h1>Konfirmasi Pembayaran</h1>
        <p>Periksa kembali detail pembelian Anda</p>
      </div>

      <div class="confirmation-body">

        <form method="POST" action="../controllers/processPayment.php" id="confirmForm">

          <input type="hidden" name="course_id" value="<?= $course_id ?>">
          <input type="hidden" name="price" value="<?= $price ?>">
          <input type="hidden" name="payment_method" id="paymentMethod">

          <!-- DETAIL COURSE -->
          <div class="course-info">
            <h3>Detail Course</h3>

            <div class="course-detail">
              <span class="icon">📚</span>
              <strong><?= htmlspecialchars($course['title']) ?></strong>
            </div>

            <div class="course-detail">
              <span class="icon">👤</span>
              Instruktur: <?= htmlspecialchars($instructorName) ?>
            </div>

            <div class="course-detail">
              <span class="icon">📅</span>
              Jadwal: <?= htmlspecialchars($schedule) ?>
            </div>
          </div>

          <!-- RINCIAN HARGA -->
          <div class="price-section">
            <h3>Rincian Harga</h3>

            <div class="price-row">
              <span>Harga Course</span>
              <span><?= $formattedPrice ?></span>
            </div>

            <div class="price-row total">
              <span>Total Pembayaran</span>
              <span><?= $formattedPrice ?></span>
            </div>
          </div>

          <!-- METODE PEMBAYARAN -->
          <div class="payment-method">
            <h3>Metode Pembayaran</h3>

            <div class="payment-options">
              <div class="payment-option" onclick="selectPayment(this,'transfer')">🏦 Transfer Bank</div>
              <div class="payment-option" onclick="selectPayment(this,'ewallet')">💳 E-Wallet</div>
              <div class="payment-option" onclick="selectPayment(this,'qris')">📱 QRIS</div>
              <div class="payment-option" onclick="selectPayment(this,'va')">🏧 Virtual Account</div>
            </div>
          </div>

          <div class="terms-checkbox">
            <input type="checkbox" id="termsCheckbox" onchange="togglePayButton()">
            <label for="termsCheckbox">
              Saya menyetujui <a href="#">syarat dan ketentuan</a>
            </label>
          </div>

          <div class="action-buttons">
            <button type="button" onclick="history.back()" class="btn btn-secondary">← Kembali</button>
            <button type="submit" class="btn btn-primary" id="payButton" disabled>Bayar Sekarang</button>
          </div>

        </form>

      </div>
    </div>
  </div>

  <?php renderFooter(); ?>


  <script>
    let selectedPaymentMethod = null;

    function selectPayment(el, method) {
      document.querySelectorAll('.payment-option').forEach(e => e.classList.remove('selected'));
      el.classList.add('selected');
      selectedPaymentMethod = method;
      document.getElementById('paymentMethod').value = method;
      togglePayButton();
    }

    function togglePayButton() {
      const termsChecked = document.getElementById('termsCheckbox').checked;
      const payBtn = document.getElementById('payButton');
      payBtn.disabled = !(termsChecked && selectedPaymentMethod);
    }
  </script>

</body>

</html>
