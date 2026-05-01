<?php
session_start();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Maroon Parfume - Aroma Elegan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Poppins', 'Segoe UI', sans-serif; overflow-x: hidden; }
        .hero-splash {
            position: relative;
            width: 100%;
            height: 100vh;
            background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.7)), url('assets/images/images.jpg');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: white;
        }
        .hero-splash::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, rgba(107,33,165,0.5), rgba(26,26,46,0.8));
            z-index: 1;
        }
        .splash-content { position: relative; z-index: 10; max-width: 800px; padding: 20px; animation: fadeInUp 1.2s ease-out; }
        @keyframes fadeInUp { from { opacity: 0; transform: translateY(50px); } to { opacity: 1; transform: translateY(0); } }
        .logo-icon { font-size: 80px; color: #d4af37; margin-bottom: 20px; animation: pulse 2s infinite; display: inline-block; }
        @keyframes pulse { 0%,100% { transform: scale(1); text-shadow: 0 0 10px rgba(212,175,55,0.5); } 50% { transform: scale(1.1); text-shadow: 0 0 30px rgba(212,175,55,0.8); } }
        .splash-title { font-size: 64px; font-weight: 800; letter-spacing: 4px; background: linear-gradient(135deg, #fff, #d4af37); -webkit-background-clip: text; background-clip: text; color: transparent; margin-bottom: 20px; text-transform: uppercase; }
        .splash-subtitle { font-size: 20px; font-weight: 300; letter-spacing: 2px; margin-bottom: 40px; }
        .elegant-line { width: 100px; height: 3px; background: linear-gradient(90deg, transparent, #d4af37, #6b21a5, #d4af37, transparent); margin: 20px auto; animation: lineGlow 3s infinite; }
        @keyframes lineGlow { 0%,100% { width: 100px; opacity: 0.5; } 50% { width: 150px; opacity: 1; } }
        .btn-splash { display: inline-block; padding: 14px 45px; font-size: 18px; font-weight: 600; text-decoration: none; border-radius: 50px; transition: all 0.4s ease; margin: 10px; }
        .btn-primary-splash { background: linear-gradient(135deg, #d4af37, #b8942e); color: #1a1a2e; border: none; box-shadow: 0 5px 20px rgba(212,175,55,0.3); }
        .btn-primary-splash:hover { transform: translateY(-3px); box-shadow: 0 10px 30px rgba(212,175,55,0.5); }
        .btn-outline-splash { background: transparent; border: 2px solid #d4af37; color: #d4af37; }
        .btn-outline-splash:hover { background: #d4af37; color: #1a1a2e; transform: translateY(-3px); }
        .countdown { display: flex; justify-content: center; gap: 20px; margin: 30px 0; }
        .countdown-item { background: rgba(255,255,255,0.15); backdrop-filter: blur(10px); border-radius: 15px; padding: 10px 20px; min-width: 80px; text-align: center; border: 1px solid rgba(255,255,255,0.2); }
        .countdown-number { font-size: 28px; font-weight: bold; color: #d4af37; }
        .countdown-label { font-size: 10px; text-transform: uppercase; letter-spacing: 1px; }
        .scroll-indicator { position: absolute; bottom: 30px; left: 50%; transform: translateX(-50%); z-index: 10; text-align: center; animation: bounce 2s infinite; cursor: pointer; }
        .scroll-indicator i { font-size: 30px; color: #d4af37; }
        @keyframes bounce { 0%,100% { transform: translateX(-50%) translateY(0); } 50% { transform: translateX(-50%) translateY(10px); } }
        @media (max-width: 768px) { .splash-title { font-size: 36px; } .splash-subtitle { font-size: 16px; } .logo-icon { font-size: 50px; } .btn-splash { padding: 10px 30px; font-size: 14px; } .countdown-item { min-width: 60px; padding: 5px 10px; } .countdown-number { font-size: 20px; } }
    </style>
</head>
<body>
<div class="hero-splash">
    <div class="splash-content">
        <div class="logo-icon"><i class="fas fa-crown"></i></div>
        <h1 class="splash-title">MAROON PARFUME</h1>
        <div class="elegant-line"></div>
        <p class="splash-subtitle">"Aroma Elegan untuk Setiap Momen Spesial Anda"</p>
        <div class="countdown">
            <div class="countdown-item"><div class="countdown-number" id="days">00</div><div class="countdown-label">Hari</div></div>
            <div class="countdown-item"><div class="countdown-number" id="hours">00</div><div class="countdown-label">Jam</div></div>
            <div class="countdown-item"><div class="countdown-number" id="minutes">00</div><div class="countdown-label">Menit</div></div>
            <div class="countdown-item"><div class="countdown-number" id="seconds">00</div><div class="countdown-label">Detik</div></div>
        </div>
        <div class="mt-4">
            <a href="home.php" class="btn-splash btn-primary-splash"><i class="fas fa-shopping-bag me-2"></i> Belanja Parfume Sekarang <i class="fas fa-arrow-right ms-2"></i></a>
        </div>
        <div class="mt-3">
            <a href="login_admin.php" class="btn-splash btn-outline-splash" style="font-size: 14px; padding: 8px 25px;"><i class="fas fa-user-shield"></i> Login Admin</a>
            <a href="login_user.php" class="btn-splash btn-outline-splash" style="font-size: 14px; padding: 8px 25px;"><i class="fas fa-user"></i> Login User</a>
        </div>
    </div>
    <div class="scroll-indicator" onclick="window.location.href='home.php'"><i class="fas fa-chevron-down"></i><p>SCROLL</p></div>
</div>
<script>
    function updateCountdown() {
        const target = new Date(); target.setDate(target.getDate() + 30); target.setHours(23,59,59,999);
        const diff = target - new Date();
        if(diff <= 0) { document.getElementById('days').innerText='00'; document.getElementById('hours').innerText='00'; document.getElementById('minutes').innerText='00'; document.getElementById('seconds').innerText='00'; return; }
        document.getElementById('days').innerText = String(Math.floor(diff/(1000*60*60*24))).padStart(2,'0');
        document.getElementById('hours').innerText = String(Math.floor((diff%(86400000))/(1000*60*60))).padStart(2,'0');
        document.getElementById('minutes').innerText = String(Math.floor((diff%(3600000))/(1000*60))).padStart(2,'0');
        document.getElementById('seconds').innerText = String(Math.floor((diff%(60000))/1000)).padStart(2,'0');
    }
    updateCountdown(); setInterval(updateCountdown,1000);
</script>
</body>
</html>