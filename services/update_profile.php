<?php
session_start();
header('Content-Type: application/json');
require_once '../core/config.php';

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'กรุณาเข้าสู่ระบบก่อน']);
    exit;
}

$uid    = (int)$_SESSION['user_id'];
$action = $_POST['action'] ?? '';

// ─── เปลี่ยนรหัสผ่าน ───────────────────────────────────────────────────────
if ($action === 'change_password') {
    $current = $_POST['current_password'] ?? '';
    $new     = $_POST['new_password']     ?? '';
    $confirm = $_POST['confirm_password'] ?? '';

    if (strlen($new) < 6) {
        echo json_encode(['status' => 'error', 'message' => 'รหัสผ่านใหม่ต้องมีอย่างน้อย 6 ตัวอักษร']);
        exit;
    }
    if ($new !== $confirm) {
        echo json_encode(['status' => 'error', 'message' => 'รหัสผ่านใหม่ไม่ตรงกัน']);
        exit;
    }

    $stmt = $conn->prepare("SELECT password_hash FROM users WHERE id = ?");
    $stmt->execute([$uid]);
    $user = $stmt->fetch();

    if (!$user || !password_verify($current, $user['password_hash'])) {
        echo json_encode(['status' => 'error', 'message' => 'รหัสผ่านปัจจุบันไม่ถูกต้อง']);
        exit;
    }

    $hash = password_hash($new, PASSWORD_DEFAULT);
    $stmt = $conn->prepare("UPDATE users SET password_hash = ? WHERE id = ?");
    $stmt->execute([$hash, $uid]);

    echo json_encode(['status' => 'success', 'message' => 'เปลี่ยนรหัสผ่านสำเร็จ']);
    exit;
}

// ─── บันทึก Discord ID ────────────────────────────────────────────────────────
if ($action === 'save_discord') {
    $discord_id = trim($_POST['discord_id'] ?? '');

    // ตรวจรูปแบบ: เป็นตัวเลข 17-20 หลัก หรือว่างก็ได้
    if ($discord_id !== '' && !preg_match('/^\d{17,20}$/', $discord_id)) {
        echo json_encode(['status' => 'error', 'message' => 'Discord ID ไม่ถูกต้อง (ต้องเป็นตัวเลข 17-20 หลัก)']);
        exit;
    }

    // ตรวจสอบว่า Discord ID นี้ถูกใช้ไปหรือยัง (ถ้ามีการกรอกมา)
    if ($discord_id !== '') {
        $stmt_check = $conn->prepare("SELECT id FROM users WHERE discord_id = ? AND id != ?");
        $stmt_check->execute([$discord_id, $uid]);
        if ($stmt_check->fetch()) {
            echo json_encode(['status' => 'error', 'message' => 'Discord ID นี้ถูกยืนยันแล้วโดยผู้ใช้อื่น']);
            exit;
        }
    }

    // ตรวจว่ามีคอลัมน์ discord_id ในตารางหรือยัง ถ้าไม่มีให้สร้าง
    try {
        $stmt = $conn->prepare("UPDATE users SET discord_id = ? WHERE id = ?");
        $stmt->execute([$discord_id ?: null, $uid]);
        // อัปเดต session
        $_SESSION['discord_id'] = $discord_id;
        echo json_encode(['status' => 'success', 'message' => $discord_id ? 'เชื่อมต่อ Discord สำเร็จ!' : 'ยกเลิกการเชื่อม Discord แล้ว']);
    } catch (PDOException $e) {
        // คอลัมน์ยังไม่มี ให้แจ้ง admin
        echo json_encode(['status' => 'error', 'message' => 'ยังไม่ได้เพิ่มคอลัมน์ discord_id ในตาราง users — กรุณารัน SQL ที่ให้ไว้ก่อน']);
    }
    exit;
}

echo json_encode(['status' => 'error', 'message' => 'Invalid action']);
