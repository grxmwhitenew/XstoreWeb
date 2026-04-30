<?php
session_start();
require_once '../core/config.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'กรุณาเข้าสู่ระบบก่อนทำรายการ']);
    exit;
}

$uid = (int)$_SESSION['user_id'];
$pid = (int)($_POST['id'] ?? 0);
$count = (int)($_POST['count'] ?? 1);

if ($pid <= 0 || $count <= 0) {
    echo json_encode(['status' => 'error', 'message' => 'ข้อมูลสินค้าไม่ถูกต้อง']);
    exit;
}

try {
    $conn->beginTransaction();

    // 1. ดึงข้อมูลสินค้าและตรวจสอบสต็อก
    $stmt = $conn->prepare("SELECT * FROM products WHERE id = ? FOR UPDATE");
    $stmt->execute([$pid]);
    $product = $stmt->fetch();

    if (!$product) {
        throw new Exception("ไม่พบข้อมูลสินค้า");
    }

    if (!$product['is_active']) {
        throw new Exception("สินค้านี้ยังไม่เปิดขาย");
    }

    $stock_lines = array_filter(array_map('trim', explode("\n", $product['stock_data'])));
    if (count($stock_lines) < $count) {
        throw new Exception("สินค้าในสต็อกไม่เพียงพอ (เหลือ " . count($stock_lines) . " ชิ้น)");
    }

    // 2. ตรวจสอบยอดเงินผู้ใช้
    $stmt = $conn->prepare("SELECT balance FROM users WHERE id = ? FOR UPDATE");
    $stmt->execute([$uid]);
    $user = $stmt->fetch();

    $duration = $_POST['duration'] ?? 'perm';
    $unit_price = (float)$product['price'];

    if ($product['is_rental']) {
        if ($duration === '1d') $unit_price = (float)$product['price_1d'];
        else if ($duration === '7d') $unit_price = (float)$product['price_7d'];
        else if ($duration === '30d') $unit_price = (float)$product['price_30d'];
    }

    $total_price = $unit_price * $count;
    
    if ($user['balance'] < $total_price) {
        throw new Exception("ยอดเงินของคุณไม่เพียงพอ (ขาดอีก " . number_format($total_price - $user['balance'], 2) . " บาท)");
    }

    // 3. หักยอดเงิน
    $stmt = $conn->prepare("UPDATE users SET balance = balance - ? WHERE id = ?");
    $stmt->execute([$total_price, $uid]);
    $_SESSION['balance'] -= $total_price;

    // 4. เตรียมสินค้าที่จะส่งให้ผู้ใช้
    $items_to_deliver = array_slice($stock_lines, 0, $count);
    $remaining_stock_lines = array_slice($stock_lines, $count);
    $new_stock_data = implode("\n", $remaining_stock_lines);
    $new_stock_count = count($remaining_stock_lines);

    // อัปเดตสต็อกสินค้าและยอดขาย
    $stmt = $conn->prepare("UPDATE products SET stock = ?, stock_data = ?, sold = sold + ? WHERE id = ?");
    $stmt->execute([$new_stock_count, $new_stock_data, $count, $pid]);

    // 5. บันทึกประวัติการซื้อ (Orders Table)
    $expire_at = null;
    if ($duration !== 'perm') {
        $days = (int)str_replace('d', '', $duration);
        $expire_at = date('Y-m-d H:i:s', strtotime("+$days days"));
    }

    $details = implode("\n", $items_to_deliver);
    $stmt = $conn->prepare("INSERT INTO orders (user_id, product_name, details, price, duration, expire_at) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->execute([$uid, $product['name'], $details, $total_price, $duration, $expire_at]);

    $conn->commit();

    echo json_encode([
        'status' => 'success',
        'salt' => 'prize', // ตรงตาม logic ใน index.php ที่เช็ค salt == 'prize'
        'message' => "สั่งซื้อสำเร็จ! ได้รับสินค้า $count รายการ\nรายละเอียด: " . $details
    ]);

} catch (Exception $e) {
    if ($conn->inTransaction()) {
        $conn->rollBack();
    }
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}
