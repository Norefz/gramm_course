<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
require_once __DIR__ . '/../autoload.php';

$id = $_POST['course_id'];

$data = [
  'teacher_id' => $_POST['teacher_id'],
  'title' => $_POST['title'],
  'rating' => $_POST['rating'],
  'thumbnail' => $_POST['thumbnail'],
  'description' => $_POST['description'],
  'prices' => $_POST['prices'],
  'tags' => $_POST['tags']
];

$course = new courseModel();
$course->updateCourse($id, $data);

header("Location:../views/viewCourse.php");
exit;
