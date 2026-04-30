<?php
// core/header.php
if (!isset($settings)) {
    require_once 'core/config.php';
}
?>
<!DOCTYPE html>
<html lang="th" style="background:<?= $settings['bg_color'] ?>;">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($settings['site_title']) ?></title>
    <link rel="shortcut icon" href="<?= htmlspecialchars($settings['logo_url']) ?>" type="image/png">
    <link rel="stylesheet" href="assets/css/style.css">
    <?php
    $page_css = "assets/css/" . ($page ?? 'home') . ".css";
    if (file_exists($page_css)) {
        echo '<link rel="stylesheet" href="' . $page_css . '">';
    }
    ?>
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
            font-family: 'Kanit', sans-serif;
        }
        .navbar-versx {
            background: rgba(10, 10, 18, 0.95);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.06);
            z-index: 1030;
        }
        .versx-nav-link {
            color: rgba(255, 255, 255, 0.55);
            transition: all 0.3s;
            text-decoration: none;
            padding: 10px 15px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .versx-nav-link:hover, .versx-nav-link.active {
            color: #fff;
        }
        .versx-nav-link.active {
            background: rgba(56, 189, 248, 0.08);
            border-radius: 8px;
        }
        .nav-auth-btn {
            padding: 7px 18px;
            border-radius: 6px;
            font-weight: 500;
            font-size: 13px;
            text-decoration: none !important;
        }
        .nav-auth-login { color: #ef4444 !important; }
        .versx-balance {
            display: flex;
            align-items: center;
            gap: 6px;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 8px;
            padding: 7px 14px;
            font-size: 13px;
            color: #fff;
        }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-versx sticky-top">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2" href="index.php">
            <img src="<?= htmlspecialchars($settings['logo_url']) ?>" width="32" height="32" alt="Logo">
            <span class="text-white fw-bold"><?= htmlspecialchars($settings['site_name']) ?></span>
        </a>
        <button class="navbar-toggler text-white" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <i class="fa-solid fa-bars"></i>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="versx-nav-link <?= !isset($_GET['page']) || $_GET['page'] == 'home' ? 'active' : '' ?>" href="index.php"><i class="fa-solid fa-house"></i> หน้าแรก</a></li>
                <li class="nav-item"><a class="versx-nav-link <?= $_GET['page'] == 'shop' ? 'active' : '' ?>" href="index.php?page=shop"><i class="fa-solid fa-layer-group"></i> หมวดหมู่</a></li>
                <li class="nav-item"><a class="versx-nav-link <?= $_GET['page'] == 'topup' ? 'active' : '' ?>" href="index.php?page=topup"><i class="fa-solid fa-wallet"></i> เติมเงิน</a></li>
                <li class="nav-item"><a class="versx-nav-link <?= $_GET['page'] == 'history' ? 'active' : '' ?>" href="index.php?page=history"><i class="fa-solid fa-clock-rotate-left"></i> ประวัติการซื้อ</a></li>
            </ul>
            <div class="d-flex align-items-center gap-3">
                <?php if(isset($_SESSION['user_id'])): ?>
                    <?php if($_SESSION['role'] === 'admin'): ?>
                        <a class="nav-auth-btn" href="index.php?page=managestore" style="background:#ef4444; color:#fff !important;">ระบบหลังบ้าน</a>
                    <?php endif; ?>
                    <div class="versx-balance">
                        <i class="fa-solid fa-coins text-warning"></i> <span>฿ <?= number_format($_SESSION['balance'] ?? 0, 2) ?></span>
                    </div>
                    <a class="nav-auth-btn nav-auth-login" href="services/logout.php">ออกจากระบบ</a>
                <?php else: ?>
                    <a class="nav-auth-btn nav-auth-login" href="index.php?page=login">เข้าสู่ระบบ</a>
                    <a class="nav-auth-btn btn-primary text-white" href="index.php?page=register">สมัครสมาชิก</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>
