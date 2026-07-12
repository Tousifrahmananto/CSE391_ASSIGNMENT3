CREATE DATABASE IF NOT EXISTS car_workshop;
USE car_workshop;

CREATE TABLE IF NOT EXISTS mechanics (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL
);

CREATE TABLE IF NOT EXISTS appointments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    client_name VARCHAR(100) NOT NULL,
    address TEXT NOT NULL,
    phone VARCHAR(20) NOT NULL,
    car_license VARCHAR(50) NOT NULL,
    engine_number VARCHAR(50) NOT NULL,
    appointment_date DATE NOT NULL,
    mechanic_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (mechanic_id) REFERENCES mechanics(id)
);

CREATE TABLE IF NOT EXISTS admin_users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL
);

INSERT INTO admin_users (username, password_hash)
SELECT 'loop_admin', '$2y$10$mPHdY6FsqfHTykEAlvuFZ.UGS8k2hRsQ68QB2LYYqTW4D5Z2PVR4W'
WHERE NOT EXISTS (SELECT 1 FROM admin_users WHERE username = 'loop_admin');

INSERT INTO mechanics (name)
SELECT name FROM (
    SELECT 'Rahim Ahmed' AS name
    UNION SELECT 'Karim Hossain'
    UNION SELECT 'Sabbir Khan'
    UNION SELECT 'Nayeem Islam'
    UNION SELECT 'Arif Chowdhury'
) AS seed
WHERE NOT EXISTS (SELECT 1 FROM mechanics WHERE mechanics.name = seed.name);
