<?php
session_start();

$host = 'localhost';
$user = 'root';
$pass = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=maroon_parfume;charset=utf8", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Koneksi gagal: " . $e->getMessage());
}

$error = '';
if($_POST) {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    
    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ? AND role = 'user'");
    $stmt->execute([$username]);
    $user = $stmt->fetch();
    
    if($user && $user['password'] == $password) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_username'] = $user['username'];
        $_SESSION['user_role'] = $user['role'];
        header("Location: home.php");
        exit();
    } else {
        $error = "Username atau password salah!";
    }
}
?>
<!DOCTYPE html>
<html>
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Login User - Maroon Parfume</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"><link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css"><style>body{background:linear-gradient(135deg,#667eea,#764ba2);min-height:100vh;display:flex;align-items:center;}.login-card{background:white;border-radius:20px;padding:40px;box-shadow:0 20px 40px rgba(0,0,0,0.1);width:100%;max-width:400px;}.btn-login{background:#28a745;color:white;border:none;padding:12px;border-radius:10px;width:100%;font-weight:bold;}</style></head>
<body><div class="container d-flex justify-content-center"><div class="login-card"><div class="text-center mb-4"><i class="fas fa-user fa-3x text-success"></i><h2 class="mt-2">User Login</h2><p class="text-muted">Masuk ke akun pelanggan</p></div><?php if($error): ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?><form method="POST"><div class="mb-3"><input type="text" name="username" class="form-control" placeholder="Username" value="user" required></div><div class="mb-3"><input type="password" name="password" class="form-control" placeholder="Password" value="user123" required></div><button type="submit" class="btn-login">Login sebagai User</button></form><p class="text-center mt-3">Belum punya akun? <a href="register.php">Daftar</a></p><div class="text-center mt-2"><a href="index.php" class="text-decoration-none">← Kembali ke Intro</a><span class="mx-2">|</span><a href="home.php" class="text-decoration-none">← Kembali ke Toko</a></div><div class="alert alert-info mt-3 small text-center"><strong>Username:</strong> user<br><strong>Password:</strong> user123</div></div></div></body>
</html>