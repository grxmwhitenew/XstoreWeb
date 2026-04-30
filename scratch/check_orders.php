<?php
require_once 'config.php';
try {
    $stmt = $conn->query("DESCRIBE orders");
    echo json_encode($stmt->fetchAll());
} catch (Exception $e) {
    echo $e->getMessage();
}
?>
