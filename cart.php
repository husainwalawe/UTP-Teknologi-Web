<?php
require_once 'config/database.php';
if(!isUserLoggedIn()) { redirect('login_user.php'); }

if(isset($_GET['remove'])) { $pdo->prepare("DELETE FROM cart WHERE id=? AND user_id=?")->execute([$_GET['remove'], $_SESSION['user_id']]); redirect('cart.php'); }
if(isset($_POST['update'])) { $pdo->prepare("UPDATE cart SET quantity=? WHERE id=? AND user_id=?")->execute([$_POST['quantity'], $_POST['cart_id'], $_SESSION['user_id']]); redirect('cart.php'); }

if(isset($_POST['checkout'])) {
    $address = trim($_POST['address']);
    if(empty($address)) { echo "<script>alert('Alamat tidak boleh kosong!');</script>"; } else {
        $items = $pdo->prepare("SELECT c.*, p.name, p.price FROM cart c JOIN products p ON c.product_id=p.id WHERE c.user_id=?");
        $items->execute([$_SESSION['user_id']]); $items = $items->fetchAll(); $total = 0;
        foreach($items as $item) { $total += $item['price'] * $item['quantity']; }
        try {
            $pdo->beginTransaction();
            $stmt = $pdo->prepare("INSERT INTO orders (user_id, total_amount, address, status) VALUES (?,?,?, 'pending')");
            $stmt->execute([$_SESSION['user_id'], $total, $address]); $order_id = $pdo->lastInsertId();
            $stmt = $pdo->prepare("INSERT INTO order_items (order_id, product_id, product_name, quantity, price) VALUES (?,?,?,?,?)");
            foreach($items as $item) {
                $stmt->execute([$order_id, $item['product_id'], $item['name'], $item['quantity'], $item['price']]);
                $pdo->prepare("UPDATE products SET stock = stock - ? WHERE id = ?")->execute([$item['quantity'], $item['product_id']]);
            }
            $pdo->prepare("DELETE FROM cart WHERE user_id=?")->execute([$_SESSION['user_id']]);
            $pdo->commit();
            echo "<script>alert('Checkout berhasil!'); window.location='user/dashboard.php';</script>";
        } catch(Exception $e) { $pdo->rollBack(); echo "<script>alert('Checkout gagal');</script>"; }
    }
}

$cart = $pdo->prepare("SELECT c.*, p.name, p.price, p.image, p.stock FROM cart c JOIN products p ON c.product_id=p.id WHERE c.user_id=?");
$cart->execute([$_SESSION['user_id']]); $cart_items = $cart->fetchAll(); $total = 0;
foreach($cart_items as $item) { $total += $item['price'] * $item['quantity']; }
?>
<!DOCTYPE html>
<html>
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Keranjang - Maroon Parfume</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"><link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css"><style>.navbar{background:linear-gradient(135deg,#2d1b4e,#1a1a2e);padding:15px 0;}.navbar-brand,.nav-link{color:white!important;}.btn-purple{background:#6b21a5;color:white;border:none;padding:10px 25px;border-radius:30px;}.cart-item{background:white;border-radius:12px;padding:15px;margin-bottom:15px;box-shadow:0 2px 8px rgba(0,0,0,0.05);}.cart-img{width:60px;height:60px;object-fit:cover;border-radius:10px;}footer{background:#1a1a2e;color:white;padding:30px 0;margin-top:50px;text-align:center;}.btn-intro{background:#17a2b8;color:white!important;border-radius:25px;padding:8px 20px!important;}</style></head>
<body>
<nav class="navbar navbar-expand-lg"><div class="container"><a class="navbar-brand" href="home.php"><i class="fas fa-crown"></i> Maroon Parfume</a><div class="collapse navbar-collapse"><ul class="navbar-nav ms-auto"><li class="nav-item"><a class="nav-link" href="home.php">Beranda</a></li><li class="nav-item"><a class="nav-link" href="cart.php">Keranjang</a></li><li class="nav-item"><a class="nav-link btn-intro" href="index.php">Intro</a></li><li class="nav-item"><a class="nav-link" href="user/dashboard.php">Dashboard</a></li><li class="nav-item"><a class="nav-link" href="#">Hi, <?= htmlspecialchars($_SESSION['user_username']) ?></a></li><li class="nav-item"><a class="nav-link btn-logout" href="logout.php">Logout</a></li></ul></div></div></nav>
<div class="container py-5"><h1 class="mb-4"><i class="fas fa-shopping-cart"></i> Keranjang Belanja</h1>
<?php if(count($cart_items) > 0): ?>
<div class="row"><div class="col-md-8"><?php foreach($cart_items as $item): ?><div class="cart-item d-flex justify-content-between align-items-center flex-wrap"><div class="d-flex align-items-center gap-3"><?php if($item['image'] && file_exists('assets/images/'.$item['image'])): ?><img src="assets/images/<?= $item['image'] ?>" class="cart-img"><?php else: ?><i class="fas fa-perfume fa-2x text-purple"></i><?php endif; ?><div><h5 class="mb-1"><?= htmlspecialchars($item['name']) ?></h5><p class="text-purple fw-bold mb-0">Rp <?= number_format($item['price'],0,',','.') ?></p></div></div><form method="POST" class="d-flex gap-2 align-items-center mt-2 mt-sm-0"><input type="hidden" name="cart_id" value="<?= $item['id'] ?>"><input type="number" name="quantity" value="<?= $item['quantity'] ?>" min="1" max="<?= $item['stock'] ?>" class="form-control w-50" style="max-width:80px;"><button type="submit" name="update" class="btn btn-sm btn-secondary">Update</button></form><div class="text-end mt-2 mt-sm-0"><p class="fw-bold mb-1">Rp <?= number_format($item['price'] * $item['quantity'],0,',','.') ?></p><a href="?remove=<?= $item['id'] ?>" class="text-danger small" onclick="return confirm('Hapus item?')">Hapus</a></div></div><?php endforeach; ?></div><div class="col-md-4"><div class="bg-white p-4 rounded-4 shadow-sm"><h4>Ringkasan</h4><hr><div class="d-flex justify-content-between mb-3"><span>Total Item:</span><span><?= count($cart_items) ?> produk</span></div><div class="d-flex justify-content-between"><span class="fw-bold">Total:</span><span class="fw-bold text-purple fs-4">Rp <?= number_format($total,0,',','.') ?></span></div><form method="POST" class="mt-4"><textarea name="address" class="form-control mb-3" rows="3" placeholder="Alamat lengkap..." required></textarea><button type="submit" name="checkout" class="btn-purple w-100">Checkout</button></form></div></div></div>
<?php else: ?><div class="text-center py-5 bg-white rounded-4"><i class="fas fa-shopping-cart fa-4x text-secondary mb-3"></i><p class="fs-5">Keranjang kosong</p><a href="home.php" class="btn-purple mt-3">Belanja</a></div><?php endif; ?>
</div>
<footer><div class="container"><p>&copy; 2026 Maroon Parfume - Husain (065124069)</p></div></footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<style>.btn-logout{background:#6c757d;color:white!important;border-radius:25px;padding:8px 20px!important;}.btn-logout:hover{background:#5a6268;}.text-purple{color:#6b21a5;}</style>
</body>
</html>