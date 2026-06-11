<?php
require 'koneksi.php';
// Proteksi halaman, hanya admin yang boleh masuk
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    die("Akses Ditolak! Hanya Akun Admin Supermarket yang bisa mengakses halaman ini.");
}

$notif = '';

// Fitur Tambah Barang Baru + Upload Foto
if (isset($_POST['tambah_produk'])) {
    $nama = $_POST['nama_barang'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];
    
    $nama_foto = 'default.jpg'; 
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] === 0) {
        $ekstensi_diperbolehkan = ['jpg', 'jpeg', 'png', 'webp'];
        $nama_file = $_FILES['foto']['name'];
        $x = explode('.', $nama_file);
        $ekstensi = strtolower(end($x));
        $file_tmp = $_FILES['foto']['tmp_name'];

        if (in_array($ekstensi, $ekstensi_diperbolehkan) === true) {
            $nama_foto_baru = uniqid() . '.' . $ekstensi;
            $direktori = 'img/' . $nama_foto_baru;

            if (move_uploaded_file($file_tmp, $direktori)) {
                $nama_foto = $nama_foto_baru;
            }
        }
    }

    $stmt = $pdo->prepare("INSERT INTO products (nama_barang, harga, stok, foto) VALUES (?, ?, ?, ?)");
    if ($stmt->execute([$nama, $harga, $stok, $nama_foto])) {
        $notif = "Produk baru dengan foto berhasil ditambahkan!";
    }
}

// Fitur Update Stok Barang
if (isset($_POST['update_stok'])) {
    $id = $_POST['product_id'];
    $stok_baru = $_POST['stok_baru'];

    $stmt = $pdo->prepare("UPDATE products SET stok = ? WHERE id = ?");
    if ($stmt->execute([$stok_baru, $id])) {
        $notif = "Stok berhasil diperbarui!";
    }
}

// Fitur Hapus Barang & Stok Permanen
if (isset($_GET['action']) && $_GET['action'] === 'delete_product') {
    $id_hapus = $_GET['id'];
    $stmt_foto = $pdo->prepare("SELECT foto FROM products WHERE id = ?");
    $stmt_foto->execute([$id_hapus]);
    $produk = $stmt_foto->fetch();

    if ($produk) {
        if ($produk['foto'] !== 'default.jpg' && file_exists('img/' . $produk['foto'])) {
            unlink('img/' . $produk['foto']);
        }
        $stmt_delete = $pdo->prepare("DELETE FROM products WHERE id = ?");
        if ($stmt_delete->execute([$id_hapus])) {
            $notif = "Produk dan stok berhasil dihapus dari sistem!";
        }
    }
}

// ==============================================================
// FIX ERROR: Buat tabel 'penjualan' otomatis jika belum ada
// ==============================================================
$pdo->exec("CREATE TABLE IF NOT EXISTS penjualan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    tanggal DATETIME DEFAULT CURRENT_TIMESTAMP,
    nama_barang VARCHAR(255),
    jumlah INT,
    total_harga INT
)");

// Ambil semua produk
$products = $pdo->query("SELECT * FROM products")->fetchAll();

// Ambil Riwayat Penjualan
$penjualan = $pdo->query("SELECT * FROM penjualan ORDER BY tanggal DESC")->fetchAll();
// Hitung total pendapatan kotor
$total_pendapatan = 0;
foreach($penjualan as $jual) {
    $total_pendapatan += $jual['total_harga'];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Admin - Neo Brutalism</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;600;700;900&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Space Grotesk', sans-serif; background-color: #e0e7ff; /* indigo-50 */ border-width: 4px; border-color: #000; min-height: 100vh; margin: 0; box-sizing: border-box; overflow-x: hidden; }
        @media (min-width: 768px) { body { border-width: 8px; } }
        ::-webkit-scrollbar { width: 12px; height: 12px; }
        ::-webkit-scrollbar-track { background: #fff; border-left: 4px solid #000; border-top: 4px solid #000; }
        ::-webkit-scrollbar-thumb { background: #4ade80; border: 4px solid #000; border-right: none; }
        
        .brutal-border { border: 4px solid #000; }
        .brutal-border-b { border-bottom: 4px solid #000; }
        .brutal-shadow { box-shadow: 8px 8px 0px 0px #000; }
        .brutal-shadow-sm { box-shadow: 4px 4px 0px 0px #000; }
        
        .brutal-btn { transition: all 0.1s; cursor: pointer; }
        .brutal-btn:active { transform: translate(4px, 4px); box-shadow: 0px 0px 0px 0px #000 !important; }
        
        .brutal-input { border: 3px solid #000; transition: all 0.2s; }
        .brutal-input:focus { outline: none; box-shadow: 4px 4px 0px 0px #000; transform: translate(-2px, -2px); }
        
        table th { border-bottom: 4px solid #000; border-right: 4px solid #000; }
        table th:last-child { border-right: none; }
        table td { border-bottom: 2px solid #000; border-right: 2px solid #000; }
        table td:last-child { border-right: none; }
        table tr:last-child td { border-bottom: none; }
    </style>
</head>
<body class="text-black w-full">
    
    <!-- Topbar -->
    <nav class="bg-yellow-400 brutal-border-b sticky top-0 z-40">
        <div class="px-4 md:px-6 py-4 md:h-20 flex flex-col md:flex-row justify-between items-center gap-4">
            <div class="flex items-center gap-4">
                <span class="text-2xl md:text-3xl font-black uppercase tracking-tighter bg-white px-3 py-1 brutal-border transform -rotate-2 text-center">
                    ⚡ Admin Panel
                </span>
            </div>
            <div class="flex items-center gap-4 w-full md:w-auto">
                <a href="index.php" class="w-full text-center bg-cyan-400 px-4 md:px-6 py-2 brutal-border brutal-shadow-sm brutal-btn font-bold uppercase text-base md:text-lg border-2 border-black">
                    Kembali ke Katalog
                </a>
            </div>
        </div>
    </nav>

    <div class="p-4 md:p-8 w-full">
        
        <!-- Header Section -->
        <div class="mb-8 flex flex-col md:flex-row justify-between md:items-end gap-6">
            <div>
                <h1 class="text-3xl md:text-5xl font-black uppercase tracking-tighter leading-tight" style="text-shadow: 2px 2px 0px #fff, 4px 4px 0px #000;">Dashboard Area</h1>
                <p class="text-base md:text-xl font-bold mt-2 bg-white inline-block px-2 border-2 border-black">Manage products, stock, and sales data.</p>
            </div>
            
            <div class="bg-green-400 p-4 brutal-border brutal-shadow transform rotate-1 w-full md:w-auto text-center md:text-left">
                <p class="text-xs md:text-sm font-bold uppercase mb-1">Total Pendapatan</p>
                <p class="text-3xl md:text-4xl font-black">Rp <?= number_format($total_pendapatan, 0, ',', '.') ?></p>
            </div>
        </div>

        <?php if($notif): ?>
            <div class="mb-8 bg-pink-400 brutal-border brutal-shadow p-3 md:p-4 font-bold text-sm md:text-xl uppercase animate-pulse flex items-center gap-3">
                <span class="text-2xl md:text-4xl">⚠️</span> <?= $notif ?>
            </div>
        <?php endif; ?>

        <!-- Main Grid Layout -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 w-full">
            
            <!-- Left Column: Add Product Form (col-span-4) -->
            <div class="lg:col-span-4 w-full">
                <div class="bg-white p-4 md:p-6 brutal-border brutal-shadow lg:sticky lg:top-28 w-full">
                    <h2 class="text-xl md:text-2xl font-black uppercase mb-6 bg-yellow-300 inline-block px-2 py-1 brutal-border transform -rotate-2">
                        + Tambah Produk
                    </h2>
                    
                    <form action="" method="POST" enctype="multipart/form-data" class="space-y-4 md:space-y-5">
                        <input type="hidden" name="tambah_produk" value="1">
                        
                        <div>
                            <label class="block font-black uppercase mb-1 md:mb-2 text-sm md:text-base">Nama Barang</label>
                            <input type="text" name="nama_barang" required placeholder="NAMA PRODUK..."
                                   class="w-full px-3 py-2 md:px-4 md:py-3 brutal-input bg-gray-50 font-bold text-base md:text-lg">
                        </div>
                        
                        <div>
                            <label class="block font-black uppercase mb-1 md:mb-2 text-sm md:text-base">Harga (Rp)</label>
                            <input type="number" name="harga" required placeholder="0"
                                   class="w-full px-3 py-2 md:px-4 md:py-3 brutal-input bg-gray-50 font-bold text-base md:text-lg">
                        </div>
                        
                        <div>
                            <label class="block font-black uppercase mb-1 md:mb-2 text-sm md:text-base">Stok Awal</label>
                            <input type="number" name="stok" required placeholder="0"
                                   class="w-full px-3 py-2 md:px-4 md:py-3 brutal-input bg-gray-50 font-bold text-base md:text-lg">
                        </div>
                        
                        <div class="bg-blue-200 p-3 brutal-border">
                            <label class="block font-black uppercase mb-2 text-xs md:text-sm">Foto Produk (Opsional)</label>
                            <input type="file" name="foto" accept="image/*" class="w-full text-xs md:text-sm font-bold file:mr-2 md:file:mr-4 file:py-1 file:px-2 md:file:py-2 md:file:px-4 file:brutal-border file:bg-yellow-300 file:font-bold file:uppercase cursor-pointer border-2 border-black">
                        </div>
                        
                        <button type="submit" class="w-full bg-cyan-400 text-black py-3 md:py-4 brutal-border brutal-shadow-sm brutal-btn font-black text-lg md:text-xl uppercase mt-4">
                            SIMPAN BARANG
                        </button>
                    </form>
                </div>
            </div>

            <!-- Right Column: Product Table & Sales (col-span-8) -->
            <div class="lg:col-span-8 space-y-10 md:space-y-12 w-full overflow-hidden">
                
                <!-- Stock Management Table -->
                <div class="w-full">
                    <h2 class="text-2xl md:text-3xl font-black uppercase mb-4 inline-block bg-pink-400 px-3 py-1 brutal-border shadow-[4px_4px_0px_0px_#000]">
                        Manajemen Stok
                    </h2>
                    <div class="bg-white brutal-border brutal-shadow overflow-hidden w-full">
                        <div class="overflow-x-auto w-full">
                            <table class="w-full text-left border-collapse min-w-[500px] md:min-w-[600px]">
                                <thead class="bg-gray-200 text-black uppercase font-black text-xs md:text-sm">
                                    <tr>
                                        <th class="p-3 md:p-4 w-16 md:w-20">FOTO</th>
                                        <th class="p-3 md:p-4">PRODUK & HARGA</th>
                                        <th class="p-3 md:p-4 w-24 md:w-32 text-center">STOK</th>
                                        <th class="p-3 md:p-4 text-center w-40 md:w-56">AKSI</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white">
                                    <?php foreach($products as $index => $p): ?>
                                        <tr class="<?= $index % 2 == 0 ? 'bg-white' : 'bg-gray-50' ?> hover:bg-yellow-100 transition-colors">
                                            <td class="p-2 md:p-4">
                                                <div class="w-12 h-12 md:w-16 md:h-16 bg-white brutal-border flex items-center justify-center text-[10px] md:text-xs font-bold p-1">
                                                    <?php if(!empty($p['foto']) && file_exists('img/'.$p['foto'])): ?>
                                                        <img src="img/<?= $p['foto'] ?>" class="w-full h-full object-cover">
                                                    <?php else: ?>
                                                        NO PIC
                                                    <?php endif; ?>
                                                </div>
                                            </td>
                                            <td class="p-2 md:p-4">
                                                <div class="font-black text-base md:text-xl uppercase leading-tight"><?= htmlspecialchars($p['nama_barang']) ?></div>
                                                <div class="font-bold text-sm md:text-lg bg-green-200 inline-block px-1 border-2 border-black mt-1">Rp <?= number_format($p['harga'], 0, ',', '.') ?></div>
                                            </td>
                                            <td class="p-2 md:p-4 text-center">
                                                <span class="inline-block px-2 py-1 md:px-3 md:py-1 brutal-border font-black text-base md:text-lg <?= $p['stok'] < 10 ? 'bg-red-400 text-white' : 'bg-white' ?>">
                                                    <?= $p['stok'] ?>
                                                </span>
                                            </td>
                                            <td class="p-2 md:p-4">
                                                <div class="flex flex-col md:flex-row items-center justify-center gap-2">
                                                    <form action="" method="POST" class="flex items-center gap-1 w-full justify-center">
                                                        <input type="hidden" name="update_stok" value="1">
                                                        <input type="hidden" name="product_id" value="<?= $p['id'] ?>">
                                                        <input type="number" name="stok_baru" value="<?= $p['stok'] ?>" class="w-12 md:w-16 h-8 md:h-10 brutal-input text-center font-bold bg-white border-2 border-black text-sm md:text-base p-0" required>
                                                        <button type="submit" class="bg-blue-400 h-8 md:h-10 px-2 md:px-3 border-2 border-black brutal-shadow-sm brutal-btn font-bold uppercase text-[10px] md:text-xs">
                                                            UPD
                                                        </button>
                                                    </form>
                                                    <a href="admin.php?action=delete_product&id=<?= $p['id'] ?>" onclick="return confirm('HAPUS <?= htmlspecialchars($p['nama_barang']) ?>?')" 
                                                       class="w-full md:w-auto justify-center bg-red-500 text-white h-8 md:h-10 px-2 md:px-3 border-2 border-black brutal-shadow-sm brutal-btn font-bold uppercase text-[10px] md:text-xs flex items-center">
                                                        DEL
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Sales History Table -->
                <div class="w-full">
                    <h2 class="text-2xl md:text-3xl font-black uppercase mb-4 inline-block bg-cyan-400 px-3 py-1 brutal-border shadow-[4px_4px_0px_0px_#000]">
                        Riwayat Penjualan
                    </h2>
                    <div class="bg-white brutal-border brutal-shadow overflow-hidden w-full">
                        <div class="overflow-x-auto max-h-[500px] w-full">
                            <table class="w-full text-left border-collapse min-w-[500px]">
                                <thead class="bg-gray-200 text-black uppercase font-black text-xs md:text-sm sticky top-0 z-10">
                                    <tr>
                                        <th class="p-3 md:p-4">WAKTU TRANSAKSI</th>
                                        <th class="p-3 md:p-4">NAMA BARANG</th>
                                        <th class="p-3 md:p-4 text-center">QTY</th>
                                        <th class="p-3 md:p-4 text-right">TOTAL (Rp)</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white">
                                    <?php if(count($penjualan) > 0): ?>
                                        <?php foreach($penjualan as $index => $jual): ?>
                                            <tr class="<?= $index % 2 == 0 ? 'bg-white' : 'bg-gray-50' ?> hover:bg-cyan-100 transition-colors">
                                                <td class="p-3 md:p-4">
                                                    <div class="font-bold text-sm md:text-lg"><?= date('d M Y', strtotime($jual['tanggal'])) ?></div>
                                                    <div class="text-xs md:text-sm font-bold bg-black text-white inline-block px-1"><?= date('H:i', strtotime($jual['tanggal'])) ?></div>
                                                </td>
                                                <td class="p-3 md:p-4 font-black text-base md:text-xl uppercase"><?= htmlspecialchars($jual['nama_barang']) ?></td>
                                                <td class="p-3 md:p-4 text-center">
                                                    <span class="inline-block px-2 py-1 brutal-border bg-yellow-300 font-black text-sm md:text-base">
                                                        <?= $jual['jumlah'] ?>
                                                    </span>
                                                </td>
                                                <td class="p-3 md:p-4 text-right font-black text-base md:text-xl text-green-600">
                                                    <?= number_format($jual['total_harga'], 0, ',', '.') ?>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="4" class="p-8 md:p-16 text-center bg-gray-100">
                                                <h3 class="font-black text-xl md:text-2xl uppercase">Belum ada transaksi.</h3>
                                            </td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</body>
</html>