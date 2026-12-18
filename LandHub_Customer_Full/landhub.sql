CREATE DATABASE IF NOT EXISTS landhub_customer_test CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE landhub_customer_test;
CREATE TABLE IF NOT EXISTS users (
 id INT AUTO_INCREMENT PRIMARY KEY,
 fullname VARCHAR(60) NOT NULL, email VARCHAR(150) NOT NULL UNIQUE,
 password VARCHAR(255) NOT NULL, phone VARCHAR(11) NOT NULL,
 dob DATE NOT NULL, gender ENUM('Male','Female','Other') NOT NULL,
 address VARCHAR(500) NOT NULL, role ENUM('admin','customer') NOT NULL,
 status ENUM('active','blocked') NOT NULL DEFAULT 'active'
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS categories (
 id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(80) NOT NULL UNIQUE
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS lands (
 id INT AUTO_INCREMENT PRIMARY KEY, owner_id INT NOT NULL, category_id INT NOT NULL,
 title VARCHAR(120) NOT NULL, location VARCHAR(150) NOT NULL,
 area DECIMAL(12,2) NOT NULL, price DECIMAL(14,2) NOT NULL,
 status ENUM('pending','approved','rejected') NOT NULL DEFAULT 'pending',
 FOREIGN KEY (owner_id) REFERENCES users(id) ON DELETE CASCADE,
 FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE RESTRICT
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS purchase_requests (
 id INT AUTO_INCREMENT PRIMARY KEY, land_id INT NOT NULL, buyer_id INT NOT NULL,
 message VARCHAR(500) NOT NULL, UNIQUE (land_id,buyer_id),
 FOREIGN KEY (land_id) REFERENCES lands(id) ON DELETE CASCADE,
 FOREIGN KEY (buyer_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;
INSERT IGNORE INTO categories (name) VALUES ('Residential'),('Agricultural'),('Commercial');
