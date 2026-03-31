CREATE DATABASE IF NOT EXISTS courier_db;
USE courier_db;

-- Table for Admin and Employees
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    contact VARCHAR(15),
    loginid VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'employee', 'customer') NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table for Courier Booking
CREATE TABLE IF NOT EXISTS couriers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_name VARCHAR(100) NOT NULL,
    address TEXT NOT NULL,
    weight DECIMAL(10, 2) NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    awb_no VARCHAR(20) UNIQUE NOT NULL,
    booking_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table for Tracking
CREATE TABLE IF NOT EXISTS tracking (
    id INT AUTO_INCREMENT PRIMARY KEY,
    awb_no VARCHAR(20) NOT NULL,
    delivery_status VARCHAR(100) DEFAULT 'Pending',
    remarks TEXT,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (awb_no) REFERENCES couriers(awb_no) ON DELETE CASCADE
);

-- Table for Complaints
CREATE TABLE IF NOT EXISTS complaints (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    complaint TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table for Feedback
CREATE TABLE IF NOT EXISTS feedback (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    feedback TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table for Postal Cost Calculation
CREATE TABLE IF NOT EXISTS cost_calculator (
    id INT AUTO_INCREMENT PRIMARY KEY,
    weight_range VARCHAR(50) NOT NULL,
    price_per_km DECIMAL(10, 2) NOT NULL,
    base_price DECIMAL(10, 2) NOT NULL
);

-- Insert a default Admin
INSERT INTO users (name, email, contact, loginid, password, role) 
VALUES ('Admin', 'admin@courier.com', '1234567890', 'admin', 'admin123', 'admin');
