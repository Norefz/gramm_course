<?php
session_start();
include '../config/database.php';
include '../config/error.php';
//if user already login and checking by id
if (isset($_SESSION["id"])) {
  header("Location:../view/index.php");
  exit;
}
if (isset($_POST["login"])) {
  $username = trim($_POST["username"]);
  $password = $_POST["password"];
  if (empty($username) || empty($password)) {
    $_SESSION["error"] = "Username & Password Required!";
    header("Location: login.php");
    exit;
  }
  $result = mysqli_query($conn, "SELECT * FROM users WHERE username='$username' LIMIT 1");
  //invalid password or username handling
  if (!$result || mysqli_num_rows($result) === 0) {
    $_SESSION["error"] = "Invalid username or password";
    header("Location: login.php");
    exit;
  }
  $user = mysqli_fetch_assoc($result);

  if (!password_verify($password, $user["password"])) {
    $_SESSION["error"] = "Invalid username or password";
    header("Location: login.php");
    exit;
  }

  // store session
  $_SESSION["user_id"] = $user["id"];
  $_SESSION["username"] = $user["username"];
  $_SESSION["role"] = $user["role"];

  // redirect by role
  if ($user["role"] === "admin") {
    header("Location: admin_dashboard.php");
    exit;
  }

  if ($user["role"] === "teacher") {
    header("Location: teacher_dashboard.php");
    exit;
  }

  header("Location: student_dashboard.php");
  exit;
}
?>

<form method="POST">
  <?php
  if (isset($_SESSION["error"])) {
    echo "<p style='color:red'>" . $_SESSION["error"] . "</p>";
    unset($_SESSION["error"]);
  }
  ?>

  <input type="text" name="username" placeholder="username" required>
  <input type="password" name="password" placeholder="password" required>

  <button type="submit" name="login">Login</button>
</form>

<p>Don't have an account? <a href="register.php">Register</a></p>
