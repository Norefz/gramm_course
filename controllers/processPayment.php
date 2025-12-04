<?php
require_once __DIR__ . "/../autoload.php";
require_once "../models/enrollModel.php";

session_start();

if (!isset($_SESSION["user"])) {
  die("Unauthorized.");
}

if (!isset($_GET["course_id"])) {
  die("Missing course id.");
}

$userId = $_SESSION["user"]["id"];
$courseId = intval($_GET["course_id"]);

$enroll = new enrollModel();

// Cek apakah sudah pernah beli
if (!$enroll->isEnrolled($userId, $courseId)) {
  $enroll->enroll($userId, $courseId);
}

header("Location: ../views/insidecourse.php?id=" . $courseId);
exit;
