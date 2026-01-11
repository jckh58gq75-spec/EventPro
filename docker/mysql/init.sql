-- EventPro Database Initialization
-- Run this once on first deployment

CREATE DATABASE IF NOT EXISTS eventpro;
USE eventpro;

-- Users table
CREATE TABLE IF NOT EXISTS user (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(180) NOT NULL UNIQUE,
    roles JSON NOT NULL,
    password VARCHAR(255) NOT NULL,
    first_name VARCHAR(100),
    last_name VARCHAR(100),
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Events table  
CREATE TABLE IF NOT EXISTS event (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    description TEXT,
    location VARCHAR(255),
    start_date DATETIME NOT NULL,
    end_date DATETIME NOT NULL,
    capacity INT DEFAULT 100,
    price DECIMAL(10, 2) DEFAULT 0.00,
    image VARCHAR(255),
    organizer_id INT,
    status ENUM('draft', 'published', 'cancelled', 'completed') DEFAULT 'draft',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (organizer_id) REFERENCES user(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Participants table
CREATE TABLE IF NOT EXISTS participant (
    id INT AUTO_INCREMENT PRIMARY KEY,
    event_id INT NOT NULL,
    user_id INT,
    email VARCHAR(180) NOT NULL,
    name VARCHAR(200),
    status ENUM('registered', 'confirmed', 'cancelled', 'attended') DEFAULT 'registered',
    ticket_code VARCHAR(50) UNIQUE,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (event_id) REFERENCES event(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES user(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Create admin user (password: admin123 - change this in production!)
INSERT INTO user (email, roles, password, first_name, last_name) 
VALUES ('admin@example.com', '["ROLE_ADMIN"]', '$2y$12$LQv3c1yqBWVHxkd0LHAkCOYz6TtxMQJqhN8/X4oQyHN4y6tJE9FS', 'Admin', 'User');

-- Create sample events
INSERT INTO event (title, description, location, start_date, end_date, capacity, price, organizer_id, status) VALUES
('Tech Conference 2024', 'Annual technology conference featuring the latest innovations', 'Convention Center', '2024-06-15 09:00:00', '2024-06-15 18:00:00', 500, 99.99, 1, 'published'),
('Web Development Workshop', 'Hands-on workshop for web developers', 'Tech Hub', '2024-07-20 10:00:00', '2024-07-20 16:00:00', 30, 49.99, 1, 'published');

