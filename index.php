<?php
/**
 * Bus Booking System - Main Home Page
 */

session_start();
require_once 'php/config.php';
require_once 'php/classes/Database.php';
require_once 'php/classes/Bus.php';

$db = new Database();
$busModel = new Bus($db);
$buses = $busModel->getAllBuses();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bus Booking System - Book Your Journey</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/responsive.css">
</head>
<body>
    <header class="navbar">
        <div class="container">
            <div class="navbar-brand">
                <h1>🚌 BusBook</h1>
                <p class="tagline">Your Journey, Our Priority</p>
            </div>
            <nav class="navbar-menu">
                <a href="#" class="nav-link active">Home</a>
                <a href="#buses" class="nav-link">Buses</a>
                <a href="#features" class="nav-link">Features</a>
                <a href="#contact" class="nav-link">Contact</a>
            </nav>
        </div>
    </header>

    <section class="hero">
        <div class="hero-content">
            <h2>Find & Book Your Perfect Bus Journey</h2>
            <p>Fast, Secure, and Reliable Bus Booking</p>
        </div>
    </section>

    <section class="search-section">
        <div class="container">
            <form id="searchForm" class="search-form">
                <div class="form-group">
                    <label for="departure">From</label>
                    <input type="text" id="departure" name="departure" placeholder="Departure City" required>
                </div>
                <div class="form-group">
                    <label for="arrival">To</label>
                    <input type="text" id="arrival" name="arrival" placeholder="Arrival City" required>
                </div>
                <div class="form-group">
                    <label for="travelDate">Travel Date</label>
                    <input type="date" id="travelDate" name="travelDate" required>
                </div>
                <button type="submit" class="btn btn-primary">Search Buses</button>
            </form>
        </div>
    </section>

    <section class="buses-section" id="buses">
        <div class="container">
            <h2 class="section-title">Available Buses</h2>
            <div id="busesContainer" class="buses-grid">
                <?php if (!empty($buses)): ?>
                    <?php foreach ($buses as $bus): ?>
                        <div class="bus-card">
                            <div class="bus-header">
                                <h3><?php echo htmlspecialchars($bus['name']); ?></h3>
                                <span class="bus-type"><?php echo htmlspecialchars($bus['bus_type']); ?></span>
                            </div>
                            <div class="bus-details">
                                <div class="detail-item">
                                    <span class="label">From:</span>
                                    <span class="value"><?php echo htmlspecialchars($bus['departure_city']); ?></span>
                                </div>
                                <div class="detail-item">
                                    <span class="label">To:</span>
                                    <span class="value"><?php echo htmlspecialchars($bus['arrival_city']); ?></span>
                                </div>
                                <div class="detail-item">
                                    <span class="label">Departure:</span>
                                    <span class="value"><?php echo date('d M Y, H:i A', strtotime($bus['departure_time'])); ?></span>
                                </div>
                                <div class="detail-item">
                                    <span class="label">Available Seats:</span>
                                    <span class="value highlight"><?php echo htmlspecialchars($bus['available_seats']); ?>/<?php echo htmlspecialchars($bus['total_seats']); ?></span>
                                </div>
                            </div>
                            <div class="bus-price">
                                <span class="price-label">Price per seat:</span>
                                <span class="price-value">₹<?php echo number_format($bus['price'], 2); ?></span>
                            </div>
                            <button class="btn btn-book" onclick="bookBus(<?php echo $bus['id']; ?>)" <?php if ($bus['available_seats'] == 0): ?>disabled<?php endif; ?>>
                                <?php if ($bus['available_seats'] > 0): ?>
                                    Book Now
                                <?php else: ?>
                                    Fully Booked
                                <?php endif; ?>
                            </button>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="no-buses">
                        <p>No buses available at the moment. Please search for routes.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <section class="features-section" id="features">
        <div class="container">
            <h2 class="section-title">Why Choose Us?</h2>
            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon">🔒</div>
                    <h3>Secure Booking</h3>
                    <p>Your transactions are protected with SSL encryption</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">⏱️</div>
                    <h3>Instant Confirmation</h3>
                    <p>Get your booking confirmation in seconds</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">💳</div>
                    <h3>Multiple Payments</h3>
                    <p>Pay via multiple payment methods</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">📞</div>
                    <h3>24/7 Support</h3>
                    <p>Round-the-clock customer support</p>
                </div>
            </div>
        </div>
    </section>

    <section id="contact" style="background: white; padding: 3rem 0; text-align: center;">
        <div class="container">
            <h2 class="section-title">Get in Touch</h2>
            <p style="margin-bottom: 2rem; color: #666;">Contact us for any queries or support</p>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 2rem;">
                <div>
                    <h3 style="color: var(--primary-color); margin-bottom: 0.5rem;">📞 Phone</h3>
                    <p>1-800-BUS-BOOK</p>
                </div>
                <div>
                    <h3 style="color: var(--primary-color); margin-bottom: 0.5rem;">📧 Email</h3>
                    <p>support@busbook.com</p>
                </div>
                <div>
                    <h3 style="color: var(--primary-color); margin-bottom: 0.5rem;">🌐 Website</h3>
                    <p>www.busbook.com</p>
                </div>
            </div>
        </div>
    </section>

    <div class="loading">
        <div class="spinner"></div>
        <p style="text-align: center; margin-top: 1rem;">Loading...</p>
    </div>

    <footer class="footer">
        <div class="container">
            <p>&copy; 2024 Bus Booking System. All rights reserved.</p>
            <div class="footer-links">
                <a href="#">Privacy Policy</a>
                <a href="#">Terms of Service</a>
                <a href="#">Contact Us</a>
            </div>
        </div>
    </footer>

    <script src="js/main.js"></script>
</body>
</html>