<?php
require_once __DIR__ . "/../autoload.php";

if ($_SERVER['REQUEST_METHOD'] !== "POST") {
  die("Invalid Access");
}

$model = new courseContentModel();

$model->insertContent([
  "course_id"          => $_POST["course_id"],
  "lesson_title"       => $_POST["lesson_title"],
  "lesson_description" => $_POST["lesson_description"],
  "lesson_material" => $_POST["lesson_material"],
  "video_url"          => $_POST["video_url"],
  "order_no"           => $_POST["order_no"],
]);

header("Location: ../views/insidecourse.php?id=" . $_POST["course_id"]);
exit;
