<?php
/**
 * Database Class - Singleton Pattern
 * Handles database connection and queries
 */

class Database
{
    private static $instance = null;
    private $conn;

    private function __construct()
    {
        $this->conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);
        
        if (!$this->conn) {
            die("Kết nối database thất bại: " . mysqli_connect_error());
        }
        
        mysqli_set_charset($this->conn, "utf8mb4");
    }

    public static function getInstance()
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    public function getConnection()
    {
        return $this->conn;
    }

    public function query($sql)
    {
        return mysqli_query($this->conn, $sql);
    }

    public function fetch($result)
    {
        return mysqli_fetch_assoc($result);
    }

    public function fetchAll($result)
    {
        $rows = [];
        while ($row = mysqli_fetch_assoc($result)) {
            $rows[] = $row;
        }
        return $rows;
    }

    public function numRows($result)
    {
        return mysqli_num_rows($result);
    }

    public function insertId()
    {
        return mysqli_insert_id($this->conn);
    }

    public function escape($string)
    {
        return mysqli_real_escape_string($this->conn, $string);
    }

    public function error()
    {
        return mysqli_error($this->conn);
    }

    public function close()
    {
        mysqli_close($this->conn);
    }
}
