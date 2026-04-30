<?php
// pages/topup.php

if (!isset($_SESSION['user_id'])) {
    echo "<script>window.location = 'index.php?page=login';</script>";
    exit;
}

$uid = (int)$_SESSION['user_id'];
$stmt = $conn->prepare("SELECT balance FROM users WHERE id = ?");
$stmt->execute([$uid]);
$user = $stmt->fetch();
$_SESSION['balance'] = $user['balance'];
?>

<style>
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
