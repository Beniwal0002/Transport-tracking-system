CREATE DATABASE IF NOT EXISTS transport_tracking CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE transport_tracking;

CREATE TABLE IF NOT EXISTS admin_users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS consignments (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    tracking_id VARCHAR(30) NOT NULL UNIQUE,
    sender_name VARCHAR(120) NOT NULL,
    receiver_name VARCHAR(120) NOT NULL,
    origin VARCHAR(120) NOT NULL,
    destination VARCHAR(120) NOT NULL,
    current_status VARCHAR(150) NOT NULL DEFAULT 'Booked',
    current_location VARCHAR(150) NULL,
    status_updated_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    expected_delivery_date DATE NULL,
    show_expected_delivery TINYINT(1) NOT NULL DEFAULT 1,
    payment_status ENUM('Paid', 'Unpaid', 'Partial') NOT NULL DEFAULT 'Unpaid',
    delivered_at DATETIME NULL,
    is_closed TINYINT(1) NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

INSERT INTO admin_users (username, password_hash)
VALUES ('admin', '$2y$12$VQCflj2M2lk/ePHGwsdvauh2EFO8dq.BrVEKxvbcgikPRaR1fBQVi')
ON DUPLICATE KEY UPDATE username = username;

DROP TRIGGER IF EXISTS trg_auto_close_delivered;
DELIMITER $$
CREATE TRIGGER trg_auto_close_delivered
BEFORE UPDATE ON consignments
FOR EACH ROW
BEGIN
    IF LOWER(NEW.current_status) = 'delivered' THEN
        SET NEW.is_closed = 1;
        IF NEW.delivered_at IS NULL THEN
            SET NEW.delivered_at = NOW();
        END IF;
    END IF;
END$$
DELIMITER ;
