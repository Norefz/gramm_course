<?php

require_once __DIR__ . "/../autoload.php";

class courseLessonModel extends Connection
{
  /**
   * Ambil 1 lesson berdasarkan course_id
   */
  public function getLessonByCourseId($course_id)
  {
    $query = $this->db->prepare("
            SELECT *
            FROM course_lessons
            WHERE course_id = ?
            LIMIT 1
        ");
    $query->execute([$course_id]);
    return $query->fetch(PDO::FETCH_ASSOC);
  }

  /**
   * Update lesson (tanpa hapus)
   */
  public function updateLesson($course_id, $data)
  {
    $query = $this->db->prepare("
            UPDATE course_lessons
            SET long_description = ?, what_you_learn = ?, schedule = ?
            WHERE course_id = ?
        ");
    return $query->execute([
      $data['long_description'],
      $data['what_you_learn'],
      $data['schedule'],
      $course_id
    ]);
  }

  /**
   * Insert lesson baru untuk course
   * hanya dipanggil sekali (setelah itu hanya update)
   */
  public function insertLesson($data)
  {
    $query = $this->db->prepare("
            INSERT INTO course_lessons(course_id, long_description, what_you_learn, schedule)
            VALUES (?, ?, ?, ?)
        ");

    return $query->execute([
      $data['course_id'],
      $data['long_description'],
      $data['what_you_learn'],
      $data['schedule']
    ]);
  }

  /**
   * Ambil data complete untuk halaman insideCourse:
   * - course info
   * - teacher info
   * - lesson info
   */
  public function getFullCourseData($course_id)
  {
    $query = $this->db->prepare("
        SELECT 
            c.course_id,
            c.title,
            c.thumbnail,
            c.prices,
            c.rating,
            c.description AS short_description,
            c.tags,

            -- Teacher data (optional)
            t.teacher_id,
            t.photo AS teacher_photo,
            t.expertise,
            
            -- User data (optional)
            u.username AS teacher_name,

            -- Lesson data
            l.long_description,
            l.what_you_learn,
            l.schedule

        FROM courses c

        LEFT JOIN teachers t 
            ON c.teacher_id = t.teacher_id
        
        LEFT JOIN users u 
            ON t.user_id = u.id

        LEFT JOIN course_lessons l 
            ON l.course_id = c.course_id

        WHERE c.course_id = ?
        LIMIT 1
    ");

    $query->execute([$course_id]);
    $result = $query->fetch(PDO::FETCH_ASSOC);

    return $result ?: []; // 👉 TIDAK bikin FALSE
  }
}
