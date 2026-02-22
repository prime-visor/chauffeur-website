-- Chauffeur Service System Database Schema
CREATE DATABASE IF NOT EXISTS chauffeur_system;
USE chauffeur_system;

CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100),
  email VARCHAR(100) UNIQUE,
  phone VARCHAR(20),
  role ENUM('admin','driver','client') NOT NULL DEFAULT 'client',
  password VARCHAR(255),
  status ENUM('active','inactive') DEFAULT 'active',
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS subscribers (
  id INT AUTO_INCREMENT PRIMARY KEY,
  email VARCHAR(100) UNIQUE NOT NULL,
  name VARCHAR(100),
  subscribed_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  status ENUM('active','unsubscribed') DEFAULT 'active'
);

CREATE TABLE IF NOT EXISTS vehicles (
  id INT AUTO_INCREMENT PRIMARY KEY,
  type ENUM('car','helicopter') NOT NULL,
  tier ENUM('economy','business','executive','helicopter') NOT NULL,
  name VARCHAR(100),
  reg_no VARCHAR(50),
  location VARCHAR(100),
  capacity INT,
  image VARCHAR(255),
  status ENUM('available','booked','maintenance') DEFAULT 'available'
);

CREATE TABLE IF NOT EXISTS bookings (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NULL,
  vehicle_id INT NULL,
  client_name VARCHAR(100) NOT NULL,
  client_email VARCHAR(100) NOT NULL,
  client_phone VARCHAR(20) NOT NULL,
  pickup_location TEXT NOT NULL,
  dropoff_location TEXT NOT NULL,
  service_tier ENUM('economy','business','executive','helicopter') NOT NULL,
  pickup_time DATETIME NOT NULL,
  special_requests TEXT,
  status ENUM('pending','confirmed','in_progress','completed','cancelled') DEFAULT 'pending',
  amount DECIMAL(10,2),
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
  FOREIGN KEY (vehicle_id) REFERENCES vehicles(id) ON DELETE SET NULL
);

CREATE TABLE IF NOT EXISTS drivers (
  user_id INT PRIMARY KEY,
  license_no VARCHAR(50),
  assigned_vehicle_id INT,
  phone VARCHAR(20),
  FOREIGN KEY (user_id) REFERENCES users(id)
);

CREATE TABLE IF NOT EXISTS payments (
  id INT AUTO_INCREMENT PRIMARY KEY,
  booking_id INT,
  method ENUM('mpesa','card','cash'),
  amount DECIMAL(10,2),
  mpesa_code VARCHAR(100),
  status ENUM('pending','paid','failed') DEFAULT 'pending',
  timestamp DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (booking_id) REFERENCES bookings(id)
);

CREATE TABLE IF NOT EXISTS receipts (
  id INT AUTO_INCREMENT PRIMARY KEY,
  booking_id INT,
  receipt_url VARCHAR(255),
  stamped_by_driver BOOLEAN DEFAULT FALSE,
  stamped_at DATETIME,
  FOREIGN KEY (booking_id) REFERENCES bookings(id)
);

CREATE TABLE IF NOT EXISTS contact_messages (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(100) NOT NULL,
  subject VARCHAR(255),
  message TEXT NOT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  status ENUM('new','read','replied') DEFAULT 'new'
);

-- Default admin user - run admin/reset_password.php to set password to admin123
INSERT INTO users (name, email, phone, role, password, status) VALUES 
('Administrator', 'admin@chauffeur.com', '+1234567890', 'admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'active')
ON DUPLICATE KEY UPDATE id=id;

-- Sample vehicles
INSERT INTO vehicles (type, tier, name, reg_no, capacity, status) VALUES
('car', 'economy', 'Toyota Camry', 'KCA 123A', 4, 'available'),
('car', 'business', 'Mercedes E-Class', 'KCB 456B', 4, 'available'),
('car', 'executive', 'Mercedes S-Class', 'KCE 789C', 4, 'available'),
('helicopter', 'helicopter', 'Executive Helicopter', '5Y-HELI', 4, 'available')
ON DUPLICATE KEY UPDATE id=id;
