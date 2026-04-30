<?php
// config.php - สำหรับเชื่อมต่อฐานข้อมูล

$host = 'localhost';
$dbname = 'xstoresql';
$username = 'root'; // ค่าเริ่มต้นของ XAMPP มักจะเป็น root
$password = '';     // ค่าเริ่มต้นของ XAMPP มักจะไม่มีรหัสผ่าน

try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    // ตั้งค่า Error Mode ให้โยน Exception
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // ตั้งค่า Default Fetch Mode ให้เป็น Associative Array
    $conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    die("ไม่สามารถเชื่อมต่อฐานข้อมูลได้: " . $e->getMessage());
}

// Fetch Site Settings globally
$settings = [];
try {
    $stmt_settings = $conn->prepare("SELECT setting_key, setting_value FROM site_settings");
    $stmt_settings->execute();
    $rows = $stmt_settings->fetchAll();
    foreach ($rows as $row) {
        $settings[$row['setting_key']] = $row['setting_value'];
    }
} catch(PDOException $e) {
    // If table doesn't exist yet, fallback gracefully
}

// Default fallbacks in case DB is empty
$settings['primary_color'] = $settings['primary_color'] ?? '#38bdf8';
$settings['secondary_color'] = $settings['secondary_color'] ?? '#0ea5e9';
$settings['bg_color'] = $settings['bg_color'] ?? '#0a0a12';
$settings['nav_bg'] = $settings['nav_bg'] ?? '#0a0a12';
$settings['card_bg'] = $settings['card_bg'] ?? 'rgba(255, 255, 255, 0.05)';
$settings['card_border'] = $settings['card_border'] ?? 'rgba(255, 255, 255, 0.08)';
$settings['text_primary'] = $settings['text_primary'] ?? '#ffffff';
$settings['text_secondary'] = $settings['text_secondary'] ?? '#bae6fd';
$settings['logo_url'] = $settings['logo_url'] ?? 'https://img1.pic.in.th/images/IMG_7569.png';
$settings['site_title'] = $settings['site_title'] ?? 'X STORE - ยินดีต้อนรับ';
$settings['site_name'] = $settings['site_name'] ?? 'X STORE';
$settings['discord_link'] = $settings['discord_link'] ?? '#';
?>
