<?php

class CourseLessonModel extends Connection
{
  // Ambil semua lesson untuk 1 course
  public function getLessonsByCourse($course_id)
  {
    $sql = "SELECT * FROM course_lessons WHERE course_id = ? ORDER BY lesson_id ASC";
    $stmt = $this->db->prepare($sql);
    $stmt->execute([$course_id]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
  }

  // Tambah lesson baru
  public function createLesson($data)
  {
    $sql = "INSERT INTO course_lessons (course_id, title) 
                VALUES (:course_id, :title)";
    $stmt = $this->db->prepare($sql);
    return $stmt->execute($data);
  }

  // Update lesson (edit judul)
  public function updateLesson($lesson_id, $title)
  {
    $sql = "UPDATE course_lessons 
                SET title = :title 
                WHERE lesson_id = :lesson_id";
    $stmt = $this->db->prepare($sql);
    return $stmt->execute([
      ':title' => $title,
      ':lesson_id' => $lesson_id
    ]);
  }

  // Hapus lesson
  public function deleteLesson($lesson_id)
  {
    $sql = "DELETE FROM course_lessons WHERE lesson_id = ?";
    $stmt = $this->db->prepare($sql);
    return $stmt->execute([$lesson_id]);
  }
}
