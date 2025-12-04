<?php

class teacherModel extends Connection
{
  public function getTeacherByUserId($userId)
  {
    $query = $this->db->prepare("SELECT * FROM teachers WHERE user_id = ?");
    $query->execute([$userId]);
    return $query->fetch(PDO::FETCH_ASSOC);
  }
  public function createTeacherProfile($userId)
  {
    $query = $this->db->prepare("
        INSERT INTO teachers (user_id, bio, photo, expertise)
        VALUES (?, '', 'uploads/profile/default.png', '')
    ");

    return $query->execute([$userId]);
  }
  public function getAllTeachers()
  {
    $query = $this->db->prepare("
        SELECT t.teacher_id, u.username, u.id as user_id
        FROM teachers t
        JOIN users u ON t.user_id = u.id
        ORDER BY u.username ASC
    ");
    $query->execute();
    return $query->fetchAll(PDO::FETCH_ASSOC);
  }
  public function getTeacherByTeacherId($teacherId)
  {
    $query = $this->db->prepare("
        SELECT t.teacher_id, t.bio, t.expertise, t.user_id,
               u.username, u.photo
        FROM teachers t
        LEFT JOIN users u ON t.user_id = u.id
        WHERE t.teacher_id = ?
    ");
    $query->execute([$teacherId]);
    return $query->fetch(PDO::FETCH_ASSOC);
  }
}
