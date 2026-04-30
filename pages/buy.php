<?php
// pages/buy.php
if (!isset($settings)) {
    header("Location: ../index.php");
    exit();
}

$pid = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($pid <= 0) {
    echo "<script>window.location='?page=shop'</script>";
    exit;
}

// 1. ดึงข้อมูลสินค้า
$stmt = $conn->prepare("SELECT p.*, c.name as category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id WHERE p.id = ?");
$stmt->execute([$pid]);
$product = $stmt->fetch();

if (!$product) {
    echo "<script>window.location='?page=shop'</script>";
    exit;
}

// 2. ดึงสินค้าแนะนำ (สุ่ม)
$stmt_rec = $conn->prepare("SELECT * FROM products WHERE id != ? AND is_active = 1 ORDER BY RAND() LIMIT 4");
$stmt_rec->execute([$pid]);
$recommended = $stmt_rec->fetchAll();

// ข้อมูลผู้ใช้ (ถ้า Login)
$user_balance = 0;
if (isset($_SESSION['user_id'])) {
    $stmt_u = $conn->prepare("SELECT balance FROM users WHERE id = ?");
    $stmt_u->execute([$_SESSION['user_id']]);
    $u = $stmt_u->fetch();
    $user_balance = $u['balance'] ?? 0;
}
?>

<div class="container py-5">
    <div class="product-hero">
        <div class="row g-0">
            <div class="col-lg-5 product-image-container">
                <img src="<?= htmlspecialchars($product['image_url']) ?>" alt="<?= htmlspecialchars($product['name']) ?>" id="product-img">
            </div>
            <div class="col-lg-7 product-info-panel">
                <div class="product-badge">
                    <i class="fa-solid fa-layer-group"></i> <?= htmlspecialchars($product['category_name']) ?>
                </div>
                <h1 class="product-title">
                    <?= htmlspecialchars($product['name']) ?>
                </h1>
                
                <div class="product-price-box">
                    <span class="price-value" id="display-price">฿<?= number_format($product['is_rental'] ? $product['price_1d'] : $product['price'], 2) ?></span>
                    <span class="price-unit" id="display-unit"><?= $product['is_rental'] ? '/ 1 วัน' : '/ ชิ้น' ?></span>
                </div>

                <?php if($product['is_rental']): ?>
                <div class="mb-4">
                    <span style="font-weight: 600; color: rgba(255,255,255,0.5); display: block; margin-bottom: 12px;">เลือกช่วงเวลาการเช่า</span>
                    <div class="duration-selector">
                        <?php if($product['price_1d'] > 0): ?>
                        <div class="duration-btn active" onclick="selectDuration('1d', <?= $product['price_1d'] ?>)">
                            1 วัน
                            <span class="d-price">฿<?= number_format($product['price_1d']) ?></span>
                        </div>
                        <?php endif; ?>
                        
                        <?php if($product['price_7d'] > 0): ?>
                        <div class="duration-btn" onclick="selectDuration('7d', <?= $product['price_7d'] ?>)">
                            7 วัน
                            <span class="d-price">฿<?= number_format($product['price_7d']) ?></span>
                        </div>
                        <?php endif; ?>
                        
                        <?php if($product['price_30d'] > 0): ?>
                        <div class="duration-btn" onclick="selectDuration('30d', <?= $product['price_30d'] ?>)">
                            30 วัน
                            <span class="d-price">฿<?= number_format($product['price_30d']) ?></span>
                        </div>
                        <?php endif; ?>

                        <?php if($product['price'] > 0): ?>
                        <div class="duration-btn" onclick="selectDuration('perm', <?= $product['price'] ?>)">
                            ถาวร
                            <span class="d-price">฿<?= number_format($product['price']) ?></span>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endif; ?>

                <div class="product-desc">
                    <?= nl2br(htmlspecialchars($product['description'])) ?>
                </div>

                <div class="qty-selector">
                    <span style="font-weight: 600; color: rgba(255,255,255,0.5);">จำนวนที่ต้องการ</span>
                    <div class="d-flex align-items-center gap-2">
                        <div class="qty-btn" onclick="updateQty(-1)"><i class="fa-solid fa-minus"></i></div>
                        <input type="number" id="buy-qty" class="qty-input" value="1" min="1" max="<?= $product['stock'] ?>" onchange="validateQty()">
                        <div class="qty-btn" onclick="updateQty(1)"><i class="fa-solid fa-plus"></i></div>
                    </div>
                </div>

                <button class="btn-buy-now" onclick="<?= $product['stock'] > 0 ? 'processPurchase()' : 'Swal.fire(\'สินค้าหมด\', \'ขออภัย สินค้านี้หมดสต็อกชั่วคราว\', \'error\')' ?>" style="<?= $product['stock'] > 0 ? '' : 'background: #334155; box-shadow: none; cursor: not-allowed;' ?>">
                    <i class="fa-solid fa-shopping-cart"></i> <?= $product['stock'] > 0 ? 'สั่งซื้อสินค้านี้' : 'สินค้าหมดสต็อก' ?>
                </button>

                <div class="stock-info">
                    <div class="stock-dot" style="background: <?= $product['stock'] > 0 ? '#4ade80' : '#ef4444' ?>; box-shadow: 0 0 10px <?= $product['stock'] > 0 ? '#4ade80' : '#ef4444' ?>;"></div>
                    <span>สถานะสินค้า: <strong style="color: <?= $product['stock'] > 0 ? '#4ade80' : '#ef4444' ?>;"><?= $product['stock'] > 0 ? 'สต็อกสินค้า: ' . number_format($product['stock']) . ' ชิ้น' : 'ไม่มีสินค้าภายในสต๊อค' ?></strong></span>
                </div>
            </div>
        </div>
    </div>

    <!-- Recommended Products Section -->
    <div class="mt-5">
        <div class="section-title">สินค้าที่น่าสนใจอื่นๆ</div>
        <div class="row g-4">
            <?php foreach($recommended as $rec): ?>
                <div class="col-6 col-md-3">
                    <a href="?page=buy&id=<?= $rec['id'] ?>" class="rec-card text-decoration-none">
                        <img src="<?= htmlspecialchars($rec['image_url']) ?>" alt="<?= htmlspecialchars($rec['name']) ?>" class="rec-img">
                        <div class="rec-name"><?= htmlspecialchars($rec['name']) ?></div>
                        <div class="rec-price">฿<?= number_format($rec['price'], 2) ?></div>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<script>
let selectedDuration = '<?= $product['is_rental'] ? '1d' : 'perm' ?>';
let currentPrice = <?= $product['is_rental'] ? $product['price_1d'] : $product['price'] ?>;

function selectDuration(type, price) {
    selectedDuration = type;
    currentPrice = price;
    $('.duration-btn').removeClass('active');
    $(event.currentTarget).addClass('active');
    $('#display-price').text('฿' + price.toLocaleString(undefined, {minimumFractionDigits: 2}));
    let unit = '/ ชิ้น';
    if(type === '1d') unit = '/ 1 วัน';
    else if(type === '7d') unit = '/ 7 วัน';
    else if(type === '30d') unit = '/ 30 วัน';
    else if(type === 'perm') unit = '/ ถาวร';
    $('#display-unit').text(unit);
}

function updateQty(delta) {
    const input = document.getElementById('buy-qty');
    const max = parseInt(input.getAttribute('max'));
    let val = parseInt(input.value) + delta;
    if (val < 1) val = 1;
    if (val > max) val = max;
    input.value = val;
}

function validateQty() {
    const input = document.getElementById('buy-qty');
    const max = parseInt(input.getAttribute('max'));
    let val = parseInt(input.value);
    if (val < 1) input.value = 1;
    if (val > max) input.value = max;
}

function processPurchase() {
    const qty = document.getElementById('buy-qty').value;
    const pid = <?= $pid ?>;
    
    Swal.fire({
        title: 'ยืนยันการสั่งซื้อ?',
        text: 'สินค้า: <?= htmlspecialchars($product['name']) ?> จำนวน ' + qty + ' ชิ้น',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'ยืนยันการซื้อ',
        cancelButtonText: 'ยกเลิก'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                type: 'POST',
                url: 'services/buybox.php',
                data: { id: pid, count: qty, duration: selectedDuration },
                success: function(response) {
                    var res = JSON.parse(response);
                    if (res.status === 'success') {
                        Swal.fire({
                            icon: 'success',
                            title: 'สั่งซื้อสำเร็จ!',
                            text: res.message
                        }).then(() => {
                            window.location = "?page=history";
                        });
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'เกิดข้อผิดพลาด',
                            text: res.message
                        });
                    }
                }
            });
        }
    });
}
</script>
