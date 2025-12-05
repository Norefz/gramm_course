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
}
