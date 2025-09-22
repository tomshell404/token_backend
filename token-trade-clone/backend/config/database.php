<?php
class Database {
    private $host = "localhost";
    // private $db_name = "token_trade_db"; // <- Change this
    private $db_name = "token_trade_admin"; // <- Change this
    private $username = "root";
    private $password = ""; // <- Default password is blank in XAMPP
    public $conn;

    public function getConnection() {
        $this->conn = null;

        try {
            $this->conn = new PDO("mysql:host=" . $this->host . ";dbname=" . $this->db_name, 
                                  $this->username, 
                                  $this->password);
            $this->conn->exec("set names utf8");
        } catch(PDOException $exception) {
            echo "Connection error: " . $exception->getMessage();
        }

        return $this->conn;
    }
}
?>
