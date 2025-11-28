<?php
require_once __DIR__ . '/../autoload.php';

$id = $_GET['id'];

$course = new courseModel();
$data = $course->selectCourseById($id);

$teacherModel = new teacherModel();
$teachers = $teacherModel->getAllTeachers();
?>

<h2>Edit Course</h2>

<form action="../controllers/course_update.php" method="POST">

  <input type="hidden" name="course_id" value="<?= $data['course_id'] ?>">

  <label>Teacher:</label><br>
  <select name="teacher_id">
    <option value="">-- No Teacher / Pending --</option>

    <?php foreach ($teachers as $t): ?>
      <option value="<?= $t['teacher_id'] ?>"
        <?php if ($t['teacher_id'] == $data['teacher_id']) echo 'selected'; ?>>
        <?= $t['teacher_id'] ?> - <?= $t['username'] ?>
      </option>
    <?php endforeach; ?>
  </select>

  <br><br>

  <label>Title:</label><br>
  <input type="text" name="title" value="<?= $data['title'] ?>"><br><br>

  <label>Thumbnail:</label><br>
  <input type="text" name="thumbnail" value="<?= $data['thumbnail'] ?>"><br><br>

  <label>Description:</label><br>
  <textarea name="description"><?= $data['description'] ?></textarea><br><br>

  <button type="submit">Update</button>
</form>
