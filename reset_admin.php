<?php
$host = 'localhost'; $user = 'root'; $pass = '';
try {
    $pdo = new PDO("mysql:host=$host;dbname=maroon_parfume;charset=utf8", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Update password admin menjadi plain text
    $pdo->prepare("UPDATE users SET password = 'admin123' WHERE username = 'admin'")->execute();
    
    echo "<div style='text-align:center;margin-top:50px;font-family:Arial;'>";
    echo "<h1 style='color:green;'>✅ Admin Berhasil Direset!</h1>";
    echo "<p><strong>Username:</strong> admin</p>";
    echo "<p><strong>Password:</strong> admin123</p>";
    echo "<hr>";
    echo "<a href='login_admin.php' style='background:#dc3545;color:white;padding:10px 20px;text-decoration:none;border-radius:5px;'>Login Admin</a>";
    echo "<a href='login_user.php' style='background:#28a745;color:white;padding:10px 20px;text-decoration:none;border-radius:5px;margin-left:10px;'>Login User</a>";
    echo "</div>";
} catch(PDOException $e) { die("Error: " . $e->getMessage()); }
?>