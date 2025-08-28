<?php
require_once 'DbConn.php';

class Activity {
    private $db;

    public function __construct() {
        $this->db = new DbConn();
    }

    public function getAllEvents() {
        $query = "
            SELECT e.id, e.title, e.event_date, e.description, p.name AS plant_name
            FROM events e
            LEFT JOIN plants p ON e.plant_id = p.id
        ";
        $result = $this->db->query($query);
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function addEvent($title, $plant_id, $event_date, $description) {
        $stmt = $this->db->prepare("
            INSERT INTO events (title, plant_id, event_date, description)
            VALUES (?, ?, ?, ?)
        ");
        $stmt->bind_param("siss", $title, $plant_id, $event_date, $description);
        return $stmt->execute();
    }

    public function updateEvent($id, $title, $plant_id, $event_date, $description) {
        $stmt = $this->db->prepare("
            UPDATE events
            SET title = ?, plant_id = ?, event_date = ?, description = ?
            WHERE id = ?
        ");
        $stmt->bind_param("sissi", $title, $plant_id, $event_date, $description, $id);
        return $stmt->execute();
    }

    public function getEventById($id) {
        $stmt = $this->db->prepare("
            SELECT e.id, e.title, e.plant_id, e.event_date, e.description, p.name AS plant_name
            FROM events e
            LEFT JOIN plants p ON e.plant_id = p.id
            WHERE e.id = ?
        ");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function deleteEvent($id) {
        $stmt = $this->db->prepare("DELETE FROM events WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    public function prepare($query) {
        return $this->db->prepare($query);
    }
}
?>