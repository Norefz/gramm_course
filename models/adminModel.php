<?php
require_once __DIR__ . "/../config/Connection.php";

class adminModel extends Connection
{
  public function countUsers()
  {
    $q = $this->db->query("SELECT COUNT(*) FROM users");
    return $q->fetchColumn();
  }

  public function countTeachers()
  {
    $q = $this->db->query("SELECT COUNT(*) FROM teachers");
    return $q->fetchColumn();
  }

  public function countStudents()
  {
    $q = $this->db->query("SELECT COUNT(*) FROM users WHERE role='student'");
    return $q->fetchColumn();
  }

  public function countCourses()
  {
    $q = $this->db->query("SELECT COUNT(*) FROM courses");
    return $q->fetchColumn();
  }

  public function countEnrollments()
  {
    $q = $this->db->query("SELECT COUNT(*) FROM enrolled_courses");
    return $q->fetchColumn();
  }

  public function getStudentEnrollments()
  {
    $sql = "
            SELECT 
                ec.enroll_id,
                u.username AS student_name,
                c.title AS course_title,
                tu.username AS teacher_name,
                ec.purchase_date
            FROM enrolled_courses ec
            JOIN users u ON ec.user_id = u.id
            JOIN courses c ON ec.course_id = c.course_id
            LEFT JOIN teachers t ON c.teacher_id = t.teacher_id
            LEFT JOIN users tu ON t.user_id = tu.id
            ORDER BY ec.enroll_id DESC
        ";

    return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
  }

  public function getTeachingSchedule()
  {
    $sql = "
            SELECT 
                c.title AS course_title,
                u.username AS teacher_name,
                l.schedule_day,
                l.schedule_time,
                (SELECT COUNT(*) FROM enrolled_courses ec WHERE ec.course_id = c.course_id) AS student_count
            FROM courses c
            LEFT JOIN course_lessons l ON l.course_id = c.course_id
            LEFT JOIN teachers t ON c.teacher_id = t.teacher_id
            LEFT JOIN users u ON t.user_id = u.id
            WHERE l.schedule_day IS NOT NULL
            ORDER BY FIELD(l.schedule_day,'Senin','Selasa','Rabu','Kamis','Jumat','Sabtu','Minggu')
        ";

    return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
  }

  public function getAllCourses()
  {
    return $this->db->query("SELECT * FROM courses ORDER BY created_at DESC")
      ->fetchAll(PDO::FETCH_ASSOC);
  }
}
