<?php
require_once __DIR__ . "/../autoload.php";

class courseContentModel extends Connection
{
  // Ambil semua content berdasarkan course
  public function getContentsByCourse($course_id)
  {
    $query = $this->db->prepare("
            SELECT *
            FROM course_contents
            WHERE course_id = ?
            ORDER BY order_no ASC
        ");
    $query->execute([$course_id]);
    return $query->fetchAll(PDO::FETCH_ASSOC);
  }

  // Insert
  public function insertContent($data)
  {
    $query = $this->db->prepare("
            INSERT INTO course_contents (course_id, lesson_title, lesson_description, lesson_material, video_url, order_no)
            VALUES (?, ?, ?, ?, ?,?)
        ");

    return $query->execute([
      $data["course_id"],
      $data["lesson_title"],
      $data["lesson_description"],
      $data["lesson_material"],
      $data["video_url"],
      $data["order_no"],
    ]);
  }

  // Update
  public function updateContent($data)
  {
    $query = $this->db->prepare("
            UPDATE course_contents
            SET lesson_title = ?, lesson_description = ?, lesson_material=?, video_url = ?, order_no = ?
            WHERE lesson_id = ?
        ");

    return $query->execute([
      $data["lesson_title"],
      $data["lesson_description"],
      $data["lesson_material"],
      $data["video_url"],
      $data["order_no"],
      $data["lesson_id"],
    ]);
  }

  // Delete
  public function deleteContent($id)
  {
    $query = $this->db->prepare("DELETE FROM course_contents WHERE lesson_id = ?");
    return $query->execute([$id]);
  }

  public function getContentById($lesson_id)
  {
    $sql = "SELECT * FROM course_contents WHERE lesson_id = ?";
    $stmt = $this->db->prepare($sql);
    $stmt->execute([$lesson_id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
  }
}
