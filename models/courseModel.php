<?php

require_once __DIR__ . "/../autoload.php";

class courseModel extends Connection
{
  public function selectCourse()
  {
    $query = $this->db->prepare("
        SELECT c.*, t.expertise, u.username as teacher_name
        FROM courses c
        LEFT JOIN teachers t ON c.teacher_id = t.teacher_id
        LEFT JOIN users u ON t.user_id = u.id
        ORDER BY c.course_id DESC
        ");
    $query->execute();
    return  $query->fetchAll(PDO::FETCH_ASSOC);
  }

  public function selectCourseById($id)
  {
    $query = $this->db->prepare("
        SELECT c.*, t.expertise, u.username as teacher_name
        FROM courses c
        LEFT JOIN teachers t ON c.teacher_id = t.teacher_id
        LEFT JOIN users u ON t.user_id = u.id
        WHERE c.course_id = ?
    ");
    $query->execute([$id]);
    return $query->fetch(PDO::FETCH_ASSOC);
  }


  public function insertCourse($data)
  {

    $query = $this->db->prepare("
INSERT INTO courses (teacher_id, title, rating, thumbnail,  description, tags, prices)
VALUES(?,?,?,?,?,?,?)
");

    return $query->execute([
      $data['teacher_id'],
      $data['title'],
      $data['rating'],
      $data['thumbnail'],
      $data['description'],
      $data['tags'],
      $data['prices']
    ]);
  }


  public function updateCourse($id, $data)
  {
    $query = $this->db->prepare("
        UPDATE courses 
        SET teacher_id = ?, 
            title = ?, 
            rating = ?, 
            thumbnail = ?, 
            description = ?, 
            prices = ?,
            tags = ?
        WHERE course_id = ?
    ");

    return $query->execute([
      $data['teacher_id'],
      $data['title'],
      $data['rating'],
      $data['thumbnail'],
      $data['description'],
      $data['prices'],
      $data['tags'],
      $id
    ]);
  }


  public function deleteCourse($id)
  {
    $query = $this->db->prepare("DELETE FROM courses WHERE course_id = ?");
    return $query->execute([$id]);
  }
  public function getCoursesByTeacher($teacherId)
  {
    $sql = "SELECT * FROM courses WHERE teacher_id = ?";
    $stmt = $this->db->prepare($sql);
    $stmt->execute([$teacherId]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
  }
  public function getCoursesByTeacherId($teacherId)
  {
    $query = $this->db->prepare("
        SELECT 
            course_id,
            teacher_id,
            title,
            rating,
            thumbnail,
            description,
            tags,
            prices
        FROM courses
        WHERE teacher_id = ?
        ORDER BY course_id DESC
    ");

    $query->execute([$teacherId]);
    return $query->fetchAll(PDO::FETCH_ASSOC);
  }
}
// Inside Course
