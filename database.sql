-- Fish Care SAAS Platform Database Schema
-- Created: 2025-10-24

CREATE DATABASE IF NOT EXISTS fish_care CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE fish_care;

-- Users Table (সব ধরনের ইউজার)
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    phone VARCHAR(20) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    user_type ENUM('farmer', 'seller', 'wholesaler', 'admin') NOT NULL,
    division VARCHAR(50),
    district VARCHAR(50),
    upazila VARCHAR(50),
    address TEXT,
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_user_type (user_type),
    INDEX idx_location (division, district, upazila)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Ponds Table (পুকুরের তথ্য - চাষীদের জন্য)
CREATE TABLE IF NOT EXISTS ponds (
    id INT AUTO_INCREMENT PRIMARY KEY,
    farmer_id INT NOT NULL,
    pond_name VARCHAR(100) NOT NULL,
    pond_size DECIMAL(10,2) COMMENT 'Size in decimal/bigha',
    location TEXT,
    fish_type VARCHAR(100) COMMENT 'মাছের প্রকার',
    stocking_date DATE,
    expected_harvest_date DATE,
    status ENUM('active', 'harvested', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (farmer_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_farmer (farmer_id),
    INDEX idx_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Pond Transactions (পুকুরের আয়-ব্যয়)
CREATE TABLE IF NOT EXISTS pond_transactions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    pond_id INT NOT NULL,
    transaction_type ENUM('income', 'expense') NOT NULL,
    category VARCHAR(100) NOT NULL COMMENT 'খাদ্য, সার, ঔষধ, শ্রমিক, বিক্রয় etc.',
    amount DECIMAL(12,2) NOT NULL,
    quantity DECIMAL(10,2),
    unit VARCHAR(20) COMMENT 'kg, quintal, piece',
    description TEXT,
    transaction_date DATE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (pond_id) REFERENCES ponds(id) ON DELETE CASCADE,
    INDEX idx_pond (pond_id),
    INDEX idx_type (transaction_type),
    INDEX idx_date (transaction_date)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Market Prices (বাজার দর)
CREATE TABLE IF NOT EXISTS market_prices (
    id INT AUTO_INCREMENT PRIMARY KEY,
    fish_type VARCHAR(100) NOT NULL,
    fish_size VARCHAR(50) COMMENT 'small, medium, large, or specific weight',
    price_per_kg DECIMAL(10,2) NOT NULL,
    division VARCHAR(50) NOT NULL,
    district VARCHAR(50) NOT NULL,
    upazila VARCHAR(50),
    market_name VARCHAR(100),
    stock_quantity DECIMAL(10,2) COMMENT 'Available stock in kg',
    price_date DATE NOT NULL,
    updated_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (updated_by) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_location (division, district, upazila),
    INDEX idx_fish (fish_type, fish_size),
    INDEX idx_date (price_date)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Seller Purchases (বিক্রেতা ক্রয়)
CREATE TABLE IF NOT EXISTS seller_purchases (
    id INT AUTO_INCREMENT PRIMARY KEY,
    seller_id INT NOT NULL,
    supplier_name VARCHAR(100),
    supplier_phone VARCHAR(20),
    fish_type VARCHAR(100) NOT NULL,
    fish_size VARCHAR(50),
    quantity DECIMAL(10,2) NOT NULL COMMENT 'in kg',
    purchase_price DECIMAL(12,2) NOT NULL,
    price_per_kg DECIMAL(10,2) NOT NULL,
    purchase_date DATE NOT NULL,
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (seller_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_seller (seller_id),
    INDEX idx_date (purchase_date)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Seller Sales (বিক্রেতা বিক্রয়)
CREATE TABLE IF NOT EXISTS seller_sales (
    id INT AUTO_INCREMENT PRIMARY KEY,
    seller_id INT NOT NULL,
    customer_name VARCHAR(100),
    customer_phone VARCHAR(20),
    fish_type VARCHAR(100) NOT NULL,
    fish_size VARCHAR(50),
    quantity DECIMAL(10,2) NOT NULL COMMENT 'in kg',
    sale_price DECIMAL(12,2) NOT NULL,
    price_per_kg DECIMAL(10,2) NOT NULL,
    profit DECIMAL(12,2) COMMENT 'Calculated profit',
    sale_date DATE NOT NULL,
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (seller_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_seller (seller_id),
    INDEX idx_date (sale_date)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Wholesaler Shipments (পাইকার চালান)
CREATE TABLE IF NOT EXISTS wholesaler_shipments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    wholesaler_id INT NOT NULL,
    shipment_number VARCHAR(50) UNIQUE NOT NULL,
    destination VARCHAR(100) NOT NULL,
    destination_division VARCHAR(50),
    destination_district VARCHAR(50),
    total_quantity DECIMAL(10,2) NOT NULL COMMENT 'Total kg',
    total_cost DECIMAL(12,2) NOT NULL,
    total_sale DECIMAL(12,2),
    profit DECIMAL(12,2),
    shipment_date DATE NOT NULL,
    delivery_date DATE,
    status ENUM('pending', 'in_transit', 'delivered', 'cancelled') DEFAULT 'pending',
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (wholesaler_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_wholesaler (wholesaler_id),
    INDEX idx_shipment_number (shipment_number),
    INDEX idx_date (shipment_date),
    INDEX idx_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Shipment Items (চালানের আইটেম)
CREATE TABLE IF NOT EXISTS shipment_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    shipment_id INT NOT NULL,
    fish_type VARCHAR(100) NOT NULL,
    fish_size VARCHAR(50),
    quantity DECIMAL(10,2) NOT NULL COMMENT 'in kg',
    cost_per_kg DECIMAL(10,2) NOT NULL,
    sale_per_kg DECIMAL(10,2),
    total_cost DECIMAL(12,2) NOT NULL,
    total_sale DECIMAL(12,2),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (shipment_id) REFERENCES wholesaler_shipments(id) ON DELETE CASCADE,
    INDEX idx_shipment (shipment_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Admin demo user
INSERT INTO users (name, email, phone, password, user_type, division, district) VALUES
('Admin User', 'admin@fishcare.com', '01700000000', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', 'ঢাকা', 'ঢাকা');
-- Password: password

-- Sample fish types for reference
-- রুই, কাতলা, মৃগেল, সিলভার কার্প, গ্রাস কার্প, তেলাপিয়া, পাঙ্গাশ, শিং, মাগুর, চিংড়ি
