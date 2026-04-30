<?php
session_start();
require_once 'config.php';

$pid = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($pid <= 0) {
    header("Location: shop.php");
    exit;
}

// 1. ดึงข้อมูลสินค้า
$stmt = $conn->prepare("SELECT p.*, c.name as category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id WHERE p.id = ?");
$stmt->execute([$pid]);
$product = $stmt->fetch();

if (!$product) {
    header("Location: shop.php");
    exit;
}

// 2. ดึงสินค้าแนะนำ (สุ่ม)
$stmt_rec = $conn->prepare("SELECT * FROM products WHERE id != ? AND is_active = 1 ORDER BY RAND() LIMIT 4");
$stmt_rec->execute([$pid]);
$recommended = $stmt_rec->fetchAll();

// ข้อมูลผู้ใช้ (ถ้า Login)
$user_balance = 0;
if (isset($_SESSION['user_id'])) {
    $stmt_u = $conn->prepare("SELECT balance FROM users WHERE id = ?");
    $stmt_u->execute([$_SESSION['user_id']]);
    $u = $stmt_u->fetch();
    $user_balance = $u['balance'] ?? 0;
}
?>
<!DOCTYPE html>
<html lang="th" style="background:<?= $settings['bg_color'] ?>;">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($product['name']) ?> - <?= htmlspecialchars($settings['site_name']) ?></title>
    <link rel="shortcut icon" href="<?= htmlspecialchars($settings['logo_url']) ?>" type="image/png">
    <link href="https://fastly.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://kit-pro.fontawesome.com/releases/v6.2.0/css/pro.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;600&display=swap" rel="stylesheet">
    <script src="https://fastly.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
    <script src="https://fastly.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        :root {
            --main: <?= $settings['primary_color'] ?>;
            --sub:  <?= $settings['secondary_color'] ?>;
            --bg:   <?= $settings['bg_color'] ?>;
            --font: <?= $settings['text_primary'] ?>;
        }
        
        html, body {
            background-color: var(--bg) !important;
            color: var(--font);
            margin: 0; padding: 0;
            min-height: 100vh;
            font-family: 'Kanit', sans-serif;
        }

        /* Navbar Styles (Consistent) */
        .navbar-versx {
            background: rgba(10, 10, 18, 0.95);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.06);
            z-index: 1030;
            padding: 0;
        }
        .versx-navbar-container { padding: 0 24px; }
        .versx-brand { display: flex; align-items: center; gap: 10px; text-decoration: none !important; padding: 8px 0; }
        .versx-logo { width: 32px; height: 32px; border-radius: 6px; object-fit: contain; }
        .versx-brand-name { color: #fff; font-weight: 600; font-size: 15px; }
        
        .versx-nav-center { display: flex; align-items: center; list-style: none; margin: 0; padding: 0; }
        .versx-nav-link {
            display: flex; align-items: center; gap: 7px; padding: 14px 16px;
            color: rgba(255, 255, 255, 0.55); transition: all 0.3s;
            font-weight: 500; font-size: 13.5px; text-decoration: none;
            position: relative;
        }
        .versx-nav-link:hover { color: #fff; background: rgba(255, 255, 255, 0.04); }
        .versx-nav-link.active { 
            color: #fff !important; 
            background: rgba(56, 189, 248, 0.08);
        }
        .versx-nav-link.active::after {
            content: ''; position: absolute; bottom: -1px; left: 20%; width: 60%;
            height: 4px; background: var(--main); filter: blur(6px); border-radius: 2px;
        }

        .versx-nav-right { display: flex; align-items: center; gap: 12px; margin-left: auto; }
        .versx-balance {
            display: flex; align-items: center; gap: 6px; background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.08); border-radius: 8px; padding: 7px 14px;
            font-size: 13px; color: #fff;
        }
        .nav-auth-btn { padding: 7px 18px; border-radius: 6px; font-weight: 500; font-size: 13px; text-decoration: none !important; }
        .nav-auth-login { color: #ef4444 !important; }

        /* Buy Page Styles */
        .product-hero {
            background: rgba(255,255,255,0.03);
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 24px;
            overflow: hidden;
            backdrop-filter: blur(20px);
            box-shadow: 0 20px 50px rgba(0,0,0,0.3);
        }
        .product-image-container {
            position: relative;
            background: rgba(0,0,0,0.2);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .product-image-container img {
            width: 100%;
            max-width: 400px;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.5);
            transition: transform 0.5s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .product-image-container:hover img {
            transform: scale(1.05);
        }
        .product-info-panel {
            padding: 40px;
        }
        .product-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: rgba(56, 189, 248, 0.1);
            color: #38bdf8;
            padding: 6px 14px;
            border-radius: 100px;
            font-size: 12px;
            font-weight: 600;
            margin-bottom: 16px;
            border: 1px solid rgba(56, 189, 248, 0.2);
        }
        .product-title {
            font-size: 2rem;
            font-weight: 700;
            color: #fff;
            margin-bottom: 12px;
        }
        .product-price-box {
            display: flex;
            align-items: baseline;
            gap: 8px;
            margin-bottom: 24px;
        }
        .price-value {
            font-size: 2.5rem;
            font-weight: 800;
            color: #4ade80;
            text-shadow: 0 0 20px rgba(74, 222, 128, 0.3);
        }
        .price-unit {
            font-size: 1rem;
            color: rgba(255,255,255,0.4);
            font-weight: 500;
        }
        .product-desc {
            color: rgba(255,255,255,0.6);
            line-height: 1.8;
            font-size: 14px;
            margin-bottom: 30px;
            background: rgba(255,255,255,0.02);
            padding: 15px;
            border-radius: 12px;
            border: 1px solid rgba(255,255,255,0.05);
        }
        .qty-selector {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 30px;
        }
        .qty-btn {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            border: 1px solid rgba(255,255,255,0.1);
            background: rgba(255,255,255,0.05);
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.2s;
        }
        .qty-btn:hover {
            background: var(--main);
            border-color: var(--main);
        }
        .qty-input {
            width: 60px;
            text-align: center;
            background: transparent;
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 10px;
            color: #fff;
            font-weight: 700;
            padding: 8px;
        }
        .btn-buy-now {
            width: 100%;
            padding: 16px;
            border-radius: 14px;
            background: linear-gradient(90deg, var(--main), var(--sub));
            border: none;
            color: #fff;
            font-weight: 700;
            font-size: 1.1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            transition: all 0.3s;
            box-shadow: 0 10px 30px rgba(56, 189, 248, 0.3);
        }
        .btn-buy-now:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 40px rgba(56, 189, 248, 0.5);
            color: #fff;
        }
        .stock-info {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-top: 15px;
            font-size: 13px;
            color: rgba(255,255,255,0.4);
        }
        .stock-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #4ade80;
            box-shadow: 0 0 10px #4ade80;
        }

        /* Recommended Section */
        .section-title {
            font-size: 1.25rem;
            font-weight: 700;
            color: #fff;
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .section-title::before {
            content: '';
            width: 4px;
            height: 24px;
            background: var(--main);
            border-radius: 2px;
        }
        .rec-card {
            background: rgba(255,255,255,0.03);
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 16px;
            padding: 15px;
            transition: all 0.3s;
            text-decoration: none !important;
            display: block;
            height: 100%;
        }
        .rec-card:hover {
            background: rgba(255,255,255,0.06);
            transform: translateY(-5px);
            border-color: rgba(56, 189, 248, 0.3);
        }
        .rec-img {
            width: 100%;
            aspect-ratio: 1/1;
            object-fit: cover;
            border-radius: 12px;
            margin-bottom: 12px;
        }
        .rec-name {
            color: #fff;
            font-weight: 600;
            font-size: 14px;
            margin-bottom: 5px;
            display: -webkit-box;
            -webkit-line-clamp: 1;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        .rec-price {
            color: #4ade80;
            font-weight: 700;
            font-size: 15px;
        }

        /* Animations */
        .anim { opacity: 0; animation: fadeUp .6s ease forwards; }
        @keyframes fadeUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
        .d1 { animation-delay: 0.1s; }
        .d2 { animation-delay: 0.2s; }
        .d3 { animation-delay: 0.3s; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-versx sticky-top">
    <div class="container-fluid versx-navbar-container">
        <a class="navbar-brand versx-brand" href="index.php">
            <img src="<?= htmlspecialchars($settings['logo_url']) ?>" alt="Logo" class="versx-logo">
            <span class="versx-brand-name"><?= htmlspecialchars($settings['site_name']) ?></span>
        </a>
        <button class="navbar-toggler text-white" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent">
            <i class="fa-solid fa-bars"></i>
        </button>
        <div class="collapse navbar-collapse" id="navbarContent">
            <ul class="navbar-nav versx-nav-center">
                <li class="nav-item"><a class="versx-nav-link" href="index.php"><i class="fa-solid fa-house"></i> หน้าแรก</a></li>
                <li class="nav-item"><a class="versx-nav-link active" href="shop.php"><i class="fa-solid fa-layer-group"></i> หมวดหมู่</a></li>
                <li class="nav-item"><a class="versx-nav-link" href="topup.php"><i class="fa-solid fa-wallet"></i> เติมเงิน</a></li>
                <li class="nav-item"><a class="versx-nav-link" href="history.php"><i class="fa-solid fa-clock-rotate-left"></i> ประวัติการซื้อ</a></li>
            </ul>
            <div class="versx-nav-right">
                <?php if(isset($_SESSION['user_id'])): ?>
                    <div class="versx-balance">
                        <i class="fa-solid fa-coins text-warning"></i> <span>฿ <?= number_format($user_balance, 2) ?></span>
                    </div>
                    <a class="nav-auth-btn nav-auth-login" href="services/logout.php">ออกจากระบบ</a>
                <?php else: ?>
                    <a class="nav-auth-btn nav-auth-login" href="login.php">เข้าสู่ระบบ</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>

<div class="container py-5">
    <!-- Product Detail Section -->
    <div class="product-hero anim d1">
        <div class="row g-0">
            <div class="col-lg-5 product-image-container">
                <img src="<?= htmlspecialchars($product['image_url']) ?>" alt="<?= htmlspecialchars($product['name']) ?>" id="product-img">
            </div>
            <div class="col-lg-7 product-info-panel">
                <div class="product-badge">
                    <i class="fa-solid fa-layer-group"></i> <?= htmlspecialchars($product['category_name']) ?>
                </div>
                <h1 class="product-title">
                    <?= htmlspecialchars($product['name']) ?>
                    <span style="font-size: 14px; font-weight: 400; color: rgba(255,255,255,0.4); margin-left: 10px; display: inline-block; vertical-align: middle;">
                        <?= mb_strimwidth(strip_tags($product['description']), 0, 150, "...") ?>
                    </span>
                </h1>
                
                <div class="product-price-box">
                    <span class="price-value">฿<?= number_format($product['price'], 2) ?></span>
                    <span class="price-unit">/ ชิ้น</span>
                </div>

                <div class="product-desc">
                    <?= nl2br(htmlspecialchars($product['description'])) ?>
                </div>

                <div class="qty-selector">
                    <span style="font-weight: 600; color: rgba(255,255,255,0.5);">จำนวนที่ต้องการ</span>
                    <div class="d-flex align-items-center gap-2">
                        <div class="qty-btn" onclick="updateQty(-1)"><i class="fa-solid fa-minus"></i></div>
                        <input type="number" id="buy-qty" class="qty-input" value="1" min="1" max="<?= $product['stock'] ?>" onchange="validateQty()">
                        <div class="qty-btn" onclick="updateQty(1)"><i class="fa-solid fa-plus"></i></div>
                    </div>
                </div>

                <button class="btn-buy-now" onclick="<?= $product['stock'] > 0 ? 'processPurchase()' : 'Swal.fire(\'สินค้าหมด\', \'ขออภัย สินค้านี้หมดสต็อกชั่วคราว\', \'error\')' ?>" style="<?= $product['stock'] > 0 ? '' : 'background: #334155; box-shadow: none; cursor: not-allowed;' ?>">
                    <i class="fa-solid fa-shopping-cart"></i> <?= $product['stock'] > 0 ? 'สั่งซื้อสินค้านี้' : 'สินค้าหมดสต็อก' ?>
                </button>

                <div class="stock-info">
                    <div class="stock-dot" style="background: <?= $product['stock'] > 0 ? '#4ade80' : '#ef4444' ?>; box-shadow: 0 0 10px <?= $product['stock'] > 0 ? '#4ade80' : '#ef4444' ?>;"></div>
                    <span>สถานะสินค้า: <strong style="color: <?= $product['stock'] > 0 ? '#4ade80' : '#ef4444' ?>;"><?= $product['stock'] > 0 ? 'สต็อกสินค้า: ' . number_format($product['stock']) . ' ชิ้น' : 'ไม่มีสินค้าภายในสต๊อค' ?></strong></span>
                </div>
            </div>
        </div>
    </div>

    <!-- Recommended Products Section -->
    <div class="mt-5 anim d2">
        <div class="section-title">สินค้าที่น่าสนใจอื่นๆ</div>
        <div class="row g-4">
            <?php foreach($recommended as $rec): ?>
                <div class="col-6 col-md-3">
                    <a href="buy.php?id=<?= $rec['id'] ?>" class="rec-card">
                        <img src="<?= htmlspecialchars($rec['image_url']) ?>" alt="<?= htmlspecialchars($rec['name']) ?>" class="rec-img">
                        <div class="rec-name"><?= htmlspecialchars($rec['name']) ?></div>
                        <div class="rec-price">฿<?= number_format($rec['price'], 2) ?></div>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<script>
function updateQty(delta) {
    const input = document.getElementById('buy-qty');
    const max = parseInt(input.getAttribute('max'));
    let val = parseInt(input.value) + delta;
    if (val < 1) val = 1;
    if (val > max) val = max;
    input.value = val;
}

function validateQty() {
    const input = document.getElementById('buy-qty');
    const max = parseInt(input.getAttribute('max'));
    let val = parseInt(input.value);
    if (val < 1) input.value = 1;
    if (val > max) input.value = max;
}

function processPurchase() {
    const qty = document.getElementById('buy-qty').value;
    const pid = <?= $pid ?>;
    
    Swal.fire({
        title: 'ยืนยันการสั่งซื้อ?',
        text: 'สินค้า: <?= htmlspecialchars($product['name']) ?> จำนวน ' + qty + ' ชิ้น',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'ยืนยันการซื้อ',
        cancelButtonText: 'ยกเลิก',
        background: '#0d0e12',
        color: '#fff',
        confirmButtonColor: '<?= $settings['primary_color'] ?>'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                type: 'POST',
                url: 'services/buybox.php',
                data: {
                    id: pid,
                    count: qty
                },
                success: function(res) {
                    if (res.status === 'success') {
                        Swal.fire({
                            icon: 'success',
                            title: 'สั่งซื้อสำเร็จ!',
                            text: res.message,
                            background: '#0d0e12',
                            color: '#fff'
                        }).then(() => {
                            window.location = "history.php";
                        });
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'เกิดข้อผิดพลาด',
                            text: res.message,
                            background: '#0d0e12',
                            color: '#fff'
                        });
                    }
                },
                error: function() {
                    Swal.fire({
                        icon: 'error',
                        title: 'ผิดพลาด',
                        text: 'ไม่สามารถติดต่อเซิร์ฟเวอร์ได้',
                        background: '#0d0e12',
                        color: '#fff'
                    });
                }
            });
        }
    });
}
</script>

</body>
</html>
