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
  public function getEnrolledCourses($user_id)
  {
    $q = $this->db->prepare("
      SELECT c.*
      FROM enrolled_courses ec
      JOIN courses c ON ec.course_id = c.course_id
      WHERE ec.user_id = ?
      ORDER BY ec.enroll_id DESC
  ");
    $q->execute([$user_id]);
    return $q->fetchAll(PDO::FETCH_ASSOC);
  }
  public function getStudentCourses($userId)
  {
    $query = $this->db->prepare("
        SELECT c.*
        FROM enrolled_courses e
        JOIN courses c ON e.course_id = c.course_id
        WHERE e.user_id = ?
        ORDER BY e.enroll_id DESC
    ");
    $query->execute([$userId]);
    return $query->fetchAll(PDO::FETCH_ASSOC);
  }
  public function getStudentSchedule($userId)
  {
    $query = $this->db->prepare("
        SELECT 
            c.course_id,
            c.title,
            l.schedule_day,
            l.schedule_time,
            (SELECT username FROM users WHERE id = c.teacher_id LIMIT 1) AS teacher_name
        FROM enrolled_courses e
        JOIN courses c ON e.course_id = c.course_id
        LEFT JOIN course_lessons l ON l.course_id = c.course_id
        WHERE e.user_id = ?
        ORDER BY FIELD(l.schedule_day, 'Senin','Selasa','Rabu','Kamis','Jumat','Sabtu','Minggu')
    ");

    $query->execute([$userId]);
    return $query->fetchAll(PDO::FETCH_ASSOC);
  }
}
