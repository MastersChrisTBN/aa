<?php
require 'config.php';
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Validate Game ID
$game_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if (!isset($games[$game_id])) {
    header("Location: index.php");
    exit;
}

$game = $games[$game_id];
$user_id = $_SESSION['user_id'];

// Get latest balance
$stmt = $pdo->prepare("SELECT balance FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user_data = $stmt->fetch();
$balance = $user_data['balance'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <title>Main <?= htmlspecialchars($game['name']) ?> - Slot Uang Asli</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body, html { height: 100%; margin: 0; background-color: #000; overflow: hidden; }
        .iframe-container { width: 100%; height: calc(100% - 50px); border: none; }
    </style>
</head>
<body class="flex flex-col h-screen">
    
    <!-- Game Header -->
    <div class="h-[50px] bg-[#0f172a] border-b border-[#3845f8] flex justify-between items-center px-4 text-white">
        <div class="flex items-center gap-3">
            <a href="index.php" class="text-gray-400 hover:text-white">
                <i class="fas fa-arrow-left text-xl"></i>
            </a>
            <span class="font-bold text-sm md:text-base truncate max-w-[150px] md:max-w-none"><?= htmlspecialchars($game['name']) ?></span>
        </div>
        
        <div class="flex items-center gap-4">
            <div class="flex flex-col items-end">
                <span class="text-[10px] text-gray-400">Saldo Anda</span>
                <span class="text-sm font-bold text-[#fbbf24]">Rp <?= number_format($balance, 0, ',', '.') ?></span>
            </div>
            <a href="dashboard.php" class="bg-[#2543eb] hover:bg-[#1d39d8] text-white text-xs font-bold px-3 py-1.5 rounded">
                DEPOSIT
            </a>
        </div>
    </div>

    <!-- Game Frame -->
    <iframe src="<?= $game['link'] ?>" class="iframe-container" allowfullscreen></iframe>

</body>
</html>