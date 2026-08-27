CREATE DATABASE IF NOT EXISTS quickgo;
USE quickgo;

-- Update or Create workers table with full provider fields
CREATE TABLE IF NOT EXISTS workers (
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
);

-- Ensure password column exists if workers table already existed
ALTER TABLE workers ADD COLUMN IF NOT EXISTS password VARCHAR(255) NOT NULL AFTER phone;
ALTER TABLE workers ADD COLUMN IF NOT EXISTS gender VARCHAR(20) DEFAULT 'Male' AFTER password;
ALTER TABLE workers ADD COLUMN IF NOT EXISTS address TEXT AFTER gender;
ALTER TABLE workers ADD COLUMN IF NOT EXISTS availability_status ENUM('Online', 'Offline') DEFAULT 'Online' AFTER status;
ALTER TABLE workers ADD COLUMN IF NOT EXISTS profile_image VARCHAR(255) DEFAULT 'assets/images/default-avatar.png' AFTER rating;
ALTER TABLE workers ADD COLUMN IF NOT EXISTS bank_name VARCHAR(100) DEFAULT '' AFTER profile_image;
ALTER TABLE workers ADD COLUMN IF NOT EXISTS account_number VARCHAR(50) DEFAULT '' AFTER bank_name;
ALTER TABLE workers ADD COLUMN IF NOT EXISTS ifsc_code VARCHAR(20) DEFAULT '' AFTER account_number;

-- Services Table
CREATE TABLE IF NOT EXISTS services (
    id INT AUTO_INCREMENT PRIMARY KEY,
    workerId INT NOT NULL,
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
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (workerId) REFERENCES workers(id) ON DELETE CASCADE
);

ALTER TABLE services ADD COLUMN IF NOT EXISTS workerId INT NOT NULL DEFAULT 1;
ALTER TABLE services ADD COLUMN IF NOT EXISTS workerName VARCHAR(100) DEFAULT 'Provider';
ALTER TABLE services ADD COLUMN IF NOT EXISTS service_type ENUM('Home Service', 'Travel Partner') DEFAULT 'Home Service';
ALTER TABLE services ADD COLUMN IF NOT EXISTS duration VARCHAR(50) DEFAULT '2 Hours';
ALTER TABLE services ADD COLUMN IF NOT EXISTS location VARCHAR(255) DEFAULT 'City Wide';
ALTER TABLE services ADD COLUMN IF NOT EXISTS status ENUM('Active', 'Inactive') DEFAULT 'Active';
ALTER TABLE services ADD COLUMN IF NOT EXISTS image VARCHAR(255) DEFAULT '';
ALTER TABLE services ADD COLUMN IF NOT EXISTS created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP;

-- Travel Posts Table
CREATE TABLE IF NOT EXISTS travel_posts (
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
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (workerId) REFERENCES workers(id) ON DELETE CASCADE
);

-- Bookings Table
CREATE TABLE IF NOT EXISTS bookings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    userId INT DEFAULT 1,
    userName VARCHAR(100) NOT NULL,
    userPhone VARCHAR(20) DEFAULT '+91 98765 43210',
    workerId INT NOT NULL,
    providerName VARCHAR(100) NOT NULL,
    serviceType ENUM('Home Service', 'Travel Partner') NOT NULL,
    title VARCHAR(255) NOT NULL,
    date DATE NOT NULL,
    time VARCHAR(50) DEFAULT '10:00 AM',
    address TEXT,
    note TEXT,
    price DECIMAL(10,2) NOT NULL,
    status ENUM('Pending', 'Confirmed', 'Completed', 'Cancelled') DEFAULT 'Pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (workerId) REFERENCES workers(id) ON DELETE CASCADE
);

ALTER TABLE bookings ADD COLUMN IF NOT EXISTS userPhone VARCHAR(20) DEFAULT '+91 98765 43210';
ALTER TABLE bookings ADD COLUMN IF NOT EXISTS workerId INT NOT NULL DEFAULT 1;
ALTER TABLE bookings ADD COLUMN IF NOT EXISTS time VARCHAR(50) DEFAULT '10:00 AM';
ALTER TABLE bookings ADD COLUMN IF NOT EXISTS address TEXT;
ALTER TABLE bookings ADD COLUMN IF NOT EXISTS note TEXT;
ALTER TABLE bookings ADD COLUMN IF NOT EXISTS created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP;

-- Reviews Table
CREATE TABLE IF NOT EXISTS reviews (
    id INT AUTO_INCREMENT PRIMARY KEY,
    workerId INT NOT NULL,
    userId INT DEFAULT 1,
    userName VARCHAR(100) NOT NULL,
    rating INT NOT NULL,
    comment TEXT NOT NULL,
    createdAt TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (workerId) REFERENCES workers(id) ON DELETE CASCADE
);

-- Notifications Table
CREATE TABLE IF NOT EXISTS notifications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    workerId INT NOT NULL,
    title VARCHAR(255) NOT NULL,
    message TEXT NOT NULL,
    type VARCHAR(50) DEFAULT 'info',
    isRead TINYINT(1) DEFAULT 0,
    createdAt TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (workerId) REFERENCES workers(id) ON DELETE CASCADE
);

-- Transactions Table
CREATE TABLE IF NOT EXISTS transactions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    workerId INT NOT NULL,
    bookingId INT DEFAULT NULL,
    transactionId VARCHAR(100) NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    type ENUM('Earning', 'Payout') DEFAULT 'Earning',
    status ENUM('Completed', 'Pending', 'Processing') DEFAULT 'Completed',
    date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (workerId) REFERENCES workers(id) ON DELETE CASCADE
);

-- Seed Sample Provider Account if not exists
-- Email: vinay@quickgo.com / Password: provider123 ($2y$10$8.73pUuEThbndN5098gVeu8Pyl7g.lBwIedxS0a9T9e03d.SgWwxy)
INSERT INTO workers (id, name, email, phone, password, gender, address, skills, experience, status, availability_status, rating, joinedDate)
VALUES 
(1, 'Vinay Kumar', 'vinay@quickgo.com', '+91 95555 11111', '$2y$10$8.73pUuEThbndN5098gVeu8Pyl7g.lBwIedxS0a9T9e03d.SgWwxy', 'Male', 'Ring Road, Surat, Gujarat', 'Home Cleaning', '3-5 years', 'Approved', 'Online', 4.85, '2026-04-12')
ON DUPLICATE KEY UPDATE 
password = '$2y$10$8.73pUuEThbndN5098gVeu8Pyl7g.lBwIedxS0a9T9e03d.SgWwxy';

-- Seed Services
INSERT INTO services (id, workerId, workerName, title, category, service_type, price, duration, location, description, status) VALUES
(1, 1, 'Vinay Kumar', 'Deep Home Cleaning Service', 'Home Cleaning', 'Home Service', 150.00, '3 Hours', 'Full City', 'Complete deep cleaning of apartments, includes vacuuming, dusting, scrubbing bathroom and kitchen.', 'Active'),
(2, 1, 'Vinay Kumar', 'Sofa & Carpet Sanitization', 'Home Cleaning', 'Home Service', 80.00, '2 Hours', 'Full City', 'High-pressure steam sanitization for living room sofas, cushions, and area rugs.', 'Active')
ON DUPLICATE KEY UPDATE title=VALUES(title);

-- Seed Bookings
INSERT INTO bookings (id, userId, userName, userPhone, workerId, providerName, serviceType, title, date, time, address, note, price, status) VALUES
(1, 1, 'Smit Patel', '+91 98765 43210', 1, 'Vinay Kumar', 'Home Service', 'Deep Home Cleaning Service', '2026-07-12', '10:00 AM', 'A-402, Royal Palace, Surat', 'Please bring extra vacuum attachments', 150.00, 'Completed'),
(2, 2, 'Priya Sharma', '+91 99887 76655', 1, 'Vinay Kumar', 'Home Service', 'Sofa & Carpet Sanitization', '2026-08-28', '02:30 PM', '12, Shanti Vihar, Surat', 'Main door key is with watchman if delayed', 80.00, 'Pending'),
(3, 3, 'Rohan Shah', '+91 98765 12345', 1, 'Vinay Kumar', 'Home Service', 'Deep Home Cleaning Service', '2026-08-29', '11:00 AM', 'B-101, Green Acres, Surat', 'Call 10 mins before arrival', 150.00, 'Confirmed')
ON DUPLICATE KEY UPDATE status=VALUES(status);

-- Seed Reviews
INSERT INTO reviews (id, workerId, userId, userName, rating, comment) VALUES
(1, 1, 1, 'Smit Patel', 5, 'Vinay did an outstanding job cleaning our apartment! Extremely thorough and professional.'),
(2, 1, 4, 'Aarav Mehta', 4, 'Great work on sofa cleaning. Arrived right on time.')
ON DUPLICATE KEY UPDATE comment=VALUES(comment);

-- Seed Notifications
INSERT INTO notifications (id, workerId, title, message, type, isRead) VALUES
(1, 1, 'New Booking Request', 'Priya Sharma booked Sofa & Carpet Sanitization for Aug 28.', 'booking', 0),
(2, 1, 'Payout Processed', 'Weekly payout of $150.00 transferred to your account.', 'payment', 1)
ON DUPLICATE KEY UPDATE title=VALUES(title);

-- Seed Transactions
INSERT INTO transactions (id, workerId, bookingId, transactionId, amount, type, status) VALUES
(1, 1, 1, 'TXN-984321', 150.00, 'Earning', 'Completed'),
(2, 1, 2, 'TXN-984322', 80.00, 'Earning', 'Pending')
ON DUPLICATE KEY UPDATE amount=VALUES(amount);
