<?php

require_once __DIR__ . "/../autoload.php";
class Connection
{

  private $host = "127.0.0.1";
  private $db_name = "db_course";
  private $username = "root";
  private $password = "";
  protected $db;

  public function __construct()
  {
    $this->db = new PDO(
      "mysql:host={$this->host};dbname={$this->db_name}",
      $this->username,
      $this->password
    );
    $this->db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
  }
}
