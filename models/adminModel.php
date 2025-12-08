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
  //to show recent activity
  public function getRecentPurchases($limit = 10, $offset = 0)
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
        ORDER BY ec.purchase_date DESC
        LIMIT :limit OFFSET :offset
    ";

    $q = $this->db->prepare($sql);
    $q->bindValue(":limit", $limit, PDO::PARAM_INT);
    $q->bindValue(":offset", $offset, PDO::PARAM_INT);
    $q->execute();

    return $q->fetchAll(PDO::FETCH_ASSOC);
  }

  public function countTotalPurchases()
  {
    return $this->db->query("
        SELECT COUNT(*) FROM enrolled_courses
    ")->fetchColumn();
  }
  // TEACHER ACTIVITY (course created)
  public function getTeacherActivity($limit = 10, $offset = 0)
  {
    $sql = "
        SELECT 
            u.username AS teacher_name,
            c.title AS course_title,
            c.created_at AS created_at
        FROM courses c
        LEFT JOIN teachers t ON t.teacher_id = c.teacher_id
        LEFT JOIN users u ON u.id = t.user_id
        ORDER BY c.created_at DESC
        LIMIT :limit OFFSET :offset
    ";

    $q = $this->db->prepare($sql);
    $q->bindValue(":limit", $limit, PDO::PARAM_INT);
    $q->bindValue(":offset", $offset, PDO::PARAM_INT);
    $q->execute();

    return $q->fetchAll(PDO::FETCH_ASSOC);
  }


  // COMBINED ACTIVITY (student + teacher)
  public function getCombinedActivities($limit = 10)
  {
    $activities = [];

    // --- Student Purchase Activity ---
    $sql1 = "
        SELECT 
            u.username AS name,
            c.title AS course_title,
            ec.purchase_date AS activity_time,
            'student' AS type
        FROM enrolled_courses ec
        JOIN users u ON u.id = ec.user_id
        JOIN courses c ON c.course_id = ec.course_id
        ORDER BY ec.purchase_date DESC
        LIMIT :limit
    ";

    $q1 = $this->db->prepare($sql1);
    $q1->bindValue(":limit", $limit, PDO::PARAM_INT);
    $q1->execute();
    $studentActs = $q1->fetchAll(PDO::FETCH_ASSOC);

    foreach ($studentActs as $s) {
      $activities[] = [
        "name"  => $s["name"],
        "course" => $s["course_title"],
        "time" => $s["activity_time"],
        "type" => "student"
      ];
    }

    // --- Teacher Created Course Activity ---
    $sql2 = "
        SELECT 
            u.username AS name,
            c.title AS course_title,
            c.created_at AS activity_time,
            'teacher' AS type
        FROM courses c
        LEFT JOIN teachers t ON t.teacher_id = c.teacher_id
        LEFT JOIN users u ON u.id = t.user_id
        ORDER BY c.created_at DESC
        LIMIT :limit
    ";

    $q2 = $this->db->prepare($sql2);
    $q2->bindValue(":limit", $limit, PDO::PARAM_INT);
    $q2->execute();
    $teacherActs = $q2->fetchAll(PDO::FETCH_ASSOC);

    foreach ($teacherActs as $t) {
      $activities[] = [
        "name"  => $t["name"],
        "course" => $t["course_title"],
        "time" => $t["activity_time"],
        "type" => "teacher"
      ];
    }

    // Sortir berdasarkan waktu terbaru
    usort($activities, function ($a, $b) {
      return strtotime($b["time"]) - strtotime($a["time"]);
    });

    // ambil 10 teratas
    return array_slice($activities, 0, $limit);
  }
  function timeAgo($time)
  {
    $ts = strtotime($time);
    $diff = time() - $ts;

    if ($diff < 60) return $diff . " detik yang lalu";
    if ($diff < 3600) return floor($diff / 60) . " menit yang lalu";
    if ($diff < 86400) return floor($diff / 3600) . " jam yang lalu";
    return floor($diff / 86400) . " hari yang lalu";
  }
}
