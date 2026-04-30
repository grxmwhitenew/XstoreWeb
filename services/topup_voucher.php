<?php
session_start();
header('Content-Type: application/json');
require_once '../core/config.php';

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'กรุณาเข้าสู่ระบบก่อน']);
    exit;
}

$uid = (int)$_SESSION['user_id'];
$url = $_POST['url'] ?? '';

if (empty($url)) {
    echo json_encode(['status' => 'error', 'message' => 'กรุณากรอกลิงก์ซองอั่งเปา']);
    exit;
}

// 1. ดึงเบอร์วอเลทเจ้าของร้านจาก Settings
$owner_wallet = $settings['wallet_number'] ?? '';
if (empty($owner_wallet)) {
    echo json_encode(['status' => 'error', 'message' => 'ระบบยังไม่ได้ตั้งค่าเบอร์วอเลทรับเงิน กรุณาแจ้งแอดมิน']);
    exit;
}

// 2. ตรวจสอบรูปแบบลิงก์และดึง Hash
if (preg_match('/v=([^&]+)/', $url, $matches)) {
    $voucher_hash = $matches[1];
} else {
    echo json_encode(['status' => 'error', 'message' => 'ลิงก์ซองอั่งเปาไม่ถูกต้อง']);
    exit;
}

// 3. เรียกใช้งาน API ของ Planaria Shop
$api_url = "https://www.planariashop.com/api/truewallet.php";
$params = [
    'keyapi'    => 'a056aab81a885e5aa4779e71862620ca', // API Key ที่ให้มา
    'phone'     => $owner_wallet,                     // เบอร์รับเงิน (จาก Settings)
    'gift_link' => $url                               // ลิงก์ซองของขวัญ
];

$curl = curl_init();
curl_setopt_array($curl, [
    CURLOPT_URL => $api_url . '?' . http_build_query($params),
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_TIMEOUT => 30,
    CURLOPT_SSL_VERIFYPEER => false,
]);

$response = curl_exec($curl);
$err = curl_error($curl);
curl_close($curl);

if ($err) {
    echo json_encode(['status' => 'error', 'message' => 'ไม่สามารถเชื่อมต่อ API ได้: ' . $err]);
    exit;
}

$resData = json_decode($response, true);

// 4. ตรวจสอบผลลัพธ์จาก API
if (isset($resData['status']) && $resData['status'] == 'success') {
    $amount_received = (float)($resData['amount'] ?? 0);

    if ($amount_received <= 0) {
        echo json_encode(['status' => 'error', 'message' => 'ยอดเงินในซองไม่ถูกต้อง หรือซองถูกใช้ไปแล้ว']);
        exit;
    }

    try {
        $conn->beginTransaction();
        $stmt = $conn->prepare("UPDATE users SET balance = balance + ? WHERE id = ?");
        $stmt->execute([$amount_received, $uid]);

        $stmt = $conn->prepare("INSERT INTO topup_history (user_id, amount, method, status, transaction_id) VALUES (?, ?, 'TrueMoney Angpao', 'success', ?)");
        $stmt->execute([$uid, $amount_received, $url]);
        $conn->commit();

        $_SESSION['balance'] += $amount_received;

        echo json_encode([
            'status' => 'success', 
            'amount' => number_format($amount_received, 2),
            'message' => 'เติมเงินสำเร็จ! คุณได้รับเงิน ' . number_format($amount_received, 2) . ' บาท'
        ]);
    } catch (Exception $e) {
        $conn->rollBack();
        echo json_encode(['status' => 'error', 'message' => 'บันทึกข้อมูลล้มเหลว: ' . $e->getMessage()]);
    }
} else {
    $error_msg = $resData['message'] ?? 'ลิงก์ซองอั่งเปาไม่ถูกต้อง หรือถูกใช้งานไปแล้ว';
    echo json_encode(['status' => 'error', 'message' => $error_msg]);
}
