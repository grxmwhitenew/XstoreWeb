-- สร้างฐานข้อมูล (ถ้ายังไม่มี)
CREATE DATABASE IF NOT EXISTS xstoresql CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE xstoresql;

-- สร้างตารางเก็บข้อมูลผู้ใช้งาน (Users Table)
CREATE TABLE IF NOT EXISTS users (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,         -- ไอดีผู้ใช้ (รันเลขอัตโนมัติ)
    username VARCHAR(50) NOT NULL UNIQUE,          -- ชื่อผู้ใช้ (ห้ามซ้ำ)
    email VARCHAR(100) NOT NULL UNIQUE,            -- อีเมล (ห้ามซ้ำ)
    password_hash VARCHAR(255) NOT NULL,           -- รหัสผ่าน (ต้องผ่านการเข้ารหัส เช่น bcrypt ก่อนบันทึก)
    role ENUM('member', 'admin') DEFAULT 'member', -- ระดับสิทธิ์ผู้ใช้งาน (ค่าเริ่มต้นคือ member)
    balance DECIMAL(10,2) DEFAULT 0.00,            -- ยอดเงินคงเหลือ/พอยท์ สำหรับการซื้อของ
    profile_image VARCHAR(255) DEFAULT NULL,       -- ลิงก์รูปโปรไฟล์ (ถ้ามี)
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,-- วันเวลาที่สมัครสมาชิก
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP -- วันเวลาที่มีการอัปเดตข้อมูลล่าสุด
);

-- ตัวอย่างการ Insert ข้อมูลเบื้องต้น (พาสเวิร์ดในตัวอย่างนี้คือ '123456' ที่ผ่านการเข้ารหัสด้วย bcrypt)
-- แนะนำ: เวลาเขียน PHP ให้ใช้ฟังก์ชัน password_hash('รหัสผ่าน', PASSWORD_DEFAULT) เสมอ ห้ามบันทึกเป็นข้อความธรรมดาเด็ดขาด
INSERT INTO users (username, email, password_hash, role) 
VALUES ('admin', 'admin@demoxshop.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');
