<?php
class Barang {
    private $db;

    public function __construct($conn) {
        $this->db = $conn;
    }

    public function getAll() {
        $query = "SELECT * FROM barang ORDER BY id DESC";
        $result = $this->db->query($query);
        return $result;
    }
}
