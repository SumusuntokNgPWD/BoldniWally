<?php
require_once "db.php";

class LibraryData {
    private PDO $conn;

    public function __construct() {
        $this->conn = DbConnection::connect();
    }

    public function fetchAllBooks(): array {
        $stmt = $this->conn->query("SELECT * FROM books");
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }
}
?>
