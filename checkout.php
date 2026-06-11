<?php
require 'koneksi.php';

if (!isset($_SESSION['user_id'])) { 
    header("Location: login.php"); 
    exit; 
}

if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    header("Location: index.php");
    exit;
}

// Keranjang dipindahkan ke riwayat cetak sebelum dikosongkan
$_SESSION['nota_terakhir'] = $_SESSION['cart'];

// Mulai memotong stok barang dan MENCATAT PENJUALAN
foreach ($_SESSION['cart'] as $id => $qty) {
    // Ambil stok dan harga asli saat ini
    $stmt = $pdo->prepare("SELECT stok, nama_barang, harga FROM products WHERE id = ?");
    $stmt->execute([$id]);
    $p = $stmt->fetch();
    
    if ($p) {
        if ($p['stok'] < $qty) {
            die("Maaf, stok untuk produk '" . $p['nama_barang'] . "' tidak mencukupi untuk memproses pembelian ini.");
        }
        
        // 1. Kurangi stok asli
        $stok_baru = $p['stok'] - $qty;
        $update = $pdo->prepare("UPDATE products SET stok = ? WHERE id = ?");
        $update->execute([$stok_baru, $id]);

        // 2. Catat ke riwayat penjualan (FITUR BARU)
        $total_harga = $p['harga'] * $qty;
        $insert_jual = $pdo->prepare("INSERT INTO penjualan (nama_barang, jumlah, total_harga) VALUES (?, ?, ?)");
        $insert_jual->execute([$p['nama_barang'], $qty, $total_harga]);
    }
}

// Kosongkan keranjang belanja karena pembelian sudah berhasil
unset($_SESSION['cart']);

// Alihkan langsung ke halaman cetak struk
header("Location: struk.php");
exit;
?>