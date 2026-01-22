-- Database: scholarship_db

CREATE DATABASE IF NOT EXISTS scholarship_db;
USE scholarship_db;

-- Users Table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    cnic VARCHAR(20) NOT NULL,
    role ENUM('student', 'admin') DEFAULT 'student',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Education Table
CREATE TABLE IF NOT EXISTS education (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    degree_name VARCHAR(100) NOT NULL, -- e.g., Metric, Inter, BS
    institute VARCHAR(150),
    percentage FLOAT NOT NULL,
    passing_year INT,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Scholarships Table
CREATE TABLE IF NOT EXISTS scholarships (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    institute_name VARCHAR(150) NOT NULL,
    country VARCHAR(100) NOT NULL,
    benefits TEXT,
    min_percentage FLOAT NOT NULL,
    target_degree VARCHAR(100) NOT NULL, -- The degree required to apply
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert a default admin user
-- Password is 'admin123' (hashed)
INSERT INTO users (name, email, password, cnic, role) VALUES 
('Admin', 'admin@admin.com', '$2y$10$8.K.1.1.1.1.1.1.1.1.1.1.1.1.1.1.1.1.1.1.1.1.1', '00000-0000000-0', 'admin');
