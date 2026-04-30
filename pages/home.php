<?php
// pages/home.php
if (!isset($settings)) {
    header("Location: ../index.php");
    exit();
}
?>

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

<div class="container-fluid p-0">
    <div class="container-xl p-0 pt-4">
        <!-- Banner / Slider -->
        <div class="row mb-4">
            <div class="col-12">
                <div id="carouselExampleIndicators" class="carousel slide" data-bs-ride="carousel">
                    <div class="carousel-inner" style="border-radius: 20px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.5);">
                        <div class="carousel-item active">
                            <img src="assets/img/banner1.jpg" class="d-block w-100" alt="Banner 1" onerror="this.src='https://placehold.co/1200x400/1e1e2e/ffffff?text=X-STORE+PREMIUM'">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Section Title -->
        <div class="d-flex align-items-center gap-3 mb-4 px-3">
            <div style="width: 5px; height: 30px; background: var(--main); border-radius: 10px; box-shadow: 0 0 15px var(--main);"></div>
            <h4 class="m-0 fw-bold text-white">สินค้าแนะนำ <span class="fs-6 fw-normal text-muted ms-2">Best Sellers</span></h4>
        </div>

        <!-- Product Grid (Example Content) -->
        <div class="row px-2">
            <?php
            // ในระบบจริง จะวนลูปดึงข้อมูลจาก Database
            // ตัวอย่างโครงสร้าง HTML ที่ใช้ในการแสดงผล
            ?>
            <div class="col-6 col-lg-3 mb-4">
                <a href="?page=buy&id=254" class="text-decoration-none">
                    <div class="product-card-modern">
                        <div class="product-img-wrapper">
                            <img src="assets/products/box_product_254.png" alt="Product" onerror="this.src='https://placehold.co/300x300/1e1e2e/ffffff?text=Product'">
                            <div class="product-hover-overlay">
                                <div class="hover-ring-wrap">
                                    <div class="hover-ring-glow"></div>
                                    <div class="hover-circle"><img src="assets/img/shop_logo.jpg" alt="logo"></div>
                                </div>
                            </div>
                        </div>
                        <div class="product-body">
                            <h6 class="product-title">Steam Global Key</h6>
                            <div class="product-status">
                                <span class="dot" style="background:#4ade80;"></span>
                                <span style="color:#4ade80;">พร้อมขาย</span>
                            </div>
                            <div class="product-footer">
                                <div class="product-price-wrapper">
                                    <div class="product-price">฿129</div>
                                    <span class="product-buy-btn"><i class="fa fa-shopping-cart"></i> ซื้อเลย</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
            
            <!-- วนลูปสินค้าอื่นๆ ต่อไป... -->
        </div>
    </div>
</div>

<script>
    // Home Page Scripts
    async function shake_alert(status, result) {
        if (status) {
            Swal.fire({
                icon: 'success',
                title: 'สำเร็จ',
                text: result.message
            }).then(function () {
                window.location = "?page=history";
            });
        } else {
            Swal.fire({
                icon: 'error',
                title: 'ผิดพลาด',
                text: result.message
            });
        }
    }

    function buybox() {
        // Logic สำหรับการซื้อกล่องสุ่ม หรือสินค้า
        // ... (โค้ด AJAX เดิมจาก home.php)
    }
</script>
