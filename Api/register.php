<?php
require_once "../controllers/authController.php";

header("Content-Type: application/json");

$data = json_decode(file_get_contents("php://input"), true);

$auth = new authController();
echo json_encode(
  $auth->register($data["username"], $data["password"], $data["role"])
);
