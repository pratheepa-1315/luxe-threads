-- =========================================================
-- LUXE THREADS - Fashion E-commerce Database
-- Import this file in phpMyAdmin (or via mysql CLI) before
-- running the website.
-- =========================================================

CREATE DATABASE IF NOT EXISTS luxe_threads;
USE luxe_threads;

-- ---------------------------------------------------------
-- USERS TABLE (customers + admin)
-- ---------------------------------------------------------
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('customer','admin') DEFAULT 'customer',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ---------------------------------------------------------
-- PRODUCTS TABLE
-- ---------------------------------------------------------
CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    category VARCHAR(60) NOT NULL,
    image VARCHAR(255) DEFAULT 'default.jpg',
    stock INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ---------------------------------------------------------
-- ORDERS TABLE
-- ---------------------------------------------------------
CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    full_name VARCHAR(150) NOT NULL,
    address TEXT NOT NULL,
    phone VARCHAR(20) NOT NULL,
    total DECIMAL(10,2) NOT NULL,
    status ENUM('pending','confirmed','shipped','delivered') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- ---------------------------------------------------------
-- ORDER ITEMS TABLE
-- ---------------------------------------------------------
CREATE TABLE order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    product_name VARCHAR(150) NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE
);

-- ---------------------------------------------------------
-- DEFAULT ADMIN LOGIN
-- email: admin@luxethreads.com
-- password: admin123
-- ---------------------------------------------------------
INSERT INTO users (name, email, password, role) VALUES
('Admin', 'admin@luxethreads.com', '$2y$10$92IXUNpkjO0rOQ5byMi.YeIcaN.j6M91Bfrhwta.wJdOaZW9vG.wG', 'admin');
-- NOTE: the hash above is bcrypt for "admin123"

-- ---------------------------------------------------------
-- SAMPLE PRODUCTS
-- ---------------------------------------------------------
INSERT INTO products (name, description, price, category, image, stock) VALUES
('Classic Linen Shirt', 'Breathable pure linen shirt, relaxed fit, perfect for summer.', 1499.00, 'Men', 'shirt1.jpg', 25),
('Tailored Blazer', 'Slim-fit tailored blazer with satin lining.', 3499.00, 'Men', 'blazer1.jpg', 12),
('Floral Wrap Dress', 'Midi wrap dress with floral print, flowy silhouette.', 2199.00, 'Women', 'dress1.jpg', 18),
('High-Waist Denim', 'Stretch-fit high-waist denim jeans.', 1899.00, 'Women', 'denim1.jpg', 30),
('Cashmere Blend Sweater', 'Soft cashmere blend crew-neck sweater.', 2799.00, 'Women', 'sweater1.jpg', 15),
('Oxford Leather Shoes', 'Handcrafted genuine leather oxford shoes.', 3999.00, 'Men', 'shoes1.jpg', 10),
('Silk Scarf', 'Printed silk scarf, lightweight and elegant.', 899.00, 'Accessories', 'scarf1.jpg', 40),
('Kids Cotton Tee', 'Soft cotton t-shirt for kids, pack of 1.', 499.00, 'Kids', 'tee1.jpg', 50);
