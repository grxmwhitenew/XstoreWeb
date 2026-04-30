<?php
session_start();
header('Content-Type: application/json');
require_once '../core/config.php';

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'กรุณาเข้าสู่ระบบก่อน']);
    exit;
}

if (!isset($_FILES['slip']) || $_FILES['slip']['error'] !== UPLOAD_ERR_OK) {
    echo json_encode(['status' => 'error', 'message' => 'กรุณาเลือกไฟล์รูปภาพสลิป']);
    exit;
}

$uid = (int)$_SESSION['user_id'];
$file = $_FILES['slip'];
$allowed = ['image/jpeg', 'image/png', 'image/jpg'];

if (!in_array($file['type'], $allowed)) {
    echo json_encode(['status' => 'error', 'message' => 'รองรับเฉพาะไฟล์รูปภาพ JPG หรือ PNG เท่านั้น']);
    exit;
}

// ตรวจสอบขนาดไฟล์ (ไม่เกิน 5MB)
if ($file['size'] > 5 * 1024 * 1024) {
    echo json_encode(['status' => 'error', 'message' => 'ขนาดไฟล์รูปภาพใหญ่เกินไป (ไม่ควรเกิน 5MB)']);
    exit;
}

$ext = pathinfo($file['name'], PATHINFO_EXTENSION);
$filename = 'slip_' . time() . '_' . rand(1000, 9999) . '.' . $ext;
$upload_path = '../uploads/slips/' . $filename;

if (move_uploaded_file($file['tmp_name'], $upload_path)) {
    // 3. เริ่มขั้นตอนตรวจสอบสลิปอัตโนมัติผ่าน API (Planaria Shop)
    $api_url = "https://www.planariashop.com/api/checkslip.php";
    $my_phone = $settings['promptpay_number'] ?? ''; // ดึงเบอร์จากระบบ
    
    $curl = curl_init();
    curl_setopt_array($curl, [
        CURLOPT_URL => $api_url,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => [
            'key'   => 'a056aab81a885e5aa4779e71862620ca', // API Key ของคุณ
            'phone' => $my_phone,                         // เบอร์รับเงินของคุณ
            'file'  => new CURLFile(realpath($upload_path)) 
        ],
        CURLOPT_TIMEOUT => 30,
        CURLOPT_SSL_VERIFYPEER => false,
    ]);

    $response = curl_exec($curl);
    $err = curl_error($curl);
    curl_close($curl);

    if ($err) {
        echo json_encode(['status' => 'error', 'message' => 'ไม่สามารถเชื่อมต่อ API ตรวจสอบสลิปได้: ' . $err]);
        exit;
    }

    $resData = json_decode($response, true);

    // 4. ตรวจสอบผลลัพธ์จาก API
    if (isset($resData['status']) && ($resData['status'] == 'success' || $resData['status'] == '200')) {
        $amount = (float)($resData['data']['amount'] ?? 0);
        $trans_id = $resData['data']['trans_id'] ?? $filename;

        if ($amount <= 0) {
            echo json_encode(['status' => 'error', 'message' => 'ยอดเงินในสลิปไม่ถูกต้อง']);
            exit;
        }

        try {
            $conn->beginTransaction();

            // 1. เพิ่มเงินให้ผู้ใช้ทันที
            $stmt = $conn->prepare("UPDATE users SET balance = balance + ? WHERE id = ?");
            $stmt->execute([$amount, $uid]);

            // 2. บันทึกประวัติสถานะสำเร็จ (Success)
            $stmt = $conn->prepare("INSERT INTO topup_history (user_id, amount, method, status, transaction_id, slip_image) VALUES (?, ?, 'PromptPay QR', 'success', ?, ?)");
            $stmt->execute([$uid, $amount, $trans_id, $filename]);

            $conn->commit();

            // อัปเดตยอดเงินใน Session
            $_SESSION['balance'] += $amount;

            echo json_encode([
                'status' => 'success', 
                'message' => 'เติมเงินสำเร็จ! ระบบตรวจสอบสลิปเรียบร้อยแล้ว ยอดเงิน: ฿' . number_format($amount, 2)
            ]);

        } catch (Exception $e) {
            $conn->rollBack();
            echo json_encode(['status' => 'error', 'message' => 'เกิดข้อผิดพลาดในการบันทึกข้อมูล: ' . $e->getMessage()]);
        }

    } else {
        // กรณีสลิปไม่ถูกต้อง หรือ API ตรวจสอบไม่ผ่าน
        $error_msg = $resData['message'] ?? 'สลิปไม่ถูกต้อง หรือถูกใช้งานไปแล้ว';
        echo json_encode(['status' => 'error', 'message' => 'ตรวจสอบสลิปล้มเหลว: ' . $error_msg]);
        
        // ลบไฟล์สลิปที่ตรวจสอบไม่ผ่านออก
        if (file_exists($upload_path)) unlink($upload_path);
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'ไม่สามารถอัปโหลดไฟล์ได้']);
}
