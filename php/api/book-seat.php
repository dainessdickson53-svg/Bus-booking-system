<?php
/**
 * API: Book Seat
 */

header('Content-Type: application/json');

require_once '../config.php';
require_once '../classes/Database.php';
require_once '../classes/Bus.php';
require_once '../classes/Booking.php';

try {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        throw new Exception('Invalid request method');
    }

    $data = json_decode(file_get_contents('php://input'), true);

    if (!$data) {
        $data = $_POST;
    }

    // Validate required fields
    $required = ['bus_id', 'seat_id', 'passenger_name', 'passenger_email', 'passenger_phone', 'total_price'];
    foreach ($required as $field) {
        if (!isset($data[$field]) || empty($data[$field])) {
            throw new Exception("$field is required");
        }
    }

    $db = new Database();
    $bookingModel = new Booking($db);

    // Create booking
    $booking_id = $bookingModel->createBooking($data);

    if (!$booking_id) {
        throw new Exception('Failed to create booking');
    }

    // Mark seat as booked
    $bookingModel->markSeatBooked($data['seat_id']);

    // Generate ticket
    $ticket = $bookingModel->generateTicket($booking_id);

    echo json_encode([
        'success' => true,
        'message' => 'Booking confirmed successfully',
        'booking_id' => $booking_id,
        'ticket' => $ticket
    ]);

} catch (Exception $e) {
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}