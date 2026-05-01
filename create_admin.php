<?php
require_once 'config/database.php';

// Hapus semua admin lama
$pdo->prepare("DELETE FROM users WHERE role='admin'")->execute();

// Buat admin baru dengan password admin123
$hash = password_hash('admin123', PASSWORD_DEFAULT);
$stmt = $pdo->prepare("INSERT INTO users (username, password, email, fullname, role) VALUES ('admin', ?, 'admin@maroon.com', 'Administrator', 'admin')");
$stmt->execute([$hash]);

// Cek apakah user demo ada
$check = $pdo->prepare("SELECT COUNT(*) FROM users WHERE username='user'");
$check->execute();
if($check->fetchColumn() == 0) {
    $hash_user = password_hash('user123', PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("INSERT INTO users (username, password, email, fullname, role) VALUES ('user', ?, 'user@maroon.com', 'Customer User', 'user')");
    $stmt->execute([$hash_user]);
}

echo "<div style='text-align: center; margin-top: 50px; font-family: Arial;'>";
echo "<h1 style='color: green;'>✅ Database Berhasil Diperbarui!</h1>";
echo "<h2>Akun Admin</h2>";
echo "<p><strong>Username:</strong> admin</p>";
echo "<p><strong>Password:</strong> admin123</p>";
echo "<hr>";
echo "<h2>Akun User Demo</h2>";
echo "<p><strong>Username:</strong> user</p>";
echo "<p><strong>Password:</strong> user123</p>";
echo "<hr>";
echo "<a href='login_admin.php' style='background: #dc3545; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; margin: 5px;'>Login Admin</a>";
echo "<a href='login_user.php' style='background: #28a745; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; margin: 5px;'>Login User</a>";
echo "<a href='index.php' style='background: #6b21a5; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; margin: 5px;'>Halaman Intro</a>";
echo "<a href='home.php' style='background: #17a2b8; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; margin: 5px;'>Lihat Toko</a>";
echo "</div>";
?>