<?php
session_start();

require_once __DIR__ . '/../models/AdminModel.php';

if (!isset($_SESSION["user"]) || $_SESSION["user"]["role"] !== "admin") {
  die("Unauthorized access.");
}

$adminModel = new AdminModel();

/** Dashboard stats */
$totalUsers        = $adminModel->getTotalUsers();
$totalTeachers     = $adminModel->getTotalTeachers();
$totalStudents     = $adminModel->getTotalStudents();
$totalCourses      = $adminModel->getTotalCourses();
$totalEnrollments  = $adminModel->getTotalEnrollments();

/** Table data */
$allEnrollments    = $adminModel->getAllEnrollments();
$teacherSchedules  = $adminModel->getAllTeacherSchedules();
$allCourses        = $adminModel->getAllCourses();

/** Render the view */
include "../views/myadmin.php";
