<?php
require_once __DIR__ . '/../autoload.php';

$id = $_GET['id'];

$course = new courseModel();
$course->deleteCourse($id);

header("Location: ../views/viewCourse.php");
exit;
