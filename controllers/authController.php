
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

    // Stored user
    $_SESSION["user"] = [
      "id"       => $user["id"],
      "username" => $user["username"],
      "role"     => $user["role"],
      "photo"     => $user["photo"] ?? "uploads/profile/default.png"
    ];

    return [
      "success" => true,
      // "message" => "Login successful.",
      "user" => $_SESSION["user"]
    ];
  }
}
