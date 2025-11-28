<?php

class teacherModel extends Connection
{
  public function getAllTeachers()
  {
    $query = $this->db->prepare("
            SELECT t.teacher_id, u.username
            FROM teachers t
            LEFT JOIN users u ON t.user_id = u.id
            ORDER BY t.teacher_id ASC
        ");
    $query->execute();
    return $query->fetchAll(PDO::FETCH_ASSOC);
  }
}
