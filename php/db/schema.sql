-- Bus Booking System Database Schema

-- Create databases
CREATE DATABASE IF NOT EXISTS bus_booking_system;
USE bus_booking_system;

-- Buses table
CREATE TABLE buses (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    bus_type VARCHAR(50) NOT NULL,
    departure_city VARCHAR(100) NOT NULL,
    arrival_city VARCHAR(100) NOT NULL,
    departure_time DATETIME NOT NULL,
    arrival_time DATETIME NOT NULL,
    total_seats INT NOT NULL DEFAULT 50,
    available_seats INT NOT NULL DEFAULT 50,
    price DECIMAL(10, 2) NOT NULL,
    status VARCHAR(20) DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_cities (departure_city, arrival_city),
    INDEX idx_status (status)
);

-- Seats table
CREATE TABLE seats (
    id INT PRIMARY KEY AUTO_INCREMENT,
    bus_id INT NOT NULL,
    seat_number VARCHAR(10) NOT NULL,
    is_booked BOOLEAN DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (bus_id) REFERENCES buses(id) ON DELETE CASCADE,
    UNIQUE KEY unique_seat (bus_id, seat_number),
    INDEX idx_booked (is_booked)
);

-- Bookings table
CREATE TABLE bookings (
    id INT PRIMARY KEY AUTO_INCREMENT,
    bus_id INT NOT NULL,
    seat_id INT NOT NULL,
    passenger_name VARCHAR(100) NOT NULL,
    passenger_email VARCHAR(100) NOT NULL,
    passenger_phone VARCHAR(20) NOT NULL,
    total_price DECIMAL(10, 2) NOT NULL,
    booking_date DATETIME NOT NULL,
    payment_status VARCHAR(20) DEFAULT 'pending',
    status VARCHAR(20) DEFAULT 'confirmed',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (bus_id) REFERENCES buses(id) ON DELETE CASCADE,
    FOREIGN KEY (seat_id) REFERENCES seats(id) ON DELETE CASCADE,
    INDEX idx_email (passenger_email),
    INDEX idx_status (status),
    INDEX idx_booking_date (booking_date)
);

-- Payments table
CREATE TABLE payments (
    id INT PRIMARY KEY AUTO_INCREMENT,
    booking_id INT NOT NULL,
    amount DECIMAL(10, 2) NOT NULL,
    payment_method VARCHAR(50) NOT NULL,
    transaction_id VARCHAR(100),
    status VARCHAR(20) DEFAULT 'pending',
    payment_date DATETIME,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (booking_id) REFERENCES bookings(id) ON DELETE CASCADE,
    INDEX idx_status (status)
);

-- Users table (for admin)
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(100) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role VARCHAR(20) DEFAULT 'user',
    status VARCHAR(20) DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_email (email)
);

-- Sample data for buses
INSERT INTO buses (name, bus_type, departure_city, arrival_city, departure_time, arrival_time, total_seats, available_seats, price, status) VALUES
('Express One', 'AC Sleeper', 'Mumbai', 'Bangalore', '2024-06-10 22:00:00', '2024-06-11 08:00:00', 50, 45, 1500.00, 'active'),
('Premium Coach', 'AC Semi-Sleeper', 'Delhi', 'Jaipur', '2024-06-10 20:30:00', '2024-06-11 02:30:00', 48, 40, 800.00, 'active'),
('City Connect', 'Non-AC', 'Pune', 'Aurangabad', '2024-06-10 07:00:00', '2024-06-10 13:00:00', 60, 55, 500.00, 'active'),
('Night Traveler', 'AC Sleeper', 'Chennai', 'Bangalore', '2024-06-10 23:00:00', '2024-06-11 07:00:00', 52, 48, 1200.00, 'active'),
('Quick Ride', 'AC Seater', 'Hyderabad', 'Vijayawada', '2024-06-10 06:00:00', '2024-06-10 09:00:00', 45, 30, 350.00, 'active');

-- Generate seats for sample buses
INSERT INTO seats (bus_id, seat_number, is_booked) VALUES
(1, 'A1', 0), (1, 'A2', 0), (1, 'A3', 0), (1, 'A4', 0), (1, 'A5', 0),
(1, 'B1', 0), (1, 'B2', 0), (1, 'B3', 0), (1, 'B4', 0), (1, 'B5', 1),
(2, 'A1', 0), (2, 'A2', 0), (2, 'A3', 0), (2, 'A4', 0), (2, 'A5', 0),
(2, 'B1', 0), (2, 'B2', 0), (2, 'B3', 1), (2, 'B4', 0), (2, 'B5', 0),
(3, 'A1', 0), (3, 'A2', 0), (3, 'A3', 0), (3, 'A4', 0), (3, 'A5', 0),
(3, 'B1', 0), (3, 'B2', 0), (3, 'B3', 0), (3, 'B4', 0), (3, 'B5', 0);