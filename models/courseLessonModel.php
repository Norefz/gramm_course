<?php

require_once __DIR__ . "/../autoload.php";

class courseLessonModel extends Connection
{
  /**
   * Ambil 1 lesson berdasarkan course_id
   */
  public function getLessonByCourseId($course_id)
  {
    $q = $this->db->prepare("
            SELECT *
            FROM course_lessons
            WHERE course_id = ?
            LIMIT 1
        ");
    $q->execute([$course_id]);
    return $q->fetch(PDO::FETCH_ASSOC);
  }

  /**
   * Insert lesson baru
   */
  public function insertLesson($data)
  {
    $q = $this->db->prepare("
            INSERT INTO course_lessons
            (course_id, long_description, what_you_learn, schedule_day, schedule_time)
            VALUES (?, ?, ?, ?, ?)
        ");

    return $q->execute([
      $data['course_id'],
      $data['long_description'],
      $data['what_you_learn'],
      $data['schedule_day'],
      $data['schedule_time']
    ]);
  }

  /**
   * Update lesson berdasarkan course_id
   */
  public function updateLesson($course_id, $data)
  {
    $q = $this->db->prepare("
            UPDATE course_lessons
            SET 
                long_description = ?, 
                what_you_learn = ?, 
                schedule_day = ?, 
                schedule_time = ?
            WHERE course_id = ?
        ");

    return $q->execute([
      $data['long_description'],
      $data['what_you_learn'],
      $data['schedule_day'],
      $data['schedule_time'],
      $course_id
    ]);
  }

  /**
   * Ambil data lengkap untuk insideCourse
   */
  public function getFullCourseData($course_id)
  {
    $q = $this->db->prepare("
            SELECT 
                c.course_id,
                c.title,
                c.thumbnail,
                c.prices,
                c.rating,
                c.description AS short_description,
                c.tags,

                -- Teacher info
                t.teacher_id,
                t.photo AS teacher_photo,
                t.expertise,
                u.username AS teacher_name,

                -- Lesson info
                l.long_description,
                l.what_you_learn,
                l.schedule_day,
                l.schedule_time

            FROM courses c
            LEFT JOIN teachers t ON c.teacher_id = t.teacher_id
            LEFT JOIN users u ON t.user_id = u.id
            LEFT JOIN course_lessons l ON l.course_id = c.course_id
            WHERE c.course_id = ?
            LIMIT 1
        ");

    $q->execute([$course_id]);
    return $q->fetch(PDO::FETCH_ASSOC) ?: [];
  }

  public function getLessonsByTeacher($teacherId)
  {
    $q = $this->db->prepare("
        SELECT 
            c.title,
            l.schedule_day,
            l.schedule_time
        FROM course_lessons l
        JOIN courses c ON c.course_id = l.course_id
        WHERE c.teacher_id = ?
        ORDER BY FIELD(
            l.schedule_day,
            'Senin','Selasa','Rabu','Kamis','Jumat','Sabtu','Minggu'
        )
    ");
    $q->execute([$teacherId]);
    return $q->fetchAll(PDO::FETCH_ASSOC);
  }
}
