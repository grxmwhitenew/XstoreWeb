<?php
session_start();
require_once 'config.php';
?>
<!DOCTYPE html>
<html lang="en" style="background:#0a0a12;">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="color-scheme" content="dark">
    <meta name="theme-color" content="#0a0a12">

    <meta property="og:title" content="<?= htmlspecialchars($settings['site_title']) ?>">
    <meta property="og:type" content="website">
    <meta property="og:url" content="www.xstore.com">
    <meta name="twitter:card" content="summary_large_image">
    <meta property="og:image" content="https://img2.pic.in.th/pic/demo12d5d1b6d3e8a3c56.png">
    <meta property="og:description" content="X STORE ">

    <title><?= htmlspecialchars($settings['site_title']) ?></title>
    <link rel="shortcut icon" href="<?= htmlspecialchars($settings['logo_url']) ?>" type="image/png" sizes="16x16">

    <!-- Preconnect to CDNs for faster loading -->
    <link rel="preconnect" href="https://fastly.jsdelivr.net" crossorigin>
    <link rel="preconnect" href="https://cdnjs.cloudflare.com" crossorigin>
    <link rel="dns-prefetch" href="https://kit-pro.fontawesome.com">

    <!-- Critical CSS: dark bg + ปิด transition ตอนโหลด + ซ่อน collapse -->
    <style>
        html,
        body {
            background: #0a0a12 !important;
            color: #fff;
        }

        .collapse:not(.show) {
            display: none !important;
        }

        .navbar {
            background: #0a0a12 !important;
        }

        body.no-transition * {
            transition: none !important;
            animation: none !important;
        }
    </style>
    <link rel="stylesheet" href="services/styles/styles.css">
    <link href="https://fastly.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">
    <script src="https://fastly.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-ka7Sk0Gln4gmtz2MlQnikT1wXgYsOg+OMhuP+IlRH9sENBO0LRn5q+8nbTov4+1p"
        crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.4/jquery.min.js"
        integrity="sha512-pumBsjNRGGqkPzKHndZMaAG+bir374sORyzM3uulLV14lN5LyykqNk8eEeUlUkB3U0M4FApyaHraT65ihJhDpQ=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <!-- <link rel="stylesheet" href="services/gshake/css/box.css"> -->
    <link href="https://kit-pro.fontawesome.com/releases/v6.2.0/css/pro.min.css" rel="stylesheet">
    <script src="https://fastly.jsdelivr.net/npm/sweetalert2@11"></script>
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <!-- Typed.js removed: unused (was commented out) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@600&family=Kanit&display=swap" rel="stylesheet">

    <div id="snow-js"></div>

    <script src="https://cdn.jsdelivr.net/npm/particles.js@2.0.0/particles.min.js" defer></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            if (typeof particlesJS !== 'undefined') {
                particlesJS("snow-js", {
                    "particles": {
                        "number": { "value": 8, "density": { "enable": true, "value_area": 1200 } },
                        "color": { "value": "#38bdf8" },
                        "shape": { "type": "circle" },
                        "opacity": { "value": 0.3, "random": true },
                        "size": { "value": 2, "random": true },
                        "move": { "enable": true, "speed": 0.6, "direction": "bottom", "random": true, "straight": false },
                        "line_linked": { "enable": false }
                    },
                    "interactivity": { "events": { "onhover": { "enable": false }, "onclick": { "enable": false } } }
                });
            }
        });
    </script>

    <style>
        #snow-js {
            position: fixed;
            width: 100%;
            height: 100%;
            top: 0;
            left: 0;
            z-index: -1;
            pointer-events: none;
        }
    </style>
    <style>
        /* CUSTOM CURSOR */
        body,
        html,
        *,
        *:before,
        *:after,
        *:hover,
        *:active,
        *:focus {
            cursor: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='26' height='26' viewBox='0 0 26 26'%3E%3Cdefs%3E%3ClinearGradient id='g' x1='0' y1='0' x2='1' y2='1'%3E%3Cstop offset='0%25' stop-color='%23ffffff'/%3E%3Cstop offset='100%25' stop-color='%23d8b4fe'/%3E%3C/linearGradient%3E%3C/defs%3E%3Cpath d='M4 1 L4 19 L8.5 14.5 L13.5 22 L16.5 20.5 L11.5 13 L18 12.5 Z' fill='url(%23g)' stroke='%237c3aed' stroke-width='1.2' stroke-linejoin='round'/%3E%3C/svg%3E") 2 1, auto !important;
        }

        a,
        a:hover,
        a:active,
        a:focus,
        button,
        button:hover,
        button:active,
        button:focus,
        .btn,
        .btn:hover,
        .btn:active,
        .btn:focus,
        .pointer,
        .pointer:hover,
        .pointer:active,
        .nav-link,
        .nav-link:hover,
        .nav-link:active,
        .cat-card,
        .cat-card:hover,
        .cat-card:active,
        .v-ticker-item,
        .v-ticker-item:hover,
        .v-ticker-item:active {
            cursor: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='30' height='30' viewBox='0 0 30 30'%3E%3Cdefs%3E%3ClinearGradient id='g' x1='0' y1='0' x2='1' y2='1'%3E%3Cstop offset='0%25' stop-color='%23ffffff'/%3E%3Cstop offset='100%25' stop-color='%23c084fc'/%3E%3C/linearGradient%3E%3C/defs%3E%3Cpath d='M5 2 L5 22 L10 17 L15.5 25 L19 23 L13.5 15.5 L21 15 Z' fill='url(%23g)' stroke='%237c3aed' stroke-width='1.4' stroke-linejoin='round'/%3E%3C/svg%3E") 3 1, pointer !important;
        }
    </style>
    <style>
        :root {
            --main:
                <?= $settings['primary_color'] ?>;
            --main-65:
                <?= $settings['primary_color'] ?>50;
            --sub:
                <?= $settings['primary_color'] ?>;
            --font:
                #ffffff;
            --icon_color:
                <?= $settings['primary_color'] ?>;
            --sub-opa-50:
                <?= $settings['primary_color'] ?>80;
            --sub-opa-25:
                <?= $settings['primary_color'] ?>;
        }
    </style>
    <!-- styles.css already loaded above -->
    <style>
        *,
        html,
        body,
        h1,
        h2,
        h3,
        h4,
        h5,
        h6,
        span,
        small,
        active,
        p,
        a,
        button,
        .btn,
        .nav-link,
        .text-dark,
        .text-white,
        .text-secondary,
        .underline-active {
            color: var(--font);
        }

        .bg-custom {
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.1), rgba(255, 255, 255, 0));
            backdrop-filter: blur(30px);
            -webkit-backdrop-filter: blur(30px);
            box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.37);
        }

        ::-webkit-scrollbar {
            width: 3px
        }

        .owl-items {
            max-width: 220px;
            max-height: 220px;

        }


        .owl-items img {
            border-radius: 25px !important;
            animation: glow 2s infinite ease-in-out;
        }

        body {
            background-color: #0a0a12;
            background-image: url('https://img2.pic.in.th/12312.png');
            background-repeat: no-repeat;
            background-attachment: fixed;
            background-position: center;
            background-size: cover;
            overflow-x: hidden;
        }



        ::-webkit-scrollbar-track {
            background: #000
        }

        ::-webkit-scrollbar-thumb {
            border-radius: 25px;
            background: -webkit-linear-gradient(transparent, var(--main))
        }

        .bg-custom {
            background-color:
                #000000;
        }


        .search-input {
            background-color: transparent !important;
            border: 1px solid var(--main);
            color: var(--font);
            border-radius: 10px;
            padding: 5px 10px;
            width: 100%;
        }

        .search-input:focus {
            border-color: var(--main);
            box-shadow: none;
            background-color: transparent;
            color: var(--font);
        }

        #searchResults a {
            display: block;
            padding: 5px 10px;
            color: var(--font);
            text-decoration: none;
        }

        #searchResults a:hover {
            background-color: var(--main-65);
        }


        .navcom:hover {
            border: solid var(--main) 1px !important;
            background-color: var(--main-65);
            color: var(--font) !important;
        }

        .navcom {
            border: solid transparent 1px !important;
            border-radius: 10px !important;
            transition: all 0.4s ease;
        }
    </style>
</head>


<body style="visibility:hidden" class="no-transition">
    <!-- <div id="snow" count="50"></div> -->
    <nav class="navbar navbar-expand-lg navbar-versx sticky-top">
        <div class="container-fluid versx-navbar-container">

            <!-- Logo / Brand -->
            <a class="navbar-brand versx-brand" href="xstore.php">
                <img src="<?= htmlspecialchars($settings['logo_url']) ?>" alt="Logo" class="versx-logo">
                <span class="versx-brand-name"><?= htmlspecialchars($settings['site_name']) ?></span>
            </a>

            <!-- Mobile Toggle -->
            <button class="navbar-toggler custom-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarContent">
                <i class="fa-solid fa-bars"></i>
            </button>

            <div class="collapse navbar-collapse" id="navbarContent">

                <!-- Center Menu -->
                <ul class="navbar-nav versx-nav-center nav-auth-only">


                    <!-- ยังไม่ LOGIN — Guest Navigation -->
                    <li class="nav-item">
                        <a class="nav-link versx-nav-link " href="xstore.php">
                            <i class="fa-solid fa-house"></i>
                            <span>หน้าแรก</span>
                        </a>
                    </li>
                    <?php if(isset($_SESSION['user_id'])): ?>
                    <li class="nav-item">
                        <a class="nav-link versx-nav-link" href="shop.php">
                            <i class="fa-solid fa-layer-group"></i>
                            <span>หมวดหมู่</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link versx-nav-link" href="?page=topup">
                            <i class="fa-solid fa-wallet"></i>
                            <span>เติมเงิน</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link versx-nav-link" href="?page=history">
                            <i class="fa-solid fa-clock-rotate-left"></i>
                            <span>ประวัติการซื้อ</span>
                        </a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link versx-nav-link dropdown-toggle" href="#" id="moreMenu" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fa-solid fa-ellipsis"></i>
                            <span>ฟังก์ชันเพิ่มเติม</span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-dark" aria-labelledby="moreMenu" style="background: rgba(10, 10, 18, 0.95); backdrop-filter: blur(12px); border: 1px solid rgba(255,255,255,0.06);">
                            <li><a class="dropdown-item text-white" href="?page=profile">โปรไฟล์ส่วนตัว</a></li>
                            <li><a class="dropdown-item text-white" href="?page=settings">ตั้งค่าบัญชี</a></li>
                        </ul>
                    </li>
                    <?php endif; ?>





                </ul>

                <!-- Right Side -->
                <!-- Guest: Auth Buttons -->
                <div class="versx-nav-right versx-auth-right">
                    <?php if(isset($_SESSION['user_id'])): ?>
                        <?php if(isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                            <a class="nav-auth-btn nav-auth-register" href="managestore.php" style="background:#ef4444; color:#fff !important;">ระบบหลังบ้าน</a>
                        <?php endif; ?>
                        <div class="versx-balance">
                            <i class="fa-solid fa-coins"></i> <span>฿ <?php echo number_format($_SESSION['balance'] ?? 0, 2); ?></span>
                        </div>
                        <a class="nav-auth-btn nav-auth-login" href="services/logout.php" style="color: #ef4444 !important;">ออกจากระบบ</a>
                    <?php else: ?>
                        <a class="nav-auth-btn nav-auth-login " href="login.php">เข้าสู่ระบบ</a>
                        <a class="nav-auth-btn nav-auth-register " href="register.php">สมัครสมาชิก</a>
                    <?php endif; ?>
                </div>

            </div>
        </div>
    </nav>
    <style>
        /* ===== VERSX-STYLE NAVBAR ===== */
        .versx-navbar-container {
            padding: 0 24px;
        }

        .navbar-versx {
            background: rgba(10, 10, 18, 0.95);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.06);
            z-index: 1030;
            padding: 0;
            transition: transform 0.35s cubic-bezier(0.4, 0, 0.2, 1), opacity 0.35s ease;
        }

        .navbar-versx.nav-hidden {
            transform: translateY(-100%);
            opacity: 0;
        }

        /* Brand / Logo */
        .versx-brand {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none !important;
            padding: 8px 0;
            margin-right: 8px;
            flex-shrink: 0;
        }

        .versx-logo {
            width: 32px;
            height: 32px;
            border-radius: 6px;
            object-fit: contain;
        }

        .versx-brand-name {
            color: #fff;
            font-weight: 600;
            font-size: 15px;
            white-space: nowrap;
        }

        /* Center Nav Links */
        .versx-nav-center {
            gap: 0;
            background: transparent;
            backdrop-filter: none;
            border-radius: 0;
            padding: 0;
            border: none;
            margin-right: auto;
        }

        .versx-nav-link {
            display: flex;
            align-items: center;
            gap: 7px;
            padding: 14px 16px;
            margin: 0;
            color: rgba(255, 255, 255, 0.55);
            border-radius: 0;
            transition: all 0.3s cubic-bezier(.4, 0, .2, 1);
            background: transparent;
            border: none;
            border-bottom: 2px solid transparent;
            font-weight: 500;
            font-size: 13.5px;
            position: relative;
            text-decoration: none;
            white-space: nowrap;
            overflow: hidden;
        }

        /* Shine sweep on hover */
        .versx-nav-link::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(56, 189, 248, 0.06), transparent);
            transition: left 0.5s ease;
        }

        .versx-nav-link:hover::before {
            left: 100%;
        }

        .versx-nav-link:hover {
            color: #fff;
            background: rgba(255, 255, 255, 0.04);
            border-bottom-color: rgba(56, 189, 248, 0.4);
            transform: translateY(-1px);
        }

        .versx-nav-link:active {
            transform: translateY(0) scale(0.97);
        }

        .versx-nav-link.active {
            color: #fff !important;
            background: rgba(56, 189, 248, 0.08);
            border-bottom-color: #38bdf8;
        }

        /* Active glow underline */
        .versx-nav-link.active::after {
            content: '';
            position: absolute;
            bottom: -1px;
            left: 20%;
            width: 60%;
            height: 4px;
            background: #38bdf8;
            filter: blur(6px);
            border-radius: 2px;
        }

        .versx-nav-link i {
            font-size: 13px;
            display: inline-block !important;
            color: rgba(255, 255, 255, 0.4);
            transition: all 0.3s ease;
        }

        .versx-nav-link:hover i {
            color: rgba(255, 255, 255, 0.85);
            transform: translateY(-1px) scale(1.15);
        }

        .versx-nav-link.active i {
            color: #7dd3fc;
        }

        /* Right Side: Search + Balance */
        .versx-nav-right {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-shrink: 0;
            margin-left: auto;
        }

        .versx-search-box {
            position: relative;
            width: 220px;
        }

        .versx-search-icon {
            position: absolute;
            left: 10px;
            top: 50%;
            transform: translateY(-50%);
            color: rgba(255, 255, 255, 0.35);
            font-size: 12px;
            z-index: 2;
        }

        .versx-search-input {
            width: 100%;
            padding: 7px 12px 7px 32px;
            background: rgba(255, 255, 255, 0.06);
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 8px;
            color: #fff;
            font-size: 12.5px;
            outline: none;
            transition: all 0.2s ease;
        }

        .versx-search-input::placeholder {
            color: rgba(255, 255, 255, 0.3);
        }

        .versx-search-input:focus {
            border-color: rgba(56, 189, 248, 0.4);
            background: rgba(255, 255, 255, 0.08);
            box-shadow: 0 0 0 2px rgba(56, 189, 248, 0.1);
        }

        /* === SEARCH DROPDOWN === */
        .nav-search-results {
            position: absolute;
            top: calc(100% + 6px);
            left: 0;
            width: 320px;
            max-height: 420px;
            overflow-y: auto;
            background: rgba(12, 10, 22, 0.97);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(56, 189, 248, 0.2);
            border-radius: 12px;
            box-shadow: 0 12px 40px rgba(0, 0, 0, 0.6), 0 0 20px rgba(56, 189, 248, 0.08);
            z-index: 9999;
            padding: 6px;
        }

        .nav-search-results::-webkit-scrollbar {
            width: 3px;
        }

        .nav-search-results::-webkit-scrollbar-thumb {
            background: rgba(56, 189, 248, 0.3);
            border-radius: 3px;
        }

        .search-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 8px 10px;
            border-radius: 8px;
            text-decoration: none !important;
            transition: all 0.2s ease;
            color: #fff !important;
        }

        .search-item:hover {
            background: rgba(56, 189, 248, 0.12);
            transform: translateX(2px);
        }

        .search-item-img {
            width: 42px;
            height: 42px;
            border-radius: 8px;
            object-fit: cover;
            border: 1px solid rgba(255, 255, 255, 0.08);
            flex-shrink: 0;
        }

        .search-item-info {
            flex: 1;
            min-width: 0;
        }

        .search-item-name {
            font-size: 12.5px;
            font-weight: 500;
            color: #fff;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .search-item-meta {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-top: 2px;
        }

        .search-item-price {
            font-size: 12px;
            font-weight: 600;
            background: linear-gradient(135deg, #4ade80, #22d3ee);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .search-item-price-old {
            font-size: 10.5px;
            color: rgba(255, 255, 255, 0.35);
            text-decoration: line-through;
        }

        .search-item-stock {
            font-size: 10.5px;
            display: flex;
            align-items: center;
            gap: 3px;
        }

        .search-item-stock .dot {
            width: 5px;
            height: 5px;
            border-radius: 50%;
            display: inline-block;
        }

        .search-item-cat {
            font-size: 10px;
            color: rgba(56, 189, 248, 0.7);
            background: rgba(56, 189, 248, 0.08);
            padding: 1px 6px;
            border-radius: 4px;
        }

        .search-empty {
            text-align: center;
            padding: 20px 10px;
            color: rgba(255, 255, 255, 0.4);
            font-size: 12.5px;
        }

        .search-empty i {
            display: block;
            font-size: 22px;
            margin-bottom: 6px;
            color: rgba(56, 189, 248, 0.3);
        }

        .search-loading {
            text-align: center;
            padding: 16px;
            color: rgba(255, 255, 255, 0.4);
            font-size: 12px;
        }

        .versx-balance {
            display: flex;
            align-items: center;
            gap: 6px;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 8px;
            padding: 7px 14px;
            font-size: 13px;
            font-weight: 500;
            color: #fff;
            white-space: nowrap;
        }

        .versx-balance i {
            color: #fbbf24;
            font-size: 13px;
        }

        /* User Info Button */
        .nav-user-info {
            padding-right: 18px;
        }

        .nav-user-avatar {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            background: linear-gradient(45deg, #d946ef, #ec4899);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
            color: #fff;
            margin-right: -4px;
            border: 2px solid rgba(255, 255, 255, 0.2);
        }

        /* ===== AUTH BUTTONS — MINIMAL ===== */
        .versx-nav-center.nav-auth-only {
            gap: 0;
        }

        .versx-auth-right {
            display: flex;
            align-items: center;
            gap: 6px;
            flex-shrink: 0;
            margin-left: auto;
        }

        .nav-auth-btn {
            padding: 7px 18px;
            border-radius: 6px;
            font-weight: 500;
            font-size: 13px;
            text-decoration: none !important;
            transition: all 0.15s ease;
            white-space: nowrap;
        }

        .nav-auth-login {
            background: transparent;
            border: none !important;
            color: rgba(255, 255, 255, 0.5) !important;
        }

        .nav-auth-login:hover,
        .nav-auth-login.active {
            color: rgba(255, 255, 255, 0.85) !important;
        }

        .nav-auth-register {
            background: rgba(14, 165, 233, 0.15);
            border: none !important;
            color: #7dd3fc !important;
        }

        .nav-auth-register:hover {
            background: rgba(14, 165, 233, 0.25);
            color: #d8b4fe !important;
        }

        .nav-auth-register.active {
            background: rgba(14, 165, 233, 0.2);
            color: #d8b4fe !important;
        }

        /* Mobile */
        @media(max-width:991px) {
            .versx-nav-center {
                flex-direction: column;
                padding: 8px 0;
            }

            .versx-nav-link {
                padding: 10px 16px;
                border-bottom: none;
                border-left: 2px solid transparent;
                border-radius: 0;
            }

            .versx-nav-link.active {
                border-bottom: none;
                border-left-color: #38bdf8;
            }

            .versx-nav-right {
                flex-direction: column;
                padding: 10px 0;
                gap: 8px;
                width: 100%;
            }

            .versx-auth-right {
                flex-direction: row;
                padding: 12px 16px;
                gap: 10px;
                width: 100%;
            }

            .versx-auth-right .nav-auth-btn {
                flex: 1;
                justify-content: center;
            }

            .versx-search-box {
                width: 100%;
            }

            .versx-balance {
                width: 100%;
                justify-content: center;
            }

            .versx-brand-name {
                display: none;
            }
        }

        /* ===== USER LINK (ขวาสุด) ===== */
        .versx-user-link {
            display: flex;
            align-items: center;
            gap: 7px;
            padding: 7px 14px;
            background: linear-gradient(145deg, rgba(255, 255, 255, 0.05), rgba(255, 255, 255, 0.02));
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 8px;
            color: rgba(255, 255, 255, 0.65);
            text-decoration: none !important;
            transition: all 0.3s ease;
            cursor: pointer;
            white-space: nowrap;
            font-size: 13px;
            font-weight: 500;
            position: relative;
            overflow: hidden;
        }

        .versx-user-link::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 60%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.06), transparent);
            transition: left 0.5s ease;
        }

        .versx-user-link:hover::before {
            left: 100%;
        }

        .versx-user-link:hover {
            color: #fff;
            background: linear-gradient(145deg, rgba(255, 255, 255, 0.08), rgba(255, 255, 255, 0.03));
            border-color: rgba(255, 255, 255, 0.18);
            box-shadow: 0 0 20px rgba(255, 255, 255, 0.04),
                inset 0 1px 0 rgba(255, 255, 255, 0.06);
        }

        .versx-user-link i {
            font-size: 12px;
            color: rgba(255, 255, 255, 0.4);
            transition: color 0.3s ease;
        }

        .versx-user-link:hover i {
            color: rgba(255, 255, 255, 0.8);
        }

        /* ===== USER DROPDOWN - GRID ===== */
        .user-dropdown {
            position: absolute;
            top: calc(100% + 10px);
            left: 0;
            width: 340px;
            display: none;
            opacity: 0;
            pointer-events: none;
            transform: translateY(-8px);
            z-index: 9999;
            padding-top: 8px;
        }

        #moreDropdown {
            left: auto !important;
            right: -120px !important;
            width: 260px;
        }


        .user-dropdown.active {
            display: block;
            opacity: 1;
            pointer-events: auto;
            transform: translateY(0);
        }

        .ugrid-card {
            background: linear-gradient(165deg, #121218 0%, #0d0d11 40%, #0f1015 100%);
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.7),
                inset 0 1px 0 rgba(255, 255, 255, 0.04);
            position: relative;
        }

        .ugrid-card::before {
            content: '';
            position: absolute;
            top: -80px;
            right: -50px;
            width: 200px;
            height: 200px;
            background: radial-gradient(circle, rgba(255, 255, 255, 0.04) 0%, transparent 65%);
            pointer-events: none;
        }

        .ugrid-card::after {
            content: '';
            position: absolute;
            bottom: -60px;
            left: -30px;
            width: 160px;
            height: 160px;
            background: radial-gradient(circle, rgba(255, 255, 255, 0.025) 0%, transparent 65%);
            pointer-events: none;
        }

        /* --- Banner top (thin glow line) --- */
        .ugrid-banner {
            height: 2px;
            background: linear-gradient(90deg, transparent 5%, rgba(255, 255, 255, 0.12) 30%, rgba(255, 255, 255, 0.18) 50%, rgba(255, 255, 255, 0.12) 70%, transparent 95%);
        }

        /* --- Header (horizontal) --- */
        .ugrid-header {
            display: flex;
            flex-direction: row;
            align-items: center;
            gap: 14px;
            padding: 22px 20px 18px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
            position: relative;
            z-index: 1;
        }

        .ugrid-avatar {
            width: 54px;
            height: 54px;
            min-width: 54px;
            border-radius: 50%;
            background: linear-gradient(145deg, #1e1e24, #151518);
            border: 2px solid rgba(255, 255, 255, 0.1);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            color: rgba(255, 255, 255, 0.35);
            flex-shrink: 0;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3),
                inset 0 1px 0 rgba(255, 255, 255, 0.06);
        }

        .ugrid-info {
            display: flex;
            flex-direction: column;
            gap: 4px;
            min-width: 0;
        }

        .ugrid-name-row {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .ugrid-name {
            font-size: 16px;
            font-weight: 700;
            color: #fff;
            letter-spacing: 0.3px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .ugrid-role {
            display: inline-block;
            padding: 2px 8px;
            border-radius: 4px;
            background: rgba(255, 255, 255, 0.07);
            border: 1px solid rgba(255, 255, 255, 0.08);
            font-size: 9px;
            font-weight: 700;
            color: rgba(255, 255, 255, 0.45);
            letter-spacing: 1px;
            white-space: nowrap;
            flex-shrink: 0;
        }

        .ugrid-bal-value {
            font-size: 15px;
            font-weight: 700;
            color: rgba(255, 255, 255, 0.55);
        }

        /* --- Grid --- */
        .ugrid-menu {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
            padding: 16px 20px;
            position: relative;
            z-index: 1;
        }

        .ugrid-item {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            gap: 12px;
            padding: 18px 16px 16px;
            background: linear-gradient(145deg, rgba(255, 255, 255, 0.04), rgba(255, 255, 255, 0.015));
            border: 1px solid rgba(255, 255, 255, 0.06);
            border-radius: 14px;
            color: rgba(255, 255, 255, 0.5) !important;
            text-decoration: none !important;
            font-size: 12px;
            font-weight: 500;
            transition: all 0.25s ease;
            text-align: left;
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.03);
        }

        .ugrid-item:hover {
            background: linear-gradient(145deg, rgba(255, 255, 255, 0.07), rgba(255, 255, 255, 0.03));
            border-color: rgba(255, 255, 255, 0.12);
            color: #fff !important;
            transform: translateY(-1px);
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.2),
                inset 0 1px 0 rgba(255, 255, 255, 0.06);
        }

        .ugrid-icon-box {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            background: rgba(255, 255, 255, 0.06);
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.25s ease;
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.04);
        }

        .ugrid-item:hover .ugrid-icon-box {
            background: rgba(255, 255, 255, 0.1);
        }

        .ugrid-icon-box i {
            font-size: 16px;
            color: rgba(255, 255, 255, 0.4);
            transition: all 0.25s ease;
        }

        /* --- Per-item accent — uniform slate tone --- */
        .ugrid-item .ugrid-icon-box {
            background: rgba(148, 163, 184, 0.06);
        }

        .ugrid-item .ugrid-icon-box i {
            color: rgba(148, 163, 184, 0.4);
        }

        .ugrid-item:hover .ugrid-icon-box {
            background: rgba(148, 163, 184, 0.12);
        }

        .ugrid-item:hover .ugrid-icon-box i {
            color: rgba(148, 163, 184, 0.8);
        }

        /* --- Logout --- */
        .ugrid-footer {
            border-top: 1px solid rgba(255, 255, 255, 0.04);
            margin: 0 18px;
        }

        .ugrid-logout {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            padding: 12px 18px 16px;
            color: rgba(255, 255, 255, 0.25) !important;
            font-size: 12px;
            font-weight: 500;
            text-decoration: none !important;
            transition: color 0.2s ease;
        }

        .ugrid-logout:hover {
            color: rgba(255, 255, 255, 0.5) !important;
        }

        /* ===== MORE FUNCTIONS DROPDOWN ===== */
        .user-card {
            background: #141416;
            border: 1px solid rgba(255, 255, 255, 0.06);
            border-radius: 14px;
            padding: 16px;
            box-shadow: 0 16px 48px rgba(0, 0, 0, 0.5);
        }

        .ud-profile {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 12px;
            padding-bottom: 12px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.06);
        }

        .ud-avatar {
            width: 40px;
            height: 40px;
            min-width: 40px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
            color: #fff;
        }

        .ud-info {
            flex: 1;
        }

        .ud-name {
            font-size: 14px;
            font-weight: 600;
            color: #fff;
            margin-bottom: 2px;
        }

        .ud-role {
            font-size: 11px;
            color: rgba(255, 255, 255, 0.4);
        }

        .ud-menu {
            display: flex;
            flex-direction: column;
            gap: 2px;
        }

        .ud-menu-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 9px 10px;
            border-radius: 8px;
            color: rgba(255, 255, 255, 0.7) !important;
            text-decoration: none !important;
            font-size: 13px;
            font-weight: 500;
            transition: all 0.2s ease;
        }

        .ud-menu-item:hover {
            background: rgba(255, 255, 255, 0.06);
            color: #fff !important;
        }

        .ud-menu-item i:first-child {
            font-size: 14px;
            width: 20px;
            text-align: center;
        }

        .ud-menu-item span {
            flex: 1;
        }

        .ud-arrow {
            font-size: 10px !important;
            color: rgba(255, 255, 255, 0.2) !important;
            width: auto !important;
        }

        /* ===== MORE FUNCTIONS CARD ===== */
        .more-card {
            background: #0f0f13;
            border: 1px solid rgba(255, 255, 255, 0.06);
            border-radius: 14px;
            padding: 6px;
            box-shadow: 0 16px 48px rgba(0, 0, 0, 0.6);
            overflow: hidden;
            position: relative;
        }

        .more-card::before {
            content: '';
            position: absolute;
            top: -40px;
            right: -40px;
            width: 120px;
            height: 120px;
            background: radial-gradient(circle, rgba(255, 255, 255, 0.03) 0%, transparent 70%);
            pointer-events: none;
        }

        .more-card::after {
            content: '';
            position: absolute;
            bottom: -30px;
            left: -30px;
            width: 100px;
            height: 100px;
            background: radial-gradient(circle, rgba(255, 255, 255, 0.02) 0%, transparent 70%);
            pointer-events: none;
        }

        .more-header {
            padding: 14px 14px 10px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.04);
            display: flex;
            align-items: center;
            gap: 7px;
        }

        .more-header-icon {
            font-size: 11px;
            color: rgba(255, 255, 255, 0.2);
        }

        .more-header-title {
            font-size: 11px;
            font-weight: 600;
            color: rgba(255, 255, 255, 0.3);
        }

        .more-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 14px;
            border-radius: 10px;
            color: rgba(255, 255, 255, 0.7) !important;
            text-decoration: none !important;
            transition: all 0.2s ease;
        }

        .more-item:hover {
            background: rgba(255, 255, 255, 0.04);
            color: #fff !important;
        }

        .more-icon {
            width: 38px;
            height: 38px;
            min-width: 38px;
            border-radius: 10px;
            background: rgba(255, 255, 255, 0.05);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .more-icon i {
            font-size: 14px;
            color: rgba(255, 255, 255, 0.4);
            transition: color 0.2s ease;
        }

        .more-item:hover .more-icon {
            background: rgba(255, 255, 255, 0.07);
        }

        .more-item:hover .more-icon i {
            color: rgba(255, 255, 255, 0.7);
        }

        .more-text {
            flex: 1;
        }

        .more-title {
            font-size: 13px;
            font-weight: 600;
            color: rgba(255, 255, 255, 0.85);
            margin-bottom: 2px;
        }

        .more-desc {
            font-size: 11px;
            color: rgba(255, 255, 255, 0.3);
        }

        .more-arrow {
            font-size: 10px;
            color: rgba(255, 255, 255, 0.1);
            transition: all 0.2s ease;
            margin-left: auto;
        }

        .more-item:hover .more-arrow {
            color: rgba(255, 255, 255, 0.35);
            transform: translateX(2px);
        }

        .more-footer {
            padding: 10px 14px;
            border-top: 1px solid rgba(255, 255, 255, 0.04);
            margin-top: 4px;
            text-align: center;
        }

        .more-footer span {
            font-size: 9px;
            font-weight: 600;
            letter-spacing: 2.5px;
            color: rgba(255, 255, 255, 0.1);
        }

        /* ===== PREMIUM SWEETALERT2 THEME — DARK INDIGO ===== */
        div:where(.swal2-container) div:where(.swal2-popup) {
            background: linear-gradient(180deg, #131320 0%, #0f0f1a 100%) !important;
            backdrop-filter: none !important;
            -webkit-backdrop-filter: none !important;
            border-radius: 18px !important;
            border: 1px solid rgba(99, 102, 241, 0.08) !important;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.6), 0 0 80px rgba(99, 102, 241, 0.04) !important;
            padding: 2.2em 2em 1.8em !important;
            position: relative !important;
            overflow: hidden !important;
        }

        /* Shimmer line on top of popup */
        div:where(.swal2-container) div:where(.swal2-popup)::before {
            content: '' !important;
            position: absolute !important;
            top: 0 !important;
            left: 0 !important;
            right: 0 !important;
            height: 3px !important;
            background: linear-gradient(90deg, transparent, #0ea5e9, #38bdf8, #7dd3fc, #38bdf8, #0ea5e9, transparent) !important;
            animation: swalShimmer 4s ease infinite !important;
            background-size: 200% 100% !important;
            display: block !important;
        }

        @keyframes swalShimmer {

            0%,
            100% {
                background-position: 0% 50%;
            }

            50% {
                background-position: 100% 50%;
            }
        }

        div:where(.swal2-container).swal2-backdrop-show,
        div:where(.swal2-container).swal2-noanimation {
            background: rgba(0, 0, 0, 0.65) !important;
            backdrop-filter: blur(4px) !important;
        }

        div:where(.swal2-icon) {
            border-width: 3px !important;
            margin-top: 0.5em !important;
            margin-bottom: 0.5em !important;
        }

        div:where(.swal2-icon).swal2-warning {
            border-color: rgba(251, 191, 36, 0.4) !important;
            color: #fbbf24 !important;
            box-shadow: 0 0 20px rgba(251, 191, 36, 0.08) !important;
        }

        div:where(.swal2-icon).swal2-error {
            border-color: rgba(239, 68, 68, 0.4) !important;
            color: #ef4444 !important;
            box-shadow: 0 0 20px rgba(239, 68, 68, 0.08) !important;
        }

        div:where(.swal2-icon).swal2-error [class^='swal2-x-mark-line'] {
            background-color: #ef4444 !important;
        }

        div:where(.swal2-icon).swal2-success {
            border-color: rgba(34, 197, 94, 0.4) !important;
            color: #22c55e !important;
            box-shadow: 0 0 20px rgba(34, 197, 94, 0.08) !important;
        }

        div:where(.swal2-icon).swal2-success [class^='swal2-success-line'] {
            background-color: #22c55e !important;
        }

        div:where(.swal2-icon).swal2-success .swal2-success-ring {
            border-color: rgba(34, 197, 94, 0.25) !important;
        }

        div:where(.swal2-icon).swal2-info {
            border-color: rgba(96, 165, 250, 0.4) !important;
            color: #60a5fa !important;
            box-shadow: 0 0 20px rgba(96, 165, 250, 0.08) !important;
        }

        h2:where(.swal2-title) {
            color: #f1f5f9 !important;
            font-size: 1.35em !important;
            font-weight: 600 !important;
            margin-bottom: 0.3em !important;
            text-shadow: none !important;
            letter-spacing: -0.01em !important;
        }

        div:where(.swal2-html-container) {
            color: rgba(148, 163, 184, 0.7) !important;
            font-size: 0.95em !important;
            font-weight: 400 !important;
            line-height: 1.5 !important;
        }

        button.swal2-confirm,
        button.swal2-confirm:focus,
        button.swal2-confirm:hover,
        button.swal2-confirm:active {
            background: linear-gradient(135deg, #4338ca, #3730a3) !important;
            background-image: linear-gradient(135deg, #4338ca, #3730a3) !important;
            color: #fff !important;
            border-radius: 10px !important;
            font-size: 0.9em !important;
            font-weight: 600 !important;
            padding: 11px 28px !important;
            box-shadow: none !important;
            border: none !important;
            text-shadow: none !important;
            outline: none !important;
            transform: none !important;
            transition: all 0.2s ease !important;
        }

        button.swal2-confirm:hover {
            background: linear-gradient(135deg, #3730a3, #312e81) !important;
            background-image: linear-gradient(135deg, #3730a3, #312e81) !important;
            transform: translateY(-1px) !important;
        }

        button.swal2-cancel,
        button.swal2-cancel:focus,
        button.swal2-cancel:hover,
        button.swal2-cancel:active {
            background: rgba(30, 30, 45, 0.8) !important;
            background-image: none !important;
            border: 1px solid rgba(148, 163, 184, 0.12) !important;
            border-radius: 10px !important;
            color: #94a3b8 !important;
            font-size: 0.9em !important;
            font-weight: 500 !important;
            padding: 11px 28px !important;
            box-shadow: none !important;
            text-shadow: none !important;
            outline: none !important;
            transform: none !important;
            transition: all 0.2s ease !important;
        }

        button.swal2-cancel:hover {
            background: rgba(40, 40, 55, 0.9) !important;
            border-color: rgba(148, 163, 184, 0.2) !important;
        }

        .swal2-styled,
        .swal2-styled:focus {
            box-shadow: none !important;
            background-image: none !important;
            outline: none !important;
        }

        .swal2-actions {
            gap: 10px !important;
            margin-top: 1.5em !important;
        }

        .swal2-loader {
            border-color: #4338ca transparent #4338ca transparent !important;
        }

        .swal2-input,
        .swal2-input:focus {
            background: rgba(30, 30, 45, 0.6) !important;
            border: 1px solid rgba(148, 163, 184, 0.15) !important;
            color: #fff !important;
            box-shadow: none !important;
            border-radius: 10px !important;
        }

        .swal2-input:focus {
            border-color: rgba(99, 102, 241, 0.3) !important;
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.06) !important;
        }

        .swal2-validation-message {
            background: rgba(239, 68, 68, 0.08) !important;
            color: #ef4444 !important;
            border: none !important;
            border-radius: 8px !important;
        }

        .user-links a i.fa-facebook {
            color: #1877f2;
        }

        .user-links a i.fa-discord {
            color: #5865F2;
        }

        /* ===== PREMIUM TOAST NOTIFICATION ===== */
        .swal2-container.toast-premium {
            z-index: 99999 !important;
        }

        .swal2-container.toast-premium .swal2-popup.swal2-toast {
            background: linear-gradient(180deg, #131320 0%, #0f0f1a 100%) !important;
            border: 1px solid rgba(99, 102, 241, 0.1) !important;
            border-radius: 14px !important;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.5), 0 0 60px rgba(99, 102, 241, 0.04) !important;
            padding: 0.8em 1.2em !important;
            overflow: hidden !important;
            position: relative !important;
            min-width: 280px !important;
        }

        /* Shimmer top line */
        .swal2-container.toast-premium .swal2-popup.swal2-toast::before {
            content: '' !important;
            position: absolute !important;
            top: 0 !important;
            left: 0 !important;
            right: 0 !important;
            height: 2px !important;
            background: linear-gradient(90deg, transparent, #0ea5e9, #38bdf8, #7dd3fc, #38bdf8, #0ea5e9, transparent) !important;
            animation: swalShimmer 4s ease infinite !important;
            background-size: 200% 100% !important;
            display: block !important;
        }

        /* Colored left accent bar */
        .swal2-container.toast-premium .swal2-popup.swal2-toast::after {
            content: '' !important;
            position: absolute !important;
            top: 4px !important;
            bottom: 4px !important;
            left: 0 !important;
            width: 3px !important;
            border-radius: 0 3px 3px 0 !important;
            background: var(--toast-accent, #4338ca) !important;
        }

        .swal2-container.toast-premium .swal2-popup.swal2-toast .swal2-title {
            color: #f1f5f9 !important;
            font-size: 0.92em !important;
            font-weight: 500 !important;
            margin: 0 !important;
            padding: 0 !important;
        }

        .swal2-container.toast-premium .swal2-popup.swal2-toast .swal2-icon {
            margin: 0 0.5em 0 0.3em !important;
            width: 1.6em !important;
            height: 1.6em !important;
            border-width: 2px !important;
        }

        .swal2-container.toast-premium .swal2-popup.swal2-toast .swal2-icon .swal2-icon-content {
            font-size: 0.9em !important;
        }

        /* Progress bar */
        .swal2-container.toast-premium .swal2-timer-progress-bar-container {
            position: absolute !important;
            bottom: 0 !important;
            left: 0 !important;
            right: 0 !important;
            height: 3px !important;
            background: transparent !important;
            overflow: hidden !important;
            border-radius: 0 0 14px 14px !important;
        }

        .swal2-container.toast-premium .swal2-timer-progress-bar {
            background: linear-gradient(90deg, #4338ca, #6366f1) !important;
            height: 3px !important;
        }
    </style>

    <script>
        /* ===== GLOBAL TOAST FUNCTION ===== */
        function showToast(type, title, options = {}) {
            const accentColors = {
                success: '#22c55e',
                error: '#ef4444',
                warning: '#fbbf24',
                info: '#60a5fa'
            };

            const Toast = Swal.mixin({
                toast: true,
                position: options.position || 'top-end',
                showConfirmButton: false,
                timer: options.timer || 2500,
                timerProgressBar: true,
                customClass: {
                    container: 'toast-premium'
                },
                showClass: {
                    popup: 'swal2-show',
                },
                hideClass: {
                    popup: 'swal2-hide',
                },
                didOpen: (toast) => {
                    toast.style.setProperty('--toast-accent', accentColors[type] || '#4338ca');
                    toast.addEventListener('mouseenter', Swal.stopTimer);
                    toast.addEventListener('mouseleave', Swal.resumeTimer);
                }
            });

            return Toast.fire({
                icon: type,
                title: title
            }).then(() => {
                if (options.redirect) {
                    window.location = options.redirect;
                }
                if (options.reload) {
                    location.reload();
                }
                if (options.callback) {
                    options.callback();
                }
            });
        }
    </script>

    <script>
        document.addEventListener('click', function (e) {
            const userBtn = document.getElementById('userMenuBtn');
            const userDrop = document.getElementById('userDropdown');
            const moreBtn = document.getElementById('moreMenuBtn');
            const moreDrop = document.getElementById('moreDropdown');

            function showDrop(el) { if (el) { el.style.display = 'block'; el.classList.add('active'); } }
            function hideDrop(el) { if (el) { el.classList.remove('active'); el.style.display = 'none'; } }

            if (userBtn && userBtn.contains(e.target)) {
                if (userDrop.classList.contains('active')) { hideDrop(userDrop); } else { showDrop(userDrop); }
                hideDrop(moreDrop);
                return;
            }
            if (moreBtn && moreBtn.contains(e.target)) {
                if (moreDrop.classList.contains('active')) { hideDrop(moreDrop); } else { showDrop(moreDrop); }
                hideDrop(userDrop);
                return;
            }
            if (!userDrop?.contains(e.target)) hideDrop(userDrop);
            if (!moreDrop?.contains(e.target)) hideDrop(moreDrop);
        });
    </script>

    <style>
        .shops {
            padding: 20px;
            border-radius: 1vh;
        }

        .shops-body {
            position: relative;
            color: #fff;
            font-weight: 600;
            height: 100%;
        }

        .shops-body>.shops-img {
            width: 100%;
            height: 100%;
            border-radius: 1vh;
            transition: all .5s ease;
        }

        .shops-body>.shops-img:hover {
            transform: scale(1.035);
        }

        .shops-body>.shops-text-center {
            position: absolute;
            top: 80%;
            left: 20%;
            transform: translate(-50%, -50%);
            opacity: 0;
            transition: all .5s ease;
        }

        .shops-body:hover>.shops-text-center {
            left: 50%;
            opacity: 1;
            font-size: 20px;
            padding: 0 20px;
            border-radius: 2vh;
            background-color: ;
        }

        .img-anim {
            position: relative;
            text-align: center;
            overflow: hidden;
            border-radius: 14px;
            cursor: pointer;
            height: 180px;
        }

        .img-anim img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .img-anim>img {
            background-size: cover;
            background-position: center;
            transition: transform 0.8s cubic-bezier(0.16, 1, 0.3, 1), filter 0.6s ease;
        }

        .img-anim>div.bg {
            position: absolute;
            z-index: 2;
            top: 0;
            left: 0;
            opacity: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(180deg, transparent 40%, rgba(10, 8, 20, 0.9) 100%);
            transition: opacity 0.5s ease;
        }

        .img-anim>div.text {
            position: absolute;
            z-index: 3;
            bottom: 0;
            left: 0;
            right: 0;
            opacity: 0;
            color: #fff;
            font-size: 15px;
            font-weight: 600;
            letter-spacing: 0.2px;
            padding: 18px 22px;
            text-align: left;
            transform: translateY(10px);
            transition: all 0.5s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .img-anim>div.text::before {
            content: '→';
            display: inline-block;
            font-size: 11px;
            font-weight: 400;
            color: rgba(255, 255, 255, 0.4);
            margin-right: 8px;
            transition: transform 0.3s ease, color 0.3s ease;
        }

        .img-anim:hover>img {
            transform: scale(1.05);
            filter: brightness(0.6);
        }

        .img-anim:hover>div.bg {
            opacity: 1;
        }

        .img-anim:hover>div.text {
            opacity: 1;
            transform: translateY(0);
        }

        .img-anim:hover>div.text::before {
            transform: translateX(3px);
            color: rgba(255, 255, 255, 0.7);
        }

        .content {
            height: auto;
            border: 1px solid rgba(255, 255, 255, 0.04);
            border-radius: 14px;
            transition: all 0.5s cubic-bezier(0.16, 1, 0.3, 1);
            box-shadow: 0 2px 12px rgba(0, 0, 0, 0.2);
            position: relative;
        }

        .content::after {
            content: '';
            position: absolute;
            inset: -1px;
            border-radius: 15px;
            background: transparent;
            z-index: -1;
            transition: background 0.5s ease;
        }

        .content:hover {
            border-color: rgba(255, 255, 255, 0.1);
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.4);
            transform: translateY(-2px);
        }

        .content:hover::after {
            background: linear-gradient(135deg, rgba(14, 165, 233, 0.04), rgba(236, 72, 153, 0.02));
        }




        .font-bold {
            font-weight: 700;
        }

        .font-semibold {
            font-weight: 600;
        }

        .border-hov {
            border: 1px solid #ccc;
            transition: 0.3s ease-in-out;
        }

        .gbhfa {
            background-color: var(--main) !important;
        }

        .lik {
            color: var(--main) !important;
        }

        .ccsa {
            margin-bottom: .25rem !important;
        }

        .ddd-5 {
            width: 100%;
            word-wrap: break-word;
            word-break: break-word;
            overflow-wrap: break-word;
            text-align: left;
        }

        .sdsd {
            margin-right: 2.3rem !important;
        }

        .sold-out-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: rgba(0, 0, 0, 0.7);
            border-radius: 15px;
            z-index: 10;
        }

        .sold-out-text {
            text-align: center;
        }

        .sold-out-text .sold {
            color: #ff0000;
            font-size: 2.5rem;
            font-weight: 900;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.8);
            line-height: 1;
        }

        .sold-out-text .out {
            color: #ffffff;
            font-size: 2.5rem;
            font-weight: 900;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.8);
            line-height: 1;
        }

        .tg {
            color: #28a745 !important;
        }

        /* ===== PREMIUM CARD STYLE ===== */
        .product-card-modern {
            position: relative;
            border-radius: 20px;
            overflow: hidden;
            background: linear-gradient(165deg, rgba(22, 18, 38, 0.95) 0%, rgba(13, 10, 25, 0.98) 100%);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(139, 92, 246, 0.15);
            transition: all 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
        }

        .product-card-modern::before {
            content: '';
            position: absolute;
            inset: 0;
            border-radius: 20px;
            padding: 1px;
            background: linear-gradient(135deg, rgba(139, 92, 246, 0.3), transparent 40%, transparent 60%, rgba(236, 72, 153, 0.3));
            -webkit-mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
            -webkit-mask-composite: xor;
            mask-composite: exclude;
            pointer-events: none;
            opacity: 0;
            transition: opacity 0.4s ease;
        }

        .product-card-modern:hover {
            transform: none;
        }

        .product-card-modern:hover::before {
            opacity: 0;
        }

        .product-img-wrapper {
            position: relative;
            overflow: hidden;
            aspect-ratio: 1/1;
            content-visibility: visible;
            background: #1a1035;
        }

        .product-img-wrapper::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            box-shadow:
                inset 0 0 50px rgba(147, 51, 234, 0.4),
                inset 0 0 100px rgba(147, 51, 234, 0.15);
            z-index: 2;
            pointer-events: none;
            transition: box-shadow 0.4s ease;
        }

        .product-card-modern:hover .product-img-wrapper::before {
            box-shadow:
                inset 0 0 60px rgba(147, 51, 234, 0.5),
                inset 0 0 120px rgba(147, 51, 234, 0.2);
        }

        .product-img-wrapper::after {
            content: '';
            position: absolute;
            left: 0;
            right: 0;
            bottom: 0;
            height: 60%;
            background: linear-gradient(180deg, transparent 0%, rgba(13, 10, 25, 0.85) 100%);
            pointer-events: none;
            z-index: 1;
        }

        .product-img-wrapper img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s cubic-bezier(0.25, 0.46, 0.45, 0.94), filter 0.4s ease;
            will-change: transform;
        }

        .product-card-modern:hover .product-img-wrapper img {
            transform: scale(1.05);
        }

        /* Split Reveal Hover */
        .split-top,
        .split-bot {
            position: absolute;
            left: 0;
            width: 100%;
            height: 50%;
            background: rgba(10, 8, 20, 0.92);
            transition: all 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94);
            z-index: 3;
            pointer-events: none;
        }

        .split-top {
            top: -50%;
        }

        .split-bot {
            bottom: -50%;
        }

        .product-card-modern:hover .split-top {
            top: 0;
        }

        .product-card-modern:hover .split-bot {
            bottom: 0;
        }

        .product-hover-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 8px;
            z-index: 5;
            opacity: 0;
            transition: opacity 0.15s ease 0s;
            pointer-events: none;
        }

        .product-card-modern:hover .product-hover-overlay {
            opacity: 1;
            transition: opacity 0.3s ease 0.2s;
        }

        .hover-line {
            display: none;
        }

        /* Ring + Particles keyframes */
        @keyframes spinOrbit {
            from {
                transform: rotate(0deg);
            }

            to {
                transform: rotate(360deg);
            }
        }

        @keyframes sparkle1 {

            0%,
            100% {
                opacity: .3;
                transform: scale(.6)
            }

            50% {
                opacity: 1;
                transform: scale(1.2)
            }
        }

        @keyframes sparkle2 {

            0%,
            100% {
                opacity: 1;
                transform: scale(1)
            }

            50% {
                opacity: .2;
                transform: scale(.5)
            }
        }

        @keyframes floatUp {
            0% {
                opacity: 0;
                transform: translateY(6px) scale(.5)
            }

            40% {
                opacity: 1;
                transform: translateY(0) scale(1)
            }

            100% {
                opacity: 0;
                transform: translateY(-8px) scale(.3)
            }
        }

        .hover-ring-wrap {
            position: relative;
            width: 82px;
            height: 82px;
        }

        /* Rainbow spinning ring */
        @keyframes rainbowSpin {
            from {
                transform: rotate(0deg);
            }

            to {
                transform: rotate(360deg);
            }
        }

        .hover-ring-glow {
            position: absolute;
            top: -4px;
            left: -4px;
            width: 90px;
            height: 90px;
            border-radius: 50%;
            background: conic-gradient(#ff0000, #ff8800, #ffff00, #00ff00,
                    #00ffff, #0088ff, #8800ff, #ff00ff, #ff0000);
            -webkit-mask: radial-gradient(farthest-side, transparent calc(100% - 2.5px), #fff calc(100% - 2.5px));
            mask: radial-gradient(farthest-side, transparent calc(100% - 2.5px), #fff calc(100% - 2.5px));
            animation: rainbowSpin 3s linear infinite;
            pointer-events: none;
            opacity: 0.7;
            filter: blur(0.5px);
        }

        /* Orbiting particles — HIDDEN */
        .hover-particles {
            display: none;
        }

        /* Floating sparkles — HIDDEN */
        .hover-sparkles {
            display: none;
        }

        .hover-circle {
            width: 82px;
            height: 82px;
            border-radius: 50%;
            overflow: hidden;
            position: relative;
            z-index: 2;
            transition: all 0.3s ease;
            flex-shrink: 0;
        }

        .hover-circle img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            filter: brightness(0.65);
        }

        .product-card-modern:hover .hover-circle {
            transform: scale(1.05);
        }

        .hover-product-name,
        .hover-arrow {
            display: none;
        }

        .product-img-wrapper .product-sold-count {
            position: absolute;
            top: 12px;
            right: 12px;
            background: rgba(10, 8, 20, 0.65);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            padding: 6px 12px;
            border-radius: 10px;
            z-index: 3;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 11px;
            font-weight: 700;
            color: rgba(255, 255, 255, 0.95);
            border: 1px solid rgba(147, 51, 234, 0.25);
            letter-spacing: 0.3px;
        }

        .product-sold-count i {
            color: #fb923c;
            font-size: 10px;
        }

        .product-body {
            padding: 14px;
            position: relative;
        }

        .product-title {
            font-size: 15px;
            font-weight: 700;
            color: #fff;
            margin-bottom: 10px;
            line-height: 1.45;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            letter-spacing: 0.2px;
        }

        .product-status {
            display: flex;
            align-items: center;
            gap: 6px;
            margin-bottom: 10px;
            font-size: 12px;
            font-weight: 700;
        }

        .product-status .dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            flex-shrink: 0;
        }

        @keyframes dot-pulse {

            0%,
            100% {
                opacity: 1;
                transform: scale(1);
            }

            50% {
                opacity: 0.7;
                transform: scale(0.85);
            }
        }

        .product-footer {
            padding-top: 10px;
            border-top: 1px solid rgba(255, 255, 255, 0.06);
            margin-top: auto;
        }

        .product-price-wrapper {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .product-price {
            font-size: 20px !important;
            font-weight: 900 !important;
            background: linear-gradient(135deg, #4ade80, #22d3ee) !important;
            -webkit-background-clip: text !important;
            -webkit-text-fill-color: transparent !important;
            background-clip: text !important;
            color: transparent !important;
            line-height: 1.2;
        }

        .product-sold-count {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 12px;
            font-weight: 600;
            color: rgba(255, 255, 255, 0.5);
            margin-top: 8px;
        }

        .product-sold-count b {
            color: #fff;
        }

        .product-price-original {
            font-size: 12px;
            font-weight: 600;
            color: rgba(255, 255, 255, 0.3);
            text-decoration: line-through;
            text-decoration-thickness: 2px;
            margin-bottom: 0;
        }

        /* SALE Badge - Premium Animated */
        .product-sale-badge {
            position: absolute;
            top: 12px;
            left: 12px;
            background: linear-gradient(135deg, #ff0844, #ffb199);
            color: #fff;
            font-size: 11px;
            font-weight: 900;
            padding: 6px 16px;
            border-radius: 10px;
            z-index: 3;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            box-shadow: 0 4px 18px rgba(255, 8, 68, 0.5);
            animation: sale-glow 2s ease-in-out infinite;
            overflow: hidden;
        }

        .product-sale-badge::after {
            content: '';
            position: absolute;
            top: -50%;
            left: -60%;
            width: 40%;
            height: 200%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.35), transparent);
            transform: skewX(-25deg);
            animation: shimmer 2.5s ease-in-out infinite;
        }

        @keyframes shimmer {
            0% {
                left: -60%;
            }

            100% {
                left: 160%;
            }
        }

        @keyframes sale-glow {

            0%,
            100% {
                box-shadow: 0 4px 18px rgba(255, 8, 68, 0.5);
            }

            50% {
                box-shadow: 0 4px 28px rgba(255, 8, 68, 0.8), 0 0 45px rgba(255, 8, 68, 0.3);
            }
        }

        /* Discount percentage badge */
        .product-discount-badge {
            display: none;
        }

        .product-discount-badge::after {
            content: '';
            position: absolute;
            top: -50%;
            left: -60%;
            width: 40%;
            height: 200%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.35), transparent);
            transform: skewX(-25deg);
            animation: shimmer 2.5s ease-in-out infinite;
        }

        /* Sale card - same as normal (no red glow) */
        .product-card-modern.on-sale {
            border-color: rgba(255, 255, 255, 0.06);
        }

        .product-card-modern.on-sale:hover {
            border-color: rgba(255, 255, 255, 0.12);
        }

        .product-buy-btn {
            position: relative;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 10px 20px;
            border-radius: 10px;
            font-size: 12px;
            font-weight: 700;
            white-space: nowrap;
            color: #fff;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            overflow: hidden;
            letter-spacing: 0.3px;
        }

        .product-buy-btn::after {
            content: '';
            position: absolute;
            top: -50%;
            left: -60%;
            width: 40%;
            height: 200%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.1), transparent);
            transform: skewX(-25deg);
            transition: left 0.5s ease;
        }

        .product-buy-btn:hover::after {
            left: 160%;
        }

        .product-buy-btn:hover {
            background: rgba(255, 255, 255, 0.18);
            border-color: rgba(255, 255, 255, 0.35);
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
            color: #fff;
        }

        .product-buy-btn i {
            font-size: 12px;
            opacity: 0.7;
        }

        /* Sold Out Card */
        .product-card-soldout {
            position: relative;
            border-radius: 20px;
            overflow: hidden;
            background: rgba(50, 50, 50, 0.2);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.05);
            opacity: 0.5;
        }

        .product-card-soldout .product-img-wrapper img {
            filter: grayscale(100%) brightness(0.6);
        }

        .product-card-soldout .product-title {
            color: rgba(255, 255, 255, 0.4);
        }

        @media (max-width: 576px) {
            .product-title {
                font-size: 14px;
            }

            .product-price {
                font-size: 18px;
            }

            .product-buy-btn {
                padding: 10px 16px;
                font-size: 12px;
            }

            .product-body {
                padding: 14px;
            }
        }

        /* 4-column layout */
        @media (min-width: 992px) {
            .col-lg-custom-5 {
                flex: 0 0 auto;
                width: 25%;
            }
        }

        /* ===== Animated Emoji Keyframes ===== */
        @keyframes emoji-sparkle {

            0%,
            100% {
                opacity: 1;
                transform: scale(1) rotate(0deg);
            }

            50% {
                opacity: .5;
                transform: scale(1.3) rotate(180deg);
            }
        }

        @keyframes emoji-flip-y {
            0% {
                transform: rotateY(0deg);
            }

            100% {
                transform: rotateY(360deg);
            }
        }

        @keyframes rainbow-text {
            0% {
                color: #ff6b6b;
            }

            14% {
                color: #ffa502;
            }

            28% {
                color: #ffd93d;
            }

            42% {
                color: #6bff6b;
            }

            57% {
                color: #6bcaff;
            }

            71% {
                color: #a16bff;
            }

            85% {
                color: #ff6bda;
            }

            100% {
                color: #ff6b6b;
            }
        }

        @keyframes rainbow-dot {
            0% {
                background: #ff6b6b;
                box-shadow: 0 0 8px #ff6b6b;
            }

            14% {
                background: #ffa502;
                box-shadow: 0 0 8px #ffa502;
            }

            28% {
                background: #ffd93d;
                box-shadow: 0 0 8px #ffd93d;
            }

            42% {
                background: #6bff6b;
                box-shadow: 0 0 8px #6bff6b;
            }

            57% {
                background: #6bcaff;
                box-shadow: 0 0 8px #6bcaff;
            }

            71% {
                background: #a16bff;
                box-shadow: 0 0 8px #a16bff;
            }

            85% {
                background: #ff6bda;
                box-shadow: 0 0 8px #ff6bda;
            }

            100% {
                background: #ff6b6b;
                box-shadow: 0 0 8px #ff6b6b;
            }
        }

        .e-anim {
            display: inline-block;
            line-height: 1;
        }

        .e-sparkle {
            animation: emoji-sparkle 1.5s ease infinite;
        }

        .e-flip {
            animation: emoji-flip-y 2s ease infinite;
        }

        .status-rainbow-text {
            animation: rainbow-text 3s linear infinite;
            font-weight: 700;
        }

        .status-rainbow-dot {
            background: #4ade80 !important;
            box-shadow: 0 0 6px #4ade80 !important;
        }

        @keyframes emoji-sparkle {

            0%,
            100% {
                transform: scale(1) rotate(0deg);
                opacity: 1;
            }

            25% {
                transform: scale(1.3) rotate(-10deg);
                opacity: 0.8;
            }

            50% {
                transform: scale(0.8) rotate(10deg);
                opacity: 0.6;
            }

            75% {
                transform: scale(1.2) rotate(-5deg);
                opacity: 0.9;
            }
        }

        @keyframes emoji-flip-y {
            0% {
                transform: rotateY(0deg);
            }

            50% {
                transform: rotateY(180deg);
            }

            100% {
                transform: rotateY(360deg);
            }
        }
    </style>

    <div class="container-fluid p-0">

        <div class="container-xl p-0 pt-4">
            <div class="container-fluid p-0">
                <div class="container-fluid">
                    <div class="container-fluid">

                        <center>

                        </center>


                        <div class="row justify-content-center justify-content-lg-start mt-3">
                            <!-- หัวข้อหมวดย่อย - Dark Glassmorphism Gaming UI -->
                            <div class="col-12 mb-3 mt-4">
                                <div class="d-inline-flex align-items-center" style="
                                            background: rgba(20, 10, 30, 0.7);
                                            backdrop-filter: blur(10px);
                                            -webkit-backdrop-filter: blur(10px);
                                            border: 1px solid rgba(147, 51, 234, 0.3);
                                            border-left: 3px solid #9333ea;
                                            border-radius: 8px;
                                            padding: 10px 16px;
                                            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.3), inset 0 0 20px rgba(147, 51, 234, 0.05);
                                        ">
                                    <div style="
                                                width: 28px;
                                                height: 28px;
                                                background: linear-gradient(135deg, #9333ea, #9333ea88);
                                                border-radius: 6px;
                                                display: flex;
                                                align-items: center;
                                                justify-content: center;
                                                margin-right: 10px;
                                                box-shadow: 0 0 10px #9333ea66;
                                            ">
                                        <i class="fa-solid fa-tag" style="font-size: 13px; color: #fff;"></i>
                                    </div>
                                    <span style="
                                                color: #fff;
                                                font-weight: 600;
                                                font-size: 13px;
                                                text-shadow: 0 0 10px #9333ea44;
                                                letter-spacing: 0.3px;
                                            ">
                                        PRODUCT DEMOSHOP </span>
                                </div>
                            </div>

                            <div class="col-6 col-lg-custom-5 mb-4">
                                <a href="?page=buy&id=351" class="text-decoration-none">
                                    <div class="product-card-modern ">
                                        <div class="product-img-wrapper">
                                            <img src="https://img2.pic.in.th/28a9e45b-5afb-45c0-ba1f-ff9c1b65e873.jpeg"
                                                alt="CMD XGHOST [ เช็คไม่เจอ ]" decoding="async" width="300"
                                                height="300"
                                                onerror="this.onerror=null;this.src='data:image/svg+xml,%3Csvg xmlns=%27http://www.w3.org/2000/svg%27 width=%27300%27 height=%27300%27%3E%3Crect fill=%27%23200f35%27 width=%27300%27 height=%27300%27/%3E%3Ctext x=%27150%27 y=%27160%27 fill=%27%239333ea%27 font-size=%2750%27 text-anchor=%27middle%27%3E%F0%9F%93%B7%3C/text%3E%3C/svg%3E';">
                                            <div class="split-top"></div>
                                            <div class="split-bot"></div>
                                            <div class="product-hover-overlay">
                                                <div class="hover-ring-wrap">
                                                    <div class="hover-ring-glow"></div>
                                                    <div class="hover-particles">
                                                        <div class="dot dot-1"></div>
                                                        <div class="dot dot-2"></div>
                                                        <div class="dot dot-3"></div>
                                                        <div class="dot dot-4"></div>
                                                        <div class="dot dot-5"></div>
                                                        <div class="dot dot-6"></div>
                                                        <div class="dot dot-7"></div>
                                                        <div class="dot dot-8"></div>
                                                    </div>
                                                    <div class="hover-sparkles">
                                                        <div class="sp sp-1"></div>
                                                        <div class="sp sp-2"></div>
                                                        <div class="sp sp-3"></div>
                                                        <div class="sp sp-4"></div>
                                                    </div>
                                                    <div class="hover-circle"><img src="assets/img/shop_logo.jpg"
                                                            alt="logo" loading="lazy" width="82" height="82"></div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="product-body">
                                            <h6 class="product-title">CMD XGHOST [ เช็คไม่เจอ ]</h6>
                                            <div class="product-status">
                                                <span class="dot status-rainbow-dot"
                                                    style="animation: rainbow-dot 3s linear infinite;"></span>
                                                <span class="status-rainbow-text">ทะลุทุกกันโปร</span>
                                                <span class="e-anim e-sparkle">✨</span>
                                            </div>
                                            <div class="product-footer">
                                                <div class="product-price-wrapper">
                                                    <div>
                                                        <div class="product-price"
                                                            style="background:linear-gradient(135deg,#4ade80,#22d3ee)!important;-webkit-background-clip:text!important;-webkit-text-fill-color:transparent!important;background-clip:text!important;color:transparent!important;">
                                                            ฿250</div>
                                                    </div>
                                                    <a href="?page=buy&id=351" class="product-buy-btn">
                                                        <i class="fa fa-lock"></i>
                                                        ซื้อเลย
                                                    </a>
                                                </div>
                                                <div class="product-sold-count"><span class="e-anim e-flip">💎</span>
                                                    ขายแล้ว <b>116 ชิ้น</b></div>
                                            </div>
                                        </div>
                                    </div>
                                </a>
                            </div>
                            <div class="col-6 col-lg-custom-5 mb-4">
                                <a href="?page=buy&id=348" class="text-decoration-none">
                                    <div class="product-card-modern on-sale">
                                        <div class="product-img-wrapper">
                                            <img src="assets/products/box_product_348.png" alt="🎯 โปรเต็มระบบ"
                                                decoding="async" width="300" height="300"
                                                onerror="this.onerror=null;this.src='data:image/svg+xml,%3Csvg xmlns=%27http://www.w3.org/2000/svg%27 width=%27300%27 height=%27300%27%3E%3Crect fill=%27%23200f35%27 width=%27300%27 height=%27300%27/%3E%3Ctext x=%27150%27 y=%27160%27 fill=%27%239333ea%27 font-size=%2750%27 text-anchor=%27middle%27%3E%F0%9F%93%B7%3C/text%3E%3C/svg%3E';">
                                            <div class="product-discount-badge">
                                                <i class="fa fa-bolt"></i> -17%
                                            </div>
                                            <div class="split-top"></div>
                                            <div class="split-bot"></div>
                                            <div class="product-hover-overlay">
                                                <div class="hover-ring-wrap">
                                                    <div class="hover-ring-glow"></div>
                                                    <div class="hover-particles">
                                                        <div class="dot dot-1"></div>
                                                        <div class="dot dot-2"></div>
                                                        <div class="dot dot-3"></div>
                                                        <div class="dot dot-4"></div>
                                                        <div class="dot dot-5"></div>
                                                        <div class="dot dot-6"></div>
                                                        <div class="dot dot-7"></div>
                                                        <div class="dot dot-8"></div>
                                                    </div>
                                                    <div class="hover-sparkles">
                                                        <div class="sp sp-1"></div>
                                                        <div class="sp sp-2"></div>
                                                        <div class="sp sp-3"></div>
                                                        <div class="sp sp-4"></div>
                                                    </div>
                                                    <div class="hover-circle"><img src="assets/img/shop_logo.jpg"
                                                            alt="logo" loading="lazy" width="82" height="82"></div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="product-body">
                                            <h6 class="product-title">🎯 โปรเต็มระบบ</h6>
                                            <div class="product-status">
                                                <span class="dot status-rainbow-dot"
                                                    style="animation: rainbow-dot 3s linear infinite;"></span>
                                                <span class="status-rainbow-text">ทะลุทุกกันโปร</span>
                                                <span class="e-anim e-sparkle">✨</span>
                                            </div>
                                            <div class="product-footer">
                                                <div class="product-price-wrapper">
                                                    <div>
                                                        <span class="product-price-original">฿600</span>
                                                        <div class="product-price"
                                                            style="background:linear-gradient(135deg,#4ade80,#22d3ee)!important;-webkit-background-clip:text!important;-webkit-text-fill-color:transparent!important;background-clip:text!important;color:transparent!important;">
                                                            ฿500</div>
                                                    </div>
                                                    <a href="?page=buy&id=348" class="product-buy-btn">
                                                        <i class="fa fa-lock"></i>
                                                        ซื้อเลย
                                                    </a>
                                                </div>
                                                <div class="product-sold-count"><span class="e-anim e-flip">💎</span>
                                                    ขายแล้ว <b>1045 ชิ้น</b></div>
                                            </div>
                                        </div>
                                    </div>
                                </a>
                            </div>
                            <div class="col-6 col-lg-custom-5 mb-4">
                                <a href="?page=buy&id=347" class="text-decoration-none">
                                    <div class="product-card-modern ">
                                        <div class="product-img-wrapper">
                                            <img src="https://img2.pic.in.th/imagea2cae1322ef2c77f.png" alt="🎯 โปรล็อค"
                                                decoding="async" width="300" height="300"
                                                onerror="this.onerror=null;this.src='data:image/svg+xml,%3Csvg xmlns=%27http://www.w3.org/2000/svg%27 width=%27300%27 height=%27300%27%3E%3Crect fill=%27%23200f35%27 width=%27300%27 height=%27300%27/%3E%3Ctext x=%27150%27 y=%27160%27 fill=%27%239333ea%27 font-size=%2750%27 text-anchor=%27middle%27%3E%F0%9F%93%B7%3C/text%3E%3C/svg%3E';">
                                            <div class="split-top"></div>
                                            <div class="split-bot"></div>
                                            <div class="product-hover-overlay">
                                                <div class="hover-ring-wrap">
                                                    <div class="hover-ring-glow"></div>
                                                    <div class="hover-particles">
                                                        <div class="dot dot-1"></div>
                                                        <div class="dot dot-2"></div>
                                                        <div class="dot dot-3"></div>
                                                        <div class="dot dot-4"></div>
                                                        <div class="dot dot-5"></div>
                                                        <div class="dot dot-6"></div>
                                                        <div class="dot dot-7"></div>
                                                        <div class="dot dot-8"></div>
                                                    </div>
                                                    <div class="hover-sparkles">
                                                        <div class="sp sp-1"></div>
                                                        <div class="sp sp-2"></div>
                                                        <div class="sp sp-3"></div>
                                                        <div class="sp sp-4"></div>
                                                    </div>
                                                    <div class="hover-circle"><img src="assets/img/shop_logo.jpg"
                                                            alt="logo" loading="lazy" width="82" height="82"></div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="product-body">
                                            <h6 class="product-title">🎯 โปรล็อค</h6>
                                            <div class="product-status">
                                                <span class="dot status-rainbow-dot"
                                                    style="animation: rainbow-dot 3s linear infinite;"></span>
                                                <span class="status-rainbow-text">ทะลุทุกกันโปร</span>
                                                <span class="e-anim e-sparkle">✨</span>
                                            </div>
                                            <div class="product-footer">
                                                <div class="product-price-wrapper">
                                                    <div>
                                                        <div class="product-price"
                                                            style="background:linear-gradient(135deg,#4ade80,#22d3ee)!important;-webkit-background-clip:text!important;-webkit-text-fill-color:transparent!important;background-clip:text!important;color:transparent!important;">
                                                            ฿350</div>
                                                    </div>
                                                    <a href="?page=buy&id=347" class="product-buy-btn">
                                                        <i class="fa fa-lock"></i>
                                                        ซื้อเลย
                                                    </a>
                                                </div>
                                                <div class="product-sold-count"><span class="e-anim e-flip">💎</span>
                                                    ขายแล้ว <b>592 ชิ้น</b></div>
                                            </div>
                                        </div>
                                    </div>
                                </a>
                            </div>
                            <div class="col-6 col-lg-custom-5 mb-4">
                                <a href="?page=buy&id=335" class="text-decoration-none">
                                    <div class="product-card-modern on-sale">
                                        <div class="product-img-wrapper">
                                            <img src="assets/products/box_product_335.png"
                                                alt="🎯 CMD SKYNET [ เช็คไม่เจอ ]" decoding="async" width="300"
                                                height="300"
                                                onerror="this.onerror=null;this.src='data:image/svg+xml,%3Csvg xmlns=%27http://www.w3.org/2000/svg%27 width=%27300%27 height=%27300%27%3E%3Crect fill=%27%23200f35%27 width=%27300%27 height=%27300%27/%3E%3Ctext x=%27150%27 y=%27160%27 fill=%27%239333ea%27 font-size=%2750%27 text-anchor=%27middle%27%3E%F0%9F%93%B7%3C/text%3E%3C/svg%3E';">
                                            <div class="product-discount-badge">
                                                <i class="fa fa-bolt"></i> -23%
                                            </div>
                                            <div class="split-top"></div>
                                            <div class="split-bot"></div>
                                            <div class="product-hover-overlay">
                                                <div class="hover-ring-wrap">
                                                    <div class="hover-ring-glow"></div>
                                                    <div class="hover-particles">
                                                        <div class="dot dot-1"></div>
                                                        <div class="dot dot-2"></div>
                                                        <div class="dot dot-3"></div>
                                                        <div class="dot dot-4"></div>
                                                        <div class="dot dot-5"></div>
                                                        <div class="dot dot-6"></div>
                                                        <div class="dot dot-7"></div>
                                                        <div class="dot dot-8"></div>
                                                    </div>
                                                    <div class="hover-sparkles">
                                                        <div class="sp sp-1"></div>
                                                        <div class="sp sp-2"></div>
                                                        <div class="sp sp-3"></div>
                                                        <div class="sp sp-4"></div>
                                                    </div>
                                                    <div class="hover-circle"><img src="assets/img/shop_logo.jpg"
                                                            alt="logo" loading="lazy" width="82" height="82"></div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="product-body">
                                            <h6 class="product-title">🎯 CMD SKYNET [ เช็คไม่เจอ ]</h6>
                                            <div class="product-status">
                                                <span class="dot status-rainbow-dot"
                                                    style="animation: rainbow-dot 3s linear infinite;"></span>
                                                <span class="status-rainbow-text">ทะลุทุกกันโปร</span>
                                                <span class="e-anim e-sparkle">✨</span>
                                            </div>
                                            <div class="product-footer">
                                                <div class="product-price-wrapper">
                                                    <div>
                                                        <span class="product-price-original">฿650</span>
                                                        <div class="product-price"
                                                            style="background:linear-gradient(135deg,#4ade80,#22d3ee)!important;-webkit-background-clip:text!important;-webkit-text-fill-color:transparent!important;background-clip:text!important;color:transparent!important;">
                                                            ฿500</div>
                                                    </div>
                                                    <a href="?page=buy&id=335" class="product-buy-btn">
                                                        <i class="fa fa-lock"></i>
                                                        ซื้อเลย
                                                    </a>
                                                </div>
                                                <div class="product-sold-count"><span class="e-anim e-flip">💎</span>
                                                    ขายแล้ว <b>1341 ชิ้น</b></div>
                                            </div>
                                        </div>
                                    </div>
                                </a>
                            </div>
                            <div class="col-6 col-lg-custom-5 mb-4">
                                <a href="?page=buy&id=262" class="text-decoration-none">
                                    <div class="product-card-modern on-sale">
                                        <div class="product-img-wrapper">
                                            <img src="assets/products/box_product_262.png"
                                                alt="🎯 CMD DEMOV3 [ เช็คไม่เจอ ]" decoding="async" width="300"
                                                height="300"
                                                onerror="this.onerror=null;this.src='data:image/svg+xml,%3Csvg xmlns=%27http://www.w3.org/2000/svg%27 width=%27300%27 height=%27300%27%3E%3Crect fill=%27%23200f35%27 width=%27300%27 height=%27300%27/%3E%3Ctext x=%27150%27 y=%27160%27 fill=%27%239333ea%27 font-size=%2750%27 text-anchor=%27middle%27%3E%F0%9F%93%B7%3C/text%3E%3C/svg%3E';">
                                            <div class="product-discount-badge">
                                                <i class="fa fa-bolt"></i> -30%
                                            </div>
                                            <div class="split-top"></div>
                                            <div class="split-bot"></div>
                                            <div class="product-hover-overlay">
                                                <div class="hover-ring-wrap">
                                                    <div class="hover-ring-glow"></div>
                                                    <div class="hover-particles">
                                                        <div class="dot dot-1"></div>
                                                        <div class="dot dot-2"></div>
                                                        <div class="dot dot-3"></div>
                                                        <div class="dot dot-4"></div>
                                                        <div class="dot dot-5"></div>
                                                        <div class="dot dot-6"></div>
                                                        <div class="dot dot-7"></div>
                                                        <div class="dot dot-8"></div>
                                                    </div>
                                                    <div class="hover-sparkles">
                                                        <div class="sp sp-1"></div>
                                                        <div class="sp sp-2"></div>
                                                        <div class="sp sp-3"></div>
                                                        <div class="sp sp-4"></div>
                                                    </div>
                                                    <div class="hover-circle"><img src="assets/img/shop_logo.jpg"
                                                            alt="logo" loading="lazy" width="82" height="82"></div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="product-body">
                                            <h6 class="product-title">🎯 CMD DEMOV3 [ เช็คไม่เจอ ]</h6>
                                            <div class="product-status">
                                                <span class="dot status-rainbow-dot"
                                                    style="animation: rainbow-dot 3s linear infinite;"></span>
                                                <span class="status-rainbow-text">ทะลุทุกกันโปร</span>
                                                <span class="e-anim e-sparkle">✨</span>
                                            </div>
                                            <div class="product-footer">
                                                <div class="product-price-wrapper">
                                                    <div>
                                                        <span class="product-price-original">฿500</span>
                                                        <div class="product-price"
                                                            style="background:linear-gradient(135deg,#4ade80,#22d3ee)!important;-webkit-background-clip:text!important;-webkit-text-fill-color:transparent!important;background-clip:text!important;color:transparent!important;">
                                                            ฿350</div>
                                                    </div>
                                                    <a href="?page=buy&id=262" class="product-buy-btn">
                                                        <i class="fa fa-lock"></i>
                                                        ซื้อเลย
                                                    </a>
                                                </div>
                                                <div class="product-sold-count"><span class="e-anim e-flip">💎</span>
                                                    ขายแล้ว <b>2880 ชิ้น</b></div>
                                            </div>
                                        </div>
                                    </div>
                                </a>
                            </div>
                            <div class="col-6 col-lg-custom-5 mb-4">
                                <a href="?page=buy&id=182" class="text-decoration-none">
                                    <div class="product-card-modern on-sale">
                                        <div class="product-img-wrapper">
                                            <img src="https://img2.pic.in.th/DEMO_ALLSTAR_1x1.png"
                                                alt="🎯 CMD ALLSTAR [ เช็คไม่เจอ ]" decoding="async" width="300"
                                                height="300"
                                                onerror="this.onerror=null;this.src='data:image/svg+xml,%3Csvg xmlns=%27http://www.w3.org/2000/svg%27 width=%27300%27 height=%27300%27%3E%3Crect fill=%27%23200f35%27 width=%27300%27 height=%27300%27/%3E%3Ctext x=%27150%27 y=%27160%27 fill=%27%239333ea%27 font-size=%2750%27 text-anchor=%27middle%27%3E%F0%9F%93%B7%3C/text%3E%3C/svg%3E';">
                                            <div class="product-discount-badge">
                                                <i class="fa fa-bolt"></i> -68%
                                            </div>
                                            <div class="split-top"></div>
                                            <div class="split-bot"></div>
                                            <div class="product-hover-overlay">
                                                <div class="hover-ring-wrap">
                                                    <div class="hover-ring-glow"></div>
                                                    <div class="hover-particles">
                                                        <div class="dot dot-1"></div>
                                                        <div class="dot dot-2"></div>
                                                        <div class="dot dot-3"></div>
                                                        <div class="dot dot-4"></div>
                                                        <div class="dot dot-5"></div>
                                                        <div class="dot dot-6"></div>
                                                        <div class="dot dot-7"></div>
                                                        <div class="dot dot-8"></div>
                                                    </div>
                                                    <div class="hover-sparkles">
                                                        <div class="sp sp-1"></div>
                                                        <div class="sp sp-2"></div>
                                                        <div class="sp sp-3"></div>
                                                        <div class="sp sp-4"></div>
                                                    </div>
                                                    <div class="hover-circle"><img src="assets/img/shop_logo.jpg"
                                                            alt="logo" loading="lazy" width="82" height="82"></div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="product-body">
                                            <h6 class="product-title">🎯 CMD ALLSTAR [ เช็คไม่เจอ ]</h6>
                                            <div class="product-status">
                                                <span class="dot status-rainbow-dot"
                                                    style="animation: rainbow-dot 3s linear infinite;"></span>
                                                <span class="status-rainbow-text">ทะลุทุกกันโปร</span>
                                                <span class="e-anim e-sparkle">✨</span>
                                            </div>
                                            <div class="product-footer">
                                                <div class="product-price-wrapper">
                                                    <div>
                                                        <span class="product-price-original">฿350</span>
                                                        <div class="product-price"
                                                            style="background:linear-gradient(135deg,#4ade80,#22d3ee)!important;-webkit-background-clip:text!important;-webkit-text-fill-color:transparent!important;background-clip:text!important;color:transparent!important;">
                                                            ฿112</div>
                                                    </div>
                                                    <a href="?page=buy&id=182" class="product-buy-btn">
                                                        <i class="fa fa-lock"></i>
                                                        ซื้อเลย
                                                    </a>
                                                </div>
                                                <div class="product-sold-count"><span class="e-anim e-flip">💎</span>
                                                    ขายแล้ว <b>1538 ชิ้น</b></div>
                                            </div>
                                        </div>
                                    </div>
                                </a>
                            </div>
                            <div class="col-6 col-lg-custom-5 mb-4">
                                <a href="?page=buy&id=336" class="text-decoration-none">
                                    <div class="product-card-modern on-sale">
                                        <div class="product-img-wrapper">
                                            <img src="assets/products/box_product_336.png"
                                                alt="🎯 ปลดแบนทุกอย่างใน FiveM" decoding="async" width="300"
                                                height="300"
                                                onerror="this.onerror=null;this.src='data:image/svg+xml,%3Csvg xmlns=%27http://www.w3.org/2000/svg%27 width=%27300%27 height=%27300%27%3E%3Crect fill=%27%23200f35%27 width=%27300%27 height=%27300%27/%3E%3Ctext x=%27150%27 y=%27160%27 fill=%27%239333ea%27 font-size=%2750%27 text-anchor=%27middle%27%3E%F0%9F%93%B7%3C/text%3E%3C/svg%3E';">
                                            <div class="product-discount-badge">
                                                <i class="fa fa-bolt"></i> -34%
                                            </div>
                                            <div class="split-top"></div>
                                            <div class="split-bot"></div>
                                            <div class="product-hover-overlay">
                                                <div class="hover-ring-wrap">
                                                    <div class="hover-ring-glow"></div>
                                                    <div class="hover-particles">
                                                        <div class="dot dot-1"></div>
                                                        <div class="dot dot-2"></div>
                                                        <div class="dot dot-3"></div>
                                                        <div class="dot dot-4"></div>
                                                        <div class="dot dot-5"></div>
                                                        <div class="dot dot-6"></div>
                                                        <div class="dot dot-7"></div>
                                                        <div class="dot dot-8"></div>
                                                    </div>
                                                    <div class="hover-sparkles">
                                                        <div class="sp sp-1"></div>
                                                        <div class="sp sp-2"></div>
                                                        <div class="sp sp-3"></div>
                                                        <div class="sp sp-4"></div>
                                                    </div>
                                                    <div class="hover-circle"><img src="assets/img/shop_logo.jpg"
                                                            alt="logo" loading="lazy" width="82" height="82"></div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="product-body">
                                            <h6 class="product-title">🎯 ปลดแบนทุกอย่างใน FiveM</h6>
                                            <div class="product-status">
                                                <span class="dot status-rainbow-dot"
                                                    style="animation: rainbow-dot 3s linear infinite;"></span>
                                                <span class="status-rainbow-text">ปลดออกทุกกันโปร</span>
                                                <span class="e-anim e-sparkle">✨</span>
                                            </div>
                                            <div class="product-footer">
                                                <div class="product-price-wrapper">
                                                    <div>
                                                        <span class="product-price-original">฿350</span>
                                                        <div class="product-price"
                                                            style="background:linear-gradient(135deg,#4ade80,#22d3ee)!important;-webkit-background-clip:text!important;-webkit-text-fill-color:transparent!important;background-clip:text!important;color:transparent!important;">
                                                            ฿230</div>
                                                    </div>
                                                    <a href="?page=buy&id=336" class="product-buy-btn">
                                                        <i class="fa fa-lock"></i>
                                                        ซื้อเลย
                                                    </a>
                                                </div>
                                                <div class="product-sold-count"><span class="e-anim e-flip">💎</span>
                                                    ขายแล้ว <b>5760 ชิ้น</b></div>
                                            </div>
                                        </div>
                                    </div>
                                </a>
                            </div>
                            <div class="col-6 col-lg-custom-5 mb-4">
                                <a href="?page=buy&id=346" class="text-decoration-none">
                                    <div class="product-card-modern on-sale">
                                        <div class="product-img-wrapper">
                                            <img src="assets/products/box_product_346.png"
                                                alt="🎯 RESHADE &amp; ROAD (100+)" decoding="async" width="300"
                                                height="300"
                                                onerror="this.onerror=null;this.src='data:image/svg+xml,%3Csvg xmlns=%27http://www.w3.org/2000/svg%27 width=%27300%27 height=%27300%27%3E%3Crect fill=%27%23200f35%27 width=%27300%27 height=%27300%27/%3E%3Ctext x=%27150%27 y=%27160%27 fill=%27%239333ea%27 font-size=%2750%27 text-anchor=%27middle%27%3E%F0%9F%93%B7%3C/text%3E%3C/svg%3E';">
                                            <div class="product-discount-badge">
                                                <i class="fa fa-bolt"></i> -78%
                                            </div>
                                            <div class="split-top"></div>
                                            <div class="split-bot"></div>
                                            <div class="product-hover-overlay">
                                                <div class="hover-ring-wrap">
                                                    <div class="hover-ring-glow"></div>
                                                    <div class="hover-particles">
                                                        <div class="dot dot-1"></div>
                                                        <div class="dot dot-2"></div>
                                                        <div class="dot dot-3"></div>
                                                        <div class="dot dot-4"></div>
                                                        <div class="dot dot-5"></div>
                                                        <div class="dot dot-6"></div>
                                                        <div class="dot dot-7"></div>
                                                        <div class="dot dot-8"></div>
                                                    </div>
                                                    <div class="hover-sparkles">
                                                        <div class="sp sp-1"></div>
                                                        <div class="sp sp-2"></div>
                                                        <div class="sp sp-3"></div>
                                                        <div class="sp sp-4"></div>
                                                    </div>
                                                    <div class="hover-circle"><img src="assets/img/shop_logo.jpg"
                                                            alt="logo" loading="lazy" width="82" height="82"></div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="product-body">
                                            <h6 class="product-title">🎯 RESHADE &amp; ROAD (100+)</h6>
                                            <div class="product-status">
                                                <span class="dot status-rainbow-dot"
                                                    style="animation: rainbow-dot 3s linear infinite;"></span>
                                                <span class="status-rainbow-text">รวมของร้านดัง</span>
                                                <span class="e-anim e-sparkle">✨</span>
                                            </div>
                                            <div class="product-footer">
                                                <div class="product-price-wrapper">
                                                    <div>
                                                        <span class="product-price-original">฿179</span>
                                                        <div class="product-price"
                                                            style="background:linear-gradient(135deg,#4ade80,#22d3ee)!important;-webkit-background-clip:text!important;-webkit-text-fill-color:transparent!important;background-clip:text!important;color:transparent!important;">
                                                            ฿40</div>
                                                    </div>
                                                    <a href="?page=buy&id=346" class="product-buy-btn">
                                                        <i class="fa fa-lock"></i>
                                                        ซื้อเลย
                                                    </a>
                                                </div>
                                                <div class="product-sold-count"><span class="e-anim e-flip">💎</span>
                                                    ขายแล้ว <b>425 ชิ้น</b></div>
                                            </div>
                                        </div>
                                    </div>
                                </a>
                            </div>
                            <div class="col-6 col-lg-custom-5 mb-4">
                                <a href="?page=buy&id=349" class="text-decoration-none">
                                    <div class="product-card-modern on-sale">
                                        <div class="product-img-wrapper">
                                            <img src="assets/products/box_product_349.png"
                                                alt="🎯 โปรหัวแข็ง ( พรีออเดอร์ )" decoding="async" width="300"
                                                height="300"
                                                onerror="this.onerror=null;this.src='data:image/svg+xml,%3Csvg xmlns=%27http://www.w3.org/2000/svg%27 width=%27300%27 height=%27300%27%3E%3Crect fill=%27%23200f35%27 width=%27300%27 height=%27300%27/%3E%3Ctext x=%27150%27 y=%27160%27 fill=%27%239333ea%27 font-size=%2750%27 text-anchor=%27middle%27%3E%F0%9F%93%B7%3C/text%3E%3C/svg%3E';">
                                            <div class="product-discount-badge">
                                                <i class="fa fa-bolt"></i> -40%
                                            </div>
                                            <div class="split-top"></div>
                                            <div class="split-bot"></div>
                                            <div class="product-hover-overlay">
                                                <div class="hover-ring-wrap">
                                                    <div class="hover-ring-glow"></div>
                                                    <div class="hover-particles">
                                                        <div class="dot dot-1"></div>
                                                        <div class="dot dot-2"></div>
                                                        <div class="dot dot-3"></div>
                                                        <div class="dot dot-4"></div>
                                                        <div class="dot dot-5"></div>
                                                        <div class="dot dot-6"></div>
                                                        <div class="dot dot-7"></div>
                                                        <div class="dot dot-8"></div>
                                                    </div>
                                                    <div class="hover-sparkles">
                                                        <div class="sp sp-1"></div>
                                                        <div class="sp sp-2"></div>
                                                        <div class="sp sp-3"></div>
                                                        <div class="sp sp-4"></div>
                                                    </div>
                                                    <div class="hover-circle"><img src="assets/img/shop_logo.jpg"
                                                            alt="logo" loading="lazy" width="82" height="82"></div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="product-body">
                                            <h6 class="product-title">🎯 โปรหัวแข็ง ( พรีออเดอร์ )</h6>
                                            <div class="product-status">
                                                <span class="dot" style="background:#e53e3e;"></span>
                                                <span style="color:#e53e3e;">สินค้าหมด</span>
                                            </div>
                                            <div class="product-footer">
                                                <div class="product-price-wrapper">
                                                    <div>
                                                        <span class="product-price-original">฿500</span>
                                                        <div class="product-price"
                                                            style="background:linear-gradient(135deg,#4ade80,#22d3ee)!important;-webkit-background-clip:text!important;-webkit-text-fill-color:transparent!important;background-clip:text!important;color:transparent!important;">
                                                            ฿299</div>
                                                    </div>
                                                    <a href="?page=buy&id=349" class="product-buy-btn">
                                                        <i class="fa fa-lock"></i>
                                                        ซื้อเลย
                                                    </a>
                                                </div>
                                                <div class="product-sold-count"><span class="e-anim e-flip">💎</span>
                                                    ขายแล้ว <b>114 ชิ้น</b></div>
                                            </div>
                                        </div>
                                    </div>
                                </a>
                            </div>
                            <!-- หัวข้อหมวดย่อย - Dark Glassmorphism Gaming UI -->
                            <div class="col-12 mb-3 mt-4">
                                <div class="d-inline-flex align-items-center" style="
                                            background: rgba(20, 10, 30, 0.7);
                                            backdrop-filter: blur(10px);
                                            -webkit-backdrop-filter: blur(10px);
                                            border: 1px solid rgba(147, 51, 234, 0.3);
                                            border-left: 3px solid #9333ea;
                                            border-radius: 8px;
                                            padding: 10px 16px;
                                            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.3), inset 0 0 20px rgba(147, 51, 234, 0.05);
                                        ">
                                    <div style="
                                                width: 28px;
                                                height: 28px;
                                                background: linear-gradient(135deg, #9333ea, #9333ea88);
                                                border-radius: 6px;
                                                display: flex;
                                                align-items: center;
                                                justify-content: center;
                                                margin-right: 10px;
                                                box-shadow: 0 0 10px #9333ea66;
                                            ">
                                        <i class="fa-solid fa-tag" style="font-size: 13px; color: #fff;"></i>
                                    </div>
                                    <span style="
                                                color: #fff;
                                                font-weight: 600;
                                                font-size: 13px;
                                                text-shadow: 0 0 10px #9333ea44;
                                                letter-spacing: 0.3px;
                                            ">
                                        ACCOUNT SOCIAL </span>
                                </div>
                            </div>

                            <div class="col-6 col-lg-custom-5 mb-4">
                                <a href="?page=buy&id=256" class="text-decoration-none">
                                    <div class="product-card-modern ">
                                        <div class="product-img-wrapper">
                                            <img src="assets/products/box_product_256.png" alt="Rockstar Account"
                                                decoding="async" width="300" height="300"
                                                onerror="this.onerror=null;this.src='data:image/svg+xml,%3Csvg xmlns=%27http://www.w3.org/2000/svg%27 width=%27300%27 height=%27300%27%3E%3Crect fill=%27%23200f35%27 width=%27300%27 height=%27300%27/%3E%3Ctext x=%27150%27 y=%27160%27 fill=%27%239333ea%27 font-size=%2750%27 text-anchor=%27middle%27%3E%F0%9F%93%B7%3C/text%3E%3C/svg%3E';">
                                            <div class="split-top"></div>
                                            <div class="split-bot"></div>
                                            <div class="product-hover-overlay">
                                                <div class="hover-ring-wrap">
                                                    <div class="hover-ring-glow"></div>
                                                    <div class="hover-particles">
                                                        <div class="dot dot-1"></div>
                                                        <div class="dot dot-2"></div>
                                                        <div class="dot dot-3"></div>
                                                        <div class="dot dot-4"></div>
                                                        <div class="dot dot-5"></div>
                                                        <div class="dot dot-6"></div>
                                                        <div class="dot dot-7"></div>
                                                        <div class="dot dot-8"></div>
                                                    </div>
                                                    <div class="hover-sparkles">
                                                        <div class="sp sp-1"></div>
                                                        <div class="sp sp-2"></div>
                                                        <div class="sp sp-3"></div>
                                                        <div class="sp sp-4"></div>
                                                    </div>
                                                    <div class="hover-circle"><img src="assets/img/shop_logo.jpg"
                                                            alt="logo" loading="lazy" width="82" height="82"></div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="product-body">
                                            <h6 class="product-title">Rockstar Account</h6>
                                            <div class="product-status">
                                                <span class="dot status-rainbow-dot"
                                                    style="animation: rainbow-dot 3s linear infinite;"></span>
                                                <span class="status-rainbow-text">สินค้ามือหนึ่งทุกชิ้น</span>
                                                <span class="e-anim e-sparkle">✨</span>
                                            </div>
                                            <div class="product-footer">
                                                <div class="product-price-wrapper">
                                                    <div>
                                                        <div class="product-price"
                                                            style="background:linear-gradient(135deg,#4ade80,#22d3ee)!important;-webkit-background-clip:text!important;-webkit-text-fill-color:transparent!important;background-clip:text!important;color:transparent!important;">
                                                            ฿15</div>
                                                    </div>
                                                    <a href="?page=buy&id=256" class="product-buy-btn">
                                                        <i class="fa fa-lock"></i>
                                                        ซื้อเลย
                                                    </a>
                                                </div>
                                                <div class="product-sold-count"><span class="e-anim e-flip">💎</span>
                                                    ขายแล้ว <b>8236 ชิ้น</b></div>
                                            </div>
                                        </div>
                                    </div>
                                </a>
                            </div>
                            <div class="col-6 col-lg-custom-5 mb-4">
                                <a href="?page=buy&id=254" class="text-decoration-none">
                                    <div class="product-card-modern ">
                                        <div class="product-img-wrapper">
                                            <img src="assets/products/box_product_254.png" alt="DISCORD VERIFY-DC"
                                                decoding="async" width="300" height="300"
                                                onerror="this.onerror=null;this.src='data:image/svg+xml,%3Csvg xmlns=%27http://www.w3.org/2000/svg%27 width=%27300%27 height=%27300%27%3E%3Crect fill=%27%23200f35%27 width=%27300%27 height=%27300%27/%3E%3Ctext x=%27150%27 y=%27160%27 fill=%27%239333ea%27 font-size=%2750%27 text-anchor=%27middle%27%3E%F0%9F%93%B7%3C/text%3E%3C/svg%3E';">
                                            <div class="split-top"></div>
                                            <div class="split-bot"></div>
                                            <div class="product-hover-overlay">
                                                <div class="hover-ring-wrap">
                                                    <div class="hover-ring-glow"></div>
                                                    <div class="hover-particles">
                                                        <div class="dot dot-1"></div>
                                                        <div class="dot dot-2"></div>
                                                        <div class="dot dot-3"></div>
                                                        <div class="dot dot-4"></div>
                                                        <div class="dot dot-5"></div>
                                                        <div class="dot dot-6"></div>
                                                        <div class="dot dot-7"></div>
                                                        <div class="dot dot-8"></div>
                                                    </div>
                                                    <div class="hover-sparkles">
                                                        <div class="sp sp-1"></div>
                                                        <div class="sp sp-2"></div>
                                                        <div class="sp sp-3"></div>
                                                        <div class="sp sp-4"></div>
                                                    </div>
                                                    <div class="hover-circle"><img src="assets/img/shop_logo.jpg"
                                                            alt="logo" loading="lazy" width="82" height="82"></div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="product-body">
                                            <h6 class="product-title">DISCORD VERIFY-DC</h6>
                                            <div class="product-status">
                                                <span class="dot status-rainbow-dot"
                                                    style="animation: rainbow-dot 3s linear infinite;"></span>
                                                <span class="status-rainbow-text">สินค้ามือหนึ่งทุกชิ้น</span>
                                                <span class="e-anim e-sparkle">✨</span>
                                            </div>
                                            <div class="product-footer">
                                                <div class="product-price-wrapper">
                                                    <div>
                                                        <div class="product-price"
                                                            style="background:linear-gradient(135deg,#4ade80,#22d3ee)!important;-webkit-background-clip:text!important;-webkit-text-fill-color:transparent!important;background-clip:text!important;color:transparent!important;">
                                                            ฿129</div>
                                                    </div>
                                                    <a href="?page=buy&id=254" class="product-buy-btn">
                                                        <i class="fa fa-lock"></i>
                                                        ซื้อเลย
                                                    </a>
                                                </div>
                                                <div class="product-sold-count"><span class="e-anim e-flip">💎</span>
                                                    ขายแล้ว <b>430 ชิ้น</b></div>
                                            </div>
                                        </div>
                                    </div>
                                </a>
                            </div>
                            <div class="col-6 col-lg-custom-5 mb-4">
                                <a href="?page=buy&id=253" class="text-decoration-none">
                                    <div class="product-card-modern ">
                                        <div class="product-img-wrapper">
                                            <img src="assets/products/box_product_253.png" alt="Steam Account"
                                                decoding="async" width="300" height="300"
                                                onerror="this.onerror=null;this.src='data:image/svg+xml,%3Csvg xmlns=%27http://www.w3.org/2000/svg%27 width=%27300%27 height=%27300%27%3E%3Crect fill=%27%23200f35%27 width=%27300%27 height=%27300%27/%3E%3Ctext x=%27150%27 y=%27160%27 fill=%27%239333ea%27 font-size=%2750%27 text-anchor=%27middle%27%3E%F0%9F%93%B7%3C/text%3E%3C/svg%3E';">
                                            <div class="split-top"></div>
                                            <div class="split-bot"></div>
                                            <div class="product-hover-overlay">
                                                <div class="hover-ring-wrap">
                                                    <div class="hover-ring-glow"></div>
                                                    <div class="hover-particles">
                                                        <div class="dot dot-1"></div>
                                                        <div class="dot dot-2"></div>
                                                        <div class="dot dot-3"></div>
                                                        <div class="dot dot-4"></div>
                                                        <div class="dot dot-5"></div>
                                                        <div class="dot dot-6"></div>
                                                        <div class="dot dot-7"></div>
                                                        <div class="dot dot-8"></div>
                                                    </div>
                                                    <div class="hover-sparkles">
                                                        <div class="sp sp-1"></div>
                                                        <div class="sp sp-2"></div>
                                                        <div class="sp sp-3"></div>
                                                        <div class="sp sp-4"></div>
                                                    </div>
                                                    <div class="hover-circle"><img src="assets/img/shop_logo.jpg"
                                                            alt="logo" loading="lazy" width="82" height="82"></div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="product-body">
                                            <h6 class="product-title">Steam Account</h6>
                                            <div class="product-status">
                                                <span class="dot status-rainbow-dot"
                                                    style="animation: rainbow-dot 3s linear infinite;"></span>
                                                <span class="status-rainbow-text">สินค้ามือหนึ่งทุกชิ้น</span>
                                                <span class="e-anim e-sparkle">✨</span>
                                            </div>
                                            <div class="product-footer">
                                                <div class="product-price-wrapper">
                                                    <div>
                                                        <div class="product-price"
                                                            style="background:linear-gradient(135deg,#4ade80,#22d3ee)!important;-webkit-background-clip:text!important;-webkit-text-fill-color:transparent!important;background-clip:text!important;color:transparent!important;">
                                                            ฿5</div>
                                                    </div>
                                                    <a href="?page=buy&id=253" class="product-buy-btn">
                                                        <i class="fa fa-lock"></i>
                                                        ซื้อเลย
                                                    </a>
                                                </div>
                                                <div class="product-sold-count"><span class="e-anim e-flip">💎</span>
                                                    ขายแล้ว <b>2111 ชิ้น</b></div>
                                            </div>
                                        </div>
                                    </div>
                                </a>
                            </div>
                            <div class="col-6 col-lg-custom-5 mb-4">
                                <a href="?page=buy&id=264" class="text-decoration-none">
                                    <div class="product-card-modern ">
                                        <div class="product-img-wrapper">
                                            <img src="assets/products/box_product_264.png"
                                                alt="SET FIVEM ( ผู้เล่นใหม่ )" decoding="async" width="300"
                                                height="300"
                                                onerror="this.onerror=null;this.src='data:image/svg+xml,%3Csvg xmlns=%27http://www.w3.org/2000/svg%27 width=%27300%27 height=%27300%27%3E%3Crect fill=%27%23200f35%27 width=%27300%27 height=%27300%27/%3E%3Ctext x=%27150%27 y=%27160%27 fill=%27%239333ea%27 font-size=%2750%27 text-anchor=%27middle%27%3E%F0%9F%93%B7%3C/text%3E%3C/svg%3E';">
                                            <div class="split-top"></div>
                                            <div class="split-bot"></div>
                                            <div class="product-hover-overlay">
                                                <div class="hover-ring-wrap">
                                                    <div class="hover-ring-glow"></div>
                                                    <div class="hover-particles">
                                                        <div class="dot dot-1"></div>
                                                        <div class="dot dot-2"></div>
                                                        <div class="dot dot-3"></div>
                                                        <div class="dot dot-4"></div>
                                                        <div class="dot dot-5"></div>
                                                        <div class="dot dot-6"></div>
                                                        <div class="dot dot-7"></div>
                                                        <div class="dot dot-8"></div>
                                                    </div>
                                                    <div class="hover-sparkles">
                                                        <div class="sp sp-1"></div>
                                                        <div class="sp sp-2"></div>
                                                        <div class="sp sp-3"></div>
                                                        <div class="sp sp-4"></div>
                                                    </div>
                                                    <div class="hover-circle"><img src="assets/img/shop_logo.jpg"
                                                            alt="logo" loading="lazy" width="82" height="82"></div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="product-body">
                                            <h6 class="product-title">SET FIVEM ( ผู้เล่นใหม่ )</h6>
                                            <div class="product-status">
                                                <span class="dot" style="background:#e53e3e;"></span>
                                                <span style="color:#e53e3e;">สินค้าหมด</span>
                                            </div>
                                            <div class="product-footer">
                                                <div class="product-price-wrapper">
                                                    <div>
                                                        <div class="product-price"
                                                            style="background:linear-gradient(135deg,#4ade80,#22d3ee)!important;-webkit-background-clip:text!important;-webkit-text-fill-color:transparent!important;background-clip:text!important;color:transparent!important;">
                                                            ฿99</div>
                                                    </div>
                                                    <a href="?page=buy&id=264" class="product-buy-btn">
                                                        <i class="fa fa-lock"></i>
                                                        ซื้อเลย
                                                    </a>
                                                </div>
                                                <div class="product-sold-count"><span class="e-anim e-flip">💎</span>
                                                    ขายแล้ว <b>792 ชิ้น</b></div>
                                            </div>
                                        </div>
                                    </div>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    </div>



    <script>
        async function shake_alert(status, result) {
            if (status) {
                if (result.salt == "prize") {
                    /* await GShake(); */
                    Swal.fire({
                        icon: 'success',
                        title: 'สำเร็จ',
                        text: result.message
                    }).then(function () {
                        window.location = "?page=history";
                    });
                } else {
                    /* await GShake(); */
                    Swal.fire({
                        icon: 'error',
                        title: 'เสียใจด้วย',
                        text: result.message
                    });
                }
            } else {
                if (result.salt == "salt") {
                    /* await GShake(); */
                    Swal.fire({
                        icon: 'error',
                        title: 'เสียใจด้วย',
                        text: result.message
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'ผิดพลาด',
                        text: result.message
                    });
                }
            }
        }

        function buybox() {
            var name = $("#shop-btn").attr("data-name");
            var price = $("#shop-btn").attr("data-price");
            var count = $("#b_count").val();
            var formData = new FormData();
            formData.append('id', $("#shop-btn").attr("data-id"));
            formData.append('code', $("#shop-btn").attr("data-code"));
            formData.append('count', count);
            Swal.fire({
                title: 'ยืนยันการสั่งซื้อ?',
                text: name + " " + count + " ชิ้น ราคา " + price * count + " บาท",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'ซื้อเลย',
                cancelButtonText: 'ยกเลิก'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        type: 'POST',
                        url: 'services/buybox.php',
                        data: formData,
                        contentType: false,
                        processData: false,
                        beforeSend: function () {
                            $('#btn_buyid').attr('disabled', 'disabled');
                            $('#btn_buyid').html('<span class="spinner-border spinner-border-sm mr-2" role="status" aria-hidden="true"></span>รอสักครู่...');
                        }
                    }).done(function (res) {
                        console.log(res);
                        var result = res;
                        /* await GShake(); */
                        shake_alert(true, result);
                        console.clear();
                        $('#btn_buyid').html('<i class="fas fa-shopping-cart mr-1"></i>สั่งซื้อสินค้า');
                        $('#btn_buyid').removeAttr('disabled');
                    }).fail(function (jqXHR) {
                        console.log(jqXHR);
                        var res = jqXHR.responseJSON;
                        shake_alert(false, res);
                        $('#btn_buyid').html('<i class="fas fa-shopping-cart mr-1"></i>สั่งซื้อสินค้า');
                        $('#btn_buyid').removeAttr('disabled');
                    });
                }
            });
        }

        function create_devide() {
            var name = $("#shop-btn").attr("data-name");
            var price = $("#shop-btn").attr("data-price");
            var can = $("#shop-btn").attr("data-can");
            var count = $("#b_count").val();
            var formData = new FormData();
            formData.append('id', $("#shop-btn").attr("data-id"));
            formData.append('count', count);
            Swal.fire({
                title: 'ยืนยันการสร้างห้อง?',
                text: name + " " + count + " ชิ้น ราคา " + (price * count) + " บาท (คุณต้องจ่าย " + can + " บาท)",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'ซื้อเลย',
                cancelButtonText: 'ยกเลิก'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        type: 'POST',
                        url: 'services/create_divide.php',
                        data: formData,
                        contentType: false,
                        processData: false,
                        beforeSend: function () {
                            $('#btn_buyid').attr('disabled', 'disabled');
                            $('#btn_buyid').html('<span class="spinner-border spinner-border-sm mr-2" role="status" aria-hidden="true"></span>รอสักครู่...');
                        }
                    }).done(function (res) {
                        console.log(res);
                        var result = res;
                        /* await GShake(); */
                        Swal.fire({
                            icon: 'success',
                            title: 'สำเร็จ',
                            text: result.message
                        }).then(function () {
                            window.location = "?page=my_divide";
                        });
                        console.clear();
                        $('#btn_buyid').html('<i class="fas fa-shopping-cart mr-1"></i>สั่งซื้อสินค้า');
                        $('#btn_buyid').removeAttr('disabled');
                    }).fail(function (jqXHR) {
                        console.log(jqXHR);
                        var res = jqXHR.responseJSON;
                        shake_alert(false, res);
                        $('#btn_buyid').html('<i class="fas fa-shopping-cart mr-1"></i>สั่งซื้อสินค้า');
                        $('#btn_buyid').removeAttr('disabled');
                    });
                }
            });
        }
    </script>
    <script>
        AOS.init();
    </script>






    <script>
        (function () {
            var lastScroll = 0;
            var navbar = document.querySelector('.navbar-modern');
            if (!navbar) return;
            window.addEventListener('scroll', function () {
                var currentScroll = window.pageYOffset || document.documentElement.scrollTop;
                if (currentScroll > 60 && currentScroll > lastScroll) {
                    navbar.classList.add('nav-hidden');
                } else {
                    navbar.classList.remove('nav-hidden');
                }
                lastScroll = currentScroll <= 0 ? 0 : currentScroll;
            }, { passive: true });
        })();
    </script>

    <script>
        (function () {
            var searchInput = document.getElementById('navSearchInput');
            var searchResults = document.getElementById('navSearchResults');
            if (!searchInput || !searchResults) return;

            var searchTimer = null;

            searchInput.addEventListener('input', function () {
                clearTimeout(searchTimer);
                var q = this.value.trim();

                if (q.length < 2) {
                    searchResults.style.display = 'none';
                    searchResults.innerHTML = '';
                    return;
                }

                searchResults.style.display = 'block';
                searchResults.innerHTML = '<div class="search-loading"><i class="fa-solid fa-spinner fa-spin"></i> กำลังค้นหา...</div>';

                searchTimer = setTimeout(function () {
                    $.ajax({
                        url: 'index.php?ajax_search=1',
                        type: 'GET',
                        data: { q: q },
                        dataType: 'json',
                        success: function (data) {
                            if (!data || data.length === 0) {
                                searchResults.innerHTML = '<div class="search-empty"><i class="fa-solid fa-magnifying-glass"></i>ไม่พบสินค้าที่ค้นหา</div>';
                                return;
                            }
                            var html = '';
                            for (var i = 0; i < data.length; i++) {
                                var p = data[i];
                                var stockDot = p.stock > 0 ? '#4ade80' : '#e53e3e';
                                var stockText = p.stock > 0 ? 'พร้อมขาย' : 'สินค้าหมด';
                                var priceHtml = '';
                                if (p.sale && p.sale_price) {
                                    priceHtml = '<span class="search-item-price-old">฿' + p.sale_price + '</span> ';
                                }
                                priceHtml += '<span class="search-item-price">฿' + p.price + '</span>';

                                html += '<a href="?page=buy&id=' + p.id + '" class="search-item">';
                                html += '<img src="' + p.img + '" class="search-item-img" alt="" onerror="this.style.display=\'none\'">';
                                html += '<div class="search-item-info">';
                                html += '<div class="search-item-name">' + p.name + '</div>';
                                html += '<div class="search-item-meta">';
                                html += priceHtml;
                                html += '<span class="search-item-stock"><span class="dot" style="background:' + stockDot + '"></span><span style="color:' + stockDot + '">' + stockText + '</span></span>';
                                html += '</div></div>';
                                html += '<span class="search-item-cat">' + p.c_type + '</span>';
                                html += '</a>';
                            }
                            searchResults.innerHTML = html;
                        },
                        error: function () {
                            searchResults.innerHTML = '<div class="search-empty"><i class="fa-solid fa-exclamation-triangle"></i>เกิดข้อผิดพลาด</div>';
                        }
                    });
                }, 300);
            });

            // ปิด dropdown เมื่อคลิกที่อื่น
            document.addEventListener('click', function (e) {
                if (!searchInput.contains(e.target) && !searchResults.contains(e.target)) {
                    searchResults.style.display = 'none';
                }
            });

            // เปิด dropdown ถ้ามีข้อมูลอยู่แล้ว
            searchInput.addEventListener('focus', function () {
                if (searchResults.innerHTML.trim() !== '' && this.value.trim().length >= 2) {
                    searchResults.style.display = 'block';
                }
            });
        })();
    </script>

    <script>AOS.init();</script>
    <script>
        document.body.style.visibility = 'visible';
        setTimeout(function () { document.body.classList.remove('no-transition'); }, 50);
    </script>
    <script>(function () { function c() { var b = a.contentDocument || a.contentWindow.document; if (b) { var d = b.createElement('script'); d.innerHTML = "window.__CF$cv$params={r:'9f400bc86c1b8799',t:'MTc3NzQ4Mzk0Ng=='};var a=document.createElement('script');a.src='/cdn-cgi/challenge-platform/scripts/jsd/main.js';document.getElementsByTagName('head')[0].appendChild(a);"; b.getElementsByTagName('head')[0].appendChild(d) } } if (document.body) { var a = document.createElement('iframe'); a.height = 1; a.width = 1; a.style.position = 'absolute'; a.style.top = 0; a.style.left = 0; a.style.border = 'none'; a.style.visibility = 'hidden'; document.body.appendChild(a); if ('loading' !== document.readyState) c(); else if (window.addEventListener) document.addEventListener('DOMContentLoaded', c); else { var e = document.onreadystatechange || function () { }; document.onreadystatechange = function (b) { e(b); 'loading' !== document.readyState && (document.onreadystatechange = e, c()) } } } })();</script>
    <script defer
        src="https://static.cloudflareinsights.com/beacon.min.js/v8c78df7c7c0f484497ecbca7046644da1771523124516"
        integrity="sha512-8DS7rgIrAmghBFwoOTujcf6D9rXvH8xm8JQ1Ja01h9QX8EzXldiszufYa4IFfKdLUKTTrnSFXLDkUEOTrZQ8Qg=="
        data-cf-beacon='{"version":"2024.11.0","token":"b76494fe1ac34eba8da75a33a97c6fd0","r":1,"server_timing":{"name":{"cfCacheStatus":true,"cfEdge":true,"cfExtPri":true,"cfL4":true,"cfOrigin":true,"cfSpeedBrain":true},"location_startswith":null}}'
        crossorigin="anonymous"></script>
</body>

</html>
