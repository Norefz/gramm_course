<?php
require_once __DIR__ . '/../autoload.php';

$teacherModel = new teacherModel();
$teachers = $teacherModel->getAllTeachers();
?>

<h2>Tambah Course Baru</h2>

<form action="../controllers/course_store.php" method="POST">

  <label>Teacher:</label><br>
  <select name="teacher_id">
    <option value="">-- No Teacher / Pending Approval --</option>

    <?php foreach ($teachers as $t): ?>
      <option value="<?= $t['teacher_id'] ?>">
        <?= $t['teacher_id'] ?> - <?= $t['username'] ?>
      </option>
    <?php endforeach; ?>
  </select>
  <br><br>

  <label>Title:</label><br>
  <input type="text" name="title" required><br><br>

  <label>Thumbnail:</label><br>
  <input type="text" name="thumbnail" required><br><br>

  <label>Description:</label><br>
  <textarea name="description" required></textarea><br><br>

  <button type="submit">Save Course</button>
</form>
