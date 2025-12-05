<?php
require_once "../autoload.php";
require_once "../config/error.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
  die("Invalid request.");
}

$course_id = intval($_POST["course_id"]);
$long_description = $_POST["long_description"];
$what_you_learn = $_POST["what_you_learn"];
$schedule_day = $_POST["schedule_day"];
$schedule_time = $_POST["schedule_time"];

if (!$course_id || !$schedule_day || !$schedule_time) {
  die("Missing required fields.");
}

$lessonModel = new courseLessonModel();

$success = $LessonModel->insertLesson([
  "course_id"        => $course_id,
  "long_description" => $long_description,
  "what_you_learn"   => $what_you_learn,
  "schedule_day"     => $schedule_day,
  "schedule_time"    => $schedule_time
]);
if ($success) {
  header("Location: ../views/insidecourse.php?id=" . $course_id);
  exit;
}

die("Failed to create lesson.");
