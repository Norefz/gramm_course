<?php

class teacherModel extends Connection
{
  public function getTeacherByUserId($userId)
  {
    $q = $this->db->prepare("SELECT * FROM teachers WHERE user_id = ?");
    $q->execute([$userId]);
    return $q->fetch(PDO::FETCH_ASSOC);
  }

  public function createTeacherProfile($userId)
  {
    $q = $this->db->prepare("
            INSERT INTO teachers (user_id, bio, photo, expertise)
            VALUES (?, '', 'uploads/profile/default.png', '')
        ");

    return $q->execute([$userId]);
  }

  public function getAllTeachers()
  {
    $q = $this->db->prepare("
            SELECT t.teacher_id, u.username, u.id AS user_id
            FROM teachers t
            JOIN users u ON t.user_id = u.id
            ORDER BY u.username ASC
        ");

    $q->execute();
    return $q->fetchAll(PDO::FETCH_ASSOC);
  }

  public function getTeacherByTeacherId($teacherId)
  {
    $q = $this->db->prepare("
            SELECT t.teacher_id, t.bio, t.expertise, t.user_id,
                   u.username, u.photo
            FROM teachers t
            LEFT JOIN users u ON t.user_id = u.id
            WHERE t.teacher_id = ?
        ");

    $q->execute([$teacherId]);
    return $q->fetch(PDO::FETCH_ASSOC);
  }

  /** 
   * Jadwal Mengajar Mingguan Teacher
   */
  public function getTeachingSchedule($teacher_id)
  {
    $q = $this->db->prepare("
            SELECT 
                c.course_id,
                c.title,
                l.schedule_day,
                l.schedule_time,

                -- fix: table name corrected
                (SELECT COUNT(*) 
                 FROM enrolled_courses 
                 WHERE course_id = c.course_id) AS student_count

            FROM courses c
            LEFT JOIN course_lessons l ON l.course_id = c.course_id
            WHERE c.teacher_id = ?
            ORDER BY FIELD(l.schedule_day,
                'Senin','Selasa','Rabu','Kamis','Jumat','Sabtu','Minggu')
        ");

    $q->execute([$teacher_id]);
    return $q->fetchAll(PDO::FETCH_ASSOC);
  }
  public function getStudentsForTeacher($teacher_id)
  {
    $sql = "
        SELECT 
            ec.enroll_id,
            u.username AS student_name,
            c.title AS course_title,
            ec.purchase_date
        FROM enrolled_courses ec
        JOIN users u ON u.id = ec.user_id
        JOIN courses c ON c.course_id = ec.course_id
        WHERE c.teacher_id = :teacher_id
        ORDER BY ec.purchase_date DESC
    ";

    $q = $this->db->prepare($sql);
    $q->bindValue(":teacher_id", $teacher_id);
    $q->execute();

    return $q->fetchAll(PDO::FETCH_ASSOC);
  }
}
