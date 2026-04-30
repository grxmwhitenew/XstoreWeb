<?php
// pages/history.php

if (!isset($_SESSION['user_id'])) {
    echo "<script>window.location = 'index.php?page=login';</script>";
    exit;
}

$uid = (int)$_SESSION['user_id'];

// ดึงประวัติการซื้อ
$stmt = $conn->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([$uid]);
$orders = $stmt->fetchAll();
?>

<style>
    /* Content Styles */
    .card-glass {
        background: rgba(255, 255, 255, 0.03);
        backdrop-filter: blur(15px);
        border: 1px solid rgba(255, 255, 255, 0.08);
        border-radius: 20px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.2);
    }
    .table-hover tbody tr:hover {
        background: rgba(56, 189, 248, 0.04) !important;
    }
    .btn-main {
        background: linear-gradient(90deg, #0ea5e9, #38bdf8);
        border: none;
        color: #fff;
        border-radius: 10px;
        padding: 12px 24px;
        font-weight: 600;
        transition: all 0.3s;
    }
    .btn-main:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(56, 189, 248, 0.4);
        color: #fff;
    }
    .anim { opacity: 0; animation: fadeUp .6s ease forwards; }
    @keyframes fadeUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
</style>

<div class="container py-5 anim">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="d-flex align-items-center gap-3 mb-4">
                <div style="width: 48px; height: 48px; background: rgba(56, 189, 248, 0.1); border: 1px solid rgba(56, 189, 248, 0.2); border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                    <i class="fa-solid fa-clock-rotate-left" style="color: #38bdf8; font-size: 20px;"></i>
                </div>
                <div>
                    <h3 class="mb-0" style="font-weight: 700; color: #fff;">ประวัติการสั่งซื้อ</h3>
                    <p class="text-muted mb-0" style="font-size: 13px;">ตรวจสอบรายการสินค้าที่คุณเคยซื้อทั้งหมด</p>
                </div>
            </div>

            <?php if (count($orders) > 0): ?>
                <div class="card-glass overflow-hidden">
                    <div class="table-responsive">
                        <table class="table table-dark table-hover mb-0" style="border-color: rgba(255,255,255,0.05);">
                            <thead style="background: rgba(255,255,255,0.02);">
                                <tr>
                                    <th class="py-3 px-4">#</th>
                                    <th class="py-3 px-4">สินค้า</th>
                                    <th class="py-3 px-4">ราคา</th>
                                    <th class="py-3 px-4">วันที่</th>
                                    <th class="py-3 px-4 text-end">ข้อมูลสินค้า</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($orders as $index => $order): ?>
                                    <tr>
                                        <td class="py-3 px-4" style="color: rgba(255,255,255,0.3); font-size: 13px;"><?= count($orders) - $index ?></td>
                                        <td class="py-3 px-4">
                                            <div style="font-weight: 600; color: #fff; font-size: 14px;"><?= htmlspecialchars($order['product_name']) ?></div>
                                            <?php if($order['duration'] !== 'perm'): ?>
                                                <span class="badge bg-info" style="font-size: 10px;">เช่า <?= str_replace('d', ' วัน', $order['duration']) ?></span>
                                            <?php else: ?>
                                                <span class="badge bg-secondary" style="font-size: 10px;">ถาวร</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="py-3 px-4">
                                            <span style="color: #4ade80; font-weight: 700; font-size: 14px;">฿<?= number_format($order['price'], 2) ?></span>
                                        </td>
                                        <td class="py-3 px-4">
                                            <div style="color: rgba(255,255,255,0.4); font-size: 12px;"><?= date('d/m/Y H:i', strtotime($order['created_at'])) ?></div>
                                        </td>
                                        <td class="py-3 px-4 text-end">
                                            <button onclick='showOrderDetails(<?= json_encode($order) ?>)' class="btn btn-sm" style="background: rgba(56, 189, 248, 0.1); color: #38bdf8; border: 1px solid rgba(56, 189, 248, 0.2); border-radius: 6px; font-size: 12px; font-weight: 600;">
                                                <i class="fa-solid fa-eye me-1"></i> ดูข้อมูล
                                            </button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            <?php else: ?>
                <div class="card-glass p-5 text-center d-flex flex-column align-items-center justify-content-center" style="min-height: 400px;">
                    <div style="width: 100px; height: 100px; background: rgba(56, 189, 248, 0.05); border: 2px dashed rgba(56, 189, 248, 0.2); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin-bottom: 24px;">
                        <i class="fa-solid fa-shopping-cart" style="font-size: 40px; color: rgba(56, 189, 248, 0.3);"></i>
                    </div>
                    <h4 style="font-weight: 700; color: #fff; margin-bottom: 12px;">คุณยังไม่มีประวัติการซื้อขาย</h4>
                    <p class="text-muted mb-4" style="max-width: 300px; font-size: 14px;">ดูเหมือนว่าคุณยังไม่เคยสั่งซื้อสินค้ากับเราเลย ลองไปดูสินค้าที่น่าสนใจในร้านค้าของเราสิ!</p>
                    <a href="index.php?page=shop" class="btn-main text-decoration-none px-5" style="display: inline-flex; align-items: center; gap: 8px;">
                        ไปที่ร้านค้า <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
function showOrderDetails(order) {
    Swal.fire({
        title: '<span style="color:#fff">ข้อมูลสินค้า</span>',
        html: `
            <div style="text-align: left; background: rgba(255,255,255,0.05); border-radius: 12px; padding: 16px; margin-top: 10px;">
                <div style="color: rgba(255,255,255,0.4); font-size: 12px; margin-bottom: 4px;">สินค้า:</div>
                <div style="color: #fff; font-weight: 600; margin-bottom: 16px;">${order.product_name}</div>
                
                <div style="color: rgba(255,255,255,0.4); font-size: 12px; margin-bottom: 4px;">รายละเอียดสินค้า (ID/Key):</div>
                <div style="background: #000; padding: 12px; border-radius: 8px; color: #4ade80; font-family: monospace; font-size: 14px; border: 1px solid rgba(74, 222, 128, 0.2); white-space: pre-wrap; word-break: break-all;">${order.details || 'ไม่มีข้อมูล'}</div>
            </div>
        `,
        background: '#0d0e12',
        confirmButtonColor: '#38bdf8',
        confirmButtonText: 'ปิดหน้าต่าง'
    });
}
</script>
