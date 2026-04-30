<?php
header('Content-Type: application/json');
require_once '../core/config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user = trim($_POST['user'] ?? '');
    $pass = $_POST['pass'] ?? '';
    
    // Auto-generate email since frontend doesn't have an email field
    $email = $user . '@demoxshop.com';

    if (empty($user) || empty($pass)) {
        echo json_encode(['status' => 'fail', 'message' => 'กรุณากรอกข้อมูลให้ครบถ้วน']);
        exit;
    }

    // Check if username already exists
    $stmt = $conn->prepare("SELECT id FROM users WHERE username = ?");
    $stmt->execute([$user]);
    if ($stmt->fetch()) {
        echo json_encode(['status' => 'fail', 'message' => 'ชื่อผู้ใช้นี้มีอยู่ในระบบแล้ว']);
        exit;
    }

    // Hash the password securely
    $hash = password_hash($pass, PASSWORD_DEFAULT);

    // Insert new user
    try {
        $stmt = $conn->prepare("INSERT INTO users (username, email, password_hash) VALUES (?, ?, ?)");
        if ($stmt->execute([$user, $email, $hash])) {
            echo json_encode(['status' => 'success', 'message' => 'สมัครสมาชิกสำเร็จ!']);
        } else {
            echo json_encode(['status' => 'fail', 'message' => 'เกิดข้อผิดพลาดในการบันทึกข้อมูล']);
        }
    } catch (PDOException $e) {
        echo json_encode(['status' => 'fail', 'message' => 'Database error: ' . $e->getMessage()]);
    }
} else {
    echo json_encode(['status' => 'fail', 'message' => 'Invalid request method']);
}
?>
