<?php
require_once __DIR__ . "/../autoload.php";

if (!isset($_GET['lesson_id']) || !isset($_GET['course_id'])) {
  die("Invalid request");
}

$model = new courseContentModel();
$model->deleteContent($_GET['lesson_id']);

header("Location: ../views/insidecourse.php?id=" . $_GET["course_id"]);
exit;
