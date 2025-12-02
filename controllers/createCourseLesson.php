<?php
require_once __DIR__ . "/../autoload.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  die("Invalid access");
}

$course_id = $_POST['course_id'];
$long_description = $_POST['long_description'];
$what_you_learn = $_POST['what_you_learn'];
$schedule = $_POST['schedule'];

$model = new courseLessonModel();

$model->insertLesson([
  "course_id" => $course_id,
  "long_description" => $long_description,
  "what_you_learn" => $what_you_learn,
  "schedule" => $schedule
]);

header("Location: ../views/insidecourse.php?id=" . $course_id);
exit;
