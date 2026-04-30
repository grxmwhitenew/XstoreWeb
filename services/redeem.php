<?php
session_start();
header('Content-Type: application/json');
require_once '../core/config.php';

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'กรุณาเข้าสู่ระบบก่อน']);
    exit;
}

$uid = (int)$_SESSION['user_id'];
$code = trim($_POST['code'] ?? '');

if (empty($code)) {
    echo json_encode(['status' => 'error', 'message' => 'กรุณากรอก Redeem Code']);
    exit;
}

try {
    $conn->beginTransaction();

    // 1. ตรวจสอบโค้ด
    $stmt = $conn->prepare("SELECT * FROM redeem_codes WHERE code = ? FOR UPDATE");
    $stmt->execute([$code]);
    $redeem = $stmt->fetch();

    if (!$redeem) {
        echo json_encode(['status' => 'error', 'message' => 'Redeem Code ไม่ถูกต้อง หรือถูกใช้งานไปแล้ว']);
        $conn->rollBack();
        exit;
    }

    // 2. ตรวจสอบว่าเคยใช้ไปหรือยัง (ห้ามใช้ซ้ำคนเดิม)
    $stmt = $conn->prepare("SELECT id FROM topup_history WHERE user_id = ? AND method = 'Redeem Code' AND transaction_id = ?");
    $stmt->execute([$uid, $code]);
    if ($stmt->fetch()) {
        echo json_encode(['status' => 'error', 'message' => 'คุณเคยใช้ Redeem Code นี้ไปแล้ว']);
        $conn->rollBack();
        exit;
    }

    // 3. ตรวจสอบจำนวนครั้งที่ใช้ได้
    if ($redeem['current_uses'] >= $redeem['max_uses']) {
        echo json_encode(['status' => 'error', 'message' => 'Redeem Code นี้มีผู้ใช้งานครบจำนวนจำกัดแล้ว']);
        $conn->rollBack();
        exit;
    }

    $amount = (float)$redeem['amount'];

    // 4. เพิ่มเงินให้ผู้ใช้
    $stmt = $conn->prepare("UPDATE users SET balance = balance + ? WHERE id = ?");
    $stmt->execute([$amount, $uid]);

    // 5. บันทึกประวัติ
    $stmt = $conn->prepare("INSERT INTO topup_history (user_id, amount, method, status, transaction_id) VALUES (?, ?, 'Redeem Code', 'success', ?)");
    $stmt->execute([$uid, $amount, $code]);

    // 6. อัปเดตจำนวนครั้งที่ใช้ และลบหากใช้จนครบ
    $new_uses = $redeem['current_uses'] + 1;
    if ($new_uses >= $redeem['max_uses']) {
        $stmt = $conn->prepare("DELETE FROM redeem_codes WHERE id = ?");
        $stmt->execute([$redeem['id']]);
    } else {
        $stmt = $conn->prepare("UPDATE redeem_codes SET current_uses = ? WHERE id = ?");
        $stmt->execute([$new_uses, $redeem['id']]);
    }

    $conn->commit();

    // อัปเดต Session Balance
    $_SESSION['balance'] += $amount;

    echo json_encode([
        'status' => 'success',
        'amount' => number_format($amount, 2),
        'message' => 'แลกโค้ดสำเร็จ! คุณได้รับเงิน ' . number_format($amount, 2) . ' บาท'
    ]);

} catch (Exception $e) {
    $conn->rollBack();
    echo json_encode(['status' => 'error', 'message' => 'เกิดข้อผิดพลาด: ' . $e->getMessage()]);
}
?>
