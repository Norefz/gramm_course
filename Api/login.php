
<?php
require_once "../controllers/AuthController.php";

header("Content-Type: application/json");

$data = json_decode(file_get_contents("php://input"), true);

$auth = new AuthController();
echo json_encode(
  $auth->login($data["username"], $data["password"])
);
