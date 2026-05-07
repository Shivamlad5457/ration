-- Ration Distribution System - MySQL Schema (XAMPP / phpMyAdmin)
-- Run this in phpMyAdmin or via: mysql -u root < schema.sql

CREATE DATABASE IF NOT EXISTS ration_db
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE ration_db;

DROP TABLE IF EXISTS transactions;
DROP TABLE IF EXISTS stock;
DROP TABLE IF EXISTS beneficiaries;
DROP TABLE IF EXISTS admin_users;

CREATE TABLE admin_users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  full_name VARCHAR(100),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE beneficiaries (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  ration_card_no VARCHAR(20) NOT NULL UNIQUE,
  aadhaar_no VARCHAR(12) NOT NULL UNIQUE,
  address VARCHAR(255),
  phone VARCHAR(15),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT chk_aadhaar CHECK (CHAR_LENGTH(aadhaar_no) = 12),
  CONSTRAINT chk_phone CHECK (CHAR_LENGTH(phone) BETWEEN 10 AND 15)
) ENGINE=InnoDB;

CREATE TABLE stock (
  id INT AUTO_INCREMENT PRIMARY KEY,
  item_name VARCHAR(50) NOT NULL UNIQUE,
  quantity DECIMAL(10,2) NOT NULL DEFAULT 0,
  unit VARCHAR(10) DEFAULT 'kg',
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT chk_qty CHECK (quantity >= 0)
) ENGINE=InnoDB;

CREATE TABLE transactions (
  id INT AUTO_INCREMENT PRIMARY KEY,
  beneficiary_id INT NOT NULL,
  stock_id INT NOT NULL,
  quantity DECIMAL(10,2) NOT NULL,
  txn_date DATE NOT NULL,
  txn_month CHAR(7) NOT NULL, -- YYYY-MM (fraud check)
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_txn_ben FOREIGN KEY (beneficiary_id) REFERENCES beneficiaries(id) ON DELETE CASCADE,
  CONSTRAINT fk_txn_stock FOREIGN KEY (stock_id) REFERENCES stock(id),
  CONSTRAINT uq_one_per_month UNIQUE (beneficiary_id, stock_id, txn_month),
  CONSTRAINT chk_txn_qty CHECK (quantity > 0)
) ENGINE=InnoDB;

-- Default admin (username: admin, password: admin123)
INSERT INTO admin_users (username, password, full_name) VALUES
  ('admin', '$2y$10$E9Q7vQz3kPq8jVfYQ5B6euJj8lF7vJZoqv0kP8xL3qg9YqL8r2h0K', 'System Admin');

-- Seed stock
INSERT INTO stock (item_name, quantity, unit) VALUES
  ('Rice', 1000, 'kg'),
  ('Wheat', 800, 'kg'),
  ('Sugar', 300, 'kg');

-- Sample beneficiary
INSERT INTO beneficiaries (name, ration_card_no, aadhaar_no, address, phone) VALUES
  ('Ravi Kumar', 'RC1001', '123456789012', '12 MG Road, Delhi', '9876543210');

ALTER TABLE beneficiaries ADD COLUMN card_type ENUM('APL', 'BPL') NOT NULL DEFAULT 'APL' AFTER ration_card_no;