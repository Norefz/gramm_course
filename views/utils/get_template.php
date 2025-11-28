
<?php
require_once "auth.php";

$type = $_GET['type'] ?? "";

if ($type === "login") {
  echo loginTemplate();
} else if ($type === "signup") {
  echo signupTemplate();
}
