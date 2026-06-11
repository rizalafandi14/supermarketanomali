<?php
require 'koneksi.php';
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit; }

// Fitur Pencarian
$search = $_GET['search'] ?? '';
if ($search !== '') {
    $stmt = $pdo->prepare("SELECT * FROM products WHERE nama_barang LIKE ?");
    $stmt->execute(["%$search%"]);
} else {
    $stmt = $pdo->query("SELECT * FROM products");
}
$products = $stmt->fetchAll();

// Fitur Tambah Ke Keranjang
if (isset($_GET['action']) && $_GET['action'] == 'add_to_cart') {
    $id = $_GET['id'];
    if (!isset($_SESSION['cart'])) { $_SESSION['cart'] = []; }
    
    if (isset($_SESSION['cart'][$id])) {
        $_SESSION['cart'][$id]++;
    } else {
        $_SESSION['cart'][$id] = 1;
    }
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Supermarket - Neo Katalog</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;600;700;900&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Space Grotesk', sans-serif; background-color: #fdf2f8; /* pink-50 */ overflow-x: hidden; }
        ::-webkit-scrollbar { width: 12px; }
        ::-webkit-scrollbar-track { background: #fff; border-left: 4px solid #000; }
        ::-webkit-scrollbar-thumb { background: #FF66C4; border: 4px solid #000; border-right: none; }
        
        .brutal-border { border: 4px solid #000; }
        .brutal-shadow { box-shadow: 6px 6px 0px 0px #000; }
        .brutal-shadow-sm { box-shadow: 4px 4px 0px 0px #000; }
        .brutal-shadow-lg { box-shadow: 8px 8px 0px 0px #000; }
        
        .brutal-card { transition: all 0.2s ease; }
        .brutal-card:hover { transform: translate(-4px, -4px); box-shadow: 10px 10px 0px 0px #000; }
        
        .brutal-btn { transition: all 0.15s ease; cursor: pointer; }
        .brutal-btn:active { transform: translate(4px, 4px); box-shadow: 0px 0px 0px 0px #000 !important; }
        
        .brutal-input:focus { outline: none; transform: translate(2px, 2px); box-shadow: 2px 2px 0px 0px #000; }
        
        /* Marquee animation */
        .marquee { overflow: hidden; white-space: nowrap; border-bottom: 4px solid #000; background: #FFDE59; padding: 5px 0; }
        .marquee-content { display: inline-block; animation: marquee 15s linear infinite; font-weight: 900; text-transform: uppercase; }
        @keyframes marquee { 0% { transform: translateX(100%); } 100% { transform: translateX(-100%); } }
    </style>
</head>
<body class="text-black min-h-screen selection:bg-cyan-400 selection:text-black w-full">

    <div class="marquee border-b-4 border-black text-sm md:text-base">
        <div class="marquee-content">
            ⚡ DISKON SPESIAL HARI INI! ⚡ BELANJA PUAS HARGA PAS! ⚡ BARANG BARU SETIAP HARI! ⚡ NEO-BRUTALISM SUPERMARKET ⚡
        </div>
    </div>

    <!-- Navbar -->
    <nav class="bg-white border-b-4 border-black sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 md:px-6 py-4 flex flex-col md:flex-row justify-between items-center gap-4">
            <a href="index.php" class="text-2xl md:text-3xl font-black tracking-tighter uppercase bg-cyan-400 px-3 py-1 brutal-border brutal-shadow-sm transform -rotate-2 hover:rotate-0 transition-transform">
                🛒 Supermarket
            </a>
            <div class="flex flex-wrap items-center justify-center gap-3 md:gap-6 font-bold w-full md:w-auto">
                <span class="bg-yellow-300 px-3 py-1 brutal-border text-sm md:text-base hidden sm:inline-block">Halo, <?= htmlspecialchars($_SESSION['username']) ?></span>
                
                <a href="keranjang.php" class="flex-1 md:flex-none justify-center flex items-center gap-2 bg-pink-400 px-3 md:px-4 py-2 brutal-border brutal-shadow-sm brutal-btn hover:-translate-y-1 hover:shadow-[6px_6px_0px_0px_#000] text-sm md:text-base">
                    KERANJANG 
                    <span class="bg-white text-black px-2 py-0.5 brutal-border text-sm">
                        <?= isset($_SESSION['cart']) ? array_sum($_SESSION['cart']) : 0 ?>
                    </span>
                </a>
                
                <?php if($_SESSION['role'] == 'admin'): ?>
                    <a href="admin.php" class="flex-1 md:flex-none text-center bg-green-400 px-3 md:px-4 py-2 brutal-border brutal-shadow-sm brutal-btn uppercase text-sm md:text-base">Admin</a>
                <?php endif; ?>
                <a href="logout.php" class="flex-1 md:flex-none text-center bg-red-400 text-white px-3 md:px-4 py-2 brutal-border brutal-shadow-sm brutal-btn uppercase text-sm md:text-base">Logout</a>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto px-4 md:px-6 pt-8 md:pt-12 pb-20 w-full">
        
        <!-- Header & Search -->
        <div class="bg-blue-500 brutal-border brutal-shadow-lg p-6 md:p-8 mb-8 md:mb-12 relative overflow-hidden">
            <div class="absolute -right-10 -top-10 w-32 h-32 md:w-40 md:h-40 bg-yellow-300 rounded-full brutal-border"></div>
            <div class="relative z-10">
                <h1 class="text-4xl md:text-5xl lg:text-7xl font-black text-white uppercase tracking-tighter mb-4" style="text-shadow: 3px 3px 0px #000;">Katalog Produk</h1>
                
                <form action="" method="GET" class="flex flex-col sm:flex-row gap-4 mt-6 md:mt-8 max-w-2xl">
                    <input type="text" name="search" value="<?= htmlspecialchars($search) ?>" placeholder="Cari barang apa aja..." 
                           class="flex-grow brutal-border brutal-shadow-sm px-4 py-3 md:px-5 md:py-4 text-lg md:text-xl font-bold bg-white brutal-input w-full">
                    <button type="submit" class="w-full sm:w-auto bg-yellow-400 px-6 py-3 md:px-8 md:py-4 brutal-border brutal-shadow-sm brutal-btn font-black text-lg md:text-xl uppercase whitespace-nowrap">
                        Search!
                    </button>
                </form>
            </div>
        </div>

        <!-- Product Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 md:gap-8">
            <?php if(count($products) > 0): ?>
                <?php foreach($products as $p): ?>
                    <div class="bg-white brutal-border brutal-shadow brutal-card p-4 md:p-5 flex flex-col group relative">
                        
                        <?php if($p['stok'] > 5): ?>
                            <div class="absolute -top-3 -right-3 bg-green-400 brutal-border brutal-shadow-sm px-3 py-1 font-black text-xs md:text-sm z-10 transform rotate-6">
                                STOK: <?= $p['stok'] ?>
                            </div>
                        <?php elseif($p['stok'] > 0): ?>
                            <div class="absolute -top-3 -right-3 bg-yellow-400 brutal-border brutal-shadow-sm px-3 py-1 font-black text-xs md:text-sm z-10 transform rotate-6">
                                SISA: <?= $p['stok'] ?>
                            </div>
                        <?php else: ?>
                            <div class="absolute -top-3 -right-3 bg-red-500 text-white brutal-border brutal-shadow-sm px-3 py-1 font-black text-xs md:text-sm z-10 transform -rotate-6">
                                HABIS
                            </div>
                        <?php endif; ?>

                        <!-- Image -->
                        <div class="w-full aspect-square bg-gray-100 brutal-border mb-4 overflow-hidden relative">
                            <?php if (!empty($p['foto']) && file_exists("img/" . $p['foto'])): ?>
                                <img src="img/<?= $p['foto'] ?>" alt="<?= htmlspecialchars($p['nama_barang']) ?>" class="product-img w-full h-full object-cover grayscale-[20%] group-hover:grayscale-0 transition-all duration-300 group-hover:scale-110">
                            <?php else: ?>
                                <div class="w-full h-full flex items-center justify-center font-bold text-gray-400 bg-[repeating-linear-gradient(45deg,#f3f4f6,#f3f4f6_10px,#e5e7eb_10px,#e5e7eb_20px)]">
                                    NO PIC
                                </div>
                            <?php endif; ?>
                        </div>
                        
                        <!-- Content -->
                        <div class="flex-grow flex flex-col justify-between">
                            <div>
                                <h3 class="font-black text-xl md:text-2xl uppercase leading-tight mb-2 border-b-2 border-black pb-2"><?= htmlspecialchars($p['nama_barang']) ?></h3>
                                <p class="text-2xl md:text-3xl font-black bg-cyan-300 inline-block px-2 py-1 mt-2 brutal-border transform -rotate-1">Rp <?= number_format($p['harga'], 0, ',', '.') ?></p>
                            </div>
                            
                            <div class="mt-6">
                                <?php if($p['stok'] > 0): ?>
                                    <a href="index.php?action=add_to_cart&id=<?= $p['id'] ?>" class="block w-full text-center bg-pink-400 text-black py-3 font-black uppercase text-base md:text-lg brutal-border brutal-shadow-sm brutal-btn">
                                        + KERANJANG
                                    </a>
                                <?php else: ?>
                                    <button disabled class="w-full bg-gray-300 text-gray-500 py-3 font-black uppercase text-base md:text-lg brutal-border cursor-not-allowed line-through">
                                        SOLD OUT
                                    </button>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-span-full bg-yellow-300 brutal-border brutal-shadow-lg p-8 md:p-16 text-center">
                    <h3 class="text-3xl md:text-4xl font-black uppercase mb-4">Barang Tidak Ditemukan!</h3>
                    <p class="text-lg md:text-xl font-bold mb-8">Coba cari dengan kata kunci yang lain, bos.</p>
                    <a href="index.php" class="bg-white px-6 py-3 md:px-8 md:py-4 brutal-border brutal-shadow-sm brutal-btn inline-block font-black uppercase text-lg md:text-xl">
                        Reset Pencarian
                    </a>
                </div>
            <?php endif; ?>
        </div>
        
    </main>

    <script>
        // Feature: Toast Notification
        window.onload = () => {
            const toast = document.createElement('div');
            toast.className = 'fixed bottom-5 right-5 left-5 md:left-auto bg-green-400 brutal-border brutal-shadow-lg p-4 font-bold z-50 transform translate-y-20 opacity-0 transition-all duration-300 text-center md:text-left text-sm md:text-base';
            toast.innerHTML = '✨ Welcome to Neo-Brutalism Store!';
            document.body.appendChild(toast);
            
            setTimeout(() => {
                toast.classList.remove('translate-y-20', 'opacity-0');
            }, 500);
            
            setTimeout(() => {
                toast.classList.add('translate-y-20', 'opacity-0');
            }, 3500);
        };
    </script>
</body>
</html>