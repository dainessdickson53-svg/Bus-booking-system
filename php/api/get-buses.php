<?php
/**
 * API: Get Buses
 */

header('Content-Type: application/json');

require_once '../config.php';
require_once '../classes/Database.php';
require_once '../classes/Bus.php';

try {
    $db = new Database();
    $busModel = new Bus($db);

    $action = $_GET['action'] ?? '';

    if ($action === 'search') {
        $departure = $_GET['departure'] ?? '';
        $arrival = $_GET['arrival'] ?? '';
        $date = $_GET['date'] ?? '';

        if (!$departure || !$arrival) {
            throw new Exception('Departure and arrival cities are required');
        }

        $buses = $busModel->searchBuses($departure, $arrival, $date);
        echo json_encode(['success' => true, 'data' => $buses]);

    } else {
        $buses = $busModel->getAllBuses();
        echo json_encode(['success' => true, 'data' => $buses]);
    }

} catch (Exception $e) {
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}