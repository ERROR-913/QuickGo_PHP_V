<?php
// Database Configuration for QuickGo Provider Panel
if (!defined('DB_HOST')) define('DB_HOST', 'localhost');
if (!defined('DB_USER')) define('DB_USER', 'root');
if (!defined('DB_PASS')) define('DB_PASS', '');
if (!defined('DB_NAME')) define('DB_NAME', 'quickgo');

$conn = null;
$db_error = null;

try {
    // Connect to MySQL server
    $conn = @new mysqli(DB_HOST, DB_USER, DB_PASS);

    if ($conn->connect_error) {
        $db_error = "Database Connection Failed: " . $conn->connect_error;
        $conn = null;
    } else {
        // Create database if not exists
        $conn->query("CREATE DATABASE IF NOT EXISTS " . DB_NAME);

        if (!$conn->select_db(DB_NAME)) {
            $db_error = "Database Selection Failed: " . $conn->error;
            $conn = null;
        } else {
            $conn->set_charset("utf8mb4");
            
            // Auto-ensure base tables exist if needed
            $conn->query("CREATE TABLE IF NOT EXISTS workers (
                id INT AUTO_INCREMENT PRIMARY KEY,
                name VARCHAR(100) NOT NULL,
                email VARCHAR(100) NOT NULL UNIQUE,
                phone VARCHAR(20) NOT NULL,
                password VARCHAR(255) NOT NULL,
                gender VARCHAR(20) DEFAULT 'Male',
                address TEXT,
                skills VARCHAR(255) NOT NULL DEFAULT 'Home Cleaning',
                experience VARCHAR(50) DEFAULT '1-2 years',
                status ENUM('Pending', 'Approved', 'Rejected') DEFAULT 'Approved',
                availability_status ENUM('Online', 'Offline') DEFAULT 'Online',
                rating DECIMAL(3,2) DEFAULT 4.80,
                profile_image VARCHAR(255) DEFAULT 'assets/images/default-avatar.png',
                bank_name VARCHAR(100) DEFAULT '',
                account_number VARCHAR(50) DEFAULT '',
                ifsc_code VARCHAR(20) DEFAULT '',
                joinedDate DATE DEFAULT CURRENT_DATE
            )");

            // Auto-ensure columns exist in workers table if created earlier
            $conn->query("ALTER TABLE workers ADD COLUMN IF NOT EXISTS password VARCHAR(255) NOT NULL DEFAULT ''");
            $conn->query("ALTER TABLE workers ADD COLUMN IF NOT EXISTS gender VARCHAR(20) DEFAULT 'Male'");
            $conn->query("ALTER TABLE workers ADD COLUMN IF NOT EXISTS address TEXT");
            $conn->query("ALTER TABLE workers ADD COLUMN IF NOT EXISTS skills VARCHAR(255) NOT NULL DEFAULT 'Home Cleaning'");
            $conn->query("ALTER TABLE workers ADD COLUMN IF NOT EXISTS experience VARCHAR(50) DEFAULT '1-2 years'");
            $conn->query("ALTER TABLE workers ADD COLUMN IF NOT EXISTS availability_status ENUM('Online', 'Offline') DEFAULT 'Online'");
            $conn->query("ALTER TABLE workers ADD COLUMN IF NOT EXISTS rating DECIMAL(3,2) DEFAULT 4.80");
            $conn->query("ALTER TABLE workers ADD COLUMN IF NOT EXISTS profile_image VARCHAR(255) DEFAULT 'assets/images/default-avatar.png'");
            $conn->query("ALTER TABLE workers ADD COLUMN IF NOT EXISTS bank_name VARCHAR(100) DEFAULT ''");
            $conn->query("ALTER TABLE workers ADD COLUMN IF NOT EXISTS account_number VARCHAR(50) DEFAULT ''");
            $conn->query("ALTER TABLE workers ADD COLUMN IF NOT EXISTS ifsc_code VARCHAR(20) DEFAULT ''");
            $conn->query("ALTER TABLE workers ADD COLUMN IF NOT EXISTS joinedDate DATE DEFAULT CURRENT_DATE");

            // Auto-ensure bookings table and workerId column exist
            $conn->query("CREATE TABLE IF NOT EXISTS bookings (
                id INT AUTO_INCREMENT PRIMARY KEY,
                userId INT DEFAULT 1,
                userName VARCHAR(100) NOT NULL,
                userPhone VARCHAR(20) DEFAULT '+91 98765 43210',
                workerId INT NOT NULL DEFAULT 1,
                providerName VARCHAR(100) NOT NULL,
                serviceType ENUM('Home Service', 'Travel Partner') NOT NULL,
                title VARCHAR(255) NOT NULL,
                date DATE NOT NULL,
                time VARCHAR(50) DEFAULT '10:00 AM',
                address TEXT,
                note TEXT,
                price DECIMAL(10,2) NOT NULL,
                status ENUM('Pending', 'Confirmed', 'Completed', 'Cancelled') DEFAULT 'Pending',
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            )");

            $conn->query("ALTER TABLE bookings ADD COLUMN IF NOT EXISTS userPhone VARCHAR(20) DEFAULT '+91 98765 43210'");
            $conn->query("ALTER TABLE bookings ADD COLUMN IF NOT EXISTS workerId INT NOT NULL DEFAULT 1");
            $conn->query("ALTER TABLE bookings ADD COLUMN IF NOT EXISTS time VARCHAR(50) DEFAULT '10:00 AM'");
            $conn->query("ALTER TABLE bookings ADD COLUMN IF NOT EXISTS address TEXT");
            $conn->query("ALTER TABLE bookings ADD COLUMN IF NOT EXISTS note TEXT");
            $conn->query("ALTER TABLE bookings ADD COLUMN IF NOT EXISTS created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP");

            // Auto-ensure services table and columns
            $conn->query("CREATE TABLE IF NOT EXISTS services (
                id INT AUTO_INCREMENT PRIMARY KEY,
                workerId INT NOT NULL DEFAULT 1,
                workerName VARCHAR(100) NOT NULL,
                title VARCHAR(255) NOT NULL,
                category VARCHAR(100) NOT NULL,
                service_type ENUM('Home Service', 'Travel Partner') DEFAULT 'Home Service',
                price DECIMAL(10,2) NOT NULL,
                duration VARCHAR(50) DEFAULT '2 Hours',
                location VARCHAR(255) DEFAULT 'City Wide',
                description TEXT NOT NULL,
                status ENUM('Active', 'Inactive') DEFAULT 'Active',
                image VARCHAR(255) DEFAULT '',
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            )");

            $conn->query("ALTER TABLE services ADD COLUMN IF NOT EXISTS workerId INT NOT NULL DEFAULT 1");
            $conn->query("ALTER TABLE services ADD COLUMN IF NOT EXISTS workerName VARCHAR(100) DEFAULT 'Provider'");
            $conn->query("ALTER TABLE services ADD COLUMN IF NOT EXISTS service_type ENUM('Home Service', 'Travel Partner') DEFAULT 'Home Service'");
            $conn->query("ALTER TABLE services ADD COLUMN IF NOT EXISTS duration VARCHAR(50) DEFAULT '2 Hours'");
            $conn->query("ALTER TABLE services ADD COLUMN IF NOT EXISTS location VARCHAR(255) DEFAULT 'City Wide'");
            $conn->query("ALTER TABLE services ADD COLUMN IF NOT EXISTS status ENUM('Active', 'Inactive') DEFAULT 'Active'");
            $conn->query("ALTER TABLE services ADD COLUMN IF NOT EXISTS image VARCHAR(255) DEFAULT ''");
            $conn->query("ALTER TABLE services ADD COLUMN IF NOT EXISTS created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP");

            // Auto-ensure travel_posts, reviews, notifications, transactions tables exist
            $conn->query("CREATE TABLE IF NOT EXISTS travel_posts (
                id INT AUTO_INCREMENT PRIMARY KEY,
                workerId INT NOT NULL,
                workerName VARCHAR(100) NOT NULL,
                type ENUM('Trip Partner', 'Ride Partner') NOT NULL,
                title VARCHAR(255) NOT NULL,
                destination VARCHAR(255) NOT NULL,
                departureDate DATE NOT NULL,
                slots INT NOT NULL,
                price DECIMAL(10,2) NOT NULL,
                description TEXT NOT NULL,
                status ENUM('Active', 'Inactive') DEFAULT 'Active',
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            )");

            $conn->query("CREATE TABLE IF NOT EXISTS reviews (
                id INT AUTO_INCREMENT PRIMARY KEY,
                workerId INT NOT NULL,
                userId INT DEFAULT 1,
                userName VARCHAR(100) NOT NULL,
                rating INT NOT NULL,
                comment TEXT NOT NULL,
                createdAt TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            )");

            $conn->query("CREATE TABLE IF NOT EXISTS notifications (
                id INT AUTO_INCREMENT PRIMARY KEY,
                workerId INT NOT NULL,
                title VARCHAR(255) NOT NULL,
                message TEXT NOT NULL,
                type VARCHAR(50) DEFAULT 'info',
                isRead TINYINT(1) DEFAULT 0,
                createdAt TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            )");

            $conn->query("CREATE TABLE IF NOT EXISTS transactions (
                id INT AUTO_INCREMENT PRIMARY KEY,
                workerId INT NOT NULL,
                bookingId INT DEFAULT NULL,
                transactionId VARCHAR(100) NOT NULL,
                amount DECIMAL(10,2) NOT NULL,
                type ENUM('Earning', 'Payout') DEFAULT 'Earning',
                status ENUM('Completed', 'Pending', 'Processing') DEFAULT 'Completed',
                date TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            )");
        }
    }
} catch (Exception $e) {
    $db_error = $e->getMessage();
    $conn = null;
}

if (!function_exists('db_escape')) {
    function db_escape($str) {
        global $conn;
        if ($conn) {
            return $conn->real_escape_string($str);
        }
        return addslashes($str);
    }
}

// Function to start session safely
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
