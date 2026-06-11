<?php
require 'koneksi.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    // Menggunakan password_verify demi keamanan, namun untuk testing awal 
    // jika Anda mengisi manual via db pastikan di-hash atau ubah kondisi ini.
    if ($user && $password === $user['password']) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];
        
        header("Location: index.php");
        exit;
    } else {
        $error = "Username atau password salah!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Neo Brutalism</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Space Grotesk', sans-serif; background-color: #fcd34d; }
        .brutal-box {
            border: 4px solid #000;
            box-shadow: 8px 8px 0px 0px #000;
            transition: all 0.2s ease;
        }
        .brutal-input {
            border: 3px solid #000;
            box-shadow: 4px 4px 0px 0px #000;
            transition: all 0.2s ease;
        }
        .brutal-input:focus {
            transform: translate(2px, 2px);
            box-shadow: 2px 2px 0px 0px #000;
            outline: none;
        }
        .brutal-btn {
            border: 4px solid #000;
            box-shadow: 6px 6px 0px 0px #000;
            transition: all 0.15s ease;
        }
        .brutal-btn:hover, .brutal-btn:active {
            transform: translate(4px, 4px);
            box-shadow: 2px 2px 0px 0px #000;
        }
    </style>
</head>
<body class="flex items-center justify-center min-h-screen relative overflow-hidden px-4">
    <!-- Decorative background elements -->
    <div class="hidden md:block absolute top-10 left-10 w-32 h-32 bg-pink-400 brutal-box rounded-full mix-blend-multiply opacity-80"></div>
    <div class="hidden md:block absolute bottom-10 right-10 w-40 h-40 bg-cyan-400 brutal-box mix-blend-multiply opacity-80" style="clip-path: polygon(50% 0%, 0% 100%, 100% 100%); border-radius: 0;"></div>

    <div class="bg-white p-6 md:p-10 rounded-xl brutal-box w-full max-w-[400px] z-10 relative">
        <div class="absolute -top-6 -right-2 md:-right-6 bg-cyan-400 text-black font-bold px-4 py-1 brutal-box transform rotate-6 text-sm md:text-base">
            ADMIN ONLY
        </div>
        <h2 class="text-2xl md:text-3xl font-extrabold mb-6 md:mb-8 text-black uppercase tracking-wider border-b-4 border-black pb-4 text-center md:text-left">Login System</h2>
        
        <?php if($error): ?>
            <div class="bg-red-400 text-black p-3 mb-6 font-bold brutal-box flex items-center gap-2 text-sm">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>
                <?= $error ?>
            </div>
        <?php endif; ?>
        
        <form action="" method="POST" class="space-y-6">
            <div>
                <label class="block text-black font-extrabold text-base md:text-lg mb-2 uppercase">Username</label>
                <input type="text" name="username" required class="w-full px-4 py-3 bg-[#f8f8f8] brutal-input text-base md:text-lg font-bold" placeholder="Enter username...">
            </div>
            <div>
                <label class="block text-black font-extrabold text-base md:text-lg mb-2 uppercase">Password</label>
                <input type="password" name="password" required class="w-full px-4 py-3 bg-[#f8f8f8] brutal-input text-base md:text-lg font-bold" placeholder="Enter password...">
            </div>
            <button type="submit" class="w-full bg-pink-500 text-black py-4 font-extrabold text-lg md:text-xl uppercase brutal-btn mt-4 cursor-pointer">
                Masuk Sekarang
            </button>
        </form>
    </div>
</body>
</html>