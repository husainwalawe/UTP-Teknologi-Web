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

$error = ''; $success = '';
if($_POST) {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $confirm = $_POST['confirm_password'];
    $email = trim($_POST['email']);
    $fullname = trim($_POST['fullname']);
    
    if(empty($username) || empty($password) || empty($email)) {
        $error = "Semua field wajib diisi!";
    } elseif($password != $confirm) {
        $error = "Password tidak cocok!";
    } elseif(strlen($password) < 4) {
        $error = "Password minimal 4 karakter!";
    } else {
        $check = $pdo->prepare("SELECT COUNT(*) FROM users WHERE username = ?");
        $check->execute([$username]);
        if($check->fetchColumn() > 0) {
            $error = "Username sudah digunakan!";
        } else {
            $check = $pdo->prepare("SELECT COUNT(*) FROM users WHERE email = ?");
            $check->execute([$email]);
            if($check->fetchColumn() > 0) {
                $error = "Email sudah terdaftar!";
            } else {
                $stmt = $pdo->prepare("INSERT INTO users (username, password, email, fullname, role) VALUES (?,?,?,?, 'user')");
                $stmt->execute([$username, $password, $email, $fullname]);
                $success = "Registrasi berhasil! Silakan login.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Daftar - Maroon Parfume</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"><link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css"><style>body{background:linear-gradient(135deg,#667eea,#764ba2);min-height:100vh;display:flex;align-items:center;}.register-card{background:white;border-radius:20px;padding:40px;box-shadow:0 20px 40px rgba(0,0,0,0.1);width:100%;max-width:500px;}.btn-register{background:linear-gradient(135deg,#667eea,#764ba2);color:white;border:none;padding:12px;border-radius:10px;width:100%;font-weight:bold;}</style></head>
<body><div class="container d-flex justify-content-center"><div class="register-card"><div class="text-center mb-4"><i class="fas fa-user-plus fa-3x text-purple"></i><h2 class="mt-2">Daftar Akun Baru</h2><p class="text-muted">Bergabunglah sebagai pelanggan</p></div><?php if($error): ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?><?php if($success): ?><div class="alert alert-success"><?= $success ?> <a href="login_user.php">Login</a></div><?php endif; ?><form method="POST"><div class="mb-3"><input type="text" name="username" class="form-control" placeholder="Username" required></div><div class="mb-3"><input type="text" name="fullname" class="form-control" placeholder="Nama Lengkap"></div><div class="mb-3"><input type="email" name="email" class="form-control" placeholder="Email" required></div><div class="mb-3"><input type="password" name="password" class="form-control" placeholder="Password" required></div><div class="mb-3"><input type="password" name="confirm_password" class="form-control" placeholder="Konfirmasi Password" required></div><button type="submit" class="btn-register">Daftar</button></form><p class="text-center mt-4">Sudah punya akun? <a href="login_user.php">Login</a></p><p class="text-center"><a href="index.php">Kembali ke Intro</a> | <a href="home.php">Kembali ke Toko</a></p></div></div></body>
</html>