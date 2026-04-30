<?php
session_start();
require_once 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$uid = (int)$_SESSION['user_id'];

// ดึงข้อมูลผู้ใช้เพื่อแสดงยอดเงินใน Navbar
$stmt_user = $conn->prepare("SELECT balance, username FROM users WHERE id = ?");
$stmt_user->execute([$uid]);
$user_data = $stmt_user->fetch();
$balance = $user_data['balance'] ?? 0;

// ดึงประวัติการซื้อ
$stmt = $conn->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([$uid]);
$orders = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="th" style="background:<?= $settings['bg_color'] ?>;">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ประวัติการซื้อ - <?= htmlspecialchars($settings['site_name']) ?></title>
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

        /* Navbar Styles */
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

        /* Content Styles */
        .card-glass {
            background: rgba(255, 255, 255, 0.03);
            backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }
        .table-hover tbody tr:hover {
            background: rgba(56, 189, 248, 0.04) !important;
        }
        .btn-main {
            background: linear-gradient(90deg, #0ea5e9, #38bdf8);
            border: none;
            color: #fff;
            border-radius: 10px;
            padding: 12px 24px;
            font-weight: 600;
            transition: all 0.3s;
        }
        .btn-main:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(56, 189, 248, 0.4);
            color: #fff;
        }
        .anim { opacity: 0; animation: fadeUp .6s ease forwards; }
        @keyframes fadeUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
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
                <li class="nav-item"><a class="versx-nav-link" href="shop.php"><i class="fa-solid fa-layer-group"></i> หมวดหมู่</a></li>
                <li class="nav-item"><a class="versx-nav-link" href="topup.php"><i class="fa-solid fa-wallet"></i> เติมเงิน</a></li>
                <li class="nav-item"><a class="versx-nav-link active" href="history.php"><i class="fa-solid fa-clock-rotate-left"></i> ประวัติการซื้อ</a></li>
            </ul>
            <div class="versx-nav-right">
                <?php if(isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                    <a class="nav-auth-btn" href="managestore.php" style="background:#ef4444; color:#fff !important;">ระบบหลังบ้าน</a>
                <?php endif; ?>
                <div class="versx-balance">
                    <i class="fa-solid fa-coins text-warning"></i> <span>฿ <?= number_format($balance, 2) ?></span>
                </div>
                <a class="nav-auth-btn nav-auth-login" href="services/logout.php">ออกจากระบบ</a>
            </div>
        </div>
    </div>
</nav>

<div class="container py-5 anim">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="d-flex align-items-center gap-3 mb-4">
                <div style="width: 48px; height: 48px; background: rgba(56, 189, 248, 0.1); border: 1px solid rgba(56, 189, 248, 0.2); border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                    <i class="fa-solid fa-clock-rotate-left" style="color: #38bdf8; font-size: 20px;"></i>
                </div>
                <div>
                    <h3 class="mb-0" style="font-weight: 700; color: #fff;">ประวัติการสั่งซื้อ</h3>
                    <p class="text-muted mb-0" style="font-size: 13px;">ตรวจสอบรายการสินค้าที่คุณเคยซื้อทั้งหมด</p>
                </div>
            </div>

            <?php if (count($orders) > 0): ?>
                <div class="card-glass overflow-hidden">
                    <div class="table-responsive">
                        <table class="table table-dark table-hover mb-0" style="border-color: rgba(255,255,255,0.05);">
                            <thead style="background: rgba(255,255,255,0.02);">
                                <tr>
                                    <th class="py-3 px-4">#</th>
                                    <th class="py-3 px-4">สินค้า</th>
                                    <th class="py-3 px-4">ราคา</th>
                                    <th class="py-3 px-4">วันที่</th>
                                    <th class="py-3 px-4 text-end">ข้อมูลสินค้า</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($orders as $index => $order): ?>
                                    <tr>
                                        <td class="py-3 px-4" style="color: rgba(255,255,255,0.3); font-size: 13px;"><?= count($orders) - $index ?></td>
                                        <td class="py-3 px-4">
                                            <div style="font-weight: 600; color: #fff; font-size: 14px;"><?= htmlspecialchars($order['product_name']) ?></div>
                                        </td>
                                        <td class="py-3 px-4">
                                            <span style="color: #4ade80; font-weight: 700; font-size: 14px;">฿<?= number_format($order['price'], 2) ?></span>
                                        </td>
                                        <td class="py-3 px-4">
                                            <div style="color: rgba(255,255,255,0.4); font-size: 12px;"><?= date('d/m/Y H:i', strtotime($order['created_at'])) ?></div>
                                        </td>
                                        <td class="py-3 px-4 text-end">
                                            <button onclick='showOrderDetails(<?= json_encode($order) ?>)' class="btn btn-sm" style="background: rgba(56, 189, 248, 0.1); color: #38bdf8; border: 1px solid rgba(56, 189, 248, 0.2); border-radius: 6px; font-size: 12px; font-weight: 600;">
                                                <i class="fa-solid fa-eye me-1"></i> ดูข้อมูล
                                            </button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            <?php else: ?>
                <div class="card-glass p-5 text-center d-flex flex-column align-items-center justify-content-center" style="min-height: 400px;">
                    <div style="width: 100px; height: 100px; background: rgba(56, 189, 248, 0.05); border: 2px dashed rgba(56, 189, 248, 0.2); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin-bottom: 24px;">
                        <i class="fa-solid fa-shopping-cart" style="font-size: 40px; color: rgba(56, 189, 248, 0.3);"></i>
                    </div>
                    <h4 style="font-weight: 700; color: #fff; margin-bottom: 12px;">คุณยังไม่มีประวัติการซื้อขาย</h4>
                    <p class="text-muted mb-4" style="max-width: 300px; font-size: 14px;">ดูเหมือนว่าคุณยังไม่เคยสั่งซื้อสินค้ากับเราเลย ลองไปดูสินค้าที่น่าสนใจในร้านค้าของเราสิ!</p>
                    <a href="shop.php" class="btn-main text-decoration-none px-5" style="display: inline-flex; align-items: center; gap: 8px;">
                        ไปที่ร้านค้า <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
function showOrderDetails(order) {
    Swal.fire({
        title: '<span style="color:#fff">ข้อมูลสินค้า</span>',
        html: `
            <div style="text-align: left; background: rgba(255,255,255,0.05); border-radius: 12px; padding: 16px; margin-top: 10px;">
                <div style="color: rgba(255,255,255,0.4); font-size: 12px; margin-bottom: 4px;">สินค้า:</div>
                <div style="color: #fff; font-weight: 600; margin-bottom: 16px;">${order.product_name}</div>
                
                <div style="color: rgba(255,255,255,0.4); font-size: 12px; margin-bottom: 4px;">รายละเอียดสินค้า (ID/Key):</div>
                <div style="background: #000; padding: 12px; border-radius: 8px; color: #4ade80; font-family: monospace; font-size: 14px; border: 1px solid rgba(74, 222, 128, 0.2); white-space: pre-wrap; word-break: break-all;">${order.details || 'ไม่มีข้อมูล'}</div>
            </div>
        `,
        background: '#0d0e12',
        confirmButtonColor: '#38bdf8',
        confirmButtonText: 'ปิดหน้าต่าง'
    });
}
</script>

</body>
</html>
