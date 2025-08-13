<?php
// classes/DB.php
require_once __DIR__ . '/../config/config.php';
class DB {
    private static $i = null;
    public $conn;
    private function __construct() {
        $this->conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
        if ($this->conn->connect_error) {
            die('DB connection failed: ' . $this->conn->connect_error);
        }
        $this->conn->set_charset('utf8mb4');
    }
    public static function get() {
        if (!self::$i) self::$i = new DB();
        return self::$i->conn;
    }
}
?>
