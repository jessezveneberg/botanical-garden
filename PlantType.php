<?php
require_once 'DbConn.php';

class PlantType {
    private $db;

    public function __construct() {
        $this->db = new DbConn();
    }

    public function getAllCategories() {
        $query = "SELECT id, name, description FROM categories";
        $result = $this->db->query($query);
        return $result->fetch_all(MYSQLI_ASSOC);
    }
}
?>