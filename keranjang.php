<?php
require 'koneksi.php';
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit; }

// Fitur Hapus barang dari keranjang
if (isset($_GET['action']) && $_GET['action'] == 'delete') {
    $id = $_GET['id'];
    if (isset($_SESSION['cart'][$id])) {
        unset($_SESSION['cart'][$id]);
    }
    header("Location: keranjang.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keranjang - Neo Brutalism</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;600;700;900&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Space Grotesk', sans-serif; background-color: #fef08a; /* yellow-200 */ background-image: radial-gradient(#000 1px, transparent 1px); background-size: 20px 20px; overflow-x: hidden; }
        .brutal-border { border: 4px solid #000; }
        .brutal-shadow { box-shadow: 8px 8px 0px 0px #000; }
        .brutal-shadow-sm { box-shadow: 4px 4px 0px 0px #000; }
        .brutal-btn { transition: transform 0.1s, box-shadow 0.1s; cursor: pointer; }
        .brutal-btn:active { transform: translate(4px, 4px); box-shadow: 0px 0px 0px 0px #000 !important; }
        table th { border-bottom: 4px solid #000; border-right: 4px solid #000; }
        table th:last-child { border-right: none; }
        table td { border-bottom: 2px solid #000; border-right: 2px solid #000; }
        table td:last-child { border-right: none; }
        table tr:last-child td { border-bottom: none; }
        
        ::-webkit-scrollbar { height: 8px; }
        ::-webkit-scrollbar-track { background: #fff; border-top: 4px solid #000; }
        ::-webkit-scrollbar-thumb { background: #FF66C4; border: 4px solid #000; border-right: none; }
    </style>
</head>
<body class="text-black min-h-screen py-6 md:py-10 px-4 w-full">
    
    <div class="max-w-5xl mx-auto w-full">
        <!-- Header -->
        <div class="flex flex-col md:flex-row justify-between items-center mb-6 md:mb-8 gap-4 bg-white p-4 md:p-6 brutal-border brutal-shadow">
            <h1 class="text-2xl sm:text-3xl md:text-4xl font-black uppercase tracking-tighter bg-pink-400 px-3 py-1 brutal-border transform -rotate-1 text-center w-full md:w-auto">🛒 KERANJANG</h1>
            <a href="index.php" class="bg-cyan-400 px-4 md:px-6 py-3 brutal-border brutal-shadow-sm brutal-btn font-bold uppercase text-base md:text-lg inline-block whitespace-nowrap border-2 border-black w-full md:w-auto text-center">
                ← Kembali ke Katalog
            </a>
        </div>

        <!-- Cart Table -->
        <div class="bg-white brutal-border brutal-shadow mb-6 md:mb-8 overflow-hidden border-2 border-black w-full">
            <div class="overflow-x-auto w-full">
                <table class="w-full text-left border-collapse min-w-[600px] md:min-w-[700px]">
                    <thead class="bg-black text-white uppercase font-black text-sm md:text-lg">
                        <tr>
                            <th class="p-3 md:p-4 border-r-4 border-white">NAMA BARANG</th>
                            <th class="p-3 md:p-4 border-r-4 border-white">HARGA</th>
                            <th class="p-3 md:p-4 text-center border-r-4 border-white">JUMLAH</th>
                            <th class="p-3 md:p-4 border-r-4 border-white">SUBTOTAL</th>
                            <th class="p-3 md:p-4 text-center">AKSI</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white text-base md:text-lg">
                        <?php 
                        $total_belanja = 0;
                        if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])): 
                            foreach ($_SESSION['cart'] as $id => $qty): 
                                $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
                                $stmt->execute([$id]);
                                $p = $stmt->fetch();
                                if(!$p) continue;
                                $subtotal = $p['harga'] * $qty;
                                $total_belanja += $subtotal;
                        ?>
                            <tr class="hover:bg-yellow-100 transition-colors">
                                <td class="p-3 md:p-4 font-black uppercase"><?= htmlspecialchars($p['nama_barang']) ?></td>
                                <td class="p-3 md:p-4 font-bold">Rp <?= number_format($p['harga'], 0, ',', '.') ?></td>
                                <td class="p-3 md:p-4 text-center">
                                    <span class="inline-block px-3 md:px-4 py-1 brutal-border bg-green-300 font-black text-lg md:text-xl"><?= $qty ?></span>
                                </td>
                                <td class="p-3 md:p-4 font-black text-blue-600 text-lg md:text-xl">Rp <?= number_format($subtotal, 0, ',', '.') ?></td>
                                <td class="p-3 md:p-4 text-center">
                                    <a href="keranjang.php?action=delete&id=<?= $p['id'] ?>" class="bg-red-500 text-white px-3 md:px-4 py-2 brutal-border brutal-shadow-sm brutal-btn font-bold uppercase text-xs md:text-sm inline-block border-2 border-black">Hapus</a>
                                </td>
                            </tr>
                        <?php 
                            endforeach; 
                        else:
                        ?>
                            <tr>
                                <td colspan="5" class="text-center p-8 md:p-16 bg-gray-50">
                                    <div class="text-5xl md:text-6xl mb-4">🗑️</div>
                                    <h3 class="font-black text-2xl md:text-3xl uppercase mb-2">Keranjang Kosong!</h3>
                                    <p class="font-bold text-lg md:text-xl text-gray-500">Mulai belanja sekarang dan isi keranjangmu.</p>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            
            <?php if(isset($_SESSION['cart']) && !empty($_SESSION['cart'])): ?>
            <div class="bg-green-400 p-4 md:p-6 border-t-4 border-black flex flex-col sm:flex-row justify-between items-center gap-4">
                <span class="text-xl md:text-2xl font-black uppercase text-center sm:text-left w-full sm:w-auto">TOTAL PEMBAYARAN:</span>
                <span class="text-2xl md:text-4xl font-black bg-white px-4 py-2 brutal-border shadow-[4px_4px_0px_0px_#000] transform rotate-1 whitespace-nowrap">Rp <?= number_format($total_belanja, 0, ',', '.') ?></span>
            </div>
            <?php endif; ?>
        </div>

        <?php if(isset($_SESSION['cart']) && !empty($_SESSION['cart'])): ?>
        <div class="flex justify-end">
            <a href="checkout.php" 
               onclick="return confirm('Proses Pembayaran Sekarang? Stok barang akan dikurangi.')" 
               class="bg-blue-500 text-white font-black w-full sm:w-auto text-center justify-center px-6 md:px-10 py-4 md:py-5 brutal-border brutal-shadow text-xl md:text-2xl uppercase brutal-btn inline-flex items-center gap-3 border-2 border-black">
                BAYAR SEKARANG 💸
            </a>
        </div>
        <?php endif; ?>

    </div>
</body>
</html>