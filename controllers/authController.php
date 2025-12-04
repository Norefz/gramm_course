
<?php
session_start();

require_once __DIR__ . "/../models/User.php";

class AuthController
{
  private $user;

  public function __construct()
  {
    $this->user = new User();
  }


  //REGISTER FUNCTION
  public function register($username, $password, $role)
  {
    // Cek input tidak boleh kosong
    if (empty($username) || empty($password) || empty($role)) {
      return [
        "success" => false,
        "message" => "All fields are required."
      ];
    }

    // Cecking username
    $exists = $this->user->findByUsername($username);

    if ($exists) {
      return [
        "success" => false,
        "message" => "Username already taken!"
      ];
    }

    // Hash password
    $hashedPassword = password_hash($password, PASSWORD_BCRYPT);

    // Insert user
    $created = $this->user->create($username, $hashedPassword, $role);

    if ($created) {
      return [
        "success" => true,
        "message" => "Registration successful. Please login."
      ];
    }

    return [
      "success" => false,
      "message" => "Registration failed!"
    ];
  }





  //Login FUnction
  public function login($username, $password)
  {
    // Cek form
    if (empty($username) || empty($password)) {
      return [
        "success" => false,
        "message" => "Username & Password required."
      ];
    }

    // take by username
    $user = $this->user->findByUsername($username);

    if (!$user) {
      return [
        "success" => false,
        "message" => "Invalid username or password."
      ];
    }

    // Cek password
    if (!password_verify($password, $user["password"])) {
      return [
        "success" => false,
        "message" => "Invalid username or password."
      ];
    }

    // Ambil photo dari database
    $photo = $user["photo"];

    // Jika NULL atau kosong → pakai default
    if (!$photo) {
      $photo = "/tr_course/views/img/default_pfp.jpg";
    }
    // AUTO CREATE TEACHER PROFILE
    if ($user["role"] === "teacher") {
      $teacherModel = new teacherModel();

      // cek apakah teacher sudah punya row di tabel teachers
      $check = $teacherModel->getTeacherByUserId($user["id"]);

      if (!$check) {
        // kalau belum ada → buat baru otomatis
        $teacherModel->createTeacherProfile($user["id"]);
        // fetch ulang setelah insert
        $check = $teacherModel->getTeacherByUserId($user["id"]);
      }
    }
    // Simpan ke session
    $_SESSION["user"] = [
      "id"       => $user["id"],
      "username" => $user["username"],
      "role"     => $user["role"],
      "teacher_id" => $check["teacher_id"] ?? null,
      "photo"    => $photo
    ];
    return [
      "success" => true,
      // "message" => "Login successful.",
      "user" => $_SESSION["user"]
    ];
  }
}
