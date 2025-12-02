<?php
require_once __DIR__ . "/../autoload.php";

$model = new courseContentModel();
$model->deleteContent($_GET["id"]);

header("Location: ../views/insidecourse.php?id=" . $_GET["course_id"]);
exit;
