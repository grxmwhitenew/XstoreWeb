<?php
// pages/register.php
if (isset($_SESSION['user_id'])) {
    header("Location: index.php?page=home");
    exit;
}
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-12 col-md-6 col-lg-5">
            <div class="product-card-modern p-4">
                <div class="text-center mb-4">
                    <img src="<?= htmlspecialchars($settings['logo_url']) ?>" width="80" height="80" class="mb-3 rounded-circle border border-main" style="box-shadow: 0 0 20px var(--main);">
                    <h4 class="text-white fw-bold">สมัครสมาชิก</h4>
                    <p class="text-muted small">เริ่มต้นการใช้งานระบบกับ <?= htmlspecialchars($settings['site_name']) ?></p>
                </div>

                <form id="register-form">
                    <div class="row mb-3">
                        <div class="col-md-6 mb-3 mb-md-0">
                            <label class="text-white small mb-1">ชื่อผู้ใช้</label>
                            <input type="text" name="username" class="form-control bg-dark border-secondary text-white" placeholder="Username" required>
                        </div>
                        <div class="col-md-6">
                            <label class="text-white small mb-1">อีเมล</label>
                            <input type="email" name="email" class="form-control bg-dark border-secondary text-white" placeholder="Email" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="text-white small mb-1">รหัสผ่าน</label>
                        <input type="password" name="password" class="form-control bg-dark border-secondary text-white" placeholder="Password" required>
                    </div>
                    <div class="mb-4">
                        <label class="text-white small mb-1">ยืนยันรหัสผ่าน</label>
                        <input type="password" name="confirm_password" class="form-control bg-dark border-secondary text-white" placeholder="Confirm Password" required>
                    </div>
                    
                    <button type="submit" class="btn btn-primary w-100 py-2 fw-bold" style="background: var(--main); border: none;">
                        <i class="fa-solid fa-user-plus me-2"></i> สร้างบัญชีผู้ใช้
                    </button>
                </form>

                <div class="text-center mt-4">
                    <p class="text-muted small">มีบัญชีอยู่แล้ว? <a href="?page=login" class="text-main text-decoration-none">เข้าสู่ระบบที่นี่</a></p>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    $('#register-form').submit(function(e) {
        e.preventDefault();
        var formData = $(this).serialize();
        $.ajax({
            type: 'POST',
            url: 'services/register.php',
            data: formData,
            success: function(response) {
                var res = JSON.parse(response);
                if (res.status == 'success') {
                    Swal.fire({
                        icon: 'success',
                        title: 'สำเร็จ',
                        text: res.message,
                        timer: 1500,
                        showConfirmButton: false
                    }).then(() => {
                        window.location.href = 'index.php?page=login';
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'ผิดพลาด',
                        text: res.message
                    });
                }
            }
        });
    });
</script>
