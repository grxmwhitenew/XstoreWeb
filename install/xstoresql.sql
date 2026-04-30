-- สร้างฐานข้อมูลและกำหนดใช้งาน
CREATE DATABASE IF NOT EXISTS xstoresql CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE xstoresql;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS products;
DROP TABLE IF EXISTS categories;
DROP TABLE IF EXISTS banners;
DROP TABLE IF EXISTS site_settings;
DROP TABLE IF EXISTS users;
SET FOREIGN_KEY_CHECKS = 1;

-- 1. ตารางผู้ใช้งาน (Users)
CREATE TABLE IF NOT EXISTS users (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('member', 'admin') DEFAULT 'member',
    balance DECIMAL(10,2) DEFAULT 0.00,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- 2. ตารางตั้งค่าเว็บไซต์ (Site Settings)
CREATE TABLE IF NOT EXISTS site_settings (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    setting_key VARCHAR(50) NOT NULL UNIQUE, -- เช่น 'primary_color', 'logo_url'
    setting_value TEXT NOT NULL,
    description VARCHAR(255) DEFAULT NULL,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- 3. ตารางแบนเนอร์สไลด์ (Banners)
CREATE TABLE IF NOT EXISTS banners (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    image_url VARCHAR(255) NOT NULL,
    link_url VARCHAR(255) DEFAULT '#',
    is_active TINYINT(1) DEFAULT 1, -- 1 = แสดง, 0 = ซ่อน
    sort_order INT(11) DEFAULT 0,   -- ลำดับการแสดงผล
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 4. ตารางหมวดหมู่สินค้า (Categories)
CREATE TABLE IF NOT EXISTS categories (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    cover_image VARCHAR(255) NOT NULL, -- รูปปกหมวดหมู่
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 5. ตารางสินค้า (Products)
CREATE TABLE IF NOT EXISTS products (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    category_id INT(11) NOT NULL,      -- เชื่อมกับตาราง categories
    name VARCHAR(255) NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    image_url VARCHAR(255) NOT NULL,
    stock INT(11) DEFAULT 0,
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE
);

-- ==========================================
-- ข้อมูลเริ่มต้น (Initial Data)
-- ==========================================

-- Admin User: admin / รหัสผ่านคือ 123456
INSERT INTO users (username, email, password_hash, role) 
VALUES ('admin', 'admin@demoxshop.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');

-- Site Settings
INSERT INTO site_settings (setting_key, setting_value, description) VALUES
('primary_color', '#38bdf8', 'สีหลักของเว็บไซต์'),
('secondary_color', '#0ea5e9', 'สีรองของเว็บไซต์'),
('logo_url', 'https://img1.pic.in.th/images/IMG_7569.png', 'โลโก้เว็บไซต์');

-- Banners
INSERT INTO banners (image_url, link_url) VALUES
('https://img2.pic.in.th/Banner_demo1.png', '#'),
('https://img1.pic.in.th/images/Banner_demo.png', '#');

-- Categories
INSERT INTO categories (name, cover_image) VALUES
('FIVEM PROJECT', 'https://img1.pic.in.th/images/16f677088fcdab5af.png'),
('ROV', 'https://img1.pic.in.th/images/12f130ff0cc52c2923.png'),
('APP PREMIUM', 'https://img1.pic.in.th/images/123c96f8c83d7f8d184.png'),
('โปรเกม CHEATING', 'https://img2.pic.in.th/1234912bb730f72524d7.png');

-- Products (ตัวอย่าง)
INSERT INTO products (category_id, name, description, price, image_url, stock) VALUES
(1, 'FiveM Script A', 'รายละเอียดสคริปต์ A', 150.00, 'https://demoxshop.com/assets/products/category_33.png', 10),
(4, 'Cheat Valorant', 'รายละเอียดโปรเกม', 300.00, 'https://demoxshop.com/assets/products/category_37.png', 5);
