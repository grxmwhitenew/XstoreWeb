<?php
// scratch/db_update.php
require_once dirname(__DIR__) . '/core/config.php';

try {
    // Add max_uses if not exists
    $conn->exec("ALTER TABLE redeem_codes ADD COLUMN IF NOT EXISTS max_uses INT DEFAULT 1 AFTER amount");
    // Add current_uses if not exists
    $conn->exec("ALTER TABLE redeem_codes ADD COLUMN IF NOT EXISTS current_uses INT DEFAULT 0 AFTER max_uses");

    // Add rental columns if not exists
    $conn->exec("ALTER TABLE products ADD COLUMN IF NOT EXISTS is_rental TINYINT(1) DEFAULT 0 AFTER is_active");
    $conn->exec("ALTER TABLE products ADD COLUMN IF NOT EXISTS price_1d DECIMAL(10,2) DEFAULT 0 AFTER is_rental");
    $conn->exec("ALTER TABLE products ADD COLUMN IF NOT EXISTS price_7d DECIMAL(10,2) DEFAULT 0 AFTER price_1d");
    $conn->exec("ALTER TABLE products ADD COLUMN IF NOT EXISTS price_30d DECIMAL(10,2) DEFAULT 0 AFTER price_7d");

    // Add orders rental columns
    $conn->exec("ALTER TABLE orders ADD COLUMN IF NOT EXISTS duration VARCHAR(20) DEFAULT 'perm' AFTER price");
    $conn->exec("ALTER TABLE orders ADD COLUMN IF NOT EXISTS expire_at TIMESTAMP NULL DEFAULT NULL AFTER duration");

    echo "Database updated successfully.";
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>
