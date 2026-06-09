<?php
/**
 * Bus Booking System - Booking Page
 */

session_start();
require_once '../php/config.php';
require_once '../php/classes/Database.php';
require_once '../php/classes/Bus.php';

$bus_id = $_GET['bus_id'] ?? null;

if (!$bus_id) {
    header('Location: ../index.php');
    exit;
}

$db = new Database();
$busModel = new Bus($db);
$bus = $busModel->getBusById($bus_id);

if (!$bus) {
    header('Location: ../index.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Your Seat - Bus Booking System</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/responsive.css">
</head>
<body>
    <header class="navbar">
        <div class="container">
            <div class="navbar-brand">
                <h1>🚌 BusBook</h1>
                <p class="tagline">Your Journey, Our Priority</p>
            </div>
            <nav class="navbar-menu">
                <a href="../index.php" class="nav-link">Back to Home</a>
            </nav>
        </div>
    </header>

    <section class="buses-section">
        <div class="container">
            <h2 class="section-title">Select Your Seat</h2>

            <div id="busInfo" class="bus-card" style="margin-bottom: 2rem;">
            </div>

            <div class="booking-container">
                <div class="seats-display">
                    <h3>Available Seats</h3>
                    <div style="margin-top: 1rem; color: #666; font-size: 0.9rem;">
                        <p>
                            <span class="seat available" style="display: inline-block; width: 30px; height: 30px; border: 2px solid #4caf50; border-radius: 4px; background: #e8f5e9;"></span>
                            Available
                        </p>
                        <p>
                            <span class="seat selected" style="display: inline-block; width: 30px; height: 30px; border: 2px solid #4ECDC4; border-radius: 4px; background: #4ECDC4;"></span>
                            Selected
                        </p>
                        <p>
                            <span class="seat booked" style="display: inline-block; width: 30px; height: 30px; border: 2px solid #f44336; border-radius: 4px; background: #ffebee; opacity: 0.6;"></span>
                            Booked
                        </p>
                    </div>
                    <div id="seatGrid" class="seat-grid">
                    </div>
                </div>

                <div>
                    <div class="booking-form">
                        <h3>Booking Details</h3>
                        <form id="bookingForm">
                            <div class="form-group">
                                <label for="passengerName">Passenger Name *</label>
                                <input type="text" id="passengerName" name="passengerName" required placeholder="Enter full name">
                            </div>

                            <div class="form-group">
                                <label for="passengerEmail">Email Address *</label>
                                <input type="email" id="passengerEmail" name="passengerEmail" required placeholder="Enter email address">
                            </div>

                            <div class="form-group">
                                <label for="passengerPhone">Phone Number *</label>
                                <input type="tel" id="passengerPhone" name="passengerPhone" required placeholder="Enter 10-digit phone number" pattern="[0-9]{10}">
                            </div>

                            <div style="background: #f8f9fa; padding: 1rem; border-radius: 8px; margin-bottom: 1rem;">
                                <div style="display: flex; justify-content: space-between; margin-bottom: 0.5rem;">
                                    <span>Selected Seat(s):</span>
                                    <span id="selectedSeats" style="font-weight: 600;">None</span>
                                </div>
                                <div style="display: flex; justify-content: space-between; margin-bottom: 0.5rem;">
                                    <span>Seat Price:</span>
                                    <span id="seatPrice" style="font-weight: 600;">₹<?php echo number_format($bus['price'], 2); ?></span>
                                </div>
                                <div style="border-top: 2px solid #ddd; padding-top: 0.75rem; display: flex; justify-content: space-between;">
                                    <span style="font-weight: 700;">Total Price:</span>
                                    <span id="totalPrice" style="font-size: 1.3rem; color: var(--primary-color); font-weight: 700;">₹0.00</span>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-primary" style="width: 100%;" disabled>
                                Proceed to Payment
                            </button>
                        </form>
                    </div>

                    <div style="background: #e3f2fd; border: 1px solid #2196F3; border-radius: 8px; padding: 1rem; margin-top: 1rem; font-size: 0.9rem;">
                        <strong style="color: #2196F3;">ℹ️ Important Information:</strong>
                        <ul style="margin-top: 0.5rem; padding-left: 1.5rem;">
                            <li>Tickets are non-transferable</li>
                            <li>Please carry a valid ID proof</li>
                            <li>Arrive at least 30 minutes before departure</li>
                            <li>Cancellations must be done 24 hours before departure</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="loading">
        <div class="spinner"></div>
        <p style="text-align: center; margin-top: 1rem;">Processing...</p>
    </div>

    <footer class="footer">
        <div class="container">
            <p>&copy; 2024 Bus Booking System. All rights reserved.</p>
        </div>
    </footer>

    <script src="../js/main.js"></script>
    <script src="../js/booking.js"></script>
    <script>
        const busData = <?php echo json_encode($bus); ?>;
        document.addEventListener('DOMContentLoaded', function() {
            loadAvailableSeats(<?php echo $bus_id; ?>);
            updateTotalPrice();
        });
    </script>
</body>
</html>