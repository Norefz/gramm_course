<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
require_once __DIR__ . "/../autoload.php";


$data = new courseModel();
$courses = $data->selectCourse();
$no = 1;

echo "<table border='1'>";
echo "<tr>";
echo "<td> NO. </td>";
echo "<td>Course ID</td>";
echo "<td>Teacher Name</td>";
echo "<td>Title</td>";
echo "<td>Thumbnail</td>";
echo "<td>Description</td>";
echo "<td>Action</td>";
echo "</tr>";

foreach ($courses as $c) {
  echo "<tr>";
  echo "<td>" . $no . "</td>";
  echo "<td>" . $c["course_id"] . "</td>";
  echo "<td>" . $c["teacher_name"] . "</td>";
  echo "<td>" . $c["title"] . "</td>";
  echo "<td>" . $c["thumbnail"] . "</td>";
  echo "<td>" . $c["description"] . "</td>";
  echo "<td><a href='course_edit.php?id=" . $c['course_id'] . "'>Edit</a> | 
          <a href='../controllers/course_delete.php?id=" . $c['course_id'] . "'>Delete</a></td>";
  $no++;
  echo "</tr>";
}

echo "</table>";
