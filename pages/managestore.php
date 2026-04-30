<?php
session_start();


// Check Admin
if (!isset($_SESSION['user_id']) || !isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    die("Access Denied");
}

$action = $_POST['action'] ?? '';

// Handle Settings Update
if ($action === 'update_settings') {
    $keys = ['site_title', 'site_name', 'primary_color', 'secondary_color', 'logo_url', 'discord_link', 'bg_color', 'nav_bg', 'card_bg', 'card_border', 'text_primary', 'text_secondary', 'promptpay_number', 'promptpay_name', 'promptpay_qr', 'wallet_number'];
    foreach ($keys as $key) {
        if (isset($_POST[$key])) {
            $val = $_POST[$key];
            // insert or update
            $stmt = $conn->prepare("INSERT INTO site_settings (setting_key, setting_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE setting_value = ?");
            $stmt->execute([$key, $val, $val]);
        }
    }
    header("Location: managestore.php?tab=settings&msg=success");
    exit;
}

// Handle Category CRUD
if ($action === 'add_category') {
    $name = $_POST['name'];
    $cover = $_POST['cover_image'];
    $stmt = $conn->prepare("INSERT INTO categories (name, cover_image) VALUES (?, ?)");
    $stmt->execute([$name, $cover]);
    header("Location: managestore.php?tab=categories&msg=success");
    exit;
}
if (isset($_GET['delete_category'])) {
    $id = $_GET['delete_category'];
    $stmt = $conn->prepare("DELETE FROM categories WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: managestore.php?tab=categories&msg=success");
    exit;
}

// Handle Product CRUD
if ($action === 'add_product') {
    $cat_id = $_POST['category_id'];
    $name = $_POST['name'];
    $desc = $_POST['description'];
    $price = $_POST['price'];
    $img = $_POST['image_url'];
    $stock_data = $_POST['stock_data'] ?? '';
    $stock_lines = array_filter(array_map('trim', explode("\n", $stock_data)));
    $stock = count($stock_lines);
    $stock_data_clean = implode("\n", $stock_lines);
    
    $is_active = $_POST['is_active'] ?? 1;
    $is_rental = $_POST['is_rental'] ?? 0;
    $p1 = (float)($_POST['price_1d'] ?? 0);
    $p7 = (float)($_POST['price_7d'] ?? 0);
    $p30 = (float)($_POST['price_30d'] ?? 0);
    
    $stmt = $conn->prepare("INSERT INTO products (category_id, name, description, price, image_url, stock, stock_data, is_active, is_rental, price_1d, price_7d, price_30d) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([$cat_id, $name, $desc, $price, $img, $stock, $stock_data_clean, $is_active, $is_rental, $p1, $p7, $p30]);
    header("Location: managestore.php?tab=products&msg=success");
    exit;
}
if ($action === 'edit_product') {
    $id = $_POST['id'];
    $cat_id = $_POST['category_id'];
    $name = $_POST['name'];
    $desc = $_POST['description'];
    $price = $_POST['price'];
    $img = $_POST['image_url'];
    $stock_data = $_POST['stock_data'] ?? '';
    $stock_lines = array_filter(array_map('trim', explode("\n", $stock_data)));
    $stock = count($stock_lines);
    $stock_data_clean = implode("\n", $stock_lines);

    $is_active = $_POST['is_active'] ?? 1;
    $is_rental = $_POST['is_rental'] ?? 0;
    $p1 = (float)($_POST['price_1d'] ?? 0);
    $p7 = (float)($_POST['price_7d'] ?? 0);
    $p30 = (float)($_POST['price_30d'] ?? 0);

    $stmt = $conn->prepare("UPDATE products SET category_id=?, name=?, description=?, price=?, image_url=?, stock=?, stock_data=?, is_active=?, is_rental=?, price_1d=?, price_7d=?, price_30d=? WHERE id=?");
    $stmt->execute([$cat_id, $name, $desc, $price, $img, $stock, $stock_data_clean, $is_active, $is_rental, $p1, $p7, $p30, $id]);
    header("Location: managestore.php?tab=products&msg=success");
    exit;
}
if (isset($_GET['delete_product'])) {
    $id = $_GET['delete_product'];
    $stmt = $conn->prepare("DELETE FROM products WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: managestore.php?tab=products&msg=success");
    exit;
}
if ($action === 'quick_update_stock') {
    $id = $_POST['product_id'];
    $stock_data = $_POST['stock_data'] ?? '';
    $stock_lines = array_filter(array_map('trim', explode("\n", $stock_data)));
    $stock = count($stock_lines);
    $stock_data_clean = implode("\n", $stock_lines);

    $stmt = $conn->prepare("UPDATE products SET stock=?, stock_data=? WHERE id=?");
    $stmt->execute([$stock, $stock_data_clean, $id]);
    header("Location: managestore.php?tab=products&msg=success");
    exit;
}

// Handle User Management
if ($action === 'edit_user') {
    $uid    = (int)$_POST['user_id'];
    $role    = in_array($_POST['role'], ['member','admin']) ? $_POST['role'] : 'member';
    $balance = (float)$_POST['balance'];
    $stmt = $conn->prepare("UPDATE users SET role=?, balance=? WHERE id=?");
    $stmt->execute([$role, $balance, $uid]);
    header("Location: managestore.php?tab=users&msg=success"); exit;
}
if ($action === 'reset_password') {
    $uid  = (int)$_POST['user_id'];
    $newpw = $_POST['new_password'];
    if (strlen($newpw) >= 6) {
        $hash = password_hash($newpw, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("UPDATE users SET password_hash=? WHERE id=?");
        $stmt->execute([$hash, $uid]);
    }
    header("Location: managestore.php?tab=users&msg=success"); exit;
}
if ($action === 'add_user') {
    $username = trim($_POST['username']);
    $email    = trim($_POST['email']);
    $role     = in_array($_POST['role'], ['member','admin']) ? $_POST['role'] : 'member';
    $balance  = (float)($_POST['balance'] ?? 0);
    $newpw    = $_POST['new_password'];
    if ($username && $email && strlen($newpw) >= 6) {
        $hash = password_hash($newpw, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("INSERT INTO users (username, email, password_hash, role, balance) VALUES (?,?,?,?,?)");
        $stmt->execute([$username, $email, $hash, $role, $balance]);
    }
    header("Location: managestore.php?tab=users&msg=success"); exit;
}
if (isset($_GET['delete_user'])) {
    $uid = (int)$_GET['delete_user'];
    if ($uid !== (int)$_SESSION['user_id']) { // ป้องกันลบตัวเอง
        $stmt = $conn->prepare("DELETE FROM users WHERE id=?");
        $stmt->execute([$uid]);
    }
    header("Location: managestore.php?tab=users&msg=success"); exit;
}

// Handle Topup Actions
if ($action === 'approve_topup') {
    $tid = (int)$_POST['id'];
    $amount = (float)$_POST['amount'];
    
    $topup = $conn->prepare("SELECT * FROM topup_history WHERE id = ? AND status = 'pending'");
    $topup->execute([$tid]);
    $t_data = $topup->fetch();
    
    if ($t_data) {
        try {
            $conn->beginTransaction();
            // 1. Update status
            $stmt = $conn->prepare("UPDATE topup_history SET status = 'success', amount = ? WHERE id = ?");
            $stmt->execute([$amount, $tid]);
            // 2. Add balance to user
            $stmt = $conn->prepare("UPDATE users SET balance = balance + ? WHERE id = ?");
            $stmt->execute([$amount, $t_data['user_id']]);
            $conn->commit();
            header("Location: managestore.php?tab=topups&success=approved");
            exit;
        } catch (Exception $e) {
            $conn->rollBack();
            header("Location: managestore.php?tab=topups&error=" . urlencode($e->getMessage()));
            exit;
        }
    }
}

if ($action === 'reject_topup') {
    $tid = (int)$_POST['id'];
    $stmt = $conn->prepare("UPDATE topup_history SET status = 'failed' WHERE id = ?");
    $stmt->execute([$tid]);
    header("Location: managestore.php?tab=topups&success=rejected");
    exit;
}

// Handle Redeem Code Actions
if ($action === 'add_redeem') {
    $code = trim($_POST['code']);
    $amount = (float)$_POST['amount'];
    $max_uses = (int)($_POST['max_uses'] ?? 1);
    if ($code && $amount > 0 && $max_uses > 0) {
        $stmt = $conn->prepare("INSERT INTO redeem_codes (code, amount, max_uses) VALUES (?, ?, ?)");
        $stmt->execute([$code, $amount, $max_uses]);
    }
    header("Location: managestore.php?tab=redeem&msg=success");
    exit;
}

if (isset($_GET['delete_redeem'])) {
    $id = (int)$_GET['delete_redeem'];
    $stmt = $conn->prepare("DELETE FROM redeem_codes WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: managestore.php?tab=redeem&msg=success");
    exit;
}

// Fetch Data for Display
$categories = $conn->query("SELECT * FROM categories")->fetchAll();
$products   = $conn->query("SELECT p.*, c.name as category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id")->fetchAll();
$users      = $conn->query("SELECT id, username, email, role, balance, created_at, discord_id FROM users ORDER BY id DESC")->fetchAll();
$topups     = $conn->query("SELECT t.*, u.username FROM topup_history t JOIN users u ON t.user_id = u.id ORDER BY t.status = 'pending' DESC, t.id DESC")->fetchAll();
$redeem_codes = $conn->query("SELECT * FROM redeem_codes ORDER BY id DESC")->fetchAll();

$tab = $_GET['tab'] ?? 'settings';
?>
<!DOCTYPE html>
<html lang="en" style="background:#0a0a12;">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($settings['site_title']) ?> - Admin Panel</title>
    <link rel="shortcut icon" href="<?= htmlspecialchars($settings['logo_url']) ?>" type="image/png">
    <link href="https://fastly.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://kit-pro.fontawesome.com/releases/v6.2.0/css/pro.min.css" rel="stylesheet">
    <script src="https://fastly.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://fastly.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        :root {
            --main: <?= $settings['primary_color'] ?>;
            --main-65: <?= $settings['primary_color'] ?>50;
        }
        body {
            background-color: #0d0e12;
            color: #e0e0e0;
            font-family: 'Kanit', sans-serif;
        }
        .card {
            background-color: #16171d;
            border: 1px solid #2d2e37;
            box-shadow: 0 4px 12px rgba(0,0,0,0.5);
        }
        .nav-pills .nav-link {
            color: #888;
            border-radius: 8px;
            margin-right: 5px;
        }
        .nav-pills .nav-link.active {
            background-color: var(--main);
            color: #fff;
        }
        .form-control, .form-select, .input-group-text {
            background-color: #1c1d25 !important;
            border: 1px solid #2d2e37 !important;
            color: #fff !important;
        }
        .form-control:focus, .form-select:focus {
            box-shadow: 0 0 0 0.25rem var(--main-65);
            border-color: var(--main);
        }
        .table {
            color: #e0e0e0;
            border-color: #2d2e37;
        }
        .table-striped>tbody>tr:nth-of-type(odd) {
            --bs-table-accent-bg: rgba(255,255,255,0.02);
            color: #e0e0e0;
        }
        .modal-content {
            background-color: #16171d;
            border: 1px solid #2d2e37;
        }
        .modal-header, .modal-footer {
            border-color: #2d2e37;
        }
        .btn-close-white {
            filter: invert(1) grayscale(100%) brightness(200%);
        }
        hr {
            border-color: #2d2e37;
            opacity: 1;
        }
        .badge {
            font-weight: 500;
        }
        ::-webkit-scrollbar {
            width: 8px;
        }
        ::-webkit-scrollbar-track {
            background: #0d0e12;
        }
        ::-webkit-scrollbar-thumb {
            background: #2d2e37;
            border-radius: 10px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #3d3e47;
        }
    </style>
</head>
<body>
    <div class="container mt-5">
        <h2><i class="fa-solid fa-gear"></i> ระบบจัดการหลังบ้าน</h2>
        <a href="index.php?page=home" class="btn btn-outline-light mb-4"><i class="fa-solid fa-arrow-left"></i> กลับหน้าหลัก</a>

        <?php if(isset($_GET['msg']) && $_GET['msg'] == 'success'): ?>
            <script>Swal.fire('สำเร็จ', 'บันทึกข้อมูลเรียบร้อยแล้ว', 'success');</script>
        <?php endif; ?>

        <ul class="nav nav-pills mb-3 flex-wrap" id="pills-tab" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link <?= $tab=='settings'?'active':'' ?>" onclick="window.location.href='?tab=settings'"><i class="fa-solid fa-gear me-1"></i>ตั้งค่าเว็บไซต์</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link <?= $tab=='categories'?'active':'' ?>" onclick="window.location.href='?tab=categories'"><i class="fa-solid fa-list me-1"></i>จัดการหมวดหมู่</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link <?= $tab=='products'?'active':'' ?>" onclick="window.location.href='?tab=products'"><i class="fa-solid fa-box me-1"></i>จัดการสินค้า</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link <?= $tab=='users'?'active':'' ?>" onclick="window.location.href='?tab=users'"><i class="fa-solid fa-users me-1"></i>จัดการผู้ใช้งาน <span class="badge ms-1" style="background:var(--main);"><?= count($users) ?></span></button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link <?= $tab=='topups'?'active':'' ?>" onclick="window.location.href='?tab=topups'"><i class="fa-solid fa-money-bill-transfer me-1"></i>จัดการการเติมเงิน <?php $p_count = count(array_filter($topups, fn($t) => $t['status'] === 'pending')); if($p_count > 0): ?><span class="badge bg-danger ms-1"><?= $p_count ?></span><?php endif; ?></button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link <?= $tab=='redeem'?'active':'' ?>" onclick="window.location.href='?tab=redeem'"><i class="fa-solid fa-ticket me-1"></i>จัดการ Redeem Code</button>
            </li>
        </ul>

        <div class="tab-content" id="pills-tabContent">
            <!-- Settings Tab -->
            <?php if($tab == 'settings'): ?>
            <div class="card p-4">
                <h4><i class="fa-solid fa-globe"></i> ตั้งค่าหน้าเว็บไซต์</h4>
                <form method="POST">
                    <input type="hidden" name="action" value="update_settings">
                    <div class="mb-3">
                        <label>ชื่อไตเติ้ลเว็บ (Site Title)</label>
                        <input type="text" name="site_title" class="form-control" value="<?= htmlspecialchars($settings['site_title'] ?? '') ?>">
                    </div>
                    <div class="mb-3">
                        <label>ชื่อแบรนด์/ร้าน (Site Name)</label>
                        <input type="text" name="site_name" class="form-control" value="<?= htmlspecialchars($settings['site_name'] ?? '') ?>">
                    </div>
                    <div class="mb-3">
                        <label>URL โลโก้</label>
                        <input type="text" name="logo_url" class="form-control" value="<?= htmlspecialchars($settings['logo_url'] ?? '') ?>">
                    </div>
                    <div class="row">
                        <div class="col-md-12 mb-4 mt-2">
                            <h5 class="text-info"><i class="fa-solid fa-palette"></i> ปรับแต่งธีมเว็บไซต์ (Theme Customization)</h5>
                            <hr class="border-secondary">
                        </div>
                        
                        <div class="col-md-12 mb-3">
                            <h6 class="text-muted">กลุ่มสีหลัก (Primary Theme Colors)</h6>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label>สีหลัก (Primary Color)</label>
                            <input type="color" name="primary_color" class="form-control form-control-color w-100" value="<?= htmlspecialchars($settings['primary_color'] ?? '#38bdf8') ?>">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label>สีรอง (Secondary Color)</label>
                            <input type="color" name="secondary_color" class="form-control form-control-color w-100" value="<?= htmlspecialchars($settings['secondary_color'] ?? '#0ea5e9') ?>">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label>สีพื้นหลังเว็บ (Background)</label>
                            <input type="color" name="bg_color" class="form-control form-control-color w-100" value="<?= htmlspecialchars($settings['bg_color'] ?? '#0a0a12') ?>">
                        </div>

                        <div class="col-md-12 mb-3 mt-3">
                            <h6 class="text-muted">สีขององค์ประกอบอื่นๆ (UI Elements)</h6>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>สีแถบเมนู (Navbar BG)</label>
                            <input type="color" name="nav_bg" class="form-control form-control-color w-100" value="<?= htmlspecialchars($settings['nav_bg'] ?? '#0a0a12') ?>">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>สีพื้นกล่องสินค้า/ป๊อปอัป (Card BG)</label>
                            <div class="input-group">
                                <input type="text" name="card_bg" class="form-control" value="<?= htmlspecialchars($settings['card_bg'] ?? 'rgba(255, 255, 255, 0.05)') ?>">
                                <span class="input-group-text bg-secondary text-white border-0"><small>รองรับ RGBA</small></span>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>สีขอบกล่อง/เส้นแบ่ง (Border Color)</label>
                            <div class="input-group">
                                <input type="text" name="card_border" class="form-control" value="<?= htmlspecialchars($settings['card_border'] ?? 'rgba(255, 255, 255, 0.08)') ?>">
                                <span class="input-group-text bg-secondary text-white border-0"><small>รองรับ RGBA</small></span>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label>สีข้อความหลัก</label>
                            <input type="color" name="text_primary" class="form-control form-control-color w-100" value="<?= htmlspecialchars($settings['text_primary'] ?? '#ffffff') ?>">
                        </div>
                        <div class="col-md-3 mb-3">
                            <label>สีข้อความรอง</label>
                            <input type="color" name="text_secondary" class="form-control form-control-color w-100" value="<?= htmlspecialchars($settings['text_secondary'] ?? '#bae6fd') ?>">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label>ลิงก์ Discord</label>
                        <input type="text" name="discord_link" class="form-control" value="<?= htmlspecialchars($settings['discord_link'] ?? '') ?>">
                    </div>

                    <div class="row">
                        <div class="col-md-12 mb-4 mt-4">
                            <h5 class="text-warning"><i class="fa-solid fa-credit-card"></i> ตั้งค่าการรับชำระเงิน (Payment Settings)</h5>
                            <hr class="border-secondary">
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label>เบอร์พร้อมเพย์ / PromptPay ID</label>
                            <input type="text" name="promptpay_number" class="form-control" value="<?= htmlspecialchars($settings['promptpay_number'] ?? '') ?>" placeholder="เช่น 098xxxxxxx">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>ชื่อบัญชี (Account Name)</label>
                            <input type="text" name="promptpay_name" class="form-control" value="<?= htmlspecialchars($settings['promptpay_name'] ?? '') ?>" placeholder="ชื่อ-นามสกุล">
                        </div>
                        <div class="col-md-12 mb-3">
                            <label>URL รูปภาพ QR Code พร้อมเพย์</label>
                            <input type="text" name="promptpay_qr" class="form-control" value="<?= htmlspecialchars($settings['promptpay_qr'] ?? '') ?>" placeholder="https://...">
                            <small class="text-muted">แนะนำให้ใช้รูป QR ที่ไม่มีจำนวนเงินระบุ เพื่อให้ลูกค้าสแกนได้สะดวก</small>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>เบอร์วอเลท (สำหรับแสดงข้อมูลเสริม)</label>
                            <input type="text" name="wallet_number" class="form-control" value="<?= htmlspecialchars($settings['wallet_number'] ?? '') ?>" placeholder="เบอร์ทรูวอเลท">
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 mt-3" style="background-color: var(--main); border:none;"><i class="fa-solid fa-save"></i> บันทึกการตั้งค่าทั้งหมด</button>
                </form>
            </div>
            <?php endif; ?>

            <!-- Categories Tab -->
            <?php if($tab == 'categories'): ?>
            <div class="card p-4">
                <div class="d-flex justify-content-between mb-3">
                    <h4><i class="fa-solid fa-list"></i> จัดการหมวดหมู่</h4>
                    <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addCategoryModal"><i class="fa-solid fa-plus"></i> เพิ่มหมวดหมู่</button>
                </div>
                <table class="table table-dark table-striped">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>รูปภาพ</th>
                            <th>ชื่อหมวดหมู่</th>
                            <th>จัดการ</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($categories as $c): ?>
                        <tr>
                            <td><?= $c['id'] ?></td>
                            <td><img src="<?= htmlspecialchars($c['cover_image']) ?>" height="40" style="border-radius:5px;"></td>
                            <td><?= htmlspecialchars($c['name']) ?></td>
                            <td>
                                <a href="?tab=categories&delete_category=<?= $c['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('ยืนยันการลบหมวดหมู่นี้?');"><i class="fa-solid fa-trash"></i></a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php endif; ?>

            <!-- Products Tab -->
            <?php if($tab == 'products'): ?>
            <div class="card p-4">
                <div class="d-flex justify-content-between mb-3">
                    <h4><i class="fa-solid fa-box"></i> จัดการสินค้า</h4>
                    <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addProductModal"><i class="fa-solid fa-plus"></i> เพิ่มสินค้า</button>
                </div>
                <table class="table table-dark table-striped align-middle">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>รูปภาพ</th>
                            <th>ชื่อสินค้า</th>
                            <th>หมวดหมู่</th>
                            <th>ราคา</th>
                            <th>สต๊อก</th>
                            <th>สถานะ</th>
                            <th>จัดการสต๊อก</th>
                            <th>จัดการ</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($products as $p): ?>
                        <tr>
                            <td><?= $p['id'] ?></td>
                            <td><img src="<?= htmlspecialchars($p['image_url']) ?>" height="40" style="border-radius:5px;"></td>
                            <td><?= htmlspecialchars($p['name']) ?></td>
                            <td><?= htmlspecialchars($p['category_name']) ?></td>
                            <td><?= number_format($p['price'], 2) ?></td>
                            <td><?= $p['stock'] ?></td>
                            <td>
                                <?php if($p['is_active']): ?>
                                    <span class="badge bg-success">พร้อมใช้งาน</span>
                                <?php else: ?>
                                    <span class="badge bg-danger">ปิดใช้งาน</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <button class="btn btn-sm btn-info" onclick="quickStock(<?= $p['id'] ?>, `<?= htmlspecialchars($p['stock_data'] ?? '', ENT_QUOTES) ?>`)"><i class="fa-solid fa-layer-group"></i> จัดการข้อมูล (<?= $p['stock'] ?>)</button>
                            </td>
                            <td>
                                <button class="btn btn-sm btn-warning" onclick="editProduct(<?= htmlspecialchars(json_encode($p)) ?>)"><i class="fa-solid fa-edit"></i></button>
                                <a href="?tab=products&delete_product=<?= $p['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('ยืนยันการลบสินค้านี้?');"><i class="fa-solid fa-trash"></i></a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php endif; ?>

            <!-- Users Tab -->
            <?php if($tab == 'users'): ?>
            <div class="card p-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h4><i class="fa-solid fa-users"></i> จัดการผู้ใช้งาน</h4>
                    <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addUserModal"><i class="fa-solid fa-user-plus"></i> เพิ่มผู้ใช้</button>
                </div>

                <!-- Stats Cards -->
                <div class="row mb-4 g-3">
                    <div class="col-md-3">
                        <div class="card text-center p-3" style="border-color:var(--main);">
                            <div style="font-size:2rem;color:var(--main);"><i class="fa-solid fa-users"></i></div>
                            <h4 class="mb-0"><?= count($users) ?></h4>
                            <small class="text-muted">ผู้ใช้ทั้งหมด</small>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card text-center p-3" style="border-color:#28a745;">
                            <div style="font-size:2rem;color:#28a745;"><i class="fa-solid fa-user-shield"></i></div>
                            <h4 class="mb-0"><?= count(array_filter($users, fn($u) => $u['role'] === 'admin')) ?></h4>
                            <small class="text-muted">แอดมิน</small>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card text-center p-3" style="border-color:#6c757d;">
                            <div style="font-size:2rem;color:#aaa;"><i class="fa-solid fa-user"></i></div>
                            <h4 class="mb-0"><?= count(array_filter($users, fn($u) => $u['role'] === 'member')) ?></h4>
                            <small class="text-muted">สมาชิก</small>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card text-center p-3" style="border-color:#ffc107;">
                            <div style="font-size:2rem;color:#ffc107;"><i class="fa-solid fa-coins"></i></div>
                            <h4 class="mb-0"><?= number_format(array_sum(array_column($users,'balance')), 2) ?></h4>
                            <small class="text-muted">ยอดเงินรวม (บาท)</small>
                        </div>
                    </div>
                </div>

                <!-- Search -->
                <div class="mb-3">
                    <input type="text" id="userSearchInput" class="form-control" placeholder="🔍 ค้นหา ชื่อ / อีเมล..." oninput="filterUsers()">
                </div>

                <div class="table-responsive">
                    <table class="table table-dark table-striped align-middle" id="usersTable">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>ผู้ใช้งาน</th>
                                <th>อีเมล</th>
                                <th>บทบาท</th>
                                <th>ยอดเงิน (บาท)</th>
                                <th>DISCORD VERIFY</th>
                                <th>วันที่สมัคร</th>
                                <th>จัดการ</th>
                            </tr>
                        </thead>
                        <tbody id="usersTableBody">
                            <?php foreach($users as $u): ?>
                            <tr data-name="<?= strtolower(htmlspecialchars($u['username'])) ?>" data-email="<?= strtolower(htmlspecialchars($u['email'])) ?>">
                                <td><?= $u['id'] ?></td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <div style="width:36px;height:36px;border-radius:50%;background:var(--main);display:flex;align-items:center;justify-content:center;font-weight:700;flex-shrink:0;">
                                                <?= strtoupper(substr($u['username'],0,1)) ?>
                                            </div>
                                        <span><?= htmlspecialchars($u['username']) ?></span>
                                    </div>
                                </td>
                                <td><?= htmlspecialchars($u['email']) ?></td>
                                <td>
                                    <?php if($u['role'] === 'admin'): ?>
                                        <span class="badge" style="background:var(--main);"><i class="fa-solid fa-shield-halved me-1"></i>Admin</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary"><i class="fa-solid fa-user me-1"></i>Member</span>
                                    <?php endif; ?>
                                </td>
                                <td><span style="color:var(--main);font-weight:700;"><?= number_format($u['balance'],2) ?></span></td>
                                <td>
                                    <?php if($u['discord_id']): ?>
                                        <div class="badge" style="background:#5865F2;"><i class="fa-brands fa-discord me-1"></i><?= htmlspecialchars($u['discord_id']) ?></div>
                                    <?php else: ?>
                                        <span class="text-muted small">ยังไม่เชื่อมต่อ</span>
                                    <?php endif; ?>
                                </td>
                                <td><small class="text-muted"><?= date('d/m/y H:i', strtotime($u['created_at'])) ?></small></td>
                                <td>
                                    <div class="d-flex gap-1 flex-wrap">
                                        <button class="btn btn-sm btn-warning" title="แก้ไข" onclick="editUser(<?= htmlspecialchars(json_encode($u)) ?>)"><i class="fa-solid fa-edit"></i></button>
                                        <button class="btn btn-sm btn-info" title="รีเซ็ตรหัสผ่าน" onclick="resetPassword(<?= $u['id'] ?>, '<?= htmlspecialchars($u['username']) ?>')"><i class="fa-solid fa-key"></i></button>
                                        <?php if($u['id'] != $_SESSION['user_id']): ?>
                                        <a href="?tab=users&delete_user=<?= $u['id'] ?>" class="btn btn-sm btn-danger" title="ลบ" onclick="return confirm('ยืนยันลบผู้ใช้ <?= htmlspecialchars($u['username']) ?>?');"><i class="fa-solid fa-trash"></i></a>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <?php endif; ?>

            <!-- TOPUPS TAB -->
            <?php if($tab === 'topups'): ?>
            <div class="card p-4">
                <h4 class="mb-4"><i class="fa-solid fa-money-bill-transfer"></i> จัดการการเติมเงิน</h4>
                
                <div class="table-responsive">
                    <table class="table table-dark table-striped align-middle">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>ผู้ใช้</th>
                                <th>ช่องทาง</th>
                                <th>รูปสลิป / ลิงก์</th>
                                <th>ยอดเงิน (ที่ขอ/อนุมัติ)</th>
                                <th>วันที่</th>
                                <th>สถานะ</th>
                                <th>จัดการ</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($topups as $t): ?>
                            <tr>
                                <td><?= $t['id'] ?></td>
                                <td><strong><?= htmlspecialchars($t['username']) ?></strong></td>
                                <td><?= $t['method'] ?></td>
                                <td>
                                    <?php if($t['slip_image']): ?>
                                        <a href="uploads/slips/<?= $t['slip_image'] ?>" target="_blank">
                                            <img src="uploads/slips/<?= $t['slip_image'] ?>" style="width:50px; height:50px; object-fit:cover; border-radius:5px; border:1px solid rgba(255,255,255,0.1);">
                                        </a>
                                    <?php elseif($t['transaction_id']): ?>
                                        <small class="text-muted"><?= htmlspecialchars(substr($t['transaction_id'], 0, 20)) ?>...</small>
                                    <?php else: ?>
                                        -
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if($t['status'] === 'pending' && $t['method'] === 'PromptPay Slip'): ?>
                                        <form method="POST" class="d-flex gap-1" style="max-width:150px;">
                                            <input type="hidden" name="action" value="approve_topup">
                                            <input type="hidden" name="id" value="<?= $t['id'] ?>">
                                            <input type="number" step="0.01" name="amount" class="form-control form-control-sm" placeholder="ระบุยอด..." required>
                                            <button type="submit" class="btn btn-sm btn-success" onclick="return confirm('ยืนยันอนุมัติยอดเงินนี้?');"><i class="fa-solid fa-check"></i></button>
                                        </form>
                                    <?php else: ?>
                                        <span class="text-success fw-bold">฿<?= number_format($t['amount'], 2) ?></span>
                                    <?php endif; ?>
                                </td>
                                <td><small class="text-muted"><?= date('d/m/y H:i', strtotime($t['created_at'])) ?></small></td>
                                <td>
                                    <?php if($t['status'] === 'success'): ?>
                                        <span class="badge bg-success">สำเร็จ</span>
                                    <?php elseif($t['status'] === 'pending'): ?>
                                        <span class="badge bg-warning text-dark">รอดำเนินการ</span>
                                    <?php else: ?>
                                        <span class="badge bg-danger">ล้มเหลว</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if($t['status'] === 'pending'): ?>
                                        <div class="d-flex gap-1">
                                            <?php if($t['method'] !== 'PromptPay Slip'): // For Voucher, it might be already handled but in case it's manual ?>
                                                <form method="POST">
                                                    <input type="hidden" name="action" value="approve_topup">
                                                    <input type="hidden" name="id" value="<?= $t['id'] ?>">
                                                    <input type="hidden" name="amount" value="<?= $t['amount'] ?>">
                                                    <button type="submit" class="btn btn-sm btn-success"><i class="fa-solid fa-check"></i> อนุมัติ</button>
                                                </form>
                                            <?php endif; ?>
                                            <form method="POST">
                                                <input type="hidden" name="action" value="reject_topup">
                                                <input type="hidden" name="id" value="<?= $t['id'] ?>">
                                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('ปฏิเสธรายการนี้?');"><i class="fa-solid fa-xmark"></i></button>
                                            </form>
                                        </div>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <?php endif; ?>

            <!-- REDEEM CODES TAB -->
            <?php if($tab === 'redeem'): ?>
            <div class="card p-4">
                <div class="d-flex justify-content-between mb-3">
                    <h4><i class="fa-solid fa-ticket"></i> จัดการ Redeem Code</h4>
                    <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addRedeemModal"><i class="fa-solid fa-plus"></i> เพิ่มโค้ด</button>
                </div>
                
                <div class="table-responsive">
                    <table class="table table-dark table-striped align-middle">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>CODE</th>
                                <th>จำนวนเงิน</th>
                                <th>การใช้งาน</th>
                                <th>วันที่สร้าง</th>
                                <th>จัดการ</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($redeem_codes as $rc): ?>
                            <tr>
                                <td><?= $rc['id'] ?></td>
                                <td><code class="text-info"><?= htmlspecialchars($rc['code']) ?></code></td>
                                <td><span class="text-success fw-bold">฿<?= number_format($rc['amount'], 2) ?></span></td>
                                <td>
                                    <div class="progress" style="height: 10px; background: rgba(255,255,255,0.05); width: 100px;">
                                        <div class="progress-bar" style="width: <?= ($rc['current_uses'] / $rc['max_uses'] * 100) ?>%; background: var(--main);"></div>
                                    </div>
                                    <small class="text-muted"><?= $rc['current_uses'] ?> / <?= $rc['max_uses'] ?></small>
                                </td>
                                <td><small class="text-muted"><?= date('d/m/y H:i', strtotime($rc['created_at'])) ?></small></td>
                                <td>
                                    <a href="?tab=redeem&delete_redeem=<?= $rc['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('ยืนยันลบโค้ดนี้?');"><i class="fa-solid fa-trash"></i></a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <?php endif; ?>


        </div>
    </div>

    <!-- Modals -->
    <!-- Add Category -->
    <div class="modal fade" id="addCategoryModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <form method="POST" class="modal-content bg-dark text-light border-secondary">
                <div class="modal-header border-secondary">
                    <h5 class="modal-title">เพิ่มหมวดหมู่ใหม่</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="action" value="add_category">
                    <div class="mb-3">
                        <label>ชื่อหมวดหมู่</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>URL รูปภาพหน้าปก</label>
                        <input type="text" name="cover_image" class="form-control" required>
                    </div>
                </div>
                <div class="modal-footer border-secondary">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">ยกเลิก</button>
                    <button type="submit" class="btn btn-primary" style="background-color: var(--main); border:none;">บันทึก</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Add/Edit Product -->
    <div class="modal fade" id="addProductModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <form method="POST" class="modal-content bg-dark text-light border-secondary" id="productForm">
                <div class="modal-header border-secondary">
                    <h5 class="modal-title" id="productModalTitle">เพิ่มสินค้าใหม่</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="action" id="productAction" value="add_product">
                    <input type="hidden" name="id" id="productId">
                    <div class="mb-3">
                        <label>ชื่อสินค้า</label>
                        <input type="text" name="name" id="productName" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>หมวดหมู่</label>
                        <select name="category_id" id="productCategory" class="form-select" required>
                            <?php foreach($categories as $c): ?>
                                <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label>ราคาขายถาวร (ถ้ามี)</label>
                            <input type="number" step="0.01" name="price" id="productPrice" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>ระบบเช่า (Rental)</label>
                            <select name="is_rental" id="productRental" class="form-select" onchange="toggleRentalFields()">
                                <option value="0">ไม่มี (ขายขาดอย่างเดียว)</option>
                                <option value="1">มี (เปิดระบบเช่ารายวัน)</option>
                            </select>
                        </div>
                    </div>

                    <div id="rentalFields" style="display:none; background: rgba(255,255,255,0.03); padding: 15px; border-radius: 10px; margin-bottom: 15px; border: 1px dashed rgba(255,255,255,0.1);">
                        <div class="row">
                            <div class="col-md-4">
                                <label class="small">ราคา 1 วัน</label>
                                <input type="number" step="0.01" name="price_1d" id="productPrice1d" class="form-control form-control-sm" value="0">
                            </div>
                            <div class="col-md-4">
                                <label class="small">ราคา 7 วัน</label>
                                <input type="number" step="0.01" name="price_7d" id="productPrice7d" class="form-control form-control-sm" value="0">
                            </div>
                            <div class="col-md-4">
                                <label class="small">ราคา 30 วัน</label>
                                <input type="number" step="0.01" name="price_30d" id="productPrice30d" class="form-control form-control-sm" value="0">
                            </div>
                        </div>
                        <small class="text-info mt-1 d-block">ระบุราคา 0 หากไม่ต้องการให้เลือกช่วงเวลานั้น</small>
                    </div>
                    <div class="mb-3">
                        <label>URL รูปภาพ</label>
                        <input type="text" name="image_url" id="productImage" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>รายละเอียด</label>
                        <textarea name="description" id="productDesc" class="form-control" rows="3"></textarea>
                    </div>
                    <div class="mb-3">
                        <label>ข้อมูลสต๊อก (1 บรรทัด = 1 สินค้า)</label>
                        <textarea name="stock_data" id="productStock" class="form-control" rows="5" placeholder="วางข้อมูลสินค้าที่นี่ (บรรทัดละ 1 ชุด)"></textarea>
                        <small class="text-muted">ระบบจะนับจำนวนสต๊อกอัตโนมัติตามจำนวนบรรทัด</small>
                    </div>
                    <div class="mb-3">
                        <label>สถานะสินค้า</label>
                        <select name="is_active" id="productStatus" class="form-select">
                            <option value="1">พร้อมใช้งาน (แสดงสินค้า)</option>
                            <option value="0">ปิดใช้งาน (ซ่อนสินค้า)</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer border-secondary">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">ยกเลิก</button>
                    <button type="submit" class="btn btn-primary" style="background-color: var(--main); border:none;">บันทึก</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Quick Stock Modal -->
    <div class="modal fade" id="quickStockModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <form method="POST" class="modal-content bg-dark text-light border-secondary">
                <div class="modal-header border-secondary">
                    <h5 class="modal-title">อัปเดตสต๊อกข้อมูลสินค้า</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="action" value="quick_update_stock">
                    <input type="hidden" name="product_id" id="quickStockProductId">
                    <div class="mb-3">
                        <label>ข้อมูลสต๊อก (1 บรรทัด = 1 สินค้า)</label>
                        <textarea name="stock_data" id="quickStockData" class="form-control text-light" rows="15" placeholder="วางข้อมูลสินค้าที่นี่..."></textarea>
                    </div>
                </div>
                <div class="modal-footer border-secondary">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">ยกเลิก</button>
                    <button type="submit" class="btn btn-primary" style="background-color: var(--main); border:none;">อัปเดตสต๊อก</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Add User Modal -->
    <div class="modal fade" id="addUserModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <form method="POST" class="modal-content bg-dark text-light border-secondary">
                <div class="modal-header border-secondary">
                    <h5 class="modal-title"><i class="fa-solid fa-user-plus me-2"></i>เพิ่มผู้ใช้งานใหม่</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="action" value="add_user">
                    <div class="mb-3">
                        <label>ชื่อผู้ใช้ (Username)</label>
                        <input type="text" name="username" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>อีเมล</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>รหัสผ่าน (อย่างน้อย 6 ตัวอักษร)</label>
                        <input type="password" name="new_password" class="form-control" required minlength="6">
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label>บทบาท</label>
                            <select name="role" class="form-select">
                                <option value="member">Member</option>
                                <option value="admin">Admin</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>ยอดเงินเริ่มต้น (บาท)</label>
                            <input type="number" step="0.01" min="0" name="balance" class="form-control" value="0">
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-secondary">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">ยกเลิก</button>
                    <button type="submit" class="btn btn-success"><i class="fa-solid fa-user-plus me-1"></i>เพิ่มผู้ใช้</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Edit User Modal -->
    <div class="modal fade" id="editUserModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <form method="POST" class="modal-content bg-dark text-light border-secondary" id="editUserForm">
                <div class="modal-header border-secondary">
                    <h5 class="modal-title"><i class="fa-solid fa-user-pen me-2"></i>แก้ไขผู้ใช้: <span id="editUserName"></span></h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="action" value="edit_user">
                    <input type="hidden" name="user_id" id="editUserId">
                    <div class="mb-3">
                        <label>ชื่อผู้ใช้</label>
                        <input type="text" id="editUserNameInput" class="form-control" disabled>
                    </div>
                    <div class="mb-3">
                        <label>อีเมล</label>
                        <input type="text" id="editUserEmailInput" class="form-control" disabled>
                    </div>
                    <div class="mb-3">
                        <label>บทบาท (Role)</label>
                        <select name="role" id="editUserRole" class="form-select">
                            <option value="member">Member</option>
                            <option value="admin">Admin</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label>ยอดเงิน (บาท)</label>
                        <div class="input-group">
                            <span class="input-group-text bg-dark border-secondary text-warning"><i class="fa-solid fa-coins"></i></span>
                            <input type="number" step="0.01" min="0" name="balance" id="editUserBalance" class="form-control" required>
                        </div>
                        <small class="text-muted">แก้ไขยอดเงินโดยตรง (ระวัง!)</small>
                    </div>
                    <div class="mb-3">
                        <label>DISCORD ID</label>
                        <div class="input-group">
                            <span class="input-group-text bg-dark border-secondary text-white" style="background:#5865F2 !important;"><i class="fa-brands fa-discord"></i></span>
                            <input type="text" id="editUserDiscord" class="form-control" disabled>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-secondary">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">ยกเลิก</button>
                    <button type="submit" class="btn btn-warning"><i class="fa-solid fa-save me-1"></i>บันทึก</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Reset Password Modal -->
    <div class="modal fade" id="resetPasswordModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <form method="POST" class="modal-content bg-dark text-light border-secondary">
                <div class="modal-header border-secondary">
                    <h5 class="modal-title"><i class="fa-solid fa-key me-2"></i>รีเซ็ตรหัสผ่าน: <span id="resetPwUsername"></span></h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="action" value="reset_password">
                    <input type="hidden" name="user_id" id="resetPwUserId">
                    <div class="mb-3">
                        <label>รหัสผ่านใหม่ (อย่างน้อย 6 ตัวอักษร)</label>
                        <input type="password" name="new_password" class="form-control" required minlength="6" placeholder="รหัสผ่านใหม่...">
                    </div>
                    <div class="alert" style="background:rgba(255,193,7,0.15);border:1px solid #ffc107;color:#ffc107;">
                        <i class="fa-solid fa-triangle-exclamation me-2"></i>รหัสผ่านเดิมจะถูกแทนที่ทันที ไม่สามารถกู้คืนได้
                    </div>
                </div>
                <div class="modal-footer border-secondary">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">ยกเลิก</button>
                    <button type="submit" class="btn btn-info"><i class="fa-solid fa-key me-1"></i>รีเซ็ตรหัสผ่าน</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Add Redeem Code Modal -->
    <div class="modal fade" id="addRedeemModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <form method="POST" class="modal-content bg-dark text-light border-secondary">
                <div class="modal-header border-secondary">
                    <h5 class="modal-title"><i class="fa-solid fa-ticket me-2"></i>สร้าง Redeem Code</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="action" value="add_redeem">
                    <div class="mb-3">
                        <label>Redeem Code</label>
                        <div class="input-group">
                            <input type="text" name="code" id="redeemCodeInput" class="form-control" required placeholder="ใส่โค้ดที่นี่...">
                            <button type="button" class="btn btn-secondary" onclick="generateRandomCode()">สุ่ม</button>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label>จำนวนเงิน (บาท)</label>
                        <input type="number" step="0.01" min="1" name="amount" class="form-control" required placeholder="100.00">
                    </div>
                    <div class="mb-3">
                        <label>จำนวนคนที่ใช้ได้ (Limit)</label>
                        <input type="number" min="1" name="max_uses" class="form-control" value="1" required>
                    </div>
                </div>
                <div class="modal-footer border-secondary">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">ยกเลิก</button>
                    <button type="submit" class="btn btn-success"><i class="fa-solid fa-save me-1"></i>บันทึก</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function generateRandomCode() {
            const chars = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
            let result = 'XSTORE-';
            for (let i = 0; i < 10; i++) {
                result += chars.charAt(Math.floor(Math.random() * chars.length));
            }
            document.getElementById('redeemCodeInput').value = result;
        }

        function quickStock(id, data) {
            document.getElementById('quickStockProductId').value = id;
            document.getElementById('quickStockData').value = data;
            var myModal = new bootstrap.Modal(document.getElementById('quickStockModal'));
            myModal.show();
        }

        function toggleRentalFields() {
            const isRental = document.getElementById('productRental').value == '1';
            document.getElementById('rentalFields').style.display = isRental ? 'block' : 'none';
        }

        function editProduct(product) {
            document.getElementById('productAction').value = 'edit_product';
            document.getElementById('productId').value = product.id;
            document.getElementById('productName').value = product.name;
            document.getElementById('productCategory').value = product.category_id;
            document.getElementById('productPrice').value = product.price;
            document.getElementById('productImage').value = product.image_url;
            document.getElementById('productDesc').value = product.description;
            document.getElementById('productStock').value = product.stock_data;
            document.getElementById('productStatus').value = product.is_active;
            
            document.getElementById('productRental').value = product.is_rental;
            document.getElementById('productPrice1d').value = product.price_1d;
            document.getElementById('productPrice7d').value = product.price_7d;
            document.getElementById('productPrice30d').value = product.price_30d;
            toggleRentalFields();

            document.getElementById('productModalTitle').innerText = 'แก้ไขสินค้า';
            var myModal = new bootstrap.Modal(document.getElementById('addProductModal'));
            myModal.show();
        }
        
        // Reset form when modal closed
        document.getElementById('addProductModal').addEventListener('hidden.bs.modal', function () {
            document.getElementById('productForm').reset();
            document.getElementById('productAction').value = 'add_product';
            document.getElementById('productModalTitle').innerText = 'เพิ่มสินค้าใหม่';
        });

        // ---- User Management Functions ----
        function editUser(user) {
            document.getElementById('editUserId').value       = user.id;
            document.getElementById('editUserName').innerText  = user.username;
            document.getElementById('editUserNameInput').value = user.username;
            document.getElementById('editUserEmailInput').value= user.email;
            document.getElementById('editUserRole').value      = user.role;
            document.getElementById('editUserBalance').value   = user.balance;
            document.getElementById('editUserDiscord').value   = user.discord_id || 'ยังไม่เชื่อมต่อ';
            new bootstrap.Modal(document.getElementById('editUserModal')).show();
        }

        function resetPassword(uid, username) {
            document.getElementById('resetPwUserId').value     = uid;
            document.getElementById('resetPwUsername').innerText = username;
            new bootstrap.Modal(document.getElementById('resetPasswordModal')).show();
        }

        function filterUsers() {
            const q = document.getElementById('userSearchInput').value.toLowerCase();
            document.querySelectorAll('#usersTableBody tr').forEach(row => {
                const name  = row.dataset.name  || '';
                const email = row.dataset.email || '';
                row.style.display = (name.includes(q) || email.includes(q)) ? '' : 'none';
            });
        }
    </script>
</body>
</html>
