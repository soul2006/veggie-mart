-- ============================================================
-- Veggie Mart - Database Schema
-- Import this file in phpMyAdmin, or run:
--   mysql -u root -p < database.sql
-- ============================================================

CREATE DATABASE IF NOT EXISTS veggie_mart CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE veggie_mart;

-- ---------------------------------------------------
-- Users
-- ---------------------------------------------------
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(20) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ---------------------------------------------------
-- Products (vegetables)
-- ---------------------------------------------------
CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    icon VARCHAR(10) DEFAULT '🥬',
    price DECIMAL(10,2) NOT NULL,
    unit VARCHAR(20) DEFAULT 'kg',
    stock INT DEFAULT 100,
    description VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ---------------------------------------------------
-- Cart (one row per user/product)
-- ---------------------------------------------------
CREATE TABLE IF NOT EXISTS cart (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL DEFAULT 1,
    added_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    UNIQUE KEY unique_cart_item (user_id, product_id)
);

-- ---------------------------------------------------
-- Orders
-- ---------------------------------------------------
CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    address TEXT NOT NULL,
    phone VARCHAR(20) NOT NULL,
    payment_method VARCHAR(20) NOT NULL, -- 'cod' or 'card'
    total_amount DECIMAL(10,2) NOT NULL,
    status VARCHAR(20) DEFAULT 'placed', -- placed, paid, shipped, delivered
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- ---------------------------------------------------
-- Order items
-- ---------------------------------------------------
CREATE TABLE IF NOT EXISTS order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    product_name VARCHAR(100) NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE
);

-- ---------------------------------------------------
-- Seed vegetables
-- ---------------------------------------------------
INSERT INTO products (name, icon, price, unit, stock, description) VALUES
('Tomato',        '🍅', 40.00, 'kg', 120, 'Fresh, juicy red tomatoes'),
('Carrot',        '🥕', 35.00, 'kg', 150, 'Crunchy organic carrots'),
('Broccoli',      '🥦', 60.00, 'kg', 80,  'Farm-fresh green broccoli'),
('Potato',        '🥔', 25.00, 'kg', 200, 'Everyday staple potatoes'),
('Onion',         '🧅', 30.00, 'kg', 180, 'Sharp and flavourful onions'),
('Bell Pepper',   '🫑', 70.00, 'kg', 60,  'Crisp, colourful bell peppers'),
('Corn',          '🌽', 45.00, 'kg', 90,  'Sweet golden corn'),
('Cucumber',      '🥒', 28.00, 'kg', 140, 'Cool and crisp cucumbers'),
('Garlic',        '🧄', 90.00, 'kg', 70,  'Aromatic fresh garlic'),
('Eggplant',      '🍆', 38.00, 'kg', 65,  'Glossy purple eggplants'),
('Spinach',       '🥬', 22.00, 'bunch', 100, 'Leafy green spinach'),
('Pumpkin',       '🎃', 32.00, 'kg', 55,  'Sweet ripe pumpkin');
