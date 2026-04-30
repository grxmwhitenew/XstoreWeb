<?php
require_once 'config.php';

try {
    // 1. สร้างตารางประวัติการเติมเงิน
    $conn->exec("CREATE TABLE IF NOT EXISTS topup_history (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        amount DECIMAL(10,2) NOT NULL,
        method VARCHAR(50) NOT NULL,
        status ENUM('pending', 'success', 'fail') DEFAULT 'pending',
        transaction_id VARCHAR(255) DEFAULT NULL,
        slip_image VARCHAR(255) DEFAULT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");

    // 2. เพิ่มการตั้งค่าเบื้องต้นถ้ายังไม่มี
    $default_settings = [
        'wallet_number'    => '0000000000',
        'promptpay_number' => '0000000000',
        'promptpay_name'   => 'ยังไม่ได้ตั้งค่า',
        'promptpay_qr'     => 'https://img5.pic.in.th/file/secure-sv1/qr_placeholder.png'
    ];

    foreach ($default_settings as $key => $val) {
        $stmt = $conn->prepare("INSERT IGNORE INTO site_settings (setting_key, setting_value, description) VALUES (?, ?, ?)");
        $stmt->execute([$key, $val, "ตั้งค่าสำหรับการเติมเงิน ($key)"]);
    }

    echo "Success: Payment system initialized (Table created and default settings added).";
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>
