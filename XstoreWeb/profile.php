<?php
session_start();
require_once 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$uid = (int)$_SESSION['user_id'];
$stmt = $conn->prepare("SELECT id, username, email, role, balance, created_at FROM users WHERE id = ?");
$stmt->execute([$uid]);
$user = $stmt->fetch();

// ลอง fetch discord_id ด้วย (ถ้ามีคอลัมน์)
$discord_id = '';
try {
    $d = $conn->prepare("SELECT discord_id FROM users WHERE id = ?");
    $d->execute([$uid]);
    $dr = $d->fetch();
    $discord_id = $dr['discord_id'] ?? '';
} catch (PDOException $e) { /* คอลัมน์ยังไม่มี */ }
?>
<!DOCTYPE html>
<html lang="th" style="background:<?= $settings['bg_color'] ?>;">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>โปรไฟล์ - <?= htmlspecialchars($settings['site_name']) ?></title>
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

        /* Persistent Navbar Versx */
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

        .dropdown-menu-dark {
            background: rgba(10, 10, 18, 0.95);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255,255,255,0.06);
        }
        
        .versx-nav-right { display: flex; align-items: center; gap: 12px; margin-left: auto; }
        .versx-balance {
            display: flex; align-items: center; gap: 6px; background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.08); border-radius: 8px; padding: 7px 14px;
            font-size: 13px; color: #fff;
        }
        .nav-auth-btn { padding: 7px 18px; border-radius: 6px; font-weight: 500; font-size: 13px; text-decoration: none !important; }
        .nav-auth-login { color: #ef4444 !important; }

        /* Profile Styles */
        .card-glass {
            background: rgba(255,255,255,0.05);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 20px;
        }
        .avatar-ring {
            width: 100px; height: 100px; border-radius: 50%;
            background: linear-gradient(135deg, var(--main), var(--sub));
            display: flex; align-items: center; justify-content: center;
            font-size: 2.5rem; font-weight: 700; color: #fff;
            box-shadow: 0 0 30px rgba(56,189,248,0.4);
            margin: 0 auto 1rem;
        }
        .stat-card {
            background: rgba(255,255,255,0.04);
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 16px; padding: 1.2rem; text-align: center;
        }
        .stat-value { font-size: 1.6rem; font-weight: 700; color: var(--main); }
        .form-control, .form-select, .input-group-text {
            background: rgba(255,255,255,0.06) !important;
            border: 1px solid rgba(255,255,255,0.12) !important;
            color: #fff !important; border-radius: 10px;
        }
        .form-control:focus { box-shadow: 0 0 0 3px rgba(56,189,248,0.3) !important; border-color: var(--main) !important; }
        .btn-main { background: linear-gradient(90deg, var(--main), var(--sub)); border: none; color: #fff; border-radius: 10px; padding: 12px; font-weight: 600; }
        .section-title { font-size: 1.1rem; font-weight: 600; color: var(--main); margin-bottom: 1.2rem; display: flex; align-items: center; gap: .6rem; }
        .discord-badge {
            display: inline-flex; align-items: center; gap: .5rem;
            background: #5865F2; border-radius: 10px; padding: .4rem 1rem;
            font-weight: 600; color: #fff; font-size: .9rem;
        }
        .tab-btn { background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.1); color: #aaa; border-radius: 12px; padding: .6rem 1.4rem; cursor: pointer; transition: all .3s; }
        .tab-btn.active, .tab-btn:hover { background: var(--main); color: #fff; border-color: var(--main); }
        .alert-info-dark { background: rgba(56,189,248,.1); border: 1px solid rgba(56,189,248,.3); border-radius: 12px; color: #7dd3fc; padding: .8rem 1rem; font-size: .88rem; }
    </style>
</head>
<body>
<!-- NAVBAR PERSX (Persistent) -->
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
            <ul class="navbar-nav versx-nav-center nav-auth-only">
                <li class="nav-item"><a class="versx-nav-link" href="index.php"><i class="fa-solid fa-house"></i> หน้าแรก</a></li>
                <li class="nav-item"><a class="versx-nav-link" href="shop.php"><i class="fa-solid fa-layer-group"></i> หมวดหมู่</a></li>
                <li class="nav-item"><a class="versx-nav-link" href="topup.php"><i class="fa-solid fa-wallet"></i> เติมเงิน</a></li>
                <li class="nav-item"><a class="versx-nav-link" href="history.php"><i class="fa-solid fa-clock-rotate-left"></i> ประวัติการซื้อ</a></li>
                <li class="nav-item dropdown">
                    <a class="versx-nav-link active dropdown-toggle" href="#" id="moreMenu" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="fa-solid fa-ellipsis"></i> ฟังก์ชันเพิ่มเติม
                    </a>
                    <ul class="dropdown-menu dropdown-menu-dark" aria-labelledby="moreMenu">
                        <li><a class="dropdown-item text-white" href="profile.php" onclick="switchTab('profile', document.querySelectorAll('.tab-btn')[0])"><i class="fa-solid fa-user me-2" style="color:var(--main);"></i>โปรไฟล์ส่วนตัว</a></li>
                        <li><a class="dropdown-item text-white" href="#" onclick="switchTab('settings', document.querySelectorAll('.tab-btn')[1])"><i class="fa-solid fa-gear me-2" style="color:var(--main);"></i>ตั้งค่าบัญชี</a></li>
                    </ul>
                </li>
            </ul>
            <div class="versx-nav-right">
                <?php if($_SESSION['role'] === 'admin'): ?>
                    <a class="nav-auth-btn" href="managestore.php" style="background:#ef4444; color:#fff !important;">ระบบหลังบ้าน</a>
                <?php endif; ?>
                <div class="versx-balance">
                    <i class="fa-solid fa-coins text-warning"></i> <span>฿ <?= number_format($user['balance'], 2) ?></span>
                </div>
                <a class="nav-auth-btn nav-auth-login" href="services/logout.php">ออกจากระบบ</a>
            </div>
        </div>
    </div>
</nav>

<div class="container py-5" style="max-width:960px;">

    <!-- TAB SWITCH -->
    <div class="d-flex gap-2 mb-4 flex-wrap">
        <button class="tab-btn active" onclick="switchTab('profile', this)"><i class="fa-solid fa-user me-1"></i>โปรไฟล์</button>
        <button class="tab-btn" onclick="switchTab('settings', this)"><i class="fa-solid fa-gear me-1"></i>ตั้งค่าบัญชี</button>
    </div>

    <!-- ═══════════════════════════════ TAB: PROFILE ═══════════════════════════════ -->
    <div id="tab-profile">
        <div class="row g-4">

            <!-- Profile Card -->
            <div class="col-md-4">
                <div class="card-glass p-4 text-center h-100">
                    <div class="avatar-ring"><?= strtoupper(substr($user['username'],0,1)) ?></div>
                    <h4 class="mb-1"><?= htmlspecialchars($user['username']) ?></h4>
                    <p class="text-muted mb-2" style="font-size:.9rem;"><?= htmlspecialchars($user['email']) ?></p>
                    <?php if($user['role'] === 'admin'): ?>
                        <span class="role-badge" style="background:var(--main);color:#fff;"><i class="fa-solid fa-shield-halved me-1"></i>Admin</span>
                    <?php else: ?>
                        <span class="role-badge bg-secondary"><i class="fa-solid fa-user me-1"></i>Member</span>
                    <?php endif; ?>
                    <hr class="my-3">
                    <small class="text-muted">สมาชิกตั้งแต่<br><?= date('d M Y', strtotime($user['created_at'])) ?></small>
                </div>
            </div>

            <!-- Stats & Discord -->
            <div class="col-md-8 d-flex flex-column gap-4">

                <!-- Balance -->
                <div class="card-glass p-4">
                    <div class="section-title"><i class="fa-solid fa-wallet"></i> ยอดเงินคงเหลือ</div>
                    <div class="row g-3">
                        <div class="col-6">
                            <div class="stat-card">
                                <div class="stat-value">฿<?= number_format($user['balance'], 2) ?></div>
                                <small class="text-muted">ยอดเงินในกระเป๋า</small>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="stat-card">
                                <div class="stat-value" style="color:#ffc107;"><?= $user['role'] === 'admin' ? '∞' : '—' ?></div>
                                <small class="text-muted">สิทธิ์การซื้อ</small>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Discord Status -->
                <div class="card-glass p-4">
                    <div class="section-title"><i class="fa-brands fa-discord"></i> Discord Account</div>
                    <?php if($discord_id): ?>
                        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                            <div class="discord-badge"><i class="fa-brands fa-discord"></i> <?= htmlspecialchars($discord_id) ?></div>
                            <span class="badge bg-success"><i class="fa-solid fa-circle-check me-1"></i>เชื่อมต่อแล้ว</span>
                        </div>
                        <div class="mt-3">
                            <button class="btn btn-sm btn-outline-danger rounded-pill" onclick="switchTab('settings', document.querySelectorAll('.tab-btn')[1])">
                                <i class="fa-solid fa-link-slash me-1"></i>จัดการการเชื่อม
                            </button>
                        </div>
                    <?php else: ?>
                        <div class="alert-info-dark mb-3"><i class="fa-solid fa-circle-info me-2"></i>ยังไม่ได้เชื่อมต่อ Discord Account</div>
                        <button class="btn btn-main" onclick="switchTab('settings', document.querySelectorAll('.tab-btn')[1])">
                            <i class="fa-brands fa-discord me-2"></i>เชื่อม Discord ตอนนี้
                        </button>
                    <?php endif; ?>
                </div>

            </div>
        </div>
    </div>

    <!-- ═══════════════════════════════ TAB: SETTINGS ═══════════════════════════════ -->
    <div id="tab-settings" style="display:none;">
        <div class="row g-4">

            <!-- Change Password -->
            <div class="col-md-6">
                <div class="card-glass p-4 h-100">
                    <div class="section-title"><i class="fa-solid fa-lock"></i> เปลี่ยนรหัสผ่าน</div>
                    <div class="mb-3">
                        <label class="form-label text-muted small">รหัสผ่านปัจจุบัน</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fa-solid fa-key"></i></span>
                            <input type="password" id="currentPw" class="form-control" placeholder="รหัสผ่านเดิม">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-muted small">รหัสผ่านใหม่</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fa-solid fa-lock-open"></i></span>
                            <input type="password" id="newPw" class="form-control" placeholder="อย่างน้อย 6 ตัวอักษร">
                        </div>
                    </div>
                    <div class="mb-4">
                        <label class="form-label text-muted small">ยืนยันรหัสผ่านใหม่</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fa-solid fa-check"></i></span>
                            <input type="password" id="confirmPw" class="form-control" placeholder="พิมพ์รหัสผ่านใหม่อีกครั้ง">
                        </div>
                    </div>
                    <button class="btn btn-main w-100" onclick="changePassword()">
                        <i class="fa-solid fa-save me-2"></i>บันทึกรหัสผ่านใหม่
                    </button>
                </div>
            </div>

            <!-- Discord Linking -->
            <div class="col-md-6">
                <div class="card-glass p-4 h-100">
                    <div class="section-title"><i class="fa-brands fa-discord"></i> เชื่อม Discord Account</div>

                    <div class="alert-info-dark mb-4">
                        <p class="mb-1"><strong>วิธีหา Discord ID ของคุณ:</strong></p>
                        <ol class="mb-0 ps-3" style="font-size:.85rem;">
                            <li>เปิด Discord → ตั้งค่า (Settings)</li>
                            <li>ไปที่ "Advanced" → เปิด "Developer Mode"</li>
                            <li>คลิกขวาที่ชื่อตัวเอง → "Copy User ID"</li>
                        </ol>
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-muted small">Discord User ID (ตัวเลข 17-20 หลัก)</label>
                        <div class="input-group">
                            <span class="input-group-text" style="background:#5865F2;border:0;"><i class="fa-brands fa-discord text-white"></i></span>
                            <input type="text" id="discordId" class="form-control" placeholder="เช่น 123456789012345678"
                                value="<?= htmlspecialchars($discord_id) ?>">
                        </div>
                    </div>

                    <div class="d-grid gap-2">
                        <button class="btn btn-main" onclick="saveDiscord()">
                            <i class="fa-solid fa-link me-2"></i>บันทึกการเชื่อม Discord
                        </button>
                        <?php if($discord_id): ?>
                        <button class="btn btn-outline-danger rounded-pill" onclick="unlinkDiscord()">
                            <i class="fa-solid fa-link-slash me-2"></i>ยกเลิกการเชื่อม
                        </button>
                        <?php endif; ?>
                    </div>

                    <div id="discordStatus" class="mt-3"></div>
                </div>
            </div>

        </div>
    </div>

</div>

<script>
    const theme = {
        primary: '<?= $settings['primary_color'] ?>',
        bg:      '<?= $settings['bg_color'] ?>',
        text:    '<?= $settings['text_primary'] ?>'
    };
    const originalSwal = Swal.fire;
    Swal.fire = function(args) {
        if (typeof args === 'object' && !args.nodeType) {
            args.background         = args.background         || theme.bg;
            args.color              = args.color              || theme.text;
            args.confirmButtonColor = args.confirmButtonColor || theme.primary;
        }
        return originalSwal.call(Swal, args);
    };

    function switchTab(tab, btn) {
        document.getElementById('tab-profile').style.display  = tab === 'profile'  ? '' : 'none';
        document.getElementById('tab-settings').style.display = tab === 'settings' ? '' : 'none';
        document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
    }

    // Auto-switch tab from localStorage (เมื่อมาจากลิงก์ "ตั้งค่าบัญชี")
    window.addEventListener('DOMContentLoaded', function() {
        const savedTab = localStorage.getItem('profileTab');
        if (savedTab === 'settings') {
            localStorage.removeItem('profileTab');
            switchTab('settings', document.querySelectorAll('.tab-btn')[1]);
        }
    });

    function changePassword() {
        const current = $('#currentPw').val();
        const newPw   = $('#newPw').val();
        const confirm = $('#confirmPw').val();
        if (!current || !newPw || !confirm) { Swal.fire('แจ้งเตือน', 'กรุณากรอกข้อมูลให้ครบ', 'warning'); return; }
        if (newPw !== confirm)               { Swal.fire('ผิดพลาด', 'รหัสผ่านใหม่ไม่ตรงกัน', 'error');    return; }
        if (newPw.length < 6)               { Swal.fire('ผิดพลาด', 'รหัสผ่านต้องอย่างน้อย 6 ตัว', 'error'); return; }

        $.post('services/update_profile.php', {
            action: 'change_password', current_password: current,
            new_password: newPw, confirm_password: confirm
        }, function(res) {
            if (res.status === 'success') {
                Swal.fire('สำเร็จ!', res.message, 'success');
                $('#currentPw, #newPw, #confirmPw').val('');
            } else {
                Swal.fire('ผิดพลาด', res.message, 'error');
            }
        }, 'json');
    }

    function saveDiscord() {
        const id = $('#discordId').val().trim();
        $.post('services/update_profile.php', { action: 'save_discord', discord_id: id }, function(res) {
            if (res.status === 'success') {
                Swal.fire('สำเร็จ!', res.message, 'success').then(() => location.reload());
            } else {
                Swal.fire('ผิดพลาด', res.message, 'error');
            }
        }, 'json');
    }

    function unlinkDiscord() {
        Swal.fire({
            title: 'ยืนยันการยกเลิก?',
            text: 'ต้องการยกเลิกการเชื่อม Discord ใช่ไหม?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'ยืนยัน',
            cancelButtonText: 'ยกเลิก'
        }).then(r => {
            if (r.isConfirmed) {
                $('#discordId').val('');
                saveDiscord();
            }
        });
    }
</script>
</body>
</html>
