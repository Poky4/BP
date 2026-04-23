<?php
session_start();
if (!isset($_GET['refId']) || !isset($_GET['price'])) {
    header("Location: index.php");
    exit();
}

$refId = htmlspecialchars($_GET['refId']);
$price = htmlspecialchars($_GET['price']);
?>
<!DOCTYPE html>
<html lang="cs">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Platební brána</title>
    <link rel="stylesheet" href="css/theme.css">
    <style>
        body { background-color: #f8f9fa; color: #333; font-family: 'Inter', sans-serif; display: flex; align-items: center; justify-content: center; height: 100vh; margin: 0; }
        .payment-box { 
            width: 100%;
            max-width: 450px; 
            background: white; 
            padding: 40px; 
            border-radius: 12px; 
            box-shadow: 0 15px 35px rgba(0,0,0,0.05);
            text-align: center;
            border: 1px solid #eee;
        }
        .merchant-name { font-size: 1.1rem; color: #666; margin-bottom: 5px; }
        .order-id { font-size: 0.9rem; color: #999; margin-bottom: 30px; }
        .price { font-size: 2.5rem; font-weight: 700; color: #000; margin: 20px 0; }
        .btn-pay { background-color: #198754; color: white; border: none; padding: 18px 30px; font-size: 1.1rem; font-weight: 600; border-radius: 8px; cursor: pointer; transition: all 0.2s; width: 100%; margin-top: 20px; }
        .btn-pay:hover { background-color: #157347; transform: translateY(-1px); box-shadow: 0 5px 15px rgba(25, 135, 84, 0.3); }
        .secure-notice { margin-top: 30px; font-size: 0.85rem; color: #aaa; display: flex; align-items: center; justify-content: center; gap: 8px; }
        .divider { height: 1px; background: #eee; margin: 25px 0; }
    </style>
</head>
<body>
    <div class="payment-box">
        <div style="background: #fff3cd; color: #856404; padding: 10px; border-radius: 6px; margin-bottom: 20px; font-size: 0.9rem; border: 1px solid #ffeeba;">
            <strong>TESTOVACÍ REŽIM</strong><br>
            Simulace platební brány pro účely BP.
        </div>
        <div class="merchant-name">Dráčkov.cz</div>
        <div class="order-id">Objednávka #<?= $refId ?></div>
        
        <div class="divider"></div>
        
        <p style="margin-bottom: 5px; color: #888;">K úhradě</p>
        <div class="price"><?= $price ?> Kč</div>
        
        <p style="font-size: 0.8rem; color: #c00; margin-bottom: 20px;">
            Toto je pouze simulace. Kliknutím na tlačítko dojde k potvrzení objednávky bez skutečné platby.
        </p>

        <form action="success.php" method="GET">
            <input type="hidden" name="refId" value="<?= $refId ?>">
            <button type="submit" class="btn-pay">Dokončit testovací platbu</button>
        </form>
    </div>

</body>
</html>
