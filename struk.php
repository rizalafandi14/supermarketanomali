<?php
require 'koneksi.php';

if (!isset($_SESSION['user_id']) || !isset($_SESSION['nota_terakhir'])) {
    header("Location: index.php");
    exit;
}

$nota = $_SESSION['nota_terakhir'];
$total_belanja = 0;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk Belanja - Neo Brutalism</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Space+Mono:ital,wght@0,400;0,700;1,400;1,700&display=swap');
        
        body {
            font-family: 'Space Mono', monospace;
            background-color: #e5e5e5;
            color: #000;
            display: flex;
            justify-content: center;
            padding: 20px 10px;
            margin: 0;
            min-height: 100vh;
        }
        
        .receipt-container {
            background-color: #fff;
            width: 100%;
            max-width: 350px;
            padding: 20px;
            border: 4px solid #000;
            box-shadow: 8px 8px 0px 0px #000;
            position: relative;
            box-sizing: border-box;
        }

        .receipt-container::before {
            content: '';
            position: absolute;
            top: -15px;
            left: -4px;
            right: -4px;
            height: 15px;
            background-image: radial-gradient(circle, transparent 50%, #fff 50%);
            background-size: 20px 20px;
            background-position: -10px 0;
        }
        
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        
        .title { font-size: 20px; font-weight: 900; text-transform: uppercase; margin: 0 0 10px 0; border-bottom: 4px solid #000; padding-bottom: 10px; }
        @media (min-width: 380px) { .title { font-size: 24px; } }
        
        .subtitle { font-size: 12px; font-weight: bold; margin: 0 0 20px 0; }
        @media (min-width: 380px) { .subtitle { font-size: 14px; } }
        
        .line-dashed { border-top: 3px dashed #000; margin: 12px 0; }
        .line-solid { border-top: 4px solid #000; margin: 12px 0; }
        
        table { width: 100%; border-collapse: collapse; font-size: 12px; font-weight: bold; }
        @media (min-width: 380px) { table { font-size: 14px; } }
        
        td { padding: 4px 0; vertical-align: top; }
        .item-name { font-weight: 900; font-size: 14px; text-transform: uppercase; }
        @media (min-width: 380px) { .item-name { font-size: 16px; } }
        
        .total-row td { font-size: 16px; font-weight: 900; padding-top: 10px; }
        @media (min-width: 380px) { .total-row td { font-size: 18px; } }
        
        .back-button {
            display: block;
            margin: 30px auto 0;
            background-color: #FF66C4;
            color: #000;
            text-align: center;
            padding: 12px;
            border: 4px solid #000;
            box-shadow: 4px 4px 0px 0px #000;
            text-decoration: none;
            font-weight: 900;
            font-size: 16px;
            text-transform: uppercase;
            transition: all 0.1s;
            box-sizing: border-box;
            width: 100%;
        }
        @media (min-width: 380px) {
            .back-button { font-size: 18px; padding: 15px; box-shadow: 6px 6px 0px 0px #000; }
        }
        
        .back-button:active {
            transform: translate(2px, 2px);
            box-shadow: 0px 0px 0px 0px #000;
        }
        
        .footer-text { font-size: 14px; font-weight: 900; margin-top: 20px; text-transform: uppercase; }
        @media (min-width: 380px) { .footer-text { font-size: 16px; } }

        @media print {
            body { background-color: #fff; padding: 0; display: block; }
            .receipt-container { border: none; box-shadow: none; width: 100%; max-width: 350px; margin: 0 auto; padding: 10px; }
            .receipt-container::before { display: none; }
            .back-button { display: none; }
            .line-dashed { border-top: 2px dashed #000; }
            .line-solid { border-top: 2px solid #000; }
        }
    </style>
</head>
<body>

    <div class="receipt-container">
        <div class="text-center">
            <h1 class="title">SUPERMARKET MANDIRI</h1>
            <p class="subtitle">JL. NEO BRUTALISM NO. 99<br>TELP: (021) 12345678</p>
        </div>

        <div class="line-dashed"></div>

        <table>
            <tr><td>TANGGAL: <?= date('d/m/Y') ?></td></tr>
            <tr><td>WAKTU  : <?= date('H:i') ?></td></tr>
            <tr><td>KASIR  : <?= strtoupper(htmlspecialchars($_SESSION['username'])) ?></td></tr>
        </table>

        <div class="line-dashed"></div>

        <table>
            <?php 
            foreach ($nota as $id => $qty): 
                $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
                $stmt->execute([$id]);
                $p = $stmt->fetch();
                if(!$p) continue;
                
                $subtotal = $p['harga'] * $qty;
                $total_belanja += $subtotal;
            ?>
                <tr>
                    <td colspan="2" class="item-name"><?= htmlspecialchars($p['nama_barang']) ?></td>
                </tr>
                <tr>
                    <td><?= $qty ?> x <?= number_format($p['harga'], 0, ',', '.') ?></td>
                    <td class="text-right"><?= number_format($subtotal, 0, ',', '.') ?></td>
                </tr>
            <?php endforeach; ?>
        </table>

        <div class="line-solid"></div>

        <table>
            <tr class="total-row">
                <td>TOTAL</td>
                <td class="text-right">RP <?= number_format($total_belanja, 0, ',', '.') ?></td>
            </tr>
        </table>

        <div class="line-dashed"></div>

        <div class="text-center footer-text">
            TERIMA KASIH!<br>
            DATANG LAGI YA BOS!
        </div>

        <a href="index.php" class="back-button">← SELESAI</a>
    </div>

    <script>
        // Optional auto print on load
        window.onload = function() { window.print(); }
    </script>

</body>
</html>