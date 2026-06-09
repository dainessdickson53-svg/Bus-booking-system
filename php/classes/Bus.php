<?php
/**
 * Bus Model Class
 */

class Bus {
    private $db;
    private $table = 'buses';

    public function __construct($database) {
        $this->db = $database;
    }

    /**
     * Get all buses
     */
    public function getAllBuses($limit = null) {
        $sql = "SELECT * FROM {$this->table} WHERE status = 'active' ORDER BY departure_time ASC";
        
        if ($limit) {
            $sql .= " LIMIT " . intval($limit);
        }

        $result = $this->db->query($sql);
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }

    /**
     * Get bus by ID
     */
    public function getBusById($bus_id) {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE id = ? AND status = 'active'");
        $stmt->bind_param('i', $bus_id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }

    /**
     * Search buses by route
     */
    public function searchBuses($departure, $arrival, $date = null) {
        $sql = "SELECT * FROM {$this->table} WHERE status = 'active' 
                AND LOWER(departure_city) LIKE LOWER(?) 
                AND LOWER(arrival_city) LIKE LOWER(?)";
        
        $departure = "%{$departure}%";
        $arrival = "%{$arrival}%";

        if ($date) {
            $sql .= " AND DATE(departure_time) = ?";
            $stmt = $this->db->prepare($sql);
            $stmt->bind_param('sss', $departure, $arrival, $date);
        } else {
            $stmt = $this->db->prepare($sql);
            $stmt->bind_param('ss', $departure, $arrival);
        }

        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    /**
     * Get available seats for a bus
     */
    public function getAvailableSeats($bus_id) {
        $stmt = $this->db->prepare(
            "SELECT id, seat_number, is_booked FROM seats 
             WHERE bus_id = ? ORDER BY seat_number ASC"
        );
        $stmt->bind_param('i', $bus_id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    /**
     * Create new bus
     */
    public function createBus($data) {
        $stmt = $this->db->prepare(
            "INSERT INTO {$this->table} 
            (name, bus_type, departure_city, arrival_city, departure_time, 
             arrival_time, total_seats, price, status) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)"
        );

        $status = 'active';
        $stmt->bind_param(
            'sssssiii',
            $data['name'],
            $data['bus_type'],
            $data['departure_city'],
            $data['arrival_city'],
            $data['departure_time'],
            $data['arrival_time'],
            $data['total_seats'],
            $data['price'],
            $status
        );

        return $stmt->execute();
    }

    /**
     * Update bus
     */
    public function updateBus($bus_id, $data) {
        $fields = [];
        $params = [];
        $types = '';

        foreach ($data as $key => $value) {
            $fields[] = "$key = ?";
            $params[] = $value;
            $types .= is_int($value) ? 'i' : 's';
        }

        $params[] = $bus_id;
        $types .= 'i';

        $sql = "UPDATE {$this->table} SET " . implode(', ', $fields) . " WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param($types, ...$params);

        return $stmt->execute();
    }
}