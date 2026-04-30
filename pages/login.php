<?php
// pages/login.php
if (isset($_SESSION['user_id'])) {
    header("Location: index.php?page=home");
    exit;
}
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-12 col-md-6 col-lg-4">
            <div class="product-card-modern p-4">
                <div class="text-center mb-4">
                    <img src="<?= htmlspecialchars($settings['logo_url']) ?>" width="80" height="80" class="mb-3 rounded-circle border border-main" style="box-shadow: 0 0 20px var(--main);">
                    <h4 class="text-white fw-bold">เข้าสู่ระบบ</h4>
                    <p class="text-muted small">ยินดีต้อนรับกลับสู่ <?= htmlspecialchars($settings['site_name']) ?></p>
                </div>

                <form id="login-form">
                    <div class="mb-3">
                        <label class="text-white small mb-1">ชื่อผู้ใช้</label>
                        <div class="position-relative">
                            <i class="fa-solid fa-user position-absolute top-50 start-0 translate-middle-y ms-3 text-muted"></i>
                            <input type="text" name="username" class="form-control bg-dark border-secondary text-white ps-5" placeholder="Username" required>
                        </div>
                    </div>
                    <div class="mb-4">
                        <label class="text-white small mb-1">รหัสผ่าน</label>
                        <div class="position-relative">
                            <i class="fa-solid fa-lock position-absolute top-50 start-0 translate-middle-y ms-3 text-muted"></i>
                            <input type="password" name="password" class="form-control bg-dark border-secondary text-white ps-5" placeholder="Password" required>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 py-2 fw-bold" style="background: var(--main); border: none;">
                        <i class="fa-solid fa-sign-in-alt me-2"></i> เข้าสู่ระบบ
                    </button>
                </form>

                <div class="text-center mt-4">
                    <p class="text-muted small">ยังไม่มีบัญชี? <a href="?page=register" class="text-main text-decoration-none">สมัครสมาชิกที่นี่</a></p>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    $('#login-form').submit(function(e) {
        e.preventDefault();
        var formData = $(this).serialize();
        $.ajax({
            type: 'POST',
            url: 'services/login.php',
            data: formData,
            success: function(response) {
                var res = JSON.parse(response);
                if (res.status == 'success') {
                    Swal.fire({
                        icon: 'success',
                        title: 'เข้าสู่ระบบสำเร็จ',
                        text: res.message,
                        timer: 1500,
                        showConfirmButton: false
                    }).then(() => {
                        window.location.href = 'index.php?page=home';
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
