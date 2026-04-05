<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Pembayaran</title>
    <style>
        /* Style biar bagus, modern, dan ada gradiennya */
        * {
            box-sizing: border-box;
            font-family: 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
        }
        body {
            margin: 0;
            padding: 30px;
            /* Background Gradien */
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }
        .container {
            max-width: 700px;
            margin: auto;
        }
        h1 {
            text-align: center;
            color: white;
            font-size: 28px;
            text-shadow: 0 2px 4px rgba(0,0,0,0.2);
            margin-bottom: 40px;
        }
        .card {
            background: white;
            padding: 25px 30px;
            margin: 25px 0;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            transition: transform 0.3s ease;
        }
        .card:hover {
            transform: translateY(-5px);
        }
        /* Judul dengan gradien warna */
        .card h2 {
            margin-top: 0;
            font-size: 20px;
            padding-bottom: 10px;
            background: linear-gradient(to right, #4facfe 0%, #00f2fe 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            border-bottom: 2px solid #eee;
        }
        .detail {
            line-height: 1.8;
            font-size: 15px;
            color: #333;
        }
        .total {
            font-size: 18px;
            font-weight: bold;
            background: linear-gradient(to right, #f093fb 0%, #f5576c 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-top: 15px;
            padding-top: 15px;
            border-top: 1px solid #f0f0f0;
        }
        .struk {
            background: linear-gradient(to bottom, #fdfbfb 0%, #ebedee 100%);
            border: 1px solid #ddd;
            padding: 18px;
            margin-top: 18px;
            font-family: 'Courier New', Courier, monospace;
            font-size: 14px;
            border-radius: 12px;
        }
    </style>
</head>
<body>

<div class="container">
    <h1>💳 SISTEM PEMBAYARAN</h1>

    <?php
    require_once 'TransferBank.php';
    require_once 'EWallet.php';
    require_once 'QRIS.php';
    require_once 'COD.php';
    require_once 'VirtualAccount.php';

    // 1. TRANSFER BANK
    echo "<div class='card'>";
    echo "<h2>🏦 Transfer Bank</h2>";
    $bank = new TransferBank(1000000);
    echo "<div class='detail'>";
    echo $bank->prosesPembayaran();
    echo "</div>";
    echo "<div class='struk'>";
    echo $bank->cetakStruk();
    echo "</div>";
    echo "</div>";

    // 2. E-WALLET
    echo "<div class='card'>";
    echo "<h2>📱 E-Wallet</h2>";
    $ewallet = new EWallet(750000);
    echo "<div class='detail'>";
    echo $ewallet->prosesPembayaran();
    echo "</div>";
    echo "<div class='struk'>";
    echo $ewallet->cetakStruk();
    echo "</div>";
    echo "</div>";

    // 3. QRIS
    echo "<div class='card'>";
    echo "<h2>🔳 QRIS</h2>";
    $qris = new QRIS(500000);
    echo "<div class='detail'>";
    echo $qris->prosesPembayaran();
    echo "</div>";
    echo "<div class='struk'>";
    echo $qris->cetakStruk();
    echo "</div>";
    echo "</div>";

    // 4. COD
    echo "<div class='card'>";
    echo "<h2>🚚 Cash On Delivery (COD)</h2>";
    $cod = new COD(300000);
    echo "<div class='detail'>";
    echo $cod->prosesPembayaran();
    echo "</div>";
    echo "<div class='struk'>";
    echo $cod->cetakStruk();
    echo "</div>";
    echo "</div>";

    // 5. VIRTUAL ACCOUNT
    echo "<div class='card'>";
    echo "<h2>🔢 Virtual Account</h2>";
    $va = new VirtualAccount(1200000);
    echo "<div class='detail'>";
    echo $va->prosesPembayaran();
    echo "</div>";
    echo "<div class='struk'>";
    echo $va->cetakStruk();
    echo "</div>";
    echo "</div>";
    ?>

</div>

</body>
</html>