<?php
$lessonModel = new courseLessonModel();

$lessonModel->insertLesson([
  'course_id' => $_POST['course_id'],
  'long_description' => $_POST['long_description'],
  'what_you_learn' => $_POST['what_you_learn'],
  'schedule' => $_POST['schedule']
]);
