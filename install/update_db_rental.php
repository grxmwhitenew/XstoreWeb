<?php
require_once 'config.php';

try {
    // Add is_rental if not exists
    $conn->exec("ALTER TABLE products ADD COLUMN IF NOT EXISTS is_rental TINYINT(1) DEFAULT 0 AFTER price");
    // Add rental prices
    $conn->exec("ALTER TABLE products ADD COLUMN IF NOT EXISTS price_1d DECIMAL(10,2) DEFAULT 0 AFTER is_rental");
    $conn->exec("ALTER TABLE products ADD COLUMN IF NOT EXISTS price_7d DECIMAL(10,2) DEFAULT 0 AFTER price_1d");
    $conn->exec("ALTER TABLE products ADD COLUMN IF NOT EXISTS price_30d DECIMAL(10,2) DEFAULT 0 AFTER price_7d");

    echo "Success: Product rental features added.";
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>
