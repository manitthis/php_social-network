
<?php
class Database {
    protected $conn;

    public function __construct() {
        $this->conn = new mysqli('localhost', 'root', '', 'social_network');

        if ($this->conn->connect_error) {
            die("Connection error: " . $this->conn->connect_error);
        }
    }

    // Getter method for child classes to access the connection
    protected function connect() {
        return $this->conn;
    }
}

