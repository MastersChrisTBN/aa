<?php
require 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];
        
        if($user['role'] === 'admin'){
             header("Location: admin.php");
        } else {
             header("Location: dashboard.php");
        }
        exit;
    } else {
        $error = "Username atau password salah!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <title>Login - Slot Uang Asli</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#050816] flex items-center justify-center min-h-screen px-4">
    <div class="bg-[#0f172a] p-8 rounded-lg shadow-2xl w-full max-w-md border border-[#3845f8]">
        <div class="text-center mb-8">
            <a href="index.php">
                <img src="https://pixel.gambar-lp.com/togel138/logo-shimmer-togel138.webp" alt="Logo" class="h-12 mx-auto mb-4">
            </a>
            <h2 class="text-2xl font-bold text-white">Login Member</h2>
            <p class="text-gray-400 text-sm">Silahkan masuk untuk mulai bermain</p>
        </div>
        
        <?php if(isset($error)): ?>
            <div class="bg-red-900/50 border border-red-500 text-red-200 p-3 rounded mb-4 text-center text-sm"><?= $error ?></div>
        <?php endif; ?>

        <form method="POST" class="space-y-5">
            <div>
                <label class="block text-[#9ca3af] mb-1 text-sm font-semibold">Username</label>
                <input type="text" name="username" required class="w-full bg-[#050816] border border-[#3845f8] text-white p-3 rounded focus:outline-none focus:border-[#fbbf24] transition-colors">
            </div>
            <div>
                <label class="block text-[#9ca3af] mb-1 text-sm font-semibold">Password</label>
                <input type="password" name="password" required class="w-full bg-[#050816] border border-[#3845f8] text-white p-3 rounded focus:outline-none focus:border-[#fbbf24] transition-colors">
            </div>
            <button type="submit" class="w-full bg-[#fbbf24] text-[#111827] font-bold py-3 rounded hover:bg-[#f59e0b] transition-colors uppercase tracking-wider">Masuk Sekarang</button>
        </form>
        <p class="text-gray-400 mt-6 text-center text-sm">Belum punya akun? <a href="register.php" class="text-[#fbbf24] font-bold hover:underline">Daftar Disini</a></p>
        <p class="text-gray-500 mt-2 text-center text-xs"><a href="index.php" class="hover:text-white">Kembali ke Beranda</a></p>
    </div>
</body>
</html>