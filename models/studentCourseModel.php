<?php
require_once __DIR__ . "/../autoload.php";

class studentCourseModel extends Connection
{
  /**
   * Mengecek apakah student sudah membeli course tertentu
   */
  public function hasPurchased($user_id, $course_id)
  {
    $q = $this->db->prepare("
            SELECT enroll_id 
            FROM enrolled_courses 
            WHERE user_id = ? AND course_id = ?
        ");
    $q->execute([$user_id, $course_id]);
    return $q->fetch(PDO::FETCH_ASSOC) ? true : false;
  }


  /**
   * Mengambil semua course yang sudah dibeli student 
   * (untuk halaman MY COURSE)
   */
  public function getPurchasedCourses($user_id)
  {
    $q = $this->db->prepare("
            SELECT 
                c.course_id, 
                c.title, 
                c.thumbnail,
                c.prices,
                c.description,
                u.username AS teacher_name,
                ec.purchase_date
            FROM enrolled_courses ec
            JOIN courses c ON ec.course_id = c.course_id
            LEFT JOIN teachers t ON c.teacher_id = t.teacher_id
            LEFT JOIN users u ON t.user_id = u.id
            WHERE ec.user_id = ?
            ORDER BY ec.purchase_date DESC
        ");
    $q->execute([$user_id]);
    return $q->fetchAll(PDO::FETCH_ASSOC);
  }


  /**
   * Menambahkan course ke daftar pembelian student
   * (dipanggil setelah pembayaran berhasil)
   */
  public function enrollStudent($user_id, $course_id)
  {
    // Hindari double enroll
    if ($this->hasPurchased($user_id, $course_id)) {
      return true;
    }

    $q = $this->db->prepare("
            INSERT INTO enrolled_courses (user_id, course_id, purchase_date)
            VALUES (?, ?, NOW())
        ");
    return $q->execute([$user_id, $course_id]);
  }
}
