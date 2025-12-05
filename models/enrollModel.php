<?php
require_once __DIR__ . "/../autoload.php";

class enrollModel extends Connection
{
  // CEK apakah student sudah membeli course
  public function isEnrolled($user_id, $course_id)
  {
    $q = $this->db->prepare("
            SELECT enroll_id 
            FROM enrolled_courses 
            WHERE user_id = ? AND course_id = ?
        ");
    $q->execute([$user_id, $course_id]);

    return $q->fetch(PDO::FETCH_ASSOC) ? true : false;
  }

  // INSERT pembelian baru
  public function enroll($user_id, $course_id)
  {
    $q = $this->db->prepare("
            INSERT INTO enrolled_courses (user_id, course_id)
            VALUES (?, ?)
        ");

    return $q->execute([$user_id, $course_id]);
  }
  public function countStudents($course_id)
  {
    $sql = "SELECT COUNT(*) AS total FROM enrolled_courses WHERE course_id = ?";
    $stmt = $this->db->prepare($sql);
    $stmt->execute([$course_id]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    return $row ? intval($row['total']) : 0;
  }
  public function countStudentsByCourse($courseId)
  {
    $q = $this->db->prepare("
        SELECT COUNT(*) as total
        FROM enrollments
        WHERE course_id = ?
    ");
    $q->execute([$courseId]);
    return $q->fetch(PDO::FETCH_ASSOC)['total'];
  }
}
