<?php

require_once __DIR__ . '/../autoload.php';

$data = [
  'teacher_id' => $_POST['teacher_id'],
  'title' => $_POST['title'],
  'rating' => $_POST['rating'],
  'thumbnail' => $_POST['thumbnail'],
  'description' => $_POST['description'],
  'tags' => $_POST['tags'],
  'prices' => $_POST['prices']
];
$course = new courseModel();
$course->insertCourse($data);
header('Location: ../views/viewCourse.php');
exit;
