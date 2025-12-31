<?php
require 'config.php';
// Games are now loaded from config.php to be shared with play.php
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Situs Slot Gacor Uang Asli Terlengkap 2025</title>
    <meta name="description" content="Mainkan Slot Gacor Uang Asli. Deposit aman, withdraw cepat, RTP tinggi x50000!">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body { background-color: #050816; color: #f9fafb; font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif; }
        .btn-gradient { background: linear-gradient(to bottom, #fbbf24, #d97706); border: 1px solid #f59e0b; }
        .btn-solid { background: #2543eb; border: 1px solid #1d39d8; }
        .game-card:hover { transform: translateY(-5px); transition: all 0.3s; box-shadow: 0 0 15px rgba(251, 191, 36, 0.3); }
        .nav-icon { filter: brightness(0) invert(1); opacity: 0.7; }
        .nav-active .nav-icon { opacity: 1; filter: sepia(100%) hue-rotate(5deg) saturate(500%); }
    </style>
</head>
<body class="flex flex-col min-h-screen pb-20">
    
    <!-- Header -->
    <header class="fixed top-0 w-full z-50 bg-[#0f172a] border-b border-[#3845f8]">
        <div class="container mx-auto px-4 py-2 flex justify-between items-center">
            <a href="index.php">
                <img src="https://pixel.gambar-lp.com/togel138/logo-shimmer-togel138.webp" alt="Logo" class="h-8 md:h-10 w-auto">
            </a>
            <div class="hidden md:flex gap-3">
                <?php if(isset($_SESSION['user_id'])): ?>
                    <a href="dashboard.php" class="btn-solid px-4 py-2 rounded font-bold text-white text-sm">DASHBOARD</a>
                    <a href="logout.php" class="border border-red-500 text-red-500 px-4 py-2 rounded font-bold text-sm hover:bg-red-500 hover:text-white">LOGOUT</a>
                <?php else: ?>
                    <a href="login.php" class="btn-solid px-6 py-2 rounded font-bold text-white uppercase text-sm">Masuk</a>
                    <a href="register.php" class="btn-gradient px-6 py-2 rounded font-bold text-[#111827] uppercase text-sm">Daftar</a>
                <?php endif; ?>
            </div>
            <!-- Mobile Menu Icon -->
            <a href="login.php" class="md:hidden text-white text-2xl">
                <i class="fas fa-sign-in-alt"></i>
            </a>
        </div>
    </header>

    <!-- Main Content -->
    <main class="mt-[60px] md:mt-[70px] container mx-auto px-2 md:px-4 max-w-6xl">
        
        <!-- Hero Banner -->
        <div class="rounded-xl overflow-hidden shadow-2xl mb-6">
            <img src="https://pixel.gambar-lp.com/togel138/banner-demoaduhai.webp" alt="Banner Slot Gacor" class="w-full h-auto">
        </div>

        <!-- Mobile Action Buttons -->
        <div class="flex gap-2 mb-6 md:hidden">
            <a href="register.php" class="flex-1 btn-gradient text-[#111827] font-bold py-3 rounded text-center text-lg uppercase">DAFTAR</a>
            <a href="login.php" class="flex-1 btn-solid text-white font-bold py-3 rounded text-center text-lg uppercase">MASUK</a>
        </div>

        <!-- Title Section -->
        <div class="text-center mb-8 bg-[#0f172a] p-4 rounded-lg border border-[#24285e]">
            <h1 class="text-xl md:text-2xl font-bold text-white leading-tight mb-2">
                Situs Slot Gacor ⚡️ x50000 Terlengkap Hari Ini! <br>
                <span class="text-[#fbbf24]">Main Uang Asli & Menang Besar!</span>
            </h1>
            <p class="text-gray-400 text-sm">Nikmati sensasi maxwin dengan RTP tertinggi. Deposit mudah, aman, dan terpercaya.</p>
        </div>

        <!-- Provider Heading -->
        <div class="mb-4 bg-[rgba(36,40,94,0.85)] p-3 rounded text-center md:text-left">
            <h2 class="text-lg font-bold text-white">🔥 Game Slot Populer</h2>
        </div>

        <!-- Game Grid -->
        <div class="grid grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-2 md:gap-4 mb-10">
            <?php foreach($games as $index => $game): ?>
            <article class="game-card bg-[#0f172a] border border-[rgba(125,138,252,0.6)] rounded-lg p-1.5 md:p-2 flex flex-col">
                <div class="relative aspect-[4/3] overflow-hidden rounded-md mb-2 group">
                    <img src="<?php echo $game['img']; ?>" alt="<?php echo $game['name']; ?>" class="object-cover w-full h-full" loading="lazy">
                    
                    <!-- Play Overlay -->
                    <a href="<?php echo isset($_SESSION['user_id']) ? 'play.php?id='.$index : 'login.php'; ?>" 
                       class="absolute inset-0 bg-black/60 flex flex-col items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity duration-200">
                        <div class="w-10 h-10 rounded-full bg-[#fbbf24] flex items-center justify-center text-black mb-1">
                            <i class="fas fa-play ml-1"></i>
                        </div>
                        <span class="text-[10px] font-bold text-white uppercase">Main Sekarang</span>
                    </a>
                </div>
                
                <h3 class="text-[11px] md:text-xs text-[#e5e7eb] font-normal truncate text-center mb-2 px-1">
                    <?php echo $game['name']; ?>
                </h3>
                
                <a href="<?php echo isset($_SESSION['user_id']) ? 'play.php?id='.$index : 'login.php'; ?>" 
                   class="mt-auto block w-full py-1.5 rounded text-[10px] md:text-[11px] font-bold uppercase text-center tracking-wider
                          <?php echo isset($_SESSION['user_id']) ? 'bg-[#2216c7] text-white hover:bg-blue-700' : 'bg-[#fbbf24] text-black hover:bg-yellow-500'; ?>">
                    <?php echo isset($_SESSION['user_id']) ? 'MAIN' : 'LOGIN'; ?>
                </a>
            </article>
            <?php endforeach; ?>
        </div>
        
        <div class="text-center p-4 text-[#e5e7eb] font-bold text-sm bg-[#0f172a] rounded border border-[#24285e]">
             ©Copyright 2025 Togel138 All Rights Reserved.
        </div>

    </main>

    <!-- Mobile Bottom Nav -->
    <nav class="fixed bottom-0 w-full bg-[#0f172a] border-t border-[#3845f8] flex justify-around py-2 z-50 text-[10px] md:hidden">
        <a href="index.php" class="flex flex-col items-center text-[#7d8afc] hover:text-white">
            <img src="https://pixel.gambar-lp.com/misc/1icon-promo.webp" class="w-6 h-6 mb-1">
            <span>HOME</span>
        </a>
        <a href="<?php echo isset($_SESSION['user_id']) ? 'dashboard.php' : 'login.php'; ?>" class="flex flex-col items-center text-[#7d8afc] hover:text-white">
            <img src="https://pixel.gambar-lp.com/misc/1icon-login.webp" class="w-6 h-6 mb-1">
            <span><?php echo isset($_SESSION['user_id']) ? 'DEPOSIT' : 'MASUK'; ?></span>
        </a>
        <a href="register.php" class="flex flex-col items-center text-[#7d8afc] hover:text-white">
             <img src="https://pixel.gambar-lp.com/misc/1icon-daftar.webp" class="w-6 h-6 mb-1">
            <span>DAFTAR</span>
        </a>
        <a href="#" class="flex flex-col items-center text-[#7d8afc] hover:text-white">
             <img src="https://pixel.gambar-lp.com/misc/1icon-live-chat.webp" class="w-6 h-6 mb-1">
            <span>LIVECHAT</span>
        </a>
    </nav>

</body>
</html>