<?php
session_start();
require_once __DIR__ . "/../autoload.php";

if (!isset($_SESSION['user'])) die("Unauthorized");
if (!isset($_GET['id'])) die("Missing course ID");

$user_id = $_SESSION['user']['id'];
$course_id = $_GET['id'];

$enroll = new EnrollModel();

// kalau sudah beli → redirect langsung
if ($enroll->isEnrolled($user_id, $course_id)) {
  header("Location: ../views/insidecourse.php?id=" . $course_id);
  exit;
}

// insert pembelian
$enroll->enroll($user_id, $course_id);

// redirect ke course
header("Location: ../views/insidecourse.php?id=" . $course_id);
exit;
