<?php
session_start();

require_once "../models/enrollModel.php";
require_once "../models/courseModel.php";

// ====================================
// VALIDASI LOGIN
// ====================================
if (!isset($_SESSION["user"])) {
  die("Unauthorized. Please login.");
}

$userId = $_SESSION["user"]["id"];
$role   = $_SESSION["user"]["role"];

if ($role !== "student") {
  die("Only students can purchase courses.");
}

// ====================================
// VALIDASI POST
// ====================================
if (!isset($_POST["course_id"]) || !isset($_POST["payment_method"])) {
  die("Missing required POST data.");
}

$course_id = intval($_POST["course_id"]);
$payment_method = $_POST["payment_method"];

// ====================================
// CEK COURSE ADA ATAU TIDAK
// ====================================
$courseModel = new courseModel();
$course = $courseModel->selectCourseById($course_id);

if (!$course) {
  die("Course not found.");
}

// ====================================
// CEK SUDAH BELI BELUM
// ====================================
$enrollModel = new enrollModel();

if ($enrollModel->isEnrolled($userId, $course_id)) {

  // Redirect ke receipt (bawa transaction ID baru)
  $trx = "TRX-" . date("YmdHis");

  header("Location: ../views/receipt.php?course_id={$course_id}&status=already&trx={$trx}");
  exit;
}

// ====================================
// SIMPAN PEMBELIAN (INSERT ENROLL)
// ====================================
$success = $enrollModel->enroll($userId, $course_id);

if (!$success) {
  die("Failed to process payment.");
}

// ====================================
// GENERATE TRANSACTION ID
// ====================================
$trx_id = "TRX-" . date("YmdHis");

// ====================================
// REDIRECT KE RECEIPT.PHP
// ====================================
header("Location: ../views/receipt.php?course_id={$course_id}&status=success&trx={$trx_id}");
exit;
