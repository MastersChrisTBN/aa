<?php
require 'config.php';
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit;
}

// Handle Approval/Rejection
if (isset($_POST['action']) && isset($_POST['tx_id'])) {
    $tx_id = $_POST['tx_id'];
    $action = $_POST['action'];
    $amount = $_POST['amount'];
    $uid = $_POST['uid'];
    $type = $_POST['type'];

    if ($action === 'approved') {
        $stmt = $pdo->prepare("UPDATE transactions SET status = 'approved' WHERE id = ?");
        $stmt->execute([$tx_id]);
        
        // Update Balance
        if ($type == 'deposit') {
            $stmt = $pdo->prepare("UPDATE users SET balance = balance + ? WHERE id = ?");
        } else {
            $stmt = $pdo->prepare("UPDATE users SET balance = balance - ? WHERE id = ?");
        }
        $stmt->execute([$amount, $uid]);
        
    } elseif ($action === 'rejected') {
        $stmt = $pdo->prepare("UPDATE transactions SET status = 'rejected' WHERE id = ?");
        $stmt->execute([$tx_id]);
    }
}

// Get Pending Transactions
$stmt = $pdo->query("SELECT t.*, u.username FROM transactions t JOIN users u ON t.user_id = u.id WHERE t.status = 'pending'");
$pending = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <title>Admin Panel - Slot</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">
    <nav class="bg-white shadow p-4 mb-6 flex justify-between items-center">
        <h1 class="font-bold text-xl text-gray-800">Admin Slot Panel</h1>
        <a href="logout.php" class="bg-red-500 text-white px-4 py-2 rounded text-sm hover:bg-red-600">Logout</a>
    </nav>

    <div class="container mx-auto p-4">
        <h2 class="text-2xl font-bold mb-4 text-gray-700">Permintaan Deposit / Withdraw</h2>
        <div class="bg-white rounded shadow overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-200 text-gray-600 uppercase text-sm leading-normal">
                        <th class="p-3">ID</th>
                        <th class="p-3">User</th>
                        <th class="p-3">Tipe</th>
                        <th class="p-3">Jumlah</th>
                        <th class="p-3">Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-gray-600 text-sm font-light">
                    <?php foreach($pending as $p): ?>
                    <tr class="border-b border-gray-200 hover:bg-gray-100">
                        <td class="p-3 font-bold"><?= $p['id'] ?></td>
                        <td class="p-3"><?= $p['username'] ?></td>
                        <td class="p-3 uppercase font-bold <?= $p['type']=='deposit'?'text-green-600':'text-red-600'?>"><?= $p['type'] ?></td>
                        <td class="p-3 font-bold">Rp <?= number_format($p['amount']) ?></td>
                        <td class="p-3 flex gap-2">
                            <form method="POST" class="flex gap-2">
                                <input type="hidden" name="tx_id" value="<?= $p['id'] ?>">
                                <input type="hidden" name="uid" value="<?= $p['user_id'] ?>">
                                <input type="hidden" name="amount" value="<?= $p['amount'] ?>">
                                <input type="hidden" name="type" value="<?= $p['type'] ?>">
                                <button type="submit" name="action" value="approved" class="bg-green-500 text-white px-3 py-1 rounded text-xs font-bold hover:bg-green-600">TERIMA</button>
                                <button type="submit" name="action" value="rejected" class="bg-red-500 text-white px-3 py-1 rounded text-xs font-bold hover:bg-red-600">TOLAK</button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if(empty($pending)): ?>
                        <tr><td colspan="5" class="p-8 text-center text-gray-500">Tidak ada transaksi pending saat ini.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>