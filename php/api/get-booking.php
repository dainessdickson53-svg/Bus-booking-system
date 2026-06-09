<?php
/**
 * API: Get Booking
 */

header('Content-Type: application/json');

require_once '../config.php';
require_once '../classes/Database.php';
require_once '../classes/Booking.php';

try {
    $db = new Database();
    $bookingModel = new Booking($db);

    if (isset($_GET['id'])) {
        $booking = $bookingModel->getBookingById($_GET['id']);
        if (!$booking) {
            throw new Exception('Booking not found');
        }
        echo json_encode(['success' => true, 'data' => $booking]);

    } elseif (isset($_GET['email'])) {
        $bookings = $bookingModel->getBookingsByEmail($_GET['email']);
        echo json_encode(['success' => true, 'data' => $bookings]);

    } else {
        throw new Exception('Booking ID or email is required');
    }

} catch (Exception $e) {
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}