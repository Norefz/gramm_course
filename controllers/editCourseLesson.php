<?php
$lessonModel = new courseLessonModel();

$lessonModel->updateLesson($_POST['lesson_id'], [
  'long_description' => $_POST['long_description'],
  'what_you_learn' => $_POST['what_you_learn'],
  'schedule' => $_POST['schedule']
]);
