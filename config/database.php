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

function isAdminLoggedIn() {
    return isset($_SESSION['admin_id']) && isset($_SESSION['admin_role']) && $_SESSION['admin_role'] == 'admin';
}

function isUserLoggedIn() {
    return isset($_SESSION['user_id']) && isset($_SESSION['user_role']) && $_SESSION['user_role'] == 'user';
}

function redirect($url) {
    header("Location: $url");
    exit();
}

function getRating($pdo, $product_id) {
    $stmt = $pdo->prepare("SELECT COALESCE(ROUND(AVG(rating)), 0) as avg, COUNT(*) as total FROM reviews WHERE product_id = ?");
    $stmt->execute([$product_id]);
    $result = $stmt->fetch();
    return [
        'avg' => (int)$result['avg'],
        'total' => (int)$result['total']
    ];
}
?>