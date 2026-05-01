<?php
require_once 'config/database.php';

if(isset($_POST['add_to_cart']) && isUserLoggedIn()) {
    $product_id = (int)$_POST['product_id'];
    $check = $pdo->prepare("SELECT * FROM cart WHERE user_id=? AND product_id=?");
    $check->execute([$_SESSION['user_id'], $product_id]);
    if($check->rowCount() > 0) {
        $pdo->prepare("UPDATE cart SET quantity = quantity + 1 WHERE user_id=? AND product_id=?")->execute([$_SESSION['user_id'], $product_id]);
    } else {
        $pdo->prepare("INSERT INTO cart (user_id, product_id, quantity) VALUES (?,?,1)")->execute([$_SESSION['user_id'], $product_id]);
    }
    echo "<script>alert('Ditambahkan ke keranjang!');</script>";
}

if(isset($_POST['add_review']) && isUserLoggedIn()) {
    $pdo->prepare("INSERT INTO reviews (product_id, user_id, rating, comment) VALUES (?,?,?,?)")->execute([$_POST['product_id'], $_SESSION['user_id'], $_POST['rating'], $_POST['comment']]);
    echo "<script>alert('Review berhasil!'); window.location='home.php?detail={$_POST['product_id']}';</script>";
}

$detail_id = isset($_GET['detail']) ? (int)$_GET['detail'] : 0;
$product_detail = null;
if($detail_id) {
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id=?");
    $stmt->execute([$detail_id]);
    $product_detail = $stmt->fetch();
}

$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Maroon Parfume - Toko Parfum Premium</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .navbar { background: linear-gradient(135deg, #2d1b4e, #1a1a2e); padding: 15px 0; }
        .navbar-brand, .nav-link { color: white !important; }
        .navbar-brand i { color: #d4af37; margin-right: 8px; }
        .nav-link { padding: 8px 16px !important; margin: 0 4px; border-radius: 8px; transition: 0.3s; }
        .nav-link:hover { background: rgba(255,255,255,0.1); }
        .nav-link.active { background: #6b21a5; }
        .btn-login-admin { background: #dc3545; color: white !important; border-radius: 25px; padding: 8px 20px !important; }
        .btn-login-user { background: #28a745; color: white !important; border-radius: 25px; padding: 8px 20px !important; }
        .btn-logout { background: #6c757d; color: white !important; border-radius: 25px; padding: 8px 20px !important; }
        .btn-cart { background: #ffc107; color: #1a1a2e !important; border-radius: 25px; padding: 8px 20px !important; font-weight: bold; }
        .btn-admin-panel { background: #6b21a5; color: white !important; border-radius: 25px; padding: 8px 20px !important; }
        .btn-intro { background: #17a2b8; color: white !important; border-radius: 25px; padding: 8px 20px !important; }
        .hero { background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), url('assets/images/images.jpg'); background-size: cover; background-position: center; height: 500px; display: flex; align-items: center; text-align: center; color: white; }
        .hero h1 { font-size: 56px; font-weight: bold; margin-bottom: 20px; }
        .btn-gold { background: #d4af37; color: #1a1a2e; padding: 12px 30px; border-radius: 30px; font-weight: bold; text-decoration: none; display: inline-block; }
        .product-card { background: white; border-radius: 15px; overflow: hidden; margin-bottom: 25px; box-shadow: 0 5px 15px rgba(0,0,0,0.08); transition: 0.3s; }
        .product-card:hover { transform: translateY(-5px); }
        .product-img { height: 220px; background: linear-gradient(135deg, #f3e8ff, #e9d5ff); display: flex; align-items: center; justify-content: center; overflow: hidden; }
        .product-img img { width: 100%; height: 100%; object-fit: cover; }
        .product-img i { font-size: 80px; color: #6b21a5; }
        .product-info { padding: 20px; }
        .price { color: #6b21a5; font-size: 22px; font-weight: bold; }
        .category-badge { background: #f3e8ff; color: #6b21a5; padding: 4px 12px; border-radius: 20px; font-size: 11px; display: inline-block; }
        .rating i { color: #ffc107; font-size: 13px; }
        .btn-purple { background: #6b21a5; color: white; border: none; padding: 10px 25px; border-radius: 30px; }
        .btn-outline-purple { border: 2px solid #6b21a5; color: #6b21a5; background: transparent; padding: 8px 20px; border-radius: 30px; text-decoration: none; display: inline-block; }
        .btn-outline-purple:hover { background: #6b21a5; color: white; }
        footer { background: #1a1a2e; color: white; padding: 40px 0; margin-top: 50px; text-align: center; }
        .detail-img { width: 100%; max-height: 400px; object-fit: cover; border-radius: 15px; }
        .review-box { background: #f8f9fa; border-radius: 12px; padding: 20px; margin-bottom: 20px; }
        .text-purple { color: #6b21a5; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg fixed-top">
    <div class="container">
        <a class="navbar-brand" href="home.php"><i class="fas fa-crown"></i> Maroon Parfume</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"><span class="navbar-toggler-icon bg-white rounded"></span></button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link <?= $current_page == 'home.php' && !isset($_GET['detail']) ? 'active' : '' ?>" href="home.php"><i class="fas fa-home"></i> Beranda</a></li>
                <li class="nav-item"><a class="nav-link" href="#produk"><i class="fas fa-perfume"></i> Produk</a></li>
                <li class="nav-item"><a class="nav-link btn-intro" href="index.php"><i class="fas fa-star"></i> Intro</a></li>
                <?php if(isUserLoggedIn()): ?>
                    <li class="nav-item"><a class="nav-link btn-cart" href="cart.php"><i class="fas fa-shopping-cart"></i> Keranjang</a></li>
                    <li class="nav-item"><a class="nav-link" href="user/dashboard.php"><i class="fas fa-user"></i> Dashboard</a></li>
                    <li class="nav-item"><span class="nav-link text-warning"><i class="fas fa-user-circle"></i> <?= htmlspecialchars($_SESSION['user_username']) ?></span></li>
                    <li class="nav-item"><a class="nav-link btn-logout" href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
                <?php elseif(isAdminLoggedIn()): ?>
                    <li class="nav-item"><a class="nav-link btn-admin-panel" href="admin/"><i class="fas fa-tachometer-alt"></i> Admin Panel</a></li>
                    <li class="nav-item"><span class="nav-link text-warning"><i class="fas fa-user-shield"></i> Admin, <?= htmlspecialchars($_SESSION['admin_username']) ?></span></li>
                    <li class="nav-item"><a class="nav-link btn-logout" href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
                <?php else: ?>
                    <li class="nav-item"><a class="nav-link btn-login-admin" href="login_admin.php"><i class="fas fa-user-shield"></i> Admin</a></li>
                    <li class="nav-item"><a class="nav-link btn-login-user" href="login_user.php"><i class="fas fa-user"></i> User</a></li>
                    <li class="nav-item"><a class="nav-link btn-login-user" href="register.php" style="background:#17a2b8;"><i class="fas fa-user-plus"></i> Daftar</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>
<div style="height: 85px;"></div>

<?php if($product_detail): ?>
<div class="container py-5">
    <div class="row">
        <div class="col-md-6"><div class="bg-light rounded-4 p-4 text-center"><?php if($product_detail['image'] && file_exists('assets/images/'.$product_detail['image'])): ?><img src="assets/images/<?= $product_detail['image'] ?>" class="detail-img"><?php else: ?><i class="fas fa-perfume" style="font-size:200px;color:#6b21a5;"></i><?php endif; ?></div></div>
        <div class="col-md-6">
            <h1 class="display-5 fw-bold"><?= htmlspecialchars($product_detail['name']) ?></h1>
            <span class="category-badge"><?= $product_detail['category'] ?></span>
            <?php $rating = getRating($pdo, $product_detail['id']); ?>
            <div class="rating my-3"><?php for($i=1;$i<=5;$i++): ?><?= $i<=$rating['avg'] ? '<i class="fas fa-star"></i>' : '<i class="far fa-star"></i>' ?><?php endfor; ?><span class="text-muted ms-2">(<?= $rating['total'] ?> ulasan)</span></div>
            <div class="price my-3">Rp <?= number_format($product_detail['price'],0,',','.') ?></div>
            <p class="text-secondary"><?= nl2br(htmlspecialchars($product_detail['description'])) ?></p>
            <p><strong>Stok:</strong> <?= $product_detail['stock'] ?> botol</p>
            <?php if(isUserLoggedIn() && $product_detail['stock'] > 0): ?>
            <form method="POST" class="mt-4"><input type="hidden" name="product_id" value="<?= $product_detail['id'] ?>"><button type="submit" name="add_to_cart" class="btn-purple"><i class="fas fa-cart-plus"></i> Tambah ke Keranjang</button></form>
            <?php elseif(!isUserLoggedIn() && !isAdminLoggedIn()): ?><a href="login_user.php" class="btn btn-secondary">Login sebagai User untuk membeli</a><?php endif; ?>
            <a href="home.php" class="d-block mt-4 text-purple text-decoration-none">← Kembali ke Beranda</a>
        </div>
    </div>
    <div class="mt-5">
        <h3 class="mb-4"><i class="fas fa-star text-warning"></i> Ulasan Pelanggan</h3>
        <?php if(isUserLoggedIn()): ?>
        <div class="review-box"><h5>Tulis Ulasan Anda</h5><form method="POST"><input type="hidden" name="product_id" value="<?= $product_detail['id'] ?>"><div class="mb-3"><select name="rating" class="form-select w-auto"><option value="5">⭐⭐⭐⭐⭐</option><option value="4">⭐⭐⭐⭐</option><option value="3">⭐⭐⭐</option><option value="2">⭐⭐</option><option value="1">⭐</option></select></div><div class="mb-3"><textarea name="comment" class="form-control" rows="3" placeholder="Tulis komentar Anda..." required></textarea></div><button type="submit" name="add_review" class="btn-purple">Kirim Ulasan</button></form></div>
        <?php elseif(!isAdminLoggedIn()): ?><div class="alert alert-info">Silakan <a href="login_user.php">login sebagai user</a> untuk menulis ulasan.</div><?php endif; ?>
        <?php $reviews = $pdo->prepare("SELECT r.*, u.username FROM reviews r JOIN users u ON r.user_id=u.id WHERE product_id=? ORDER BY r.created_at DESC"); $reviews->execute([$product_detail['id']]); while($review = $reviews->fetch()): ?>
        <div class="border-bottom pb-3 mb-3"><div class="d-flex justify-content-between"><div><strong><?= htmlspecialchars($review['username']) ?></strong><div class="rating mt-1"><?php for($i=1;$i<=5;$i++): ?><?= $i<=$review['rating'] ? '<i class="fas fa-star"></i>' : '<i class="far fa-star"></i>' ?><?php endfor; ?></div></div><small class="text-muted"><?= date('d M Y', strtotime($review['created_at'])) ?></small></div><p class="mt-2 text-secondary"><?= htmlspecialchars($review['comment']) ?></p></div>
        <?php endwhile; ?>
    </div>
</div>
<?php else: ?>
<div class="hero"><div class="container"><h1>Maroon Parfume</h1><p>Temukan aroma yang mencerminkan kepribadian Anda</p><a href="#produk" class="btn-gold">Lihat Koleksi</a></div></div>
<div class="container py-5"><div class="text-center mb-5"><h2 class="fw-bold">Koleksi Unggulan</h2><p class="text-secondary">Nikmati keharuman berkualitas dengan harga terbaik</p></div><div id="produk" class="row"><?php $products = $pdo->query("SELECT * FROM products ORDER BY id")->fetchAll(); foreach($products as $product): $rating = getRating($pdo, $product['id']); ?>
<div class="col-md-3 col-sm-6"><div class="product-card"><div class="product-img"><?php if($product['image'] && file_exists('assets/images/'.$product['image'])): ?><img src="assets/images/<?= $product['image'] ?>"><?php else: ?><i class="fas fa-perfume"></i><?php endif; ?></div><div class="product-info"><h5 class="fw-bold"><?= htmlspecialchars($product['name']) ?></h5><span class="category-badge"><?= $product['category'] ?></span><div class="rating my-2"><?php for($i=1;$i<=5;$i++): ?><?= $i<=$rating['avg'] ? '<i class="fas fa-star"></i>' : '<i class="far fa-star"></i>' ?><?php endfor; ?><span class="text-muted ms-1">(<?= $rating['total'] ?>)</span></div><div class="price my-2">Rp <?= number_format($product['price'],0,',','.') ?></div><div class="d-flex gap-2"><a href="?detail=<?= $product['id'] ?>" class="btn-outline-purple w-100 text-center">Detail</a><?php if(isUserLoggedIn() && $product['stock'] > 0): ?><form method="POST" class="w-100"><input type="hidden" name="product_id" value="<?= $product['id'] ?>"><button type="submit" name="add_to_cart" class="btn-purple w-100 py-2">Keranjang</button></form><?php endif; ?></div></div></div></div>
<?php endforeach; ?></div></div>
<div class="bg-dark text-white py-5 text-center"><div class="container"><h3 class="fw-bold">✨ Free Ongkir! ✨</h3><p>Minimal belanja Rp 300.000 untuk seluruh Indonesia</p><a href="#produk" class="btn btn-outline-light rounded-pill px-4">Belanja Sekarang</a></div></div>
<div class="container py-5 text-center"><div class="row"><div class="col-md-4 mb-3"><i class="fas fa-truck fa-3x text-purple mb-3"></i><h5>Pengiriman Cepat</h5><p class="text-secondary">Sampai dalam 1-3 hari kerja</p></div><div class="col-md-4 mb-3"><i class="fas fa-shield-alt fa-3x text-purple mb-3"></i><h5>100% Original</h5><p class="text-secondary">Produk asli terjamin kualitasnya</p></div><div class="col-md-4 mb-3"><i class="fas fa-undo-alt fa-3x text-purple mb-3"></i><h5>Garansi Retur</h5><p class="text-secondary">7 hari garansi pengembalian</p></div></div></div>
<?php endif; ?>
<footer><div class="container"><p>&copy; 2026 Maroon Parfume - Husain (065124069)</p><p class="small mt-2">Aroma Elegan untuk Setiap Momen</p></div></footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>