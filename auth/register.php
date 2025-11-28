
<?php
session_start();

require_once "../config/Connection.php";
require_once "../models/User.php";
require_once "../controllers/authController.php";

header("Content-Type: application/json");

$data = json_decode(file_get_contents("php://input"), true);

$username = trim($data["username"]);
$password = $data["password"];
$role     = $data["role"];

$auth = new authController();
echo json_encode(
  $auth->register($username, $password, $role)
);
