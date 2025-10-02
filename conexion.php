<?php
class Database {
    private $host = 'localhost';
    private $user = 'root';
    private $password = '';
    private $dbname = 'parkzone';
    public $conn;

    public function __construct() {
        $this->connect();
    }

    private function connect() {
        $this->conn = new mysqli(
            $this->host,
            $this->user,
            $this->password,
            $this->dbname
        );

        if ($this->conn->connect_error) {
            die('Error de conexión: ' . $this->conn->connect_error);
        }
    }

    public function close() {
        if ($this->conn) {
            $this->conn->close();
        }
    }
}

// Ejemplo de uso:
// $db = new Database();
// $conn = $db->conn;
// ... realizar consultas ...
// $db->close();
?>