<?php
/**
 * =============================================================
 * TrueMoney Angpao Voucher Redemption API (Self-Hosted)
 * =============================================================
 * 
 * Endpoint: /api/topup/
 * Method:   GET หรือ POST
 * 
 * Parameters:
 *   - phone     : เบอร์โทรศัพท์ที่จะรับเงิน (10 หลัก เช่น 0812345678)
 *   - gift_link : ลิงก์ซองอั่งเปาเต็มๆ (https://gift.truemoney.com/campaign/?v=...)
 * 
 * Response (JSON):
 *   สำเร็จ: { "status": "success", "amount": 50.00, "message": "..." }
 *   ผิดพลาด: { "status": "error", "message": "..." }
 * =============================================================
 */

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');

// รับค่าจาก GET หรือ POST
$phone     = $_REQUEST['phone']     ?? '';
$gift_link = $_REQUEST['gift_link'] ?? '';

// ============================================
// 1. ตรวจสอบข้อมูลเบื้องต้น (Input Validation)
// ============================================
if (empty($phone) || empty($gift_link)) {
    http_response_code(400);
    echo json_encode([
        'status'  => 'error',
        'message' => 'กรุณาระบุ phone และ gift_link'
    ]);
    exit;
}

// ตรวจสอบรูปแบบเบอร์โทร (10 หลัก, ขึ้นต้นด้วย 0)
$phone = preg_replace('/[^0-9]/', '', $phone);
if (strlen($phone) !== 10 || $phone[0] !== '0') {
    http_response_code(400);
    echo json_encode([
        'status'  => 'error',
        'message' => 'รูปแบบเบอร์โทรศัพท์ไม่ถูกต้อง (ต้องเป็น 10 หลัก ขึ้นต้นด้วย 0)'
    ]);
    exit;
}

// ============================================
// 2. ดึง Voucher Hash จากลิงก์
// ============================================
$voucher_hash = '';
if (preg_match('/v=([a-zA-Z0-9]+)/', $gift_link, $matches)) {
    $voucher_hash = $matches[1];
} else {
    http_response_code(400);
    echo json_encode([
        'status'  => 'error',
        'message' => 'ลิงก์ซองอั่งเปาไม่ถูกต้อง ต้องมีรูปแบบ https://gift.truemoney.com/campaign/?v=...'
    ]);
    exit;
}

// ============================================
// 3. ขั้นตอนที่ 1: ตรวจสอบสถานะซอง (Verify)
// ============================================
$verify_url = "https://gift.truemoney.com/campaign/v1/voucher/{$voucher_hash}/verify?mobile={$phone}";

$verify_response = callTrueMoneyAPI($verify_url, 'GET');

if ($verify_response['error']) {
    echo json_encode([
        'status'  => 'error',
        'message' => 'ไม่สามารถเชื่อมต่อกับระบบ TrueMoney ได้: ' . $verify_response['error']
    ]);
    exit;
}

$verify_data = json_decode($verify_response['body'], true);

// ตรวจสอบว่าซองใช้ได้หรือไม่
if (!isset($verify_data['status']['code']) || $verify_data['status']['code'] !== 'SUCCESS') {
    $error_code = $verify_data['status']['code'] ?? 'UNKNOWN';
    $error_msg  = $verify_data['status']['message'] ?? 'ไม่ทราบสาเหตุ';

    // แปลง Error Code เป็นข้อความภาษาไทย
    $friendly_messages = [
        'VOUCHER_NOT_FOUND'     => 'ไม่พบซองอั่งเปานี้ในระบบ หรือลิงก์ไม่ถูกต้อง',
        'VOUCHER_EXPIRED'       => 'ซองอั่งเปานี้หมดอายุแล้ว',
        'VOUCHER_OUT_OF_STOCK'  => 'ซองอั่งเปานี้ถูกรับไปหมดแล้ว',
        'TARGET_USER_REDEEMED'  => 'เบอร์นี้เคยรับซองนี้ไปแล้ว',
        'VOUCHER_REDEEMED'      => 'ซองอั่งเปานี้ถูกใช้งานไปแล้ว',
        'CANNOT_GET_OWN_VOUCHER'=> 'ไม่สามารถรับซองของตัวเองได้',
    ];

    $msg = $friendly_messages[$error_code] ?? "ซองไม่สามารถใช้งานได้: {$error_msg} ({$error_code})";

    echo json_encode([
        'status'  => 'error',
        'code'    => $error_code,
        'message' => $msg
    ]);
    exit;
}

// ดึงข้อมูลจำนวนเงิน
$amount = (float)($verify_data['data']['voucher']['amount_baht'] ?? 0);
if ($amount <= 0) {
    echo json_encode([
        'status'  => 'error',
        'message' => 'ไม่สามารถอ่านจำนวนเงินจากซองได้'
    ]);
    exit;
}

// ============================================
// 4. ขั้นตอนที่ 2: กดรับซอง (Redeem)
// ============================================
$redeem_url  = "https://gift.truemoney.com/campaign/v1/voucher/{$voucher_hash}/redeem";
$redeem_body = json_encode([
    'mobile'       => $phone,
    'voucher_hash' => $voucher_hash
]);

$redeem_response = callTrueMoneyAPI($redeem_url, 'POST', $redeem_body, $voucher_hash);

if ($redeem_response['error']) {
    echo json_encode([
        'status'  => 'error',
        'message' => 'การรับซองล้มเหลว (เชื่อมต่อไม่ได้): ' . $redeem_response['error']
    ]);
    exit;
}

$redeem_data = json_decode($redeem_response['body'], true);

// ตรวจสอบว่ารับซองสำเร็จหรือไม่
if (isset($redeem_data['status']['code']) && $redeem_data['status']['code'] === 'SUCCESS') {
    $final_amount = (float)($redeem_data['data']['voucher']['amount_baht'] ?? $amount);

    echo json_encode([
        'status'  => 'success',
        'amount'  => $final_amount,
        'message' => "รับเงินสำเร็จ จำนวน {$final_amount} บาท",
        'data'    => [
            'voucher_hash' => $voucher_hash,
            'phone'        => $phone,
            'amount'       => $final_amount,
            'timestamp'    => date('Y-m-d H:i:s')
        ]
    ]);
} else {
    $error_code = $redeem_data['status']['code'] ?? 'UNKNOWN';
    $error_msg  = $redeem_data['status']['message'] ?? 'ไม่ทราบสาเหตุ';
    echo json_encode([
        'status'  => 'error',
        'code'    => $error_code,
        'message' => "รับซองไม่สำเร็จ: {$error_msg}"
    ]);
}

// ============================================
// ฟังก์ชัน: เรียก TrueMoney API ด้วย cURL
// ============================================
function callTrueMoneyAPI($url, $method = 'GET', $body = null, $voucher_hash = '') {
    $ch = curl_init();

    $headers = [
        'Accept: application/json',
        'Content-Type: application/json',
        'Origin: https://gift.truemoney.com',
        'Referer: https://gift.truemoney.com/campaign/?v=' . $voucher_hash,
        'User-Agent: Mozilla/5.0 (iPhone; CPU iPhone OS 17_0 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.0 Mobile/15E148 Safari/604.1',
    ];

    curl_setopt_array($ch, [
        CURLOPT_URL            => $url,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT        => 15,
        CURLOPT_CONNECTTIMEOUT => 5,
        CURLOPT_IPRESOLVE      => CURL_IPRESOLVE_V4,
        CURLOPT_SSL_VERIFYPEER => false,
        CURLOPT_HTTPHEADER     => $headers,
        CURLOPT_FOLLOWLOCATION => true,
    ]);

    if ($method === 'POST') {
        curl_setopt($ch, CURLOPT_POST, true);
        if ($body) {
            curl_setopt($ch, CURLOPT_POSTFIELDS, $body);
        }
    }

    $response  = curl_exec($ch);
    $err       = curl_error($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    return [
        'body'      => $response,
        'error'     => $err ?: null,
        'http_code' => $http_code
    ];
}
