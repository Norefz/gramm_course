<?php

require_once __DIR__ . "/../autoload.php";

class AdminModel extends Connection
{
  /** TOTAL COUNT SECTION **/
  public function getTotalUsers()
  {
    $q = $this->db->prepare("SELECT COUNT(*) AS total FROM users");
    $q->execute();
    return intval($q->fetch(PDO::FETCH_ASSOC)['total']);
  }

  public function getTotalTeachers()
  {
    $q = $this->db->prepare("SELECT COUNT(*) AS total FROM users WHERE role = 'teacher'");
    $q->execute();
    return intval($q->fetch(PDO::FETCH_ASSOC)['total']);
  }

  public function getTotalStudents()
  {
    $q = $this->db->prepare("SELECT COUNT(*) AS total FROM users WHERE role = 'student'");
    $q->execute();
    return intval($q->fetch(PDO::FETCH_ASSOC)['total']);
  }

  public function getTotalCourses()
  {
    $q = $this->db->prepare("SELECT COUNT(*) AS total FROM courses");
    $q->execute();
    return intval($q->fetch(PDO::FETCH_ASSOC)['total']);
  }

  public function getTotalEnrollments()
  {
    $q = $this->db->prepare("SELECT COUNT(*) AS total FROM enrolled_courses");
    $q->execute();
    return intval($q->fetch(PDO::FETCH_ASSOC)['total']);
  }

  /** ALL STUDENT ENROLLMENTS (BIG TABLE) **/
  public function getAllEnrollments()
  {
    $q = $this->db->prepare("
            SELECT 
                ec.enroll_id,
                u.username AS student_name,
                c.title AS course_title,
                t2.username AS teacher_name,
                ec.purchase_date
            FROM enrolled_courses ec
            JOIN users u ON ec.user_id = u.id
            JOIN courses c ON ec.course_id = c.course_id
            LEFT JOIN teachers t ON c.teacher_id = t.teacher_id
            LEFT JOIN users t2 ON t.user_id = t2.id
            ORDER BY ec.enroll_id DESC
        ");
    $q->execute();
    return $q->fetchAll(PDO::FETCH_ASSOC);
  }

  /** TEACHER TEACHING SCHEDULE **/
  public function getAllTeacherSchedules()
  {
    $q = $this->db->prepare("
            SELECT 
                u.username AS teacher_name,
                c.title AS course_title,
                l.schedule_day,
                l.schedule_time,
                (SELECT COUNT(*) FROM enrolled_courses WHERE course_id = c.course_id) AS student_count
            FROM course_lessons l
            JOIN courses c ON l.course_id = c.course_id
            LEFT JOIN teachers t ON c.teacher_id = t.teacher_id
            LEFT JOIN users u ON t.user_id = u.id
            ORDER BY FIELD(
                l.schedule_day,
                'Senin','Selasa','Rabu','Kamis','Jumat','Sabtu','Minggu'
            )
        ");
    $q->execute();
    return $q->fetchAll(PDO::FETCH_ASSOC);
  }

  /** ALL COURSES FOR GRID **/
  public function getAllCourses()
  {
    $q = $this->db->prepare("
            SELECT 
                c.*, 
                u.username AS teacher_name
            FROM courses c
            LEFT JOIN teachers t ON c.teacher_id = t.teacher_id
            LEFT JOIN users u ON t.user_id = u.id
            ORDER BY c.course_id DESC
        ");
    $q->execute();
    return $q->fetchAll(PDO::FETCH_ASSOC);
  }
}
