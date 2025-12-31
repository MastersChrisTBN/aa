<?php
require 'config.php';
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$msg = '';

// Handle Transactions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $type = $_POST['type'];
    $amount = $_POST['amount'];
    
    $stmt = $pdo->prepare("INSERT INTO transactions (user_id, type, amount, status) VALUES (?, ?, ?, 'pending')");
    $stmt->execute([$user_id, $type, $amount]);
    $msg = ucfirst($type) . " berhasil diajukan! Menunggu konfirmasi admin.";
}

// Get User Data
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

// Get History
$stmt = $pdo->prepare("SELECT * FROM transactions WHERE user_id = ? ORDER BY created_at DESC LIMIT 5");
$stmt->execute([$user_id]);
$history = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <title>Dashboard - Slot Uang Asli</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#050816] min-h-screen text-white">
    <nav class="bg-[#0f172a] border-b border-[#3845f8] p-4 sticky top-0 z-50">
        <div class="container mx-auto flex justify-between items-center">
            <a href="index.php">
                <img src="https://pixel.gambar-lp.com/togel138/logo-shimmer-togel138.webp" class="h-8">
            </a>
            <div class="flex items-center gap-4">
                <div class="hidden md:block text-right mr-2">
                    <div class="text-xs text-gray-400">Saldo Anda</div>
                    <div class="font-bold text-[#fbbf24]">Rp <?= number_format($user['balance'], 0, ',', '.') ?></div>
                </div>
                <a href="logout.php" class="bg-red-600 px-3 py-1 rounded text-xs font-bold hover:bg-red-700">KELUAR</a>
            </div>
        </div>
    </nav>

    <div class="container mx-auto p-4 md:mt-6 pb-20">
        <!-- Mobile Balance Card -->
        <div class="md:hidden bg-gradient-to-r from-[#2216c7] to-[#0f172a] p-4 rounded-lg border border-[#3845f8] mb-6 shadow-lg">
            <div class="text-sm text-gray-300 mb-1">Saldo Aktif</div>
            <div class="text-2xl font-bold text-[#fbbf24]">Rp <?= number_format($user['balance'], 0, ',', '.') ?></div>
        </div>

        <div class="grid md:grid-cols-2 gap-6">
            
            <!-- Transaction Form -->
            <div class="bg-[#0f172a] p-6 rounded-lg border border-[#3845f8]">
                <h2 class="text-xl font-bold mb-4 text-[#fbbf24]">Transaksi Deposit / Withdraw</h2>
                <?php if($msg): ?>
                    <div class="bg-green-900/50 text-green-200 p-3 rounded mb-4 text-sm border border-green-500"><?= $msg ?></div>
                <?php endif; ?>
                <form method="POST" class="space-y-4">
                    <div>
                        <label class="block text-sm text-[#9ca3af] mb-1">Jenis Transaksi</label>
                        <select name="type" class="w-full bg-[#050816] border border-[#3845f8] p-3 rounded text-white focus:outline-none focus:border-[#fbbf24]">
                            <option value="deposit">Deposit (Isi Saldo)</option>
                            <option value="withdraw">Withdraw (Tarik Dana)</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm text-[#9ca3af] mb-1">Jumlah (Rp)</label>
                        <input type="number" name="amount" min="10000" required class="w-full bg-[#050816] border border-[#3845f8] p-3 rounded text-white focus:outline-none focus:border-[#fbbf24]">
                    </div>
                    <button type="submit" class="w-full bg-[#fbbf24] text-[#111827] font-bold py-3 rounded hover:bg-[#f59e0b] transition-colors">PROSES SEKARANG</button>
                </form>
            </div>

            <!-- Info -->
            <div class="bg-[#0f172a] p-6 rounded-lg border border-[#3845f8]">
                <h2 class="text-xl font-bold mb-4 text-[#fbbf24]">Profil Member</h2>
                <div class="space-y-3">
                    <div class="flex justify-between border-b border-[#24285e] pb-2">
                        <span class="text-[#9ca3af]">Username</span>
                        <span class="font-semibold"><?= $user['username'] ?></span>
                    </div>
                    <div class="flex justify-between border-b border-[#24285e] pb-2">
                        <span class="text-[#9ca3af]">Status Akun</span>
                        <span class="text-green-500 font-bold">VIP MEMBER</span>
                    </div>
                    <div class="flex justify-between border-b border-[#24285e] pb-2">
                        <span class="text-[#9ca3af]">Bergabung Sejak</span>
                        <span><?= date('d M Y', strtotime($user['created_at'])) ?></span>
                    </div>
                </div>
                <div class="mt-8">
                    <a href="index.php" class="block w-full bg-[#2543eb] text-white font-bold py-3 rounded text-center hover:bg-[#1d39d8]">MAIN SLOT SEKARANG</a>
                </div>
            </div>

            <!-- History -->
            <div class="md:col-span-2 bg-[#0f172a] p-6 rounded-lg border border-[#3845f8]">
                <h2 class="text-xl font-bold mb-4 text-[#fbbf24]">Riwayat Transaksi Terakhir</h2>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead>
                            <tr class="bg-[#050816] text-[#9ca3af]">
                                <th class="p-3 rounded-l">Tanggal</th>
                                <th class="p-3">Tipe</th>
                                <th class="p-3">Jumlah</th>
                                <th class="p-3 rounded-r">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($history as $h): ?>
                            <tr class="border-b border-[#24285e]">
                                <td class="p-3"><?= $h['created_at'] ?></td>
                                <td class="p-3 uppercase font-bold <?= $h['type'] == 'deposit' ? 'text-green-400' : 'text-red-400' ?>"><?= $h['type'] ?></td>
                                <td class="p-3">Rp <?= number_format($h['amount'], 0, ',', '.') ?></td>
                                <td class="p-3">
                                    <span class="px-2 py-1 rounded text-xs font-bold
                                        <?= $h['status'] == 'approved' ? 'bg-green-900 text-green-300' : 
                                           ($h['status'] == 'pending' ? 'bg-yellow-900 text-yellow-300' : 'bg-red-900 text-red-300') ?>">
                                        <?= strtoupper($h['status']) ?>
                                    </span>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            <?php if(empty($history)): ?>
                                <tr><td colspan="4" class="p-4 text-center text-gray-500">Belum ada transaksi</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</body>
</html>