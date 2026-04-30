    <?php
session_start();
if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
    <html lang="en" style="background:<?= $settings['bg_color'] ?>;">

    <head>
        <meta charset="UTF-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta name="color-scheme" content="dark">
        <meta name="theme-color" content="<?= $settings['bg_color'] ?>">

        <meta property="og:title" content="X Store">
        <meta property="og:type" content="website">
        <meta property="og:url" content="www.xstore.com">
        <meta name="twitter:card" content="summary_large_image">
        <meta property="og:image" content="https://img2.pic.in.th/pic/demo12d5d1b6d3e8a3c56.png">
        <meta property="og:description" content="X Store ร้านขายเงิน M ที่ปลอดภัยที่สุด">

        <title>X Store</title>
        <link rel="shortcut icon" href="https://img1.pic.in.th/images/IMG_7569.png" type="image/png" sizes="16x16">

        <!-- Preconnect to CDNs for faster loading -->
        <link rel="preconnect" href="https://fastly.jsdelivr.net" crossorigin>
        <link rel="preconnect" href="https://cdnjs.cloudflare.com" crossorigin>
        <link rel="dns-prefetch" href="https://kit-pro.fontawesome.com">

        <!-- Critical CSS: dark bg + ปิด transition ตอนโหลด + ซ่อน collapse -->
        <style>
            html, body { background: var(--bg) !important; color: var(--font); }
            .collapse:not(.show) { display: none !important; }
            .navbar { background: var(--nav-bg) !important; }
            body.no-transition * { transition: none !important; animation: none !important; }
        </style>
        <link rel="stylesheet" href="style.css">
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
                <script src="https://www.google.com/recaptcha/api.js" async defer></script>
                <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
        <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
        <!-- Typed.js removed: unused (was commented out) -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@600&family=Kanit&display=swap" rel="stylesheet">

        <div id="snow-js"></div>

        <script src="https://cdn.jsdelivr.net/npm/particles.js@2.0.0/particles.min.js" defer></script>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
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
                cursor: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='26' height='26' viewBox='0 0 26 26'%3E%3Cdefs%3E%3ClinearGradient id='g' x1='0' y1='0' x2='1' y2='1'%3E%3Cstop offset='0%25' stop-color='%23ffffff'/%3E%3Cstop offset='100%25' stop-color='<?= str_replace('#', '%23', $settings['text_secondary']) ?>'/%3E%3C/linearGradient%3E%3C/defs%3E%3Cpath d='M4 1 L4 19 L8.5 14.5 L13.5 22 L16.5 20.5 L11.5 13 L18 12.5 Z' fill='url(%23g)' stroke='<?= str_replace('#', '%23', $settings['primary_color']) ?>' stroke-width='1.2' stroke-linejoin='round'/%3E%3C/svg%3E") 2 1, auto !important;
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
                cursor: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='30' height='30' viewBox='0 0 30 30'%3E%3Cdefs%3E%3ClinearGradient id='g' x1='0' y1='0' x2='1' y2='1'%3E%3Cstop offset='0%25' stop-color='%23ffffff'/%3E%3Cstop offset='100%25' stop-color='<?= str_replace('#', '%23', $settings['secondary_color']) ?>'/%3E%3C/linearGradient%3E%3C/defs%3E%3Cpath d='M5 2 L5 22 L10 17 L15.5 25 L19 23 L13.5 15.5 L21 15 Z' fill='url(%23g)' stroke='<?= str_replace('#', '%23', $settings['primary_color']) ?>' stroke-width='1.4' stroke-linejoin='round'/%3E%3C/svg%3E") 3 1, pointer !important;
            }
        </style>
        <style>
            :root {
                --main: <?= $settings['primary_color'] ?>;
                --main-65: <?= $settings['primary_color'] ?>50;
                --sub: <?= $settings['secondary_color'] ?>;
                --bg: <?= $settings['bg_color'] ?>;
                --nav-bg: <?= $settings['nav_bg'] ?>;
                --card-bg: <?= $settings['card_bg'] ?>;
                --card-border: <?= $settings['card_border'] ?>;
                --font: <?= $settings['text_primary'] ?>;
                --font-sec: <?= $settings['text_secondary'] ?>;
                --icon_color: <?= $settings['primary_color'] ?>;
                --sub-opa-50: <?= $settings['primary_color'] ?>80;
                --sub-opa-25: <?= $settings['primary_color'] ?>;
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
                background-color: var(--bg);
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
                    #000000                ;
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
        <script>
            const theme = {
                primary: '<?= $settings['primary_color'] ?>',
                secondary: '<?= $settings['secondary_color'] ?>',
                bg: '<?= $settings['bg_color'] ?>',
                card: '<?= $settings['card_bg'] ?>',
                text: '<?= $settings['text_primary'] ?>'
            };
            // Override Swal.fire to use theme colors automatically
            const originalSwal = Swal.fire;
            Swal.fire = function(args) {
                if (typeof args === 'object' && !args.nodeType) {
                    args.background = args.background || theme.bg;
                    args.color = args.color || theme.text;
                    args.confirmButtonColor = args.confirmButtonColor || theme.primary;
                }
                return originalSwal.call(Swal, args);
            };
        </script>
    </head>

    
    <body>
        <!-- <div id="snow" count="50"></div> -->
        <nav class="navbar navbar-expand-lg navbar-versx sticky-top">
            <div class="container-fluid versx-navbar-container">

                <!-- Logo / Brand -->
                <a class="navbar-brand versx-brand" href="index.php">
                    <img src="https://img1.pic.in.th/images/IMG_7569.png" alt="Logo" class="versx-logo">
                    <span class="versx-brand-name">X Store</span>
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
                                <a class="nav-link versx-nav-link " href="index.php">
                                    <i class="fa-solid fa-house"></i>
                                    <span>หน้าแรก</span>
                                </a>
                            </li>




                        
                    </ul>

                    <!-- Right Side -->
                                        <!-- Guest: Auth Buttons -->
                    <div class="versx-nav-right versx-auth-right">
                        <a class="nav-auth-btn nav-auth-login " href="login.php">เข้าสู่ระบบ</a>
                        <a class="nav-auth-btn nav-auth-register active" href="register.php">สมัครสมาชิก</a>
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
                transition: all 0.3s cubic-bezier(.4,0,.2,1);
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
            .nav-search-results::-webkit-scrollbar { width: 3px; }
            .nav-search-results::-webkit-scrollbar-thumb { background: rgba(56,189,248,0.3); border-radius: 3px; }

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
                border: 1px solid rgba(255,255,255,0.08);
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
                color: rgba(255,255,255,0.35);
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
                color: rgba(56,189,248,0.7);
                background: rgba(56,189,248,0.08);
                padding: 1px 6px;
                border-radius: 4px;
            }
            .search-empty {
                text-align: center;
                padding: 20px 10px;
                color: rgba(255,255,255,0.4);
                font-size: 12.5px;
            }
            .search-empty i {
                display: block;
                font-size: 22px;
                margin-bottom: 6px;
                color: rgba(56,189,248,0.3);
            }
            .search-loading {
                text-align: center;
                padding: 16px;
                color: rgba(255,255,255,0.4);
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
                background: linear-gradient(45deg, #38bdf8, #0ea5e9);
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 14px;
                color: #fff;
                margin-right: -4px;
                border: 2px solid rgba(255, 255, 255, 0.2);
            }

            /* ===== AUTH BUTTONS — MINIMAL ===== */
            .versx-nav-center.nav-auth-only { gap: 0; }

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
                background: rgba(2, 132, 199, 0.15);
                border: none !important;
                color: #7dd3fc !important;
            }
            .nav-auth-register:hover {
                background: rgba(2, 132, 199, 0.25);
                color: #bae6fd !important;
            }
            .nav-auth-register.active {
                background: rgba(2, 132, 199, 0.2);
                color: #bae6fd !important;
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

            .ud-info { flex: 1; }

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
                box-shadow: 0 20px 50px rgba(0,0,0,0.6), 0 0 80px rgba(99, 102, 241, 0.04) !important;
                padding: 2.2em 2em 1.8em !important;
                position: relative !important;
                overflow: hidden !important;
            }

            /* Shimmer line on top of popup */
            div:where(.swal2-container) div:where(.swal2-popup)::before {
                content: '' !important;
                position: absolute !important;
                top: 0 !important; left: 0 !important; right: 0 !important;
                height: 3px !important;
                background: linear-gradient(90deg, transparent, #0284c7, #38bdf8, #7dd3fc, #38bdf8, #0284c7, transparent) !important;
                animation: swalShimmer 4s ease infinite !important;
                background-size: 200% 100% !important;
                display: block !important;
            }
            @keyframes swalShimmer {
                0%, 100% { background-position: 0% 50%; }
                50% { background-position: 100% 50%; }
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
                background: rgba(239,68,68,0.08) !important;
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
                box-shadow: 0 10px 40px rgba(0,0,0,0.5), 0 0 60px rgba(99, 102, 241, 0.04) !important;
                padding: 0.8em 1.2em !important;
                overflow: hidden !important;
                position: relative !important;
                min-width: 280px !important;
            }
            /* Shimmer top line */
            .swal2-container.toast-premium .swal2-popup.swal2-toast::before {
                content: '' !important;
                position: absolute !important;
                top: 0 !important; left: 0 !important; right: 0 !important;
                height: 2px !important;
                background: linear-gradient(90deg, transparent, #0284c7, #38bdf8, #7dd3fc, #38bdf8, #0284c7, transparent) !important;
                animation: swalShimmer 4s ease infinite !important;
                background-size: 200% 100% !important;
                display: block !important;
            }
            /* Colored left accent bar */
            .swal2-container.toast-premium .swal2-popup.swal2-toast::after {
                content: '' !important;
                position: absolute !important;
                top: 4px !important; bottom: 4px !important; left: 0 !important;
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
                bottom: 0 !important; left: 0 !important; right: 0 !important;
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

            function showDrop(el) { if(el) { el.style.display='block'; el.classList.add('active'); } }
            function hideDrop(el) { if(el) { el.classList.remove('active'); el.style.display='none'; } }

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
    @import url('https://fonts.googleapis.com/css2?family=Prompt:wght@300;400;500;600;700&display=swap');

    body {
        background: #0c0a10 !important;
        background-image:
            radial-gradient(ellipse at 30% 0%, rgba(255,255,255,0.015) 0%, transparent 55%),
            radial-gradient(ellipse at 70% 100%, rgba(255,255,255,0.01) 0%, transparent 55%) !important;
        background-attachment: fixed !important;
    }

    .register-page {
        min-height: 85vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 2rem;
        font-family: 'Prompt', system-ui, sans-serif;
        position: relative;
    }

    .register-card {
        width: 100%;
        max-width: 440px;
        text-align: center;
        background: linear-gradient(180deg, #151518 0%, #111114 100%);
        border: 1px solid rgba(255, 255, 255, 0.06);
        border-radius: 18px;
        padding: 2.5rem 2.5rem 2rem;
        position: relative;
        z-index: 1;
        box-shadow: 0 4px 30px rgba(0, 0, 0, 0.5);
        overflow: hidden;
    }

    /* Subtle top accent line — warm silver shimmer */
    .register-card::before {
        content: '';
        position: absolute;
        top: 0; left: 0; right: 0;
        height: 2px;
        background: linear-gradient(90deg, transparent 0%, rgba(255,255,255,0.08) 20%, rgba(255,255,255,0.18) 50%, rgba(255,255,255,0.08) 80%, transparent 100%);
        animation: regShimmer 5s ease infinite;
        background-size: 200% 100%;
    }
    @keyframes regShimmer {
        0%, 100% { background-position: -100% 50%; }
        50% { background-position: 100% 50%; }
    }

    /* Logo */
    .reg-logo {
        width: 64px;
        height: 64px;
        margin: 0 auto 1.25rem;
        border-radius: 16px;
        overflow: hidden;
        border: 1px solid rgba(255, 255, 255, 0.08);
    }

    .reg-logo img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    /* Heading */
    .reg-heading {
        font-size: 1.5rem;
        font-weight: 600;
        color: #e8e8ec;
        margin-bottom: 0.3rem;
    }

    .reg-subheading {
        color: rgba(255, 255, 255, 0.25);
        font-size: 0.82rem;
        margin-bottom: 2rem;
    }

    /* Form */
    .rf-group {
        margin-bottom: 1.1rem;
        text-align: left;
    }

    .rf-label {
        display: block;
        margin-bottom: 0.4rem;
        color: rgba(255,255,255,0.35);
        font-size: 0.8rem;
        font-weight: 400;
    }

    .rf-input-wrap {
        position: relative;
    }

    .rf-input {
        width: 100%;
        padding: 0.75rem 1rem;
        background: rgba(255, 255, 255, 0.04);
        border: 1px solid rgba(255, 255, 255, 0.08);
        border-radius: 12px;
        font-size: 0.9rem;
        font-family: inherit;
        color: #e8e8ec;
        outline: none;
        transition: all 0.25s ease;
    }

    .rf-input::placeholder {
        color: rgba(255,255,255,0.15);
    }

    .rf-input:focus {
        border-color: rgba(255, 255, 255, 0.18);
        background: rgba(255, 255, 255, 0.06);
        box-shadow: 0 0 0 3px rgba(255, 255, 255, 0.02);
    }

    .rf-toggle-pw {
        position: absolute;
        right: 12px;
        top: 50%;
        transform: translateY(-50%);
        background: none;
        border: none;
        color: rgba(255, 255, 255, 0.2);
        cursor: pointer;
        padding: 4px;
        transition: color 0.2s;
    }

    .rf-toggle-pw:hover {
        color: rgba(255, 255, 255, 0.45);
    }

    /* Password Strength */
    .rf-strength {
        display: flex;
        gap: 4px;
        margin-top: 6px;
    }

    .rf-str-bar {
        flex: 1;
        height: 3px;
        border-radius: 2px;
        background: rgba(255, 255, 255, 0.06);
        transition: all 0.3s;
    }

    .rf-str-bar.active.weak { background: #ef4444; }
    .rf-str-bar.active.medium { background: #f59e0b; }
    .rf-str-bar.active.strong { background: #10b981; }

    .rf-str-text {
        font-size: 0.7rem;
        margin-top: 3px;
        color: rgba(255,255,255,0.4);
        text-align: left;
    }

    /* Captcha */
    .rf-captcha {
        display: flex;
        justify-content: center;
        margin: 0.75rem 0 1.25rem;
    }

    /* Button */
    .rf-btn {
        width: 100%;
        padding: 0.8rem;
        background: rgba(255, 255, 255, 0.08);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 12px;
        color: #e8e8ec;
        font-size: 0.9rem;
        font-weight: 500;
        font-family: inherit;
        cursor: pointer;
        transition: all 0.25s ease;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
    }

    .rf-btn:hover:not(:disabled) {
        background: rgba(255, 255, 255, 0.12);
        border-color: rgba(255, 255, 255, 0.15);
        transform: translateY(-1px);
    }

    .rf-btn:active:not(:disabled) {
        transform: translateY(0);
    }

    .rf-btn:disabled {
        opacity: 0.5;
        cursor: not-allowed;
    }

    /* Divider */
    .rf-divider {
        display: flex;
        align-items: center;
        margin: 1.25rem 0;
        gap: 0.75rem;
    }

    .rf-divider::before,
    .rf-divider::after {
        content: '';
        flex: 1;
        height: 1px;
        background: rgba(255, 255, 255, 0.06);
    }

    .rf-divider span {
        color: rgba(255,255,255,0.2);
        font-size: 0.75rem;
    }

    /* Links */
    .rf-links {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 0.5rem;
    }

    .rf-links span {
        font-size: 0.82rem;
        color: rgba(255,255,255,0.3);
    }

    .rf-links a {
        color: rgba(255, 255, 255, 0.55);
        text-decoration: none;
        font-weight: 500;
        transition: color 0.2s;
    }

    .rf-links a:hover {
        color: rgba(255, 255, 255, 0.8);
        text-decoration: underline;
    }

    .rf-back {
        font-size: 0.78rem;
        display: flex;
        align-items: center;
        gap: 0.35rem;
    }

    .rf-back a {
        color: rgba(255,255,255,0.25) !important;
        font-weight: 400 !important;
    }

    .rf-back a:hover {
        color: rgba(255,255,255,0.5) !important;
        text-decoration: none !important;
    }

    /* Responsive */
    @media (max-width: 480px) {
        .register-page { padding: 1rem; }
        .register-card {
            padding: 2rem 1.5rem 1.5rem;
            border-radius: 16px;
        }
    }
</style>

<div class="register-page">
    <div class="register-card" data-aos="fade-up" data-aos-duration="500">

        <!-- Logo -->
        <div class="reg-logo" data-aos="zoom-in" data-aos-delay="100">
            <img src="https://img1.pic.in.th/images/IMG_7569.png" alt="Logo">
        </div>

        <!-- Title -->
        <h2 class="reg-heading" data-aos="fade-up" data-aos-delay="150">สมัครสมาชิก</h2>
        <p class="reg-subheading" data-aos="fade-up" data-aos-delay="200">สร้างบัญชีเพื่อเริ่มต้นใช้งาน</p>

        <!-- Form -->
        <div data-aos="fade-up" data-aos-delay="250">
            <div class="rf-group">
                <label class="rf-label">ชื่อผู้ใช้</label>
                <div class="rf-input-wrap">
                    <input type="text" id="user" class="rf-input" placeholder="กรอกชื่อผู้ใช้ที่ต้องการ">
                </div>
            </div>

            <div class="rf-group">
                <label class="rf-label">รหัสผ่าน</label>
                <div class="rf-input-wrap">
                    <input type="password" id="pass" class="rf-input" placeholder="กรอกรหัสผ่าน"
                        oninput="checkPasswordStrength(this.value)">
                    <button type="button" class="rf-toggle-pw" onclick="togglePassword('pass', this)">
                        <i class="fas fa-eye"></i>
                    </button>
                </div>
                <div class="rf-strength" id="password-strength">
                    <div class="rf-str-bar"></div>
                    <div class="rf-str-bar"></div>
                    <div class="rf-str-bar"></div>
                    <div class="rf-str-bar"></div>
                </div>
                <div class="rf-str-text" id="strength-text"></div>
            </div>

            <div class="rf-group">
                <label class="rf-label">ยืนยันรหัสผ่าน</label>
                <div class="rf-input-wrap">
                    <input type="password" id="pass2" class="rf-input" placeholder="กรอกรหัสผ่านอีกครั้ง">
                    <button type="button" class="rf-toggle-pw" onclick="togglePassword('pass2', this)">
                        <i class="fas fa-eye"></i>
                    </button>
                </div>
            </div>

            <div class="rf-captcha">
                <div id="captcha" class="cf-turnstile" data-sitekey="0x4AAAAAAAHloNCBDFBETKy5" data-theme="dark"
                    data-callback="onloadTurnstileCallback"></div>
            </div>

            <button class="rf-btn" id="btn_regis">สมัครสมาชิก</button>

            <div class="rf-divider"><span>หรือ</span></div>

            <div class="rf-links">
                <span>มีบัญชีอยู่แล้ว? <a href="login.php">เข้าสู่ระบบ</a></span>
                <div class="rf-back">
                    <i class="fas fa-chevron-left" style="font-size:0.55rem; color:rgba(255,255,255,0.25);"></i>
                    <a href="index.php">กลับหน้าหลัก</a>
                </div>
            </div>
        </div>

    </div>
</div>

<script type="text/javascript">
    // Toggle password visibility
    function togglePassword(inputId, btn) {
        const input = document.getElementById(inputId);
        const icon = btn.querySelector('i');
        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        }
    }

    // Password strength checker
    function checkPasswordStrength(password) {
        const bars = document.querySelectorAll('.rf-str-bar');
        const strengthText = document.getElementById('strength-text');

        let strength = 0;

        if (password.length >= 6) strength++;
        if (password.length >= 10) strength++;
        if (/[A-Z]/.test(password) && /[a-z]/.test(password)) strength++;
        if (/[0-9]/.test(password)) strength++;
        if (/[^A-Za-z0-9]/.test(password)) strength++;

        bars.forEach(bar => {
            bar.classList.remove('active', 'weak', 'medium', 'strong');
        });

        let strengthClass = '';
        let text = '';

        if (password.length === 0) {
            text = '';
        } else if (strength <= 2) {
            strengthClass = 'weak';
            text = 'รหัสผ่านอ่อน';
        } else if (strength <= 3) {
            strengthClass = 'medium';
            text = 'รหัสผ่านปานกลาง';
        } else {
            strengthClass = 'strong';
            text = 'รหัสผ่านแข็งแรง';
        }

        for (let i = 0; i < Math.min(strength, 4); i++) {
            bars[i].classList.add('active', strengthClass);
        }

        strengthText.textContent = text;
        strengthText.style.color = strengthClass === 'weak' ? '#ef4444' :
            strengthClass === 'medium' ? '#f59e0b' :
                strengthClass === 'strong' ? '#10b981' : '';
    }

    $(document).keydown(function (e) {
        if (e.key === 'Enter' || e.keyCode === 13) {
            e.preventDefault();
            $("#btn_regis").click();
        }
    });

    $("#btn_regis").click(function (e) {
        e.preventDefault();

        let user = $("#user").val();
        let pass = $("#pass").val();
        let pass2 = $("#pass2").val();

        if (!user || !pass || !pass2) {
            Swal.fire({
                icon: 'warning',
                title: 'แจ้งเตือน',
                text: 'กรุณากรอกข้อมูลให้ครบถ้วน',
                confirmButtonColor: '#475569',
                background: '#131320',
                color: '#fff'
            });
            return;
        }

        if (pass !== pass2) {
            Swal.fire({
                icon: 'error',
                title: 'ผิดพลาด',
                text: 'รหัสผ่านไม่ตรงกัน',
                confirmButtonColor: '#475569',
                background: '#131320',
                color: '#fff'
            });
            return;
        }

        if (pass.length < 6) {
            Swal.fire({
                icon: 'warning',
                title: 'แจ้งเตือน',
                text: 'รหัสผ่านต้องมีอย่างน้อย 6 ตัวอักษร',
                confirmButtonColor: '#475569',
                background: '#131320',
                color: '#fff'
            });
            return;
        }

        var formData = new FormData();
        formData.append('user', user);
        formData.append('pass', pass);
        formData.append('pass2', pass2);

        // Add loading state
        let btn = $('#btn_regis');
        let originalText = btn.html();
        btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> กำลังสร้างบัญชี...');

        $.ajax({
            type: 'POST',
            url: 'services/register.php',
            data: formData,
            contentType: false,
            processData: false,
        }).done(function (res) {
            result = res;
            console.log(result);

            if (res.status == "success") {
                window.location = "index.php";
            }
            if (res.status == "fail") {
                Swal.fire({
                    icon: 'error',
                    title: 'ผิดพลาด',
                    text: result.message,
                    confirmButtonColor: '#475569',
                    background: '#131320',
                    color: '#fff'
                });
                btn.prop('disabled', false).html(originalText);
            }
        }).fail(function (jqXHR) {
            console.log(jqXHR);
            Swal.fire({
                icon: 'error',
                title: 'เกิดข้อผิดพลาด',
                text: 'ไม่สามารถเชื่อมต่อกับเซิร์ฟเวอร์ได้',
                confirmButtonColor: '#475569',
                background: '#131320',
                color: '#fff'
            });
            btn.prop('disabled', false).html(originalText);
        });
    });
</script>        </div>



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
    (function() {
        var searchInput = document.getElementById('navSearchInput');
        var searchResults = document.getElementById('navSearchResults');
        if (!searchInput || !searchResults) return;

        var searchTimer = null;

        searchInput.addEventListener('input', function() {
            clearTimeout(searchTimer);
            var q = this.value.trim();

            if (q.length < 2) {
                searchResults.style.display = 'none';
                searchResults.innerHTML = '';
                return;
            }

            searchResults.style.display = 'block';
            searchResults.innerHTML = '<div class="search-loading"><i class="fa-solid fa-spinner fa-spin"></i> กำลังค้นหา...</div>';

            searchTimer = setTimeout(function() {
                $.ajax({
                    url: 'index.php?ajax_search=1',
                    type: 'GET',
                    data: { q: q },
                    dataType: 'json',
                    success: function(data) {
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
                    error: function() {
                        searchResults.innerHTML = '<div class="search-empty"><i class="fa-solid fa-exclamation-triangle"></i>เกิดข้อผิดพลาด</div>';
                    }
                });
            }, 300);
        });

        // ปิด dropdown เมื่อคลิกที่อื่น
        document.addEventListener('click', function(e) {
            if (!searchInput.contains(e.target) && !searchResults.contains(e.target)) {
                searchResults.style.display = 'none';
            }
        });

        // เปิด dropdown ถ้ามีข้อมูลอยู่แล้ว
        searchInput.addEventListener('focus', function() {
            if (searchResults.innerHTML.trim() !== '' && this.value.trim().length >= 2) {
                searchResults.style.display = 'block';
            }
        });
    })();
    </script>

<script>AOS.init();</script>
<script>
    document.body.style.visibility='visible';
    setTimeout(function(){ document.body.classList.remove('no-transition'); }, 50);
</script>
<script defer src="https://static.cloudflareinsights.com/beacon.min.js/v8c78df7c7c0f484497ecbca7046644da1771523124516" integrity="sha512-8DS7rgIrAmghBFwoOTujcf6D9rXvH8xm8JQ1Ja01h9QX8EzXldiszufYa4IFfKdLUKTTrnSFXLDkUEOTrZQ8Qg==" data-cf-beacon='{"version":"2024.11.0","token":"b76494fe1ac34eba8da75a33a97c6fd0","r":1,"server_timing":{"name":{"cfCacheStatus":true,"cfEdge":true,"cfExtPri":true,"cfL4":true,"cfOrigin":true,"cfSpeedBrain":true},"location_startswith":null}}' crossorigin="anonymous"></script>
<script>(function(){function c(){var b=a.contentDocument||a.contentWindow.document;if(b){var d=b.createElement('script');d.innerHTML="window.__CF$cv$params={r:'9f3ee48e5ba5cdf5',t:'MTc3NzQ3MTg1Mw=='};var a=document.createElement('script');a.src='/cdn-cgi/challenge-platform/scripts/jsd/main.js';document.getElementsByTagName('head')[0].appendChild(a);";b.getElementsByTagName('head')[0].appendChild(d)}}if(document.body){var a=document.createElement('iframe');a.height=1;a.width=1;a.style.position='absolute';a.style.top=0;a.style.left=0;a.style.border='none';a.style.visibility='hidden';document.body.appendChild(a);if('loading'!==document.readyState)c();else if(window.addEventListener)document.addEventListener('DOMContentLoaded',c);else{var e=document.onreadystatechange||function(){};document.onreadystatechange=function(b){e(b);'loading'!==document.readyState&&(document.onreadystatechange=e,c())}}}})();</script></body>

</html>
