<?php
/**
 * Bus Booking System - Booking Confirmation Page
 */

session_start();
require_once '../php/config.php';
require_once '../php/classes/Database.php';
require_once '../php/classes/Booking.php';

$booking_id = $_GET['booking_id'] ?? null;

if (!$booking_id) {
    header('Location: ../index.php');
    exit;
}

$db = new Database();
$bookingModel = new Booking($db);
$booking = $bookingModel->getBookingById($booking_id);

if (!$booking) {
    header('Location: ../index.php');
    exit;
}

$ticket = $bookingModel->generateTicket($booking_id);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Confirmed - Bus Booking System</title>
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
            <div class="confirmation-card">
                <div class="success-icon">✅</div>
                <h2>Booking Confirmed!</h2>
                <p style="color: #666; margin-bottom: 1.5rem;">
                    Your booking has been successfully confirmed. Your ticket details are below.
                </p>

                <div class="ticket-details">
                    <h4>📋 Ticket Information</h4>
                    <div class="ticket-row">
                        <strong>Ticket Number:</strong>
                        <span style="color: var(--primary-color); font-weight: 700;">
                            <?php echo htmlspecialchars($ticket['ticket_number']); ?>
                        </span>
                    </div>
                    <div class="ticket-row">
                        <strong>Booking ID:</strong>
                        <span><?php echo htmlspecialchars($booking['id']); ?></span>
                    </div>
                    <div class="ticket-row">
                        <strong>Booking Date:</strong>
                        <span><?php echo date('d M Y, H:i A', strtotime($booking['booking_date'])); ?></span>
                    </div>
                </div>

                <div class="ticket-details">
                    <h4>👤 Passenger Information</h4>
                    <div class="ticket-row">
                        <strong>Name:</strong>
                        <span><?php echo htmlspecialchars($booking['passenger_name']); ?></span>
                    </div>
                    <div class="ticket-row">
                        <strong>Email:</strong>
                        <span><?php echo htmlspecialchars($booking['passenger_email']); ?></span>
                    </div>
                    <div class="ticket-row">
                        <strong>Phone:</strong>
                        <span><?php echo htmlspecialchars($booking['passenger_phone']); ?></span>
                    </div>
                </div>

                <div class="ticket-details">
                    <h4>🚌 Travel Information</h4>
                    <div class="ticket-row">
                        <strong>Bus Name:</strong>
                        <span><?php echo htmlspecialchars($booking['bus_name']); ?></span>
                    </div>
                    <div class="ticket-row">
                        <strong>Route:</strong>
                        <span>
                            <?php echo htmlspecialchars($booking['departure_city']); ?> 
                            → 
                            <?php echo htmlspecialchars($booking['arrival_city']); ?>
                        </span>
                    </div>
                    <div class="ticket-row">
                        <strong>Departure:</strong>
                        <span><?php echo date('d M Y, H:i A', strtotime($booking['departure_time'])); ?></span>
                    </div>
                    <div class="ticket-row">
                        <strong>Seat Number:</strong>
                        <span style="background: var(--primary-color); color: white; padding: 0.25rem 0.5rem; border-radius: 4px; font-weight: 600;">
                            <?php echo htmlspecialchars($booking['seat_number']); ?>
                        </span>
                    </div>
                </div>

                <div class="ticket-details">
                    <h4>💰 Price Details</h4>
                    <div class="ticket-row">
                        <strong>Total Amount:</strong>
                        <span style="color: var(--primary-color); font-size: 1.1rem; font-weight: 700;">
                            ₹<?php echo number_format($booking['total_price'], 2); ?>
                        </span>
                    </div>
                    <div class="ticket-row">
                        <strong>Payment Status:</strong>
                        <span style="background: #4caf50; color: white; padding: 0.25rem 0.75rem; border-radius: 4px; font-weight: 600;">
                            Confirmed
                        </span>
                    </div>
                </div>

                <div style="background: #fff3cd; border: 1px solid #ffc107; border-radius: 8px; padding: 1rem; margin: 1.5rem 0; text-align: left;">
                    <strong style="color: #856404;">⚠️ Important Information:</strong>
                    <ul style="margin-top: 0.75rem; padding-left: 1.5rem; color: #856404;">
                        <li>A confirmation email has been sent to <?php echo htmlspecialchars($booking['passenger_email']); ?></li>
                        <li>Please carry a valid ID proof (Aadhaar, Passport, or Driving License)</li>
                        <li>Arrive at the boarding point at least 30 minutes before departure</li>
                        <li>Cancellations must be done 24 hours before the departure time</li>
                        <li>Keep your ticket number safe for reference</li>
                    </ul>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-top: 2rem;">
                    <button onclick="window.print()" class="btn btn-primary" style="background-color: #2196F3; cursor: pointer;">
                        🖨️ Print Ticket
                    </button>
                    <button onclick="window.location.href='../index.php'" class="btn btn-primary" style="cursor: pointer;">
                        Back to Home
                    </button>
                </div>
            </div>

            <div style="text-align: center; margin-top: 3rem; color: #666;">
                <p>Need help? Contact our support team:</p>
                <p style="font-weight: 600;">📞 1-800-BUS-BOOK | 📧 support@busbook.com</p>
            </div>
        </div>
    </section>

    <footer class="footer">
        <div class="container">
            <p>&copy; 2024 Bus Booking System. All rights reserved.</p>
        </div>
    </footer>

    <script src="../js/main.js"></script>
</body>
</html>