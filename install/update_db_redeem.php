<?php
require_once 'config.php';

try {
    // Add max_uses if not exists
    $conn->exec("ALTER TABLE redeem_codes ADD COLUMN IF NOT EXISTS max_uses INT DEFAULT 1 AFTER amount");
    // Add current_uses if not exists
    $conn->exec("ALTER TABLE redeem_codes ADD COLUMN IF NOT EXISTS current_uses INT DEFAULT 0 AFTER max_uses");

    echo "Success: Redeem system table updated.";
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>
