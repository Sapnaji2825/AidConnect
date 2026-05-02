CREATE DATABASE IF NOT EXISTS materialdb CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE materialdb;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS donation_records;
DROP TABLE IF EXISTS material_requests;
DROP TABLE IF EXISTS donors;
DROP TABLE IF EXISTS admins;
DROP TABLE IF EXISTS centers;
DROP TABLE IF EXISTS users;
SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(80) NOT NULL,
    last_name VARCHAR(80) NOT NULL,
    date_of_birth DATE NOT NULL,
    gender ENUM('Male','Female','Other') NOT NULL,
    email VARCHAR(160) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    phone VARCHAR(30) NOT NULL,
    address VARCHAR(255) NOT NULL,
    zip_code VARCHAR(20) NOT NULL,
    role ENUM('user','admin') NOT NULL DEFAULT 'user',
    status ENUM('Active','Inactive') NOT NULL DEFAULT 'Active',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE admins (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL UNIQUE,
    position VARCHAR(120) NOT NULL DEFAULT 'System Administrator',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_admin_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE centers (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(160) NOT NULL,
    contact_person VARCHAR(120) DEFAULT NULL,
    phone VARCHAR(30) NOT NULL,
    email VARCHAR(160) DEFAULT NULL,
    address VARCHAR(255) NOT NULL,
    city VARCHAR(100) NOT NULL,
    state VARCHAR(100) NOT NULL,
    zip_code VARCHAR(20) NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE donors (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    center_id INT UNSIGNED DEFAULT NULL,
    category ENUM('Clothes','Accessories','Books','Footwear','Electronics','Household Items','Toys','Stationery','Furniture','Other') NOT NULL,
    item_name VARCHAR(160) NOT NULL,
    quantity INT UNSIGNED NOT NULL DEFAULT 1,
    condition_status ENUM('New','Like New','Good','Usable') NOT NULL DEFAULT 'Good',
    pickup_method ENUM('Drop-off','Pickup Needed') NOT NULL DEFAULT 'Drop-off',
    description TEXT,
    availability_status ENUM('Available','Reserved','Delivered','Inactive') NOT NULL DEFAULT 'Available',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_donor_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    CONSTRAINT fk_donor_center FOREIGN KEY (center_id) REFERENCES centers(id) ON DELETE SET NULL,
    INDEX idx_donor_search (category, item_name, availability_status)
) ENGINE=InnoDB;

CREATE TABLE material_requests (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    center_id INT UNSIGNED DEFAULT NULL,
    recipient_name VARCHAR(160) NOT NULL,
    category ENUM('Clothes','Accessories','Books','Footwear','Electronics','Household Items','Toys','Stationery','Furniture','Other') NOT NULL,
    item_name VARCHAR(160) NOT NULL,
    request_type ENUM('Urgent','Normal') NOT NULL DEFAULT 'Normal',
    quantity INT UNSIGNED NOT NULL DEFAULT 1,
    phone VARCHAR(30) NOT NULL,
    address VARCHAR(255) NOT NULL,
    zip_code VARCHAR(20) NOT NULL,
    status ENUM('Open','Matched','Completed','Cancelled') NOT NULL DEFAULT 'Open',
    request_time TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_request_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    CONSTRAINT fk_request_center FOREIGN KEY (center_id) REFERENCES centers(id) ON DELETE SET NULL,
    INDEX idx_request_search (category, item_name, status)
) ENGINE=InnoDB;

CREATE TABLE donation_records (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    donor_id INT UNSIGNED DEFAULT NULL,
    user_id INT UNSIGNED NOT NULL,
    material_request_id INT UNSIGNED DEFAULT NULL,
    center_id INT UNSIGNED DEFAULT NULL,
    category ENUM('Clothes','Accessories','Books','Footwear','Electronics','Household Items','Toys','Stationery','Furniture','Other') NOT NULL,
    item_name VARCHAR(160) NOT NULL,
    quantity INT UNSIGNED NOT NULL DEFAULT 1,
    notes TEXT,
    donated_at DATE NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_record_donor FOREIGN KEY (donor_id) REFERENCES donors(id) ON DELETE SET NULL,
    CONSTRAINT fk_record_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    CONSTRAINT fk_record_request FOREIGN KEY (material_request_id) REFERENCES material_requests(id) ON DELETE SET NULL,
    CONSTRAINT fk_record_center FOREIGN KEY (center_id) REFERENCES centers(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- Password for every sample account below is: password
INSERT INTO users
(id, first_name, last_name, date_of_birth, gender, email, password_hash, phone, address, zip_code, role, status)
VALUES
(1, 'System', 'Admin', '1990-01-01', 'Other', 'admin@aidconnect.local', '$2y$10$YZokfqeoF4O/QRYN2g88MeqQ51Ba0.by/YJ7HuOGgv3COv88zr1f6', '9000000000', 'Main Admin Office', '100001', 'admin', 'Active'),
(2, 'Aarav', 'Sharma', '1996-04-12', 'Male', 'aarav@example.com', '$2y$10$YZokfqeoF4O/QRYN2g88MeqQ51Ba0.by/YJ7HuOGgv3COv88zr1f6', '9876543210', 'Sector 21, New Delhi', '110021', 'user', 'Active'),
(3, 'Priya', 'Nair', '1994-08-22', 'Female', 'priya@example.com', '$2y$10$YZokfqeoF4O/QRYN2g88MeqQ51Ba0.by/YJ7HuOGgv3COv88zr1f6', '9876501234', 'MG Road, Bengaluru', '560001', 'user', 'Active'),
(4, 'Rahul', 'Khan', '1988-02-17', 'Male', 'rahul@example.com', '$2y$10$YZokfqeoF4O/QRYN2g88MeqQ51Ba0.by/YJ7HuOGgv3COv88zr1f6', '9811122233', 'Lake Town, Kolkata', '700089', 'user', 'Active'),
(5, 'Meera', 'Iyer', '1998-11-30', 'Female', 'meera@example.com', '$2y$10$YZokfqeoF4O/QRYN2g88MeqQ51Ba0.by/YJ7HuOGgv3COv88zr1f6', '9822233344', 'Anna Nagar, Chennai', '600040', 'user', 'Active');

INSERT INTO admins (user_id, position) VALUES (1, 'System Administrator');

INSERT INTO centers
(id, name, contact_person, phone, email, address, city, state, zip_code)
VALUES
(1, 'Community Relief Center', 'Neha Rao', '01140000001', 'relief@example.com', 'Ring Road Community Complex', 'New Delhi', 'Delhi', '110020'),
(2, 'AidBridge Collection Hub', 'Arjun Das', '08040000002', 'aidbridge@example.com', 'Indiranagar Main Road', 'Bengaluru', 'Karnataka', '560038'),
(3, 'Hope Material Bank', 'Sara Ali', '03340000003', 'hopebank@example.com', 'Salt Lake Sector V', 'Kolkata', 'West Bengal', '700091');

INSERT INTO donors
(id, user_id, center_id, category, item_name, quantity, condition_status, pickup_method, description, availability_status)
VALUES
(1, 2, 1, 'Clothes', 'Winter jackets and sweaters', 8, 'Good', 'Drop-off', 'Clean adult winter wear ready for donation.', 'Available'),
(2, 3, 2, 'Books', 'School textbooks for classes 6-8', 20, 'Good', 'Pickup Needed', 'Math, science, and English books.', 'Available'),
(3, 4, 3, 'Footwear', 'Children shoes', 6, 'Like New', 'Drop-off', 'Mixed sizes for school-going children.', 'Available'),
(4, 5, 2, 'Accessories', 'School bags', 10, 'Usable', 'Pickup Needed', 'Bags are usable and cleaned.', 'Reserved');

INSERT INTO material_requests
(id, user_id, center_id, recipient_name, category, item_name, request_type, quantity, phone, address, zip_code, status)
VALUES
(1, 3, 1, 'Rohan Care Group', 'Clothes', 'Winter clothes', 'Urgent', 12, '9876501234', 'AIIMS Road, New Delhi', '110029', 'Completed'),
(2, 4, 2, 'Kabir Education Trust', 'Books', 'School textbooks', 'Normal', 25, '9811122233', 'Indiranagar, Bengaluru', '560038', 'Matched'),
(3, 5, 3, 'Ananya Shelter Home', 'Accessories', 'School bags', 'Normal', 10, '9822233344', 'Salt Lake, Kolkata', '700091', 'Open');

INSERT INTO donation_records
(donor_id, user_id, material_request_id, center_id, category, item_name, quantity, notes, donated_at)
VALUES
(1, 2, 1, 1, 'Clothes', 'Winter jackets and sweaters', 8, 'Sample completed material donation.', '2026-01-15'),
(2, 3, 2, 2, 'Books', 'School textbooks', 20, 'Sample education material record.', '2025-11-20');
