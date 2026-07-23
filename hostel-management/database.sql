-- ============================================
-- Hostel Management System - Database Schema
-- ============================================

CREATE DATABASE IF NOT EXISTS hostel_management;
USE hostel_management;

-- Admins table
CREATE TABLE IF NOT EXISTS admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Rooms table
CREATE TABLE IF NOT EXISTS rooms (
    id INT AUTO_INCREMENT PRIMARY KEY,
    room_number VARCHAR(20) NOT NULL UNIQUE,
    room_type ENUM('Single','Double','Triple','Dormitory') NOT NULL DEFAULT 'Double',
    capacity INT NOT NULL DEFAULT 2,
    floor INT NOT NULL DEFAULT 1,
    monthly_rent DECIMAL(10,2) NOT NULL DEFAULT 0,
    status ENUM('Available','Full','Maintenance') NOT NULL DEFAULT 'Available',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Students table
CREATE TABLE IF NOT EXISTS students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    roll_no VARCHAR(30) NOT NULL UNIQUE,
    email VARCHAR(100),
    phone VARCHAR(20),
    gender ENUM('Male','Female','Other') DEFAULT 'Male',
    address TEXT,
    room_id INT,
    password VARCHAR(255) NULL,
    admission_date DATE NOT NULL,
    status ENUM('Active','Left') NOT NULL DEFAULT 'Active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (room_id) REFERENCES rooms(id) ON DELETE SET NULL
);

-- Fees table
CREATE TABLE IF NOT EXISTS fees (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    month_for VARCHAR(20) NOT NULL,
    due_date DATE,
    paid_date DATE,
    status ENUM('Paid','Pending','Overdue') NOT NULL DEFAULT 'Pending',
    remarks VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE
);

-- Complaints table
CREATE TABLE IF NOT EXISTS complaints (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    subject VARCHAR(150) NOT NULL,
    description TEXT,
    status ENUM('Open','In Progress','Resolved') NOT NULL DEFAULT 'Open',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    resolved_at TIMESTAMP NULL,
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE
);

-- ============================================
-- Sample / Default Data
-- ============================================

-- NOTE: The default admin account is NOT inserted here.
-- After importing this file, open setup.php in your browser once to create it.
-- This guarantees the password hash is generated correctly by your PHP install.

-- Sample rooms
INSERT INTO rooms (room_number, room_type, capacity, floor, monthly_rent, status) VALUES
('101', 'Double', 2, 1, 3000.00, 'Available'),
('102', 'Single', 1, 1, 4500.00, 'Available'),
('103', 'Triple', 3, 1, 2500.00, 'Available'),
('201', 'Double', 2, 2, 3000.00, 'Available'),
('202', 'Dormitory', 6, 2, 1800.00, 'Available');
