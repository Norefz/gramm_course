<?php
session_start();

// ===============================
// MANUAL REQUIRE
// ===============================
require_once "../config/Connection.php";
require_once "../config/error.php";
require_once "../autoload.php";


// ===============================
// CEK ROLE ADMIN
// ===============================
if (!isset($_SESSION["user"]) || $_SESSION["user"]["role"] !== "admin") {
  die("Unauthorized");
}

// ===============================
// LOAD MODEL
// ===============================
$model = new adminModel();

// ===============================
// AMBIL DATA
// ===============================
$totalUsers       = $model->countUsers();
$totalTeachers    = $model->countTeachers();
$totalStudents    = $model->countStudents();
$totalCourses     = $model->countCourses();
$totalEnrollments = $model->countEnrollments();

$allEnrollments   = $model->getStudentEnrollments();
$teacherSchedules = $model->getTeachingSchedule();
$allCourses       = $model->getAllCourses();

// ===============================
// LOAD VIEW
// ===============================
require_once "../views/myadmin.php";
