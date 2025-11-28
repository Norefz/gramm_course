<?php
session_start();
include '../config/database.php';
include '../config/error.php';
if (isset($_POST["register"])) {
  $username = trim($_POST["username"]);
  $password = $_POST["password"];
  $role = $_POST["role"];
  //prevent empty
  if (empty($username) || empty($password) || empty($role)) {
    $_SESSION["error"] = "ALL Field must Not Empty";
    header("Location:register.php");
    exit;
  }
  //checking the username
  $check = mysqli_query($conn, "SELECT * FROM users WHERE username='$username'");
  if (!$check) {
    die("Query error" . mysqli_error($conn));
    # code...
  }
  if (mysqli_num_rows($check) > 0) {
    $_SESSION["error"] = "Username already taken!";
    header("Location: register.php");
    exit;
  }
  //hashing password
  $hash = password_hash($password, PASSWORD_DEFAULT);
  $query = "INSERT INTO users (username,password,role) VALUES ('$username','$hash','$role')";
  mysqli_query($conn, $query);
  $_SESSION["success"] = "Register success,please login";
  header("Location:login.php");
  exit;
}
?>
<form method="POST">
  <input type="text" name="username" placeholder="insert your username" required>
  <input type="password" name="password" placeholder="insert your passowrd" required>
  <select name="role">
    <option value="student">Student</option>
    <option value="teacher">Teacher</option>
    <option value="admin">Admin</option>

  </select>
  <button type="submit" name="register"> Register</button>
</form>
