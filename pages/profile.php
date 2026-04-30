<?php
// pages/profile.php
if (!isset($_SESSION['user_id'])) {
    echo "<script>window.location='?page=login'</script>";
    exit;
}

$uid = (int)$_SESSION['user_id'];
$stmt = $conn->prepare("SELECT id, username, email, role, balance, created_at FROM users WHERE id = ?");
$stmt->execute([$uid]);
$user = $stmt->fetch();

$discord_id = '';
try {
    $d = $conn->prepare("SELECT discord_id FROM users WHERE id = ?");
    $d->execute([$uid]);
    $dr = $d->fetch();
    $discord_id = $dr['discord_id'] ?? '';
} catch (PDOException $e) { /* Column might not exist */ }
?>

<div class="container py-5" style="max-width:960px;">
    <!-- TAB SWITCH -->
    <div class="d-flex gap-2 mb-4 flex-wrap">
        <button class="tab-btn active" onclick="switchTab('profile', this)"><i class="fa-solid fa-user me-1"></i>โปรไฟล์</button>
        <button class="tab-btn" onclick="switchTab('settings', this)"><i class="fa-solid fa-gear me-1"></i>ตั้งค่าบัญชี</button>
    </div>

    <!-- TAB: PROFILE -->
    <div id="tab-profile">
        <div class="row g-4">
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

            <div class="col-md-8 d-flex flex-column gap-4">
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

    <!-- TAB: SETTINGS -->
    <div id="tab-settings" style="display:none;">
        <div class="row g-4">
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
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function switchTab(tab, btn) {
        document.getElementById('tab-profile').style.display  = tab === 'profile'  ? '' : 'none';
        document.getElementById('tab-settings').style.display = tab === 'settings' ? '' : 'none';
        document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
    }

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
