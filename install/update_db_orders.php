<?php
require_once 'config.php';

try {
    $conn->exec("ALTER TABLE orders ADD COLUMN IF NOT EXISTS duration VARCHAR(20) DEFAULT 'perm' AFTER price");
    $conn->exec("ALTER TABLE orders ADD COLUMN IF NOT EXISTS expire_at TIMESTAMP NULL DEFAULT NULL AFTER duration");

    echo "Success: Orders table updated for rental tracking.";
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>
