
<?php

require_once __DIR__ . "/../config/Connection.php";

class User extends Connection
{
  private $table = "users";

  public function __construct()
  {
    parent::__construct();
  }

  // find by username
  public function findByUsername($username)
  {
    $sql = "SELECT * FROM {$this->table} WHERE username = :username LIMIT 1";
    $stmt = $this->db->prepare($sql);
    $stmt->execute(["username" => $username]);

    return $stmt->fetch(PDO::FETCH_ASSOC);
  }

  // create user
  public function create($username, $password, $role)
  {
    $sql = "INSERT INTO {$this->table} (username, password, role)
                VALUES (:username, :password, :role)";

    $stmt = $this->db->prepare($sql);

    return $stmt->execute([
      "username" => $username,
      "password" => $password,
      "role"     => $role
    ]);
  }
}
