<?php
/**
 * Booking Model Class
 */

class Booking {
    private $db;
    private $table = 'bookings';

    public function __construct($database) {
        $this->db = $database;
    }

    /**
     * Create booking
     */
    public function createBooking($data) {
        $stmt = $this->db->prepare(
            "INSERT INTO {$this->table} 
            (bus_id, passenger_name, passenger_email, passenger_phone, 
             seat_id, total_price, booking_date, status) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
        );

        $booking_date = date('Y-m-d H:i:s');
        $status = 'confirmed';

        $stmt->bind_param(
            'isssiiss',
            $data['bus_id'],
            $data['passenger_name'],
            $data['passenger_email'],
            $data['passenger_phone'],
            $data['seat_id'],
            $data['total_price'],
            $booking_date,
            $status
        );

        if ($stmt->execute()) {
            return $this->db->getConnection()->insert_id;
        }
        return false;
    }

    /**
     * Get booking by ID
     */
    public function getBookingById($booking_id) {
        $stmt = $this->db->prepare(
            "SELECT b.*, bus.name as bus_name, bus.departure_city, 
                    bus.arrival_city, bus.departure_time, s.seat_number
             FROM {$this->table} b
             JOIN buses bus ON b.bus_id = bus.id
             JOIN seats s ON b.seat_id = s.id
             WHERE b.id = ?"
        );
        $stmt->bind_param('i', $booking_id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }

    /**
     * Get bookings by email
     */
    public function getBookingsByEmail($email) {
        $stmt = $this->db->prepare(
            "SELECT b.*, bus.name as bus_name, bus.departure_city, 
                    bus.arrival_city, bus.departure_time, s.seat_number
             FROM {$this->table} b
             JOIN buses bus ON b.bus_id = bus.id
             JOIN seats s ON b.seat_id = s.id
             WHERE b.passenger_email = ?
             ORDER BY b.booking_date DESC"
        );
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    /**
     * Cancel booking
     */
    public function cancelBooking($booking_id) {
        $stmt = $this->db->prepare(
            "UPDATE {$this->table} SET status = 'cancelled' WHERE id = ?"
        );
        $stmt->bind_param('i', $booking_id);
        return $stmt->execute();
    }

    /**
     * Mark seat as booked
     */
    public function markSeatBooked($seat_id) {
        $stmt = $this->db->prepare(
            "UPDATE seats SET is_booked = 1 WHERE id = ?"
        );
        $stmt->bind_param('i', $seat_id);
        return $stmt->execute();
    }

    /**
     * Generate ticket
     */
    public function generateTicket($booking_id) {
        $booking = $this->getBookingById($booking_id);
        
        if (!$booking) {
            return false;
        }

        $ticket = [
            'ticket_number' => 'BUS' . str_pad($booking_id, 6, '0', STR_PAD_LEFT),
            'booking_details' => $booking,
            'generated_date' => date('Y-m-d H:i:s')
        ];

        return $ticket;
    }
}