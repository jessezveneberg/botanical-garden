<?php
require_once 'DbConn.php';

class Flora {
    private $db;

    public function __construct() {
        $this->db = new DbConn();
    }

    public function getAllPlants() {
        $query = "
            SELECT p.id, p.name, p.description, c.name AS category_name
            FROM plants p
            LEFT JOIN categories c ON p.category_id = c.id
        ";
        $result = $this->db->query($query);
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getPlantById($id) {
        $stmt = $this->db->prepare("
            SELECT p.id, p.name, p.description, p.care_instructions, c.name AS category_name
            FROM plants p
            LEFT JOIN categories c ON p.category_id = c.id
            WHERE p.id = ?
        ");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function addPlant($name, $category_id, $description, $care_instructions) {
        $stmt = $this->db->prepare("
            INSERT INTO plants (name, category_id, description, care_instructions)
            VALUES (?, ?, ?, ?)
        ");
        $stmt->bind_param("siss", $name, $category_id, $description, $care_instructions);
        return $stmt->execute();
    }

    public function updatePlant($id, $name, $category_id, $description, $care_instructions) {
        $stmt = $this->db->prepare("
            UPDATE plants
            SET name = ?, category_id = ?, description = ?, care_instructions = ?
            WHERE id = ?
        ");
        $stmt->bind_param("sissi", $name, $category_id, $description, $care_instructions, $id);
        return $stmt->execute();
    }

    public function deletePlant($id) {
        $stmt = $this->db->prepare("DELETE FROM plants WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    public function prepare($query) {
        return $this->db->prepare($query);
    }
}
?>