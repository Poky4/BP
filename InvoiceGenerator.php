<?php
// generator
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
require_once(__DIR__ . '/db.php');
require_once(__DIR__ . '/TCPDF/tcpdf.php');

// data
if (defined('INVOICE_FOR_EMAIL')) {
    // Pro email - data z POST
    $orderData = [
        'id' => $_POST['id'],
        'Name' => $_POST['Name'],
        'Surname' => $_POST['Surname'],
        'Address' => $_POST['Address'],
        'City' => $_POST['City'],
        'ZIP' => $_POST['ZIP'],
        'phoneNumber' => $_POST['phoneNumber'],
        'Email' => $_POST['Email'],
        'Payment' => $_POST['Payment'],
        'ShipmentType' => $_POST['ShipmentType'],
        'ShipmentPrice' => $_POST['ShipmentPrice'],
        'OrderSum' => $_POST['OrderSum'],
        'Note' => $_POST['Note'] ?? ''
    ];
} else {
    // Pro přímé volání - data z GET (fallback)
    $orderData = [
        'id' => $_GET['id'] ?? '123456',
        'Name' => $_GET['Name'] ?? 'Test',
        'Surname' => $_GET['Surname'] ?? 'Uživatel',
        'Address' => $_GET['Address'] ?? 'Testovací 123',
        'City' => $_GET['City'] ?? 'Praha',
        'ZIP' => $_GET['ZIP'] ?? '110 00',
        'phoneNumber' => $_GET['phoneNumber'] ?? '123456789',
        'Email' => $_GET['Email'] ?? 'test@example.com',
        'Payment' => $_GET['Payment'] ?? 'Kartou',
        'ShipmentType' => $_GET['ShipmentType'] ?? 'Na adresu',
        'ShipmentPrice' => $_GET['ShipmentPrice'] ?? 109,
        'OrderSum' => $_GET['OrderSum'] ?? 599,
        'Note' => $_GET['Note'] ?? ''
    ];
}

// init pdf
$pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);

// Nastavení dokumentu
$pdf->SetCreator('Dráčkov');
$pdf->SetAuthor('Dráčkov');
$pdf->SetTitle('Faktura č. FA-' . $orderData['id'] . '-' . date('Y'));
$pdf->SetSubject('Faktura');

// Nastavení marginů - menší pro více místa
$pdf->SetMargins(10, 15, 10);
$pdf->SetHeaderMargin(3);
$pdf->SetFooterMargin(5);

// Nastavení fontů - menší velikost
$pdf->SetFont('dejavusans', '', 9);

// Přidání stránky
$pdf->AddPage();

// Nastavení bílého pozadí
$pdf->SetFillColor(255, 255, 255);
$pdf->Rect(0, 0, 210, 297, 'F');

// Nastavení černých borderů pro tabulky
$pdf->SetDrawColor(0, 0, 0);

// logo
$pdf->Image(__DIR__ . '/img/icons/Drackov logo-text white.jpg', 75, 10, 60, 0, 'JPG');

// Nadpis FAKTURA pod logem - vycentrovaný a posunutý o 10px doprava
$pdf->SetXY(10, 55);
$pdf->SetTextColor(0, 0, 0); // Černý text
$pdf->SetFont('dejavusans', 'B', 18);
$pdf->Cell(0, 12, 'FAKTURA', 0, 1, 'C');
$pdf->Ln(3);

// Číslo faktury pod nadpisem - vycentrované
$pdf->SetTextColor(0, 0, 0); // Černý text
$pdf->SetFont('dejavusans', 'B', 12);
$pdf->Cell(0, 8, 'Číslo faktury: FA-' . $orderData['id'] . '-' . date('Y'), 0, 1, 'C');
$pdf->SetFont('dejavusans', '', 10);
$pdf->Cell(0, 6, 'Datum vystavení: ' . date('d.m.Y') . ' | Datum splatnosti: ' . date('d.m.Y', strtotime('+3 days')) . ' | Způsob platby: ' . $orderData['Payment'], 0, 1, 'C');
$pdf->Ln(10);

// Dodavatel a Odběratel - vedle sebe
$pdf->SetXY(10, 90);
$pdf->SetTextColor(0, 0, 0); // Černý text
$pdf->SetFont('dejavusans', 'B', 11);
$pdf->Cell(85, 7, 'DODAVATEL:', 0, 0, 'L');
$pdf->SetX(105);
$pdf->Cell(85, 7, 'ODBĚRATEL:', 0, 1, 'L');

// Dodavatel - levý sloupec s odsazením
$pdf->SetXY(10, 97);
$pdf->SetFont('dejavusans', '', 9);
$pdf->Cell(85, 5, 'Dráčkov (Dita Jursová Pokorná)', 0, 1, 'L');
$pdf->SetX(10);
$pdf->Cell(85, 5, 'F. Kafky 443', 0, 1, 'L');
$pdf->SetX(10);
$pdf->Cell(85, 5, '563 01 Lanškroun', 0, 1, 'L');
$pdf->SetX(10);
$pdf->Cell(85, 5, 'IČO: 09200886', 0, 1, 'L');
$pdf->SetX(10);
$pdf->Cell(85, 5, 'Tel: 777 324 235', 0, 1, 'L');
$pdf->SetX(10);
$pdf->Cell(85, 5, 'Email: info@drackov.cz', 0, 1, 'L');
$pdf->SetX(10);
$pdf->Cell(85, 5, 'Nejsem plátce DPH.', 0, 1, 'L');

// Odběratel - pravý sloupec s odsazením
$pdf->SetXY(105, 97);
$pdf->SetFont('dejavusans', '', 9);
$pdf->Cell(85, 5, $orderData['Name'] . ' ' . $orderData['Surname'], 0, 0, 'L');
$pdf->Ln();
$pdf->SetX(105);
$pdf->Cell(85, 5, $orderData['Address'], 0, 0, 'L');
$pdf->Ln();
$pdf->SetX(105);
$pdf->Cell(85, 5, $orderData['ZIP'] . ' ' . $orderData['City'], 0, 0, 'L');
$pdf->Ln();
$pdf->SetX(105);
$pdf->Cell(85, 5, 'Tel: ' . $orderData['phoneNumber'], 0, 0, 'L');
$pdf->Ln();
$pdf->SetX(105);
$pdf->Cell(85, 5, 'Email: ' . $orderData['Email'], 0, 0, 'L');
$pdf->Ln(20);

// data pro fakturu
$orderItems = [];
if (defined('INVOICE_FOR_EMAIL')) {
    // Pro email - použijeme košík ze session
    foreach ($_SESSION["cart"] as $key => $value) {
        $parts = explode('|', $key);
        $productName = $parts[0];
        $variantName = isset($parts[1]) ? $parts[1] : null;
        
        // Získáme produkt z databáze
        $product = selectSingleProduct($pdo, $productName)[0];
        $itemName = $productName;
        if ($variantName) {
            $itemName .= ' (' . $variantName . ')';
        }
        
        $orderItems[] = [
            'name' => $itemName,
            'quantity' => $value,
            'price' => $product["Price"],
            'total' => $product["Price"] * $value
        ];
    }
} else {
    // Pro přímé volání z admin - použijeme data z databáze
    $orderId = $orderData['id'];
    $transactions = selectTransactionByOrder($pdo, $orderId);
    
    foreach ($transactions as $transaction) {
        $product = selectSingleProduct($pdo, $transaction["Product"])[0];
        $itemName = $transaction["Product"];
        
        // Pokud má variantu, přidáme ji
        if ($transaction["VariantId"]) {
            $stmt = $pdo->prepare("SELECT Variant FROM ProductVariants WHERE ID = ?");
            $stmt->execute([$transaction["VariantId"]]);
            $variant = $stmt->fetch(PDO::FETCH_ASSOC);
            if ($variant) {
                $itemName .= ' (' . $variant["Variant"] . ')';
            }
        }
        
        $orderItems[] = [
            'name' => $itemName,
            'quantity' => $transaction["Quantity"],
            'price' => $transaction["Price"],
            'total' => $transaction["Price"] * $transaction["Quantity"]
        ];
    }
}

// Tabulka položek
$pdf->SetTextColor(0, 0, 0); // Černý text
$pdf->SetFont('dejavusans', 'B', 10);
$pdf->Cell(80, 10, 'Popis', 1, 0, 'C');
$pdf->Cell(30, 10, 'Množství', 1, 0, 'C');
$pdf->Cell(40, 10, 'Cena/ks', 1, 0, 'C');
$pdf->Cell(40, 10, 'Celkem', 1, 1, 'C');

$pdf->SetFont('dejavusans', '', 9);
foreach ($orderItems as $item) {
    $pdf->Cell(80, 9, $item['name'], 1, 0, 'L');
    $pdf->Cell(30, 9, $item['quantity'], 1, 0, 'C');
    $pdf->Cell(40, 9, $item['price'] . ' Kč', 1, 0, 'R');
    $pdf->Cell(40, 9, $item['total'] . ' Kč', 1, 1, 'R');
}

// Doprava (pokud je větší než 0)
$shipmentPrice = $orderData['ShipmentPrice'];
// Pokud je doprava "Zdarma", nastavíme na 0
if ($shipmentPrice == "Zdarma" || $shipmentPrice == "zdarma") {
    $shipmentPrice = 0;
}
// Převod na číslo pokud je to string
$shipmentPrice = (float)$shipmentPrice;

if ($shipmentPrice > 0) {
    $pdf->Cell(80, 9, 'Doprava', 1, 0, 'L');
    $pdf->Cell(30, 9, '1', 1, 0, 'C');
    $pdf->Cell(40, 9, $shipmentPrice . ' Kč', 1, 0, 'R');
    $pdf->Cell(40, 9, $shipmentPrice . ' Kč', 1, 1, 'R');
}

// Výpočet celkové částky
$totalAmount = 0;
foreach ($orderItems as $item) {
    $totalAmount += $item['total'];
}
if ($shipmentPrice > 0) {
    $totalAmount += $shipmentPrice;
}

// Celková částka
$pdf->SetTextColor(0, 0, 0); // Černý text
$pdf->SetFont('dejavusans', 'B', 12);
$pdf->Cell(150, 12, 'Celkem k úhradě:', 1, 0, 'R');
$pdf->Cell(40, 12, $totalAmount . ' Kč', 1, 1, 'R');

// Platební údaje - pod tabulkou
$pdf->Ln(8);
$pdf->SetTextColor(0, 0, 0); // Černý text
$pdf->SetFont('dejavusans', 'B', 11);
$pdf->Cell(0, 7, 'PLATEBNÍ ÚDAJE:', 0, 1, 'L');
$pdf->SetFont('dejavusans', '', 10);
$pdf->Cell(0, 6, 'Číslo účtu: 86-0726600267/0100', 0, 1, 'L');
$pdf->Cell(0, 6, 'Banka: KB', 0, 1, 'L');
$pdf->Cell(0, 6, 'Variabilní symbol: ' . $orderData['id'], 0, 1, 'L');
$pdf->Cell(0, 6, 'Konstantní symbol: 308', 0, 1, 'L');

// Poznámka (pokud existuje)
if (!empty($orderData['Note'])) {
    $pdf->Ln(3);
    $pdf->SetTextColor(0, 0, 0); // Černý text
    $pdf->SetFont('dejavusans', 'B', 10);
    $pdf->Cell(0, 6, 'POZNÁMKA:', 0, 1, 'L');
    $pdf->SetFont('dejavusans', '', 9);
    $pdf->Cell(0, 5, $orderData['Note'], 0, 1, 'L');
}

// Patička - o malinko níž
$pdf->Ln(20);
$pdf->SetTextColor(0, 0, 0); // Černý text
$pdf->SetFont('dejavusans', '', 8);
$pdf->Cell(0, 4, 'Děkujeme za Vaši objednávku!', 0, 1, 'C');
$pdf->Cell(0, 4, 'www.drackov.cz | info@drackov.cz | +420 777 324 235', 0, 1, 'C');

// output
if (!defined('INVOICE_FOR_EMAIL')) {
    // Nastavení hlaviček pro stažení PDF
    header('Content-Type: application/pdf');
    header('Content-Disposition: attachment; filename="faktura-' . $orderData['id'] . '.pdf"');
    
    // Výstup PDF pro stažení
    $pdf->Output('faktura-' . $orderData['id'] . '.pdf', 'D');
} else {
    // Výstup PDF pro email (vrátí obsah jako string)
    echo $pdf->Output('faktura-' . $orderData['id'] . '.pdf', 'S');
}
?>