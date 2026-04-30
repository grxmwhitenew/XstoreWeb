<?php
session_start();
require_once 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$uid = (int)$_SESSION['user_id'];
$stmt = $conn->prepare("SELECT balance FROM users WHERE id = ?");
$stmt->execute([$uid]);
$user = $stmt->fetch();
$_SESSION['balance'] = $user['balance'];

?>
<!DOCTYPE html>
<html lang="th" style="background:<?= $settings['bg_color'] ?>;">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>เติมเงิน - <?= htmlspecialchars($settings['site_name']) ?></title>
    <link rel="shortcut icon" href="<?= htmlspecialchars($settings['logo_url']) ?>" type="image/png">
    
    <!-- Sync Styles with index.php -->
    <link rel="stylesheet" href="style.css">
    <link href="https://fastly.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://kit-pro.fontawesome.com/releases/v6.2.0/css/pro.min.css" rel="stylesheet">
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
        }

        /* Sync Navbar Versx from index.php */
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
        
        /* Topup Specific Styles */
        .card-glass {
            background: rgba(255,255,255,0.05);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 20px;
        }
        .method-card {
            background: rgba(255,255,255,0.04);
            border: 2px solid rgba(255,255,255,0.08);
            border-radius: 16px; padding: 1.5rem; cursor: pointer;
            transition: all 0.3s; text-align: center;
        }
        .method-card:hover, .method-card.active { border-color: var(--main); background: rgba(255,255,255,0.08); }
        .btn-main { background: linear-gradient(90deg, var(--main), var(--sub)); border: none; color: #fff; border-radius: 12px; padding: 12px; font-weight: 600; }
        .qr-container { background: #fff; padding: 15px; border-radius: 15px; display: inline-block; }
        .qr-container img { max-width: 220px; height: auto; }
    </style>
</head>
<body>

<!-- Global Navbar (Replicated from index.php) -->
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
                <li class="nav-item"><a class="versx-nav-link active" href="topup.php"><i class="fa-solid fa-wallet"></i> เติมเงิน</a></li>
                <li class="nav-item"><a class="versx-nav-link" href="history.php"><i class="fa-solid fa-clock-rotate-left"></i> ประวัติการซื้อ</a></li>
                <li class="nav-item dropdown">
                    <a class="versx-nav-link dropdown-toggle" href="#" id="moreMenu" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="fa-solid fa-ellipsis"></i> ฟังก์ชันเพิ่มเติม
                    </a>
                    <ul class="dropdown-menu dropdown-menu-dark" aria-labelledby="moreMenu">
                        <li><a class="dropdown-item text-white" href="profile.php"><i class="fa-solid fa-user me-2" style="color:var(--main);"></i>โปรไฟล์ส่วนตัว</a></li>
                        <li><a class="dropdown-item text-white" href="profile.php#settings" onclick="localStorage.setItem('profileTab','settings')"><i class="fa-solid fa-gear me-2" style="color:var(--main);"></i>ตั้งค่าบัญชี</a></li>
                    </ul>
                </li>
            </ul>
            <div class="versx-nav-right">
                <?php if($_SESSION['role'] === 'admin'): ?>
                    <a class="nav-auth-btn" href="managestore.php" style="background:#ef4444; color:#fff !important;">ระบบหลังบ้าน</a>
                <?php endif; ?>
                <div class="versx-balance">
                    <i class="fa-solid fa-coins text-warning"></i> <span>฿ <?= number_format($_SESSION['balance'], 2) ?></span>
                </div>
                <a class="nav-auth-btn nav-auth-login" href="services/logout.php">ออกจากระบบ</a>
            </div>
        </div>
    </div>
</nav>

<!-- Page Content (The Middle Part) -->
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="text-center mb-5">
                <h2 style="font-weight:700;"><i class="fa-solid fa-circle-dollar-to-slot text-warning me-2"></i>เติมเงินเข้าระบบ</h2>
                <p class="text-muted">เลือกช่องทางที่ต้องการ และทำตามขั้นตอนด้านล่าง</p>
            </div>

            <div class="row g-4 mb-5">
                <div class="col-md-3">
                    <div class="method-card active" id="method-pp" onclick="selectMethod('pp')">
                        <div style="font-size:2rem; color:#00b2ff;" class="mb-2"><i class="fa-solid fa-qrcode"></i></div>
                        <h6>PromptPay QR</h6>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="method-card" id="method-tm" onclick="selectMethod('tm')">
                        <div style="font-size:2rem; color:#ff8c00;" class="mb-2"><i class="fa-solid fa-gift"></i></div>
                        <h6>TMN Angpao</h6>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="method-card" id="method-tw" onclick="selectMethod('tw')">
                        <div style="font-size:2rem; color:#ff8c00;" class="mb-2"><i class="fa-solid fa-wallet"></i></div>
                        <h6>TMN Wallet</h6>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="method-card" id="method-rd" onclick="selectMethod('rd')">
                        <div style="font-size:2rem; color:#10b981;" class="mb-2"><i class="fa-solid fa-ticket"></i></div>
                        <h6>Redeem Code</h6>
                    </div>
                </div>
            </div>

            <div class="card-glass p-4 p-md-5">
                <!-- PromptPay View -->
                <div id="view-pp">
                    <div class="row align-items-center">
                        <div class="col-md-5 text-center mb-4 mb-md-0">
                            <div class="qr-container">
                                <?php if(!empty($settings['promptpay_qr'])): ?>
                                    <img src="<?= htmlspecialchars($settings['promptpay_qr']) ?>" alt="QR">
                                <?php else: ?>
                                    <div class="p-4 text-dark">ยังไม่ได้ตั้งค่ารูป QR</div>
                                <?php endif; ?>
                            </div>
                            <div class="mt-3">
                                <div class="small text-muted">ชื่อบัญชี</div>
                                <div class="fw-bold text-white"><?= htmlspecialchars($settings['promptpay_name'] ?? '—') ?></div>
                            </div>
                        </div>
                        <div class="col-md-7 border-start border-secondary ps-md-5">
                            <h4>ขั้นตอนการยืนยันสลิป</h4>
                            <p class="text-muted small">1. สแกน QR Code และโอนเงินตามต้องการ<br>2. บันทึกรูปสลิปการโอนเงิน<br>3. นำข้อมูลสลิปมาวางด้านล่างเพื่อตรวจสอบ</p>
                            <div class="mb-4 text-center">
                                <label class="form-label d-block mb-3">อัปโหลดรูปภาพสลิป</label>
                                <div class="upload-area" onclick="document.getElementById('slip_file').click()" style="cursor:pointer; border:2px dashed rgba(255,255,255,0.2); border-radius:15px; padding:30px; background:rgba(255,255,255,0.03); transition:0.3s;">
                                    <div id="upload-placeholder">
                                        <i class="fa-solid fa-cloud-arrow-up mb-2" style="font-size:2rem; color:var(--main);"></i>
                                        <p class="mb-0 small">คลิกเพื่อเลือกรูปภาพสลิป</p>
                                    </div>
                                    <img id="slip-preview" src="#" alt="Preview" style="display:none; max-width:100%; border-radius:10px;">
                                </div>
                                <input type="file" id="slip_file" accept="image/*" style="display:none;" onchange="previewImage(this)">
                            </div>
                            <button class="btn btn-main w-100 py-3" onclick="topupSlip()">
                                <i class="fa-solid fa-paper-plane me-2"></i> ส่งสลิปให้แอดมินตรวจสอบ
                            </button>
                        </div>
                    </div>
                </div>

                <!-- TrueMoney Angpao View -->
                <div id="view-tm" style="display:none;">
                    <div class="text-center mb-4">
                        <h4>เติมเงินผ่านซองอั่งเปา</h4>
                        <p class="text-muted">กรอกลิงก์ซองของขวัญที่ได้จากแอป TrueMoney Wallet</p>
                    </div>
                    <div class="mb-4">
                        <input type="text" id="voucher_url" class="form-control bg-dark border-secondary text-white text-center py-3" placeholder="https://gift.truemoney.com/campaign/?v=...">
                    </div>
                    <button class="btn btn-main w-100 py-3" onclick="topupVoucher()">ยืนยันการเติมเงิน</button>
                </div>

                <!-- TrueMoney Wallet Manual View -->
                <div id="view-tw" style="display:none;">
                    <div class="text-center mb-4">
                        <h4>โอนผ่าน TrueMoney Wallet (แมนนวล)</h4>
                        <p class="text-muted">โอนเงินมาที่เบอร์ด้านล่าง แล้วส่งสลิปให้แอดมินตรวจสอบ</p>
                    </div>
                    <div class="text-center mb-4 p-4" style="background:rgba(255,140,0,0.1); border:1px dashed #ff8c00; border-radius:15px;">
                        <div class="small text-muted mb-1">เบอร์วอเลท</div>
                        <h3 class="fw-bold text-white"><?= htmlspecialchars($settings['wallet_number'] ?? '—') ?></h3>
                    </div>
                    <button class="btn btn-main w-100 py-3" onclick="selectMethod('pp')">ไปที่หน้าส่งสลิป</button>
                </div>

                <!-- Redeem Code View -->
                <div id="view-rd" style="display:none;">
                    <div class="text-center mb-4">
                        <h4>แลกโค้ดรับเงิน (Redeem Code)</h4>
                        <p class="text-muted">กรอกโค้ดที่คุณได้รับเพื่อรับเงินเข้าระบบทันที</p>
                    </div>
                    <div class="mb-4">
                        <input type="text" id="redeem_code" class="form-control bg-dark border-secondary text-white text-center py-3" placeholder="XSTORE-XXXXX...">
                    </div>
                    <button class="btn btn-main w-100 py-3" onclick="topupRedeem()">ยืนยันการแลกโค้ด</button>
                </div>
            </div>

            <div class="text-center mt-4">
                <p class="text-muted small"><i class="fa-solid fa-circle-info me-1"></i>หากยอดเงินไม่เข้า สามารถเปิด Ticket เพื่อแจ้งเติมเงินได้เลย</p>
            </div>
        </div>
    </div>
</div>

<script>
    function previewImage(input) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) {
                $('#slip-preview').attr('src', e.target.result).show();
                $('#upload-placeholder').hide();
            }
            reader.readAsDataURL(input.files[0]);
        }
    }

    function selectMethod(method) {
        $('.method-card').removeClass('active');
        $('#method-' + method).addClass('active');
        $('#view-pp, #view-tm, #view-tw, #view-rd').hide();
        $('#view-' + method).show();
    }

    function topupVoucher() {
        const url = $('#voucher_url').val().trim();
        if (!url) { Swal.fire('แจ้งเตือน', 'กรุณากรอกลิงก์ซองอั่งเปา', 'warning'); return; }
        
        const btn = $('#view-tm button');
        const originalText = btn.text();

        Swal.fire({ 
            title: 'กำลังตรวจสอบ...', 
            text: 'ระบบกำลังดำเนินการรับซองอั่งเปาให้คุณ โปรดรอสักครู่',
            allowOutsideClick: false, 
            didOpen: () => { Swal.showLoading(); } 
        });

        btn.prop('disabled', true).html('<i class="fa-solid fa-spinner fa-spin me-2"></i>กำลังดำเนินการ...');

        $.post('services/topup_voucher.php', { url: url }, function(res) {
            if (res.status === 'success') {
                Swal.fire({
                    icon: 'success',
                    title: 'สำเร็จ!',
                    text: `ยอดเงินจำนวน ฿${res.amount} เข้าบัญชีของคุณแล้ว`,
                    confirmButtonText: 'ตกลง'
                }).then(() => { location.reload(); });
            } else { 
                Swal.fire('ผิดพลาด', res.message, 'error'); 
            }
        }, 'json').always(function() {
            btn.prop('disabled', false).text(originalText);
        });
    }

    function topupRedeem() {
        const code = $('#redeem_code').val().trim();
        if (!code) { Swal.fire('แจ้งเตือน', 'กรุณากรอก Redeem Code', 'warning'); return; }
        
        const btn = $('#view-rd button');
        const originalText = btn.text();

        Swal.fire({ 
            title: 'กำลังตรวจสอบ...', 
            allowOutsideClick: false, 
            didOpen: () => { Swal.showLoading(); } 
        });

        btn.prop('disabled', true).html('<i class="fa-solid fa-spinner fa-spin me-2"></i>กำลังดำเนินการ...');

        $.post('services/redeem.php', { code: code }, function(res) {
            if (res.status === 'success') {
                Swal.fire({
                    icon: 'success',
                    title: 'สำเร็จ!',
                    text: `คุณได้รับเงินจำนวน ฿${res.amount} แล้ว`,
                    confirmButtonText: 'ตกลง'
                }).then(() => { location.reload(); });
            } else { 
                Swal.fire('ผิดพลาด', res.message, 'error'); 
            }
        }, 'json').always(function() {
            btn.prop('disabled', false).text(originalText);
        });
    }

    function topupSlip() {
        const fileInput = document.getElementById('slip_file');
        if (fileInput.files.length === 0) {
            Swal.fire('แจ้งเตือน', 'กรุณาเลือกรูปภาพสลิปก่อนส่ง', 'warning');
            return;
        }

        const formData = new FormData();
        formData.append('slip', fileInput.files[0]);

        Swal.fire({
            title: 'กำลังส่งข้อมูล...',
            text: 'ระบบกำลังอัปโหลดรูปภาพสลิปของคุณ',
            allowOutsideClick: false,
            didOpen: () => { Swal.showLoading(); }
        });

        $.ajax({
            url: 'services/topup_slip.php',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            dataType: 'json',
            success: function(res) {
                if (res.status === 'success') {
                    Swal.fire('ส่งสลิปสำเร็จ!', 'แอดมินกำลังตรวจสอบสลิปของคุณ โปรดรอสักครู่', 'success').then(() => {
                        location.reload();
                    });
                } else {
                    Swal.fire('ผิดพลาด', res.message, 'error');
                }
            }
        });
    }
</script>

</body>
</html>
