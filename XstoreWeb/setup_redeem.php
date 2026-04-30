<?php
require_once 'config.php';

try {
    // 1. Create redeem_codes table
    $conn->exec("CREATE TABLE IF NOT EXISTS redeem_codes (
        id INT AUTO_INCREMENT PRIMARY KEY,
        code VARCHAR(50) NOT NULL UNIQUE,
        amount DECIMAL(10,2) NOT NULL,
        max_uses INT DEFAULT 1,
        current_uses INT DEFAULT 0,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");

    echo "Success: Redeem system initialized (Table created).";
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>
