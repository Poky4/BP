<?php

session_start();

if (!isset($_SESSION["User"])) {

    header("Location: index.php");

} else if ($_SESSION["User"]["Admin"] != 1) {

    header("Location: index.php");

}


require __DIR__ . '/phpmailer/PHPMailer.php';

require __DIR__ . '/phpmailer/SMTP.php';

require __DIR__ . '/phpmailer/Exception.php';



use PHPMailer\PHPMailer\PHPMailer;

use PHPMailer\PHPMailer\Exception;

use PHPMailer\PHPMailer\SMTP;

?>



<?php include 'gtm.php'; ?>

<?php include 'db.php';





if (isset($_POST['add_service'])) {

    $printer_id = $_POST['printer_id'];

    $repair_description = $_POST['repair_description'];

    $price = $_POST['repair_price'];

    $technician = $_SESSION["User"]["Name"] . " " . $_SESSION["User"]["Surname"];

    addServiceRecord($pdo, $printer_id, $repair_description, $technician, $price);

}



if (isset($_POST['removeServiceRecord'])) {

    deleteServiceRecord($pdo, $_POST['removeServiceRecord']);

}







$stmt = $pdo->prepare("select * from Products");

$result = $stmt->execute();

$products = $stmt->fetchAll(PDO::FETCH_ASSOC);



// Prepare stock analysis data for "Sklad" tab

// Determine min and max sold counts to scale expected stock linearly (min -> 20 pcs, max -> EXPECTED_MAX pcs)

$minSold = null;

$maxSold = 0;

// consider only active products for scaling and listing

$activeProducts = array_values(array_filter($products, function($p){

    return isset($p['Active']) ? (int)$p['Active'] === 1 : true; // if column missing, include

}));



foreach ($activeProducts as $p) {

    $soldCount = isset($p['Sold']) ? (int)$p['Sold'] : 0;

    if ($minSold === null || $soldCount < $minSold) {

        $minSold = $soldCount;

    }

    if ($soldCount > $maxSold) {

        $maxSold = $soldCount;

    }

}



$EXPECTED_MAX = 100; // you can tweak this cap if needed

$stockData = [];

foreach ($activeProducts as $p) {

    $sold = isset($p['Sold']) ? (int)$p['Sold'] : 0;

    $available = isset($p['Available']) ? (int)$p['Available'] : 0;



    // Manual overrides for specific products

    if (stripos($p['Name'], 'Max') !== false) {

        $expected = 7;

    } elseif (stripos($p['Name'], 'Klíčenka') !== false) {

        $expected = 120;

    } elseif (stripos($p['Name'], 'Bea') !== false || stripos($p['Name'], 'Atlas') !== false) {

        $expected = 0;

    } else {

        // Automatic scaling for other products

        if ($maxSold === $minSold) {

            $expected = 20;

        } else {

            $ratio = ($sold - $minSold) / ($maxSold - $minSold);

            $expected = (int)round(20 + $ratio * ($EXPECTED_MAX - 20));

        }

        if ($expected < 20) {

            $expected = 20;

        }

    }



    $diff = $expected - $available;

    $stockData[] = [

        'Name' => $p['Name'],

        'Img' => $p['Img'],

        'Available' => $available,

        'Expected' => $expected,

        'Diff' => $diff,

    ];

}

usort($stockData, function ($a, $b) {

    return $b['Diff'] <=> $a['Diff'];

});



// Zpracování filtru města pro prodeje
if (isset($_POST['filterPlace'])) {
    $_SESSION['salesPlaceFilter'] = $_POST['filterPlace'];
    header("Location: admin.php#prodeje");
    exit();
} elseif (!isset($_SESSION['salesPlaceFilter'])) {
    $_SESSION['salesPlaceFilter'] = 'Vše';
}

// Získání posledního dne prodeje
$lastSaleDateStmt = $pdo->prepare("SELECT CAST(MAX(Date) AS date) as last_date FROM Transactions WHERE Place != 'Eshop'");
$lastSaleDateStmt->execute();
$lastSaleDateResult = $lastSaleDateStmt->fetch(PDO::FETCH_ASSOC);
$lastSaleDate = $lastSaleDateResult ? $lastSaleDateResult['last_date'] : date('Y-m-d');

// Získání seznamu unikátních Place z posledního dne
$availablePlaces = [];
if ($lastSaleDate) {
    $placesStmt = $pdo->prepare("SELECT DISTINCT Place FROM Transactions WHERE CAST(Date AS date) = ? AND Place != 'Eshop' ORDER BY Place");
    $placesStmt->execute([$lastSaleDate]);
    $availablePlaces = $placesStmt->fetchAll(PDO::FETCH_COLUMN);
}

// Příprava SQL dotazu s filtrem podle Place
$transactions = [];
if ($lastSaleDate) {
    $sql = "SELECT ID, Date, Product, Price, Quantity, Place FROM Transactions WHERE CAST(Date AS date) = ? AND Place != 'Eshop'";
    $params = [$lastSaleDate];

    if ($_SESSION['salesPlaceFilter'] !== 'Vše' && !empty($_SESSION['salesPlaceFilter'])) {
        $sql .= " AND Place = ?";
        $params[] = $_SESSION['salesPlaceFilter'];
    }

    $sql .= " ORDER BY Date DESC";

    $stmt = $pdo->prepare($sql);
    $result = $stmt->execute($params);
    $transactions = $stmt->fetchAll(PDO::FETCH_ASSOC);
}



$salesComparison = $pdo->query("

        SELECT 

            CASE 

                WHEN OrderId IS NULL THEN 'Trhy'

                ELSE 'E-shop'

            END as sale_type,

            COUNT(*) as count,

            SUM(Price * Quantity) as total

        FROM Transactions 

        GROUP BY 

            CASE 

                WHEN OrderId IS NULL THEN 'Trhy'

                ELSE 'E-shop'

            END

    ")->fetchAll(PDO::FETCH_ASSOC);



// SQL dotaz pro celkové tržby za poslední 4 týdny

$SalesLast4Weeks = "

        SELECT 

            DATE_FORMAT(Date, '%Y-%m-%d') as sale_date,

            SUM(Price * Quantity) as total_sales

        FROM 

            Transactions

        WHERE 

            Place != 'eshop' AND

            Date >= NOW() - INTERVAL 4 WEEK

        GROUP BY 

            sale_date

        ORDER BY 

            sale_date

    ";



// SQL dotaz pro průměrný denní výdělek

$AverageDailyEarnings = "

        SELECT 

            ROUND(SUM(total_sales) / COUNT(DISTINCT sale_date)) as average_daily_earnings

        FROM (

            SELECT 

                DATE(Date) as sale_date,

                SUM(Price * Quantity) as total_sales

            FROM 

                Transactions

            WHERE 

                Place != 'eshop' -- Zajištění, že se nezapočítávají prodeje z eshopu

            GROUP BY 

                sale_date

        ) as daily_sales

    ";



$averageDailyEarningsResult = $pdo->query($AverageDailyEarnings)->fetch(PDO::FETCH_ASSOC);

$averageDailyEarnings = $averageDailyEarningsResult['average_daily_earnings'];



if (isset($_POST["productForm"])) {

    header("location:admin.php");



    while (true) {

        $id = rand(1000, 9999);

        $idExistsCheck = selectSingleProductByID($pdo, $id);

        if ($idExistsCheck == NULL) {

            break;

        }

    }





    $sql = "INSERT INTO Products (`ID`, `Name`, `Price`, `Cathegory`, `Color`, `Size`, `Weight`, `Time Cost`, `Material Cost`, `Production cost`, `Available`, `Sold`,  `Img`,  `ImgSecondary`, `Description`) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([$id, $_POST["Name"], $_POST["Price"], $_POST["Cathegory"], $_POST["Color"], $_POST["Size"], $_POST["Weight"], $_POST["TimeCosts"], $_POST["MaterialCosts"], $_POST["ProductionCost"], $_POST["Available"], $_POST["Sold"], basename($_FILES["Img"]["name"]), basename($_FILES["AltImg"]["name"]), $_POST["Description"]]);





    //upload main, and secondary image to server

    $target_dir = "img/products/";

    $target_file = $target_dir . basename($_FILES["Img"]["name"]);

    move_uploaded_file($_FILES["Img"]["tmp_name"], $target_file);



    //secondary

    $target_file = $target_dir . basename($_FILES["AltImg"]["name"]);

    move_uploaded_file($_FILES["AltImg"]["tmp_name"], $target_file);



    //other pictures

    if ($_FILES["OtherImg"]["name"][0] != NULL) {

        $total = count($_FILES['OtherImg']['name']);

        for ($i = 0; $i < $total; $i++) {

            $sql = "INSERT INTO ProductImg (`Product`, `Img`) VALUES (?,?)";

            $stmt = $pdo->prepare($sql);

            $stmt->execute([$_POST["Name"], htmlspecialchars(basename($_FILES["OtherImg"]["name"][$i]))]);



            $target_file = $target_dir . basename($_FILES["OtherImg"]["name"][$i]);

            move_uploaded_file($_FILES["OtherImg"]["tmp_name"][$i], $target_file);

        }

    }

}

// Přidání kusů do skladu - MUSÍ BÝT MIMO updateProductForm BLOK
if (isset($_POST["addStock"]) && isset($_POST["stockQuantity"]) && isset($_POST["productName"])) {
    error_log("=== ADD STOCK PROCESSING ===");
    $quantity = (int)$_POST["stockQuantity"];
    $productName = $_POST["productName"];
    
    error_log("Adding stock: Product=$productName, Quantity=$quantity");
    
    // Ověření, že množství je v rozsahu 1-12
    if ($quantity >= 1 && $quantity <= 12) {
        $sql = "UPDATE Products SET Available = Available + ? WHERE Name = ?";
        $stmt = $pdo->prepare($sql);
        $result = $stmt->execute([$quantity, $productName]);
        
        error_log("SQL Update result: " . ($result ? "SUCCESS" : "FAILED"));
        error_log("Rows affected: " . $stmt->rowCount());
        
        // Přesměrování zpět na stejnou stránku
        header("Location: admin.php");
        exit();
    } else {
        error_log("Invalid quantity: $quantity (must be 1-12)");
    }
}

if (isset($_POST["updateProductForm"])) {

    header("location:admin.php");



    if ($_POST["Price"] != NULL) {

        $sql = "UPDATE Products SET Price = ? WHERE Name = ? ";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([$_POST["Price"], $_POST["Name"]]);

    }

    if ($_POST["Cathegory"] != NULL) {

        $sql = "UPDATE Products SET Cathegory = ? WHERE Name = ? ";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([$_POST["Cathegory"], $_POST["Name"]]);

    }

    if ($_POST["Color"] != NULL) {

        $sql = "UPDATE Products SET Color = ? WHERE Name = ? ";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([$_POST["Color"], $_POST["Name"]]);

    }

    if ($_POST["Size"] != NULL) {

        $sql = "UPDATE Products SET Size = ? WHERE Name = ? ";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([$_POST["Size"], $_POST["Name"]]);

    }

    if ($_POST["Weight"] != NULL) {

        $sql = "UPDATE Products SET Weight = ? WHERE Name = ? ";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([$_POST["Weight"], $_POST["Name"]]);

    }

    if ($_POST["TimeCosts"] != NULL) {

        $sql = "UPDATE Products SET `Time Cost` = ? WHERE Name = ? ";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([$_POST["TimeCosts"], $_POST["Name"]]);

    }

    if ($_POST["MaterialCosts"] != NULL) {

        $sql = "UPDATE Products SET `Material Cost` = ? WHERE Name = ? ";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([$_POST["MaterialCosts"], $_POST["Name"]]);

    }

    if ($_POST["ProductionCost"] != NULL) {

        $sql = "UPDATE Products SET `Production cost` = ? WHERE Name = ? ";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([$_POST["ProductionCost"], $_POST["Name"]]);

    }

    error_log("Checking Available condition: " . (isset($_POST["Available"]) ? "SET" : "NOT_SET") . ", value: " . ($_POST["Available"] ?? "NULL"));
    if ($_POST["Available"] != NULL) {
        error_log("Available condition TRUE - executing SQL");
        $sql = "UPDATE Products SET Available = ? WHERE Name = ? ";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$_POST["Available"], $_POST["Name"]]);
    }

    error_log("Checking Sold condition: " . (isset($_POST["Sold"]) ? "SET" : "NOT_SET") . ", value: " . ($_POST["Sold"] ?? "NULL"));
    if ($_POST["Sold"] != NULL) {
        error_log("Sold condition TRUE - executing SQL");
        $sql = "UPDATE Products SET Sold = ? WHERE Name = ? ";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$_POST["Sold"], $_POST["Name"]]);
    }

    error_log("=== REACHED ADD STOCK SECTION ===");
    
    // Přidání kusů do skladu
    error_log("=== ADD STOCK DEBUG START ===");
    error_log("Checking addStock condition: addStock=" . (isset($_POST["addStock"]) ? "SET" : "NOT_SET") . 
              ", stockQuantity=" . (isset($_POST["stockQuantity"]) ? "SET" : "NOT_SET") . 
              ", productName=" . (isset($_POST["productName"]) ? "SET" : "NOT_SET"));
    
    if (isset($_POST["addStock"]) && isset($_POST["stockQuantity"]) && isset($_POST["productName"])) {
        error_log("Entering addStock condition - SUCCESS!");
        $quantity = (int)$_POST["stockQuantity"];
        $productName = $_POST["productName"];
        
        // Debug - zobrazíme co se děje
        error_log("Adding stock: Product=$productName, Quantity=$quantity");
        
        // Ověření, že množství je v rozsahu 1-12
        if ($quantity >= 1 && $quantity <= 12) {
            $sql = "UPDATE Products SET Available = Available + ? WHERE Name = ?";
            $stmt = $pdo->prepare($sql);
            $result = $stmt->execute([$quantity, $productName]);
            
            // Debug - zkontrolujeme výsledek
            error_log("SQL Update result: " . ($result ? "SUCCESS" : "FAILED"));
            error_log("Rows affected: " . $stmt->rowCount());
            
            // Přesměrování zpět na stejnou stránku
            header("Location: admin.php");
        } else {
            error_log("Invalid quantity: $quantity (must be 1-12)");
        }
    }

    if ($_FILES["Img"]["name"] != NULL) {

        $sql = "UPDATE Products SET Img = ? WHERE Name = ? ";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([basename($_FILES["Img"]["name"]), $_POST["Name"]]);



        $target_dir = "img/products/";

        $target_file = $target_dir . basename($_FILES["Img"]["name"]);

        move_uploaded_file($_FILES["Img"]["tmp_name"], $target_file);

    }

    if ($_FILES["AltImg"]["name"] != NULL) {

        $sql = "UPDATE Products SET ImgSecondary = ? WHERE Name = ? ";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([basename($_FILES["AltImg"]["name"]), $_POST["Name"]]);



        $target_dir = "img/products/";

        $target_file = $target_dir . basename($_FILES["AltImg"]["name"]);

        move_uploaded_file($_FILES["AltImg"]["tmp_name"], $target_file);

    }

    if ($_FILES["OtherImg"]["name"][0] != NULL) {

        $sql = "DELETE FROM ProductImg WHERE Product = ? ";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([$_POST["Name"]]);



        $target_dir = "img/products/";

        $total = count($_FILES['OtherImg']['name']);

        for ($i = 0; $i < $total; $i++) {

            $sql = "INSERT INTO ProductImg (`Product`, `Img`) VALUES (?,?)";

            $stmt = $pdo->prepare($sql);

            $stmt->execute([$_POST["Name"], htmlspecialchars(basename($_FILES["OtherImg"]["name"][$i]))]);



            $target_file = $target_dir . basename($_FILES["OtherImg"]["name"][$i]);

            move_uploaded_file($_FILES["OtherImg"]["tmp_name"][$i], $target_file);

        }

    }

    if ($_POST["Description"] != NULL) {

        $sql = "UPDATE Products SET Description = ? WHERE Name = ? ";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([$_POST["Description"], $_POST["Name"]]);

    }

}



if (isset($_POST["transactionForm"])) {

    header("Location: admin.php#prodeje");



    while (true) {

        $id = rand(10000, 999999);

        $idExistsCheck = selectTransaction($pdo, $id);

        if ($idExistsCheck == NULL) {

            break;

        }

    }



    $_SESSION["City"] = $_POST["City"];

    //get current price of product

    $stmt = $pdo->prepare("select Price from Products where Name = ?");

    $result = $stmt->execute([$_POST["Name"]]);

    $attributes = $stmt->fetchAll(PDO::FETCH_ASSOC);



    $sql = "INSERT INTO Transactions (`ID`, `Date`, `Product`, `Price`, `Quantity`, `Place`) VALUES (?,?,?,?,?,?)";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([$id, date('Y-m-d H:i:s'), $_POST["Name"], $attributes[0]["Price"], $_POST["Quantity"], $_POST["City"]]);



    $sql = "UPDATE Products SET Available = Available - ?, Sold = Sold + ? WHERE Name = ? ";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([$_POST["Quantity"], $_POST["Quantity"], $_POST["Name"]]);

}



//remove transaction

if (isset($_POST["removeTransaction"])) {

    header("Location: admin.php#prodeje");



    $transaction = selectTransaction($pdo, $_POST["removeTransaction"]);



    $sql = "UPDATE Products SET Available = Available + ?, Sold = Sold - ? WHERE Name = ? ";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([$transaction[0]["Quantity"], $transaction[0]["Quantity"], $transaction[0]["Product"]]);



    deleteTransaction($pdo, $_POST["removeTransaction"]);

    

}



if (isset($_POST["orderResolved"])) {

    //header("location:admin.php");



    // Get order details to get customer email

    $order = selectSingleOrderById($pdo, $_POST["orderResolved"]);



    // Create PHPMailer instance

    // Načtení .env souboru

    $env = parse_ini_file('.env');





    $mail = new PHPMailer(true);



    // Nastavení SMTP

    $mail->isSMTP();
    $mail->Host = $env['MAIL_HOST'];
    $mail->SMTPAuth = true;
    $mail->Username = $env['MAIL_USERNAME'];
    $mail->Password = $env['MAIL_PASSWORD'];
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port = 587;
    $mail->CharSet = 'UTF-8';



    // Nastavení odesílatele

    $mail->setFrom($env['MAIL_FROM'], $env['MAIL_FROM_NAME']);



    // Příjemce

    $mail->addAddress($order[0]["Email"]);



    // Obsah emailu

    $mail->isHTML(true);

    $mail->Subject = 'Objednávka #' . $_POST["orderResolved"] . ' byla odeslána - Dráčkov';

    $mail->Body = '

    <div style="width: 100%; text-align: center;">

        <div style="display: inline-block; background-color: #000000; color: #ffffff; padding: 40px; font-family: Montserrat, Arial, sans-serif; text-align: left; max-width: 600px; border-radius: 20px;">

            <div style="text-align: center;">

                <img src="cid:logo-icon" style="max-width: 65px;">

            </div>

            <h1>Vaše objednávka byla odeslána!</h1>

            <p>Vaše objednávka číslo <strong>' . $_POST["orderResolved"] . '</strong> byla právě předána dopravci.</p>

            <p>Detail objednávky můžete zobrazit pomocí tlačítka níže.</p>

            <p>Pěkný den přeje Dráčkov.</p>

            <div style="text-align: center;">

                <a href="https://drackov.cz/order.php?order=' . $_POST["orderResolved"] . '" style="display: inline-block; background-color: #198754; color: white; padding: 12px 24px; text-decoration: none; border-radius: 5px; margin-top: 20px;">Detail objednávky</a>

            </div>

            <div style="text-align: center;">

                <img src="cid:logo" style="margin-top: 20px; max-width: 300px;">

            </div>

            <br>

            <p style="color: #888888; font-size: 14px; text-align: center;">&copy; ' . date('Y') . ' Dráčkov. Všechna práva vyhrazena.</p>

        </div>

    </div>

';



    $mail->addEmbeddedImage('img/icons/drackov logo icon.png', 'logo-icon', 'logo-icon.png');

    $mail->addEmbeddedImage('img/icons/drackov logo.png', 'logo', 'logo.png');



    $mail->send();

    $sql = "UPDATE EshopOrder SET Resolved = 1 WHERE Id = ? ";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([$_POST["orderResolved"]]);

}

if (isset($_POST["orderRenewed"])) {

    header("location:admin.php");



    $sql = "UPDATE EshopOrder SET Resolved = 0 WHERE Id = ? ";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([$_POST["orderRenewed"]]);

}

if (isset($_POST["orderCancelled"])) {

    header("location:admin.php");



    $products = selectTransactionByOrder($pdo, $_POST["orderCancelled"]);

    foreach ($products as $key => $value) {

        $sql = "UPDATE Products SET Available = Available + ?, Sold = Sold - ? WHERE Name = ? ";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([$value["Quantity"], $value["Quantity"], $value["Product"]]);



        deleteTransaction($pdo, $value["ID"]);

    }



    $order = selectSingleOrderById($pdo, $_POST["orderCancelled"]);

    if ($order[0]["OrderSum"] >=  1000) {

        $sql = "UPDATE Products SET Available = Available + 1 WHERE Name = 'Klíčenka malá' ";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([]);

    }



    $sql = "DELETE FROM EshopOrder WHERE Id = ?";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([$_POST["orderCancelled"]]);

}



//add discount code

if (isset($_POST["addDiscountCode"])) {

    header("location:admin.php");



    insertDiscountCode($pdo, $_POST["Code"], $_POST["Discount"]);

}



//remove discount code

if (isset($_POST["removeDiscountCode"])) {

    header("location:admin.php");



    deleteDiscountCode($pdo, $_POST["removeDiscountCode"]);

}



$orders = selectUnresolvedOrders($pdo);



if (!isset($_GET["month"])) {

    $_GET["month"] = date('n');

}

if (!isset($_GET["year"])) {

    $_GET["year"] = date("Y");

}



$months = ['leden', 'únor', 'březen', 'duben', 'květen', 'červen', 'červenec', 'srpen', 'září', 'říjen', 'listopad', 'prosinec'];

$monthString = $months[$_GET["month"] - 1];



if ($_GET["month"] == 1) {

    $lowerMonth = 12;

    $lowerYear = $_GET["year"] - 1;

} else {

    $lowerMonth = $_GET["month"] - 1;

    $lowerYear = $_GET["year"];

}



if ($_GET["month"] == 12) {

    $higherMonth = 1;

    $higherYear = $_GET["year"] + 1;

} else {

    $higherMonth = $_GET["month"] + 1;

    $higherYear = $_GET["year"];

}



if (isset($_POST["eventForm"])) {

    header("location:admin.php");

    insertEvent($pdo, $_POST["Name"], $_POST["City"], $_POST["Date"]);

}



if (isset($_POST["addVariantForm"])) {

    header("location:admin.php");

    insertProductVariant($pdo, $_POST["ProductName"], $_POST["Variant"]);

}



// Query pro prodeje draků za poslední týden

$lastWeekDragons = $pdo->query("

        SELECT 

            p.Name as dragon_name,

            SUM(t.Quantity) as total_sold

        FROM Transactions t

        JOIN Products p ON t.Product = p.Name

        WHERE t.Date >= DATE_SUB(CURRENT_DATE, INTERVAL 1 WEEK)

        GROUP BY p.Name

        ORDER BY total_sold DESC

    ")->fetchAll(PDO::FETCH_ASSOC);



// SQL dotaz pro získání celkových tržeb za každý den v týdnu

$SalesByDay = "

        SELECT 

            DAYOFWEEK(Date) as day_of_week, 

            SUM(Price * Quantity) as total_sales

        FROM 

            Transactions

        WHERE 

            Place != 'eshop' -- Zajištění, že se nezapočítávají prodeje z eshopu

        GROUP BY 

            DAYOFWEEK(Date)

        ORDER BY 

            day_of_week

    ";



$weeklySales = $pdo->query($SalesByDay)->fetchAll(PDO::FETCH_ASSOC);



// Inicializace pole pro celkové tržby

$totalSalesData = array_fill(0, 7, 0); // Celkové tržby



foreach ($weeklySales as $sale) {

    $index = ($sale['day_of_week'] == 1) ? 6 : $sale['day_of_week'] - 2; // Upravíme indexy

    $totalSalesData[$index] = $sale['total_sales'];

}



// SQL dotaz pro průměrné tržby za každý den v týdnu

$SalesByDayAverage = "

        SELECT 

            DAYOFWEEK(sale_date) as day_of_week, 

            ROUND(SUM(total_sales) / COUNT(DISTINCT sale_date)) as average_sales

        FROM (

            SELECT 

                DATE(Date) as sale_date,

                SUM(Price * Quantity) as total_sales

            FROM 

                Transactions

            WHERE 

                Place != 'eshop' -- Zajištění, že se nezapočítávají prodeje z eshopu

            GROUP BY 

                sale_date

        ) as daily_sales

        GROUP BY 

            day_of_week

        ORDER BY 

            day_of_week

    ";



$weeklySalesAverage = $pdo->query($SalesByDayAverage)->fetchAll(PDO::FETCH_ASSOC);



// Inicializace pole pro průměrné tržby

$averageSalesData = array_fill(0, 7, 0); // Průměrné tržby



foreach ($weeklySalesAverage as $sale) {

    $index = ($sale['day_of_week'] == 1) ? 6 : $sale['day_of_week'] - 2; // Upravíme indexy

    $averageSalesData[$index] = $sale['average_sales'];

}



$days = ['Pondělí', 'Úterý', 'Středa', 'Čtvrtek', 'Pátek', 'Sobota', 'Neděle'];



// SQL dotaz pro průměrný denní výdělek

$AverageDailyEarnings = "

        SELECT 

            ROUND(SUM(total_sales) / COUNT(DISTINCT sale_date)) as average_daily_earnings

        FROM (

            SELECT 

                DATE(Date) as sale_date,

                SUM(Price * Quantity) as total_sales

            FROM 

                Transactions

            WHERE 

                Place != 'eshop' -- Zajištění, že se nezapočítávají prodeje z eshopu

            GROUP BY 

                sale_date

        ) as daily_sales

    ";

?>





<!doctype html>

<html class="h-100" lang="en">



<head>

    <meta charset="utf-8">

    <meta name="viewport" content="width=device-width,initial-scale=1,shrink-to-fit=no">

    <meta name="description" content="Drackov webpage">

    <link rel="apple-touch-icon" sizes="180x180" href="img/apple-touch-icon.png">

    <link rel="icon" type="image/png" sizes="32x32" href="img/icons/drackov logo icon.png">

    <link rel="icon" type="image/png" sizes="16x16" href="img/icons/drackov logo icon.png">

    <link rel="icon" type="image/png" sizes="96x96" href="img/icons/drackov logo icon.png">

    <meta name="author" content="Ondřej Pokorný">

    <meta name="HandheldFriendly" content="true">

    <title>Dráčkov | Admin</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.3.1/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="css/theme.css">

    <style>
        /* Fix for Bootstrap 4 tabs */
        .tab-content > .tab-pane {
            display: none !important;
        }
        .tab-content > .tab-pane.active {
            display: block !important;
        }
        .tab-content > .tab-pane.show {
            display: block !important;
        }
        .tab-content > .tab-pane.active.show {
            display: block !important;
        }
        /* Ensure only active tab is visible */
        .tab-pane:not(.active) {
            display: none !important;
        }
    </style>

    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js" integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo" crossorigin="anonymous"></script>

    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.14.7/dist/umd/popper.min.js" integrity="sha384-UO2eT0CpHqdSJQ6hJty5KVphtPhzWj9WO1clHTMGa3JDZwrnQq4sF86dIHNDz0W1" crossorigin="anonymous"></script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.3.1/dist/js/bootstrap.min.js" integrity="sha384-JjSmVgyd0p3pXB1rRibZUAYoIIy6OrQ6VrjIEaFf/nJGzIxFDsf4x0xIM+B07jRM" crossorigin="anonymous"></script>

    <script src="js/tableSort.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>







    <style>

        /* inter-300 - latin */

        @font-face {

            font-family: 'Inter';

            font-style: normal;

            font-weight: 300;

            font-display: swap;

            src: local(''),

                url('fonts/inter-v12-latin-300.woff2') format('woff2'),

                /* Chrome 26+, Opera 23+, Firefox 39+ */

                url('fonts/inter-v12-latin-300.woff') format('woff');

            /* Chrome 6+, Firefox 3.6+, IE 9+, Safari 5.1+ */

        }



        /* inter-400 - latin */

        @font-face {

            font-family: 'Inter';

            font-style: normal;

            font-weight: 400;

            font-display: swap;

            src: local(''),

                url('fonts/inter-v12-latin-regular.woff2') format('woff2'),

                /* Chrome 26+, Opera 23+, Firefox 39+ */

                url('fonts/inter-v12-latin-regular.woff') format('woff');

            /* Chrome 6+, Firefox 3.6+, IE 9+, Safari 5.1+ */

        }



        @font-face {

            font-family: 'Inter';

            font-style: normal;

            font-weight: 500;

            font-display: swap;

            src: local(''),

                url('fonts/inter-v12-latin-500.woff2') format('woff2'),

                /* Chrome 26+, Opera 23+, Firefox 39+ */

                url('fonts/inter-v12-latin-500.woff') format('woff');

            /* Chrome 6+, Firefox 3.6+, IE 9+, Safari 5.1+ */

        }



        @font-face {

            font-family: 'Inter';

            font-style: normal;

            font-weight: 700;

            font-display: swap;

            src: local(''),

                url('fonts/inter-v12-latin-700.woff2') format('woff2'),

                /* Chrome 26+, Opera 23+, Firefox 39+ */

                url('fonts/inter-v12-latin-700.woff') format('woff');

            /* Chrome 6+, Firefox 3.6+, IE 9+, Safari 5.1+ */

        }



        .hover-white:hover,

        .hover-white.active {

            background-color: #333 !important;

            color: white !important;

        }



        .admin-table-summary tr,

        .admin-table-summary-row,

        tr.table-success {

            background: linear-gradient(135deg, #198754 0%, #20c997 100%) !important;

            color: white !important;

        }







        @media (min-width: 768px) {

            .nav-dark .btn {

                min-width: 200px !important;

                font-size: 1rem !important;

                margin: 0.5rem !important;

            }



            .btn-xl-md {

                font-size: 1rem !important;

                padding: 0.5rem 1rem !important;

            }



            .table-responsive {

                max-height: 500px !important;

                overflow-y: auto !important;

            }

        }



        .navbar-brand {

            margin-right: 0 !important;

            padding-right: 0 !important;

        }



        .navbar-toggler {

            margin-left: 10px !important;

        }



        .logo-container {

            display: flex;

            align-items: center;

            justify-content: center;

            width: 100%;

        }

        

        /* Styling pro grafy v analýze */

        .chart-container {

            background: linear-gradient(145deg, #1a1a1a, #2d2d2d) !important;

            border-radius: 15px !important;

            padding: 1.5rem !important;

            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5) !important;

            border: 1px solid #333 !important;

            transition: transform 0.3s ease, box-shadow 0.3s ease;

        }

        

        .chart-container:hover {

            transform: translateY(-5px);

            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.6) !important;

        }

        

        .chart-container h4 {

            color: #fff !important;

            font-weight: 600 !important;

            margin-bottom: 1.5rem !important;

            text-align: center !important;

            text-transform: uppercase !important;

            letter-spacing: 1px !important;

        }

        

        .chart-wrapper {

            border-radius: 10px !important;

            overflow: hidden !important;

        }

        

        /* Border radius pro všechny grafy */

        #lastWeekDragonsChart,

        #salesLast4Weeks,

        #monthlyChart,

        #productsChart,

        #categoryChart,

        #salesComparisonChart,

        #weeklySalesChart,

        #weeklyAvgSalesChart {

            border-radius: 15px !important;

            overflow: hidden !important;

        }

        

        /* Zajištění zaoblení všech rohů grafů */

        #lastWeekDragonsChart svg,

        #salesLast4Weeks svg,

        #monthlyChart svg,

        #productsChart svg,

        #categoryChart svg,

        #salesComparisonChart svg,

        #weeklySalesChart svg,

        #weeklyAvgSalesChart svg {

            border-radius: 15px !important;

        }

    </style>





</head>



<body class="bg-black text-white mt-0" data-bs-spy="scroll" data-bs-target="#navScroll">

    <nav id="navScroll" class="navbar navbar-expand-lg navbar-dark bg-black fixed-top px-vw-5" tabindex="0">

        <div class="col-12 col-md-auto text-center">

            <div class="logo-container">

                <a class="navbar-brand fs-4" href="index.php" aria-label="Domovská stránka">

                    <img src="img/icons/drackov logo white.png" width="40" height="40" alt="Logo Dráčkov" class="bi bi-stack"

                        viewBox="0 0 16 16">

                    <span class="ms-md-1 mt-1 fw-bolder">Dráčkov</span>

                </a>

                <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNavAltMarkup" aria-controls="navbarNavAltMarkup" aria-expanded="false" aria-label="Toggle navigation">

                    <span class="navbar-toggler-icon"></span>

                </button>

            </div>

        </div>

        <div class="collapse navbar-collapse text-center" id="navbarNavAltMarkup">

            <ul class="navbar-nav mx-auto mb-2 mb-lg-0 list-group">

                <li class="nav-item">

                    <a class="nav-link fs-5 text-white text-decoration-none" href="index.php" aria-label="Domovská stránka">

                        Domů

                    </a>

                </li>

                <li class="nav-item">

                    <a class="nav-link fs-5 text-white text-decoration-none" href="products.php" aria-label="Produkty">

                        Produkty

                    </a>

                </li>

                <li class="nav-item">

                    <a class="nav-link fs-5 text-white text-decoration-none" href="info.php" aria-label="Informace o obchodu">

                        Info

                    </a>

                </li>

                <li class="nav-item">

                    <a class="nav-link fs-5 text-white text-decoration-none" href="cart.php" aria-label="košík">

                        Košík <?php if (isset($_SESSION["cart"])) {

                                    echo "(" . sizeof($_SESSION["cart"]) . ")";

                                } else {

                                    echo "(0)";

                                } ?>

                    </a>

                </li>

                <?php if (isset($_SESSION["User"]) && $_SESSION["User"]["Admin"] == 1): ?>

                    <li class="nav-item">

                        <a class="nav-link fs-5 text-success text-decoration-none" href="admin.php" aria-label="Admin panel">

                            Admin panel

                        </a>

                    </li>

                <?php endif; ?>

            </ul>

            <div class="d-flex align-items-center">

                <?php if (isset($_SESSION["User"])): ?>

                    <span class="text-white me-3"><?= $_SESSION["User"]["Name"] . " " . $_SESSION["User"]["Surname"] ?></span>

                <?php endif; ?>

                <a href="logout.php" aria-label="logout" class="btn text-secondary m-2">

                    <small><u>Odhlásit se</u></small>

                </a>

            </div>

        </div>

    </nav>





    <main class="mt-5 pt-5">

        <div class="w-100 overflow-hidden position-relative bg-black text-white" data-aos="fade" style="margin-top: 100px;">

            <div class="container position-relative px-vw-5 text-center" style="padding-top: 50px;">

                <div class="row d-flex align-items-center justify-content-center mb-5">

                    <div class="col-12 col-xl-10">

                        <span class="h5 text-secondary fw-lighter">Dráčkov</span>

                        <h1 class="display-huge mt-3 mb-3 lh-1">Admin panel</h1>

                    </div>

                </div>

            </div>

        </div>



        <div class="bg-dark container rounded-5 shadow py-vh-2">

            <div class="container">

                <ul class="nav nav-dark d-flex flex-wrap justify-content-center gap-2">

                    <li class="active"><a class="bg-dark text-secondary btn rounded-5 shadow m-1 d-inline-block text-center text-decoration-none hover-white" style="min-width: 150px; font-size: 0.9rem;" data-toggle="tab" href="#prodeje">Prodeje</a></li>

                    <li><a class="bg-dark text-secondary btn rounded-5 shadow m-1 d-inline-block text-center text-decoration-none hover-white" style="min-width: 150px; font-size: 0.9rem;" data-toggle="tab" href="#objednavky">Nové objednávky (<?= count($orders) ?>)</a></li>

                    <li><a class="bg-dark text-secondary btn rounded-5 shadow m-1 d-inline-block text-center text-decoration-none hover-white" style="min-width: 150px; font-size: 0.9rem;" data-toggle="tab" href="#produkty">Produkty</a></li>

                    <li><a class="bg-dark text-secondary btn rounded-5 shadow m-1 d-inline-block text-center text-decoration-none hover-white" style="min-width: 150px; font-size: 0.9rem;" data-toggle="tab" href="#sklad">Sklad</a></li>

                    <li><a class="bg-dark text-secondary btn rounded-5 shadow m-1 d-inline-block text-center text-decoration-none hover-white" style="min-width: 150px; font-size: 0.9rem;" data-toggle="tab" href="#pridatProdukt">Přidat produkt</a></li>

                    <li><a class="bg-dark text-secondary btn rounded-5 shadow m-1 d-inline-block text-center text-decoration-none hover-white" style="min-width: 150px; font-size: 0.9rem;" data-toggle="tab" href="#upravitProdukt">Upravit produkt</a></li>

                    <li><a class="bg-dark text-secondary btn rounded-5 shadow m-1 d-inline-block text-center text-decoration-none hover-white" style="min-width: 150px; font-size: 0.9rem;" data-toggle="tab" href="#discountCodes">Slevové kódy</a></li>

                    <li><a class="bg-dark text-secondary btn rounded-5 shadow m-1 d-inline-block text-center text-decoration-none hover-white" style="min-width: 150px; font-size: 0.9rem;" data-toggle="tab" href="#analyza">Analýza</a></li>

                    <li><a class="bg-dark text-secondary btn rounded-5 shadow m-1 d-inline-block text-center text-decoration-none hover-white" style="min-width: 150px; font-size: 0.9rem;" data-toggle="tab" href="#historie-objednavek">Historie objednávek</a></li>

                    <li><a class="bg-dark text-secondary btn rounded-5 shadow m-1 d-inline-block text-center text-decoration-none hover-white" style="min-width: 150px; font-size: 0.9rem;" data-toggle="tab" href="#pridat-event">Přidat event</a></li>



                </ul>

            </div>

        </div>

        <div class="bg-dark container rounded-5 shadow mt-5 mb-5">

            <div class="tab-content">

                <div id="prodeje" class="tab-pane fade active">

                    <div class="row">

                        <div class="col-12 px-3 px-md-5">

                            <div class="row">

                                <div class="col-12">

                                    <h1 class="text-light mt-5">Přidat prodej</h1>

                                </div>

                                <div class="col-12">

                                    <form class="row mt-5" method="POST">

                                        <div class="col-md-6">

                                            <div class="mb-3">

                                                <label for="name" class="form-label">Název produktu</label>

                                                <input type="name" name="Name" class="form-control form-control-lg bg-gray-800 border-dark" id="Name"

                                                    aria-describedby="Name">

                                            </div>

                                            <div class="mb-3">

                                                <label for="quantity" class="form-label">Počet kusů</label>

                                                <input type="quantity" name="Quantity" value="1" class="form-control form-control-lg bg-gray-800 border-dark"

                                                    id="quantity">

                                            </div>

                                            <div class="mb-3">

                                                <label for="city" class="form-label">Název Města</label>

                                                <input type="text" name="City" class="form-control form-control-lg bg-gray-800 border-dark" id="city"

                                                    aria-describedby="City" <?php if (isset($_SESSION["City"])) {

                                                                                echo 'value="' . $_SESSION["City"] . '"';

                                                                            } ?>>

                                            </div>

                                            <button type="submit" name="transactionForm" class="btn btn-success btn-xl mb-4">Přidat Prodej</button>

                                        </div>

                                    </form>

                                </div>

                            </div>

                            <div class="row mt-5">

                                <div class="col-12">

                                    <h1 class="text-light">Prodeje</h1>

                                </div>

                                <div class="col-12 mb-3">

                                    <form method="POST" class="d-inline-block">

                                        <label for="filterPlace" class="form-label text-light me-2">Filtrovat podle města:</label>

                                        <select name="filterPlace" id="filterPlace" class="form-select form-select-lg bg-gray-800 border-dark text-light d-inline-block" style="width: auto; min-width: 200px;" onchange="this.form.submit()">

                                            <option value="Vše" <?= ($_SESSION['salesPlaceFilter'] === 'Vše') ? 'selected' : '' ?>>Vše</option>

                                            <?php foreach ($availablePlaces as $place): ?>

                                                <option value="<?= htmlspecialchars($place) ?>" <?= ($_SESSION['salesPlaceFilter'] === $place) ? 'selected' : '' ?>><?= htmlspecialchars($place) ?></option>

                                            <?php endforeach; ?>

                                        </select>

                                    </form>

                                </div>

                                <div class="col-12">

                                    <div class="table-responsive mb-4" style="max-height: 500px; position: relative;">

                                        <table class="table table-hover table-striped table-dark rounded-5 shadow admin-table" style="width:100%;">

                                            <thead>

                                                <tr>

                                                    <th scope="col">Čas</th>

                                                    <th scope="col">Jméno</th>

                                                    <th scope="col">Obrázek</th>

                                                    <th scope="col">Na skladě</th>

                                                    <th scope="col">Cena</th>

                                                    <th scope="col">Počet</th>

                                                    <th scope="col">Čistý zisk</th>

                                                    <th scope="col">Odstranit</th>

                                                </tr>

                                            </thead>

                                            <tbody>

                                                <?php

                                                $printDate = !empty($transactions) ? $transactions[0]["Date"] : $lastSaleDate;

                                                $sumEarned = 0;

                                                $netProfit = 0;

                                                $sumPiecesSold = 0;



                                                foreach ($transactions as $transaction):

                                                    $product = selectSingleProduct($pdo, $transaction["Product"]);

                                                ?>

                                                    <tr>

                                                        <td><?= date_create($transaction["Date"])->format('H:i') ?></td>

                                                        <td><?= $transaction["Product"] ?></td>

                                                        <td><img src="img/products/<?= $product[0]["Img"] ?>" height="30px" loading="lazy" alt="<?= $transaction["Product"] ?>"></td>

                                                        <td><?= $product[0]["Available"] ?> ks</td>

                                                        <td><?= $transaction["Price"] ?> Kč</td>

                                                        <td><?= $transaction["Quantity"] ?> ks</td>

                                                        <td><?= $transaction["Price"] - ($product[0]["Production cost"]) ?> Kč</td>

                                                        <td>

                                                            <form method="post"><button class="btn" name="removeTransaction" value="<?= $transaction["ID"] ?>" type="submit"><svg xmlns="http://www.w3.org/2000/svg" width="25" height="25" fill="Red" class="bi bi-trash" viewBox="0 0 16 16">

                                                                        <path d="M5.5 5.5A.5.5 0 0 1 6 6v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m2.5 0a.5.5 0 0 1 .5.5v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m3 .5a.5.5 0 0 0-1 0v6a.5.5 0 0 0 1 0z" />

                                                                        <path d="M14.5 3a1 1 0 0 1-1 1H13v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4h-.5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1H6a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1h3.5a1 1 0 0 1 1 1zM4.118 4 4 4.059V13a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4.059L11.882 4zM2.5 3h11V2h-11z" />

                                                                    </svg></button>

                                                            </form>

                                                        </td>

                                                    </tr>

                                                <?php

                                                    $sumEarned +=  $transaction["Price"] * $transaction["Quantity"];

                                                    $sumPiecesSold +=  $transaction["Quantity"];

                                                    $netProfit +=  ($transaction["Price"] * $transaction["Quantity"]) - ($product[0]["Production cost"] * $transaction["Quantity"]);

                                                endforeach;

                                                ?>

                                            </tbody>

                                        </table>

                                        <div class="admin-table-summary" style="position: sticky; bottom: 0; width: 100%; z-index: 1;">

                                            <table class="table mb-0">

                                                <tr class="text-white fw-bold">

                                                    <th scope="row" class="border-0">Celkem za <?= $lastSaleDate ? date_create($lastSaleDate)->format('d.m.') : date('d.m.') ?>:</th>

                                                    <td class="border-0"></td>

                                                    <td class="border-0"></td>

                                                    <td class="border-0"></td>

                                                    <td class="border-0 text-center"><?= $sumEarned ?> Kč</td>

                                                    <td class="border-0 text-center"><?= $sumPiecesSold ?> ks</td>

                                                    <td class="border-0 text-center"><?= $netProfit ?> Kč</td>

                                                    <td class="border-0"></td>

                                                </tr>

                                            </table>

                                        </div>

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

                <div id="objednavky" class="tab-pane fade">

                    <div class="row">

                        <div class="mx-auto mt-5 mb-5">

                            <div class="col-12">

                                <h1 class="text-light">Nevyřízené objednávky</h1>

                            </div>

                            <div class="col-12">

                                <div class="table-responsive mb-4" style="max-height: 500px; position: relative;">

                                    <table class="table table-hover table-striped table-dark rounded-5 shadow admin-table">

                                        <thead>

                                            <tr>

                                                <th scope="col">Číslo</th>

                                                <th scope="col">Čas</th>

                                                <th scope="col">Jméno</th>

                                                <th scope="col">Zaplaceno</th>

                                                <th scope="col">Vyřízeno</th>

                                                <th scope="col">Zrušit</th>

                                            </tr>

                                        </thead>

                                        <tbody>

                                            <?php



                                            foreach ($orders as $order):



                                            ?>

                                                <tr>

                                                    <td><a target="_blank" href="order.php?order=<?= $order["Id"] ?>"><?= $order["Id"] ?></a></td>

                                                    <td><?= $order["Date"] ?></td>

                                                    <td><?= $order["Name"] . " " . $order["Surname"] ?></td>

                                                    <td><?= $order["OrderSum"] ?> Kč</td>

                                                    <td>

                                                        <form method="post"><button class="btn" name="orderResolved" value="<?= $order["Id"] ?>" type="submit"><svg xmlns="http://www.w3.org/2000/svg" width="25" height="25" fill="Green" class="bi bi-box-seam-fill" viewBox="0 0 16 16">

                                                                    <path fill-rule="evenodd" d="M15.528 2.973a.75.75 0 0 1 .472.696v8.662a.75.75 0 0 1-.472.696l-7.25 2.9a.75.75 0 0 1-.557 0l-7.25-2.9A.75.75 0 0 1 0 12.331V3.669a.75.75 0 0 1 .471-.696L7.443.184l.01-.003.268-.108a.75.75 0 0 1 .558 0l.269.108.01.003zM10.404 2 4.25 4.461 1.846 3.5 1 3.839v.4l6.5 2.6v7.922l.5.2.5-.2V6.84l6.5-2.6v-.4l-.846-.339L8 5.961 5.596 5l6.154-2.461z" />

                                                                </svg></button>

                                                        </form>

                                                    </td>

                                                    <td>

                                                        <form method="post"><button class="btn" name="orderCancelled" value="<?= $order["Id"] ?>" type="submit"><svg xmlns="http://www.w3.org/2000/svg" width="25" height="25" fill="Red" class="bi bi-trash" viewBox="0 0 16 16">

                                                                    <path d="M5.5 5.5A.5.5 0 0 1 6 6v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m2.5 0a.5.5 0 0 1 .5.5v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m3 .5a.5.5 0 0 0-1 0v6a.5.5 0 0 0 1 0z" />

                                                                    <path d="M14.5 3a1 1 0 0 1-1 1H13v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4h-.5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1H6a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1h3.5a1 1 0 0 1 1 1zM4.118 4 4 4.059V13a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4.059L11.882 4zM2.5 3h11V2h-11z" />

                                                                </svg></button>

                                                        </form>

                                                    </td>

                                                </tr>



                                            <?php

                                            endforeach; ?>

                                        </tbody>

                                    </table>

                                    <div class="admin-table-summary" style="position: sticky; bottom: 0; width: 100%; z-index: 1;">

                                        <table class="table mb-0">

                                            <tr class="text-white fw-bold">

                                                <th scope="row" class="border-0">Celkem nevyřízených objednávek:</th>

                                                <td class="border-0"></td>

                                                <td class="border-0"></td>

                                                <td class="border-0 text-center"><?= count($orders) ?> ks</td>

                                                <td class="border-0"></td>

                                                <td class="border-0"></td>

                                            </tr>

                                        </table>

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

                <div id="produkty" class="tab-pane fade">

                    <div class="bg-dark container rounded-5 shadow mt-5">

                        <div class="row">

                            <div class="mx-auto mt-5 mb-5">

                                <div class="col-12">

                                    <h1 class="text-light">Produkty</h1>

                                </div>

                                <div class="col-12">

                                    <div class="table-responsive mb-4" style="max-height: 500px; position: relative;">

                                        <table id="myTable" class="table overflow-scroll table-hover table-striped table-dark results tablesorter admin-table">

                                            <thead>

                                                <tr style="cursor: pointer;">

                                                    <th scope="col">ID</th>

                                                    <th scope="col">Obrázek</th>

                                                    <th scope="col" onclick="sortTable(1, 'Words')">Jméno</th>

                                                    <th scope="col" onclick="sortTable(2, 'Numbers')">Cena</th>

                                                    <th scope="col" onclick="sortTable(3, 'Numbers')">Kusů na skladě</th>

                                                    <th scope="col" onclick="sortTable(4, 'Words')">Barva</th>

                                                    <th scope="col" onclick="sortTable(5, 'Numbers')">Velikost<br>(cm)</th>

                                                    <th scope="col" onclick="sortTable(6, 'Numbers')">Váha<br>(g/kus)</th>

                                                    <th scope="col" onclick="sortTable(7, 'Numbers')">Časové náklady<br>(h/kus)</th>

                                                    <th scope="col" onclick="sortTable(8, 'Numbers')">Materiální náklady<br>(g/kus)</th>

                                                    <th scope="col" onclick="sortTable(9, 'Numbers')">Prodáno kusů</th>

                                                    <th scope="col" onclick="sortTable(10, 'Numbers')">Cena materiálu/kus</th>

                                                    <th scope="col" onclick="sortTable(11, 'Numbers')">čistý zisk/kus</th>

                                                    <th scope="col" onclick="sortTable(12, 'Numbers')">Hrubý zisk z prodaných ks</th>

                                                    <th scope="col" onclick="sortTable(13, 'Numbers')">Čistý zisk z prodaných ks</th>

                                                </tr>

                                            </thead>

                                            <tbody>

                                                <?php

                                                $grossProfitSum = 0;

                                                $netProfitSum = 0;

                                                $soldSum = 0;

                                                $storageSum = 0;

                                                foreach ($products as $product):

                                                // Cena materiálu/kus pouze ze sloupce `Production cost`
                                                $materialPrice = (float)$product["Production cost"];

                                                    $netProfit = $product["Price"] - $materialPrice;



                                                    $productTransactions = selectTransactionsByProductId($pdo, $product["Name"]);

                                                    $earnedOnProduct = 0;

                                                    $netEarnedOnProduct = 0;

                                                    foreach ($productTransactions as $transaction) {

                                                        $earnedOnProduct += $transaction["Price"] * $transaction["Quantity"];

                                                        $netEarnedOnProduct += ($transaction["Price"] - $materialPrice) * $transaction["Quantity"];

                                                    }



                                                    $grossProfitSum += $earnedOnProduct;

                                                    $netProfitSum += $netEarnedOnProduct;

                                                    $soldSum += $product["Sold"];

                                                    $storageSum += $product["Available"];

                                                ?>



                                                    <tr>

                                                        <th scope="row"><?= $product["ID"] ?></th>

                                                        <td><img src="img/products/<?= $product["Img"] ?>" height="45px" loading="lazy" alt="<?= $product["Name"] ?>"></td>

                                                        <td><?= $product["Name"] ?></td>

                                                        <td><?= $product["Price"] ?> Kč</td>

                                                        <td>
                                                            <div class="stock-container" data-product="<?= htmlspecialchars($product["Name"]) ?>">
                                                                <span class="stock-display" style="cursor: pointer; color: #28a745; text-decoration: underline;">
                                                                    <?= $product["Available"] ?> ks
                                                                </span>
                                                                <div class="stock-form" style="display: none;">
                                                                    <form method="post" class="d-inline">
                                                                        <input type="hidden" name="productName" value="<?= htmlspecialchars($product["Name"]) ?>">
                                                                        <select name="stockQuantity" class="form-select form-select-sm d-inline-block" style="width: auto; margin-right: 5px;">
                                                                            <?php 
                                                                            $selectedQuantity = isset($_POST['stockQuantity']) ? (int)$_POST['stockQuantity'] : 1;
                                                                            for($i = 1; $i <= 12; $i++): 
                                                                            ?>
                                                                                <option value="<?= $i ?>" <?= ($i == $selectedQuantity) ? 'selected' : '' ?>><?= $i ?></option>
                                                                            <?php endfor; ?>
                                                                        </select>
                                                                        <button type="submit" name="addStock" class="btn btn-success btn-sm">Přidat</button>
                                                                        <button type="button" class="btn btn-secondary btn-sm cancel-stock">Zrušit</button>
                                                                    </form>
                                                                </div>
                                                            </div>
                                                        </td>

                                                        <td><?= $product["Color"] ?></td>

                                                        <td><?= $product["Size"] ?> cm</td>

                                                        <td><?= $product["Weight"] ?> g</td>

                                                        <td><?= $product["Time Cost"] ?> h</td>

                                                        <td><?= $product["Material Cost"] ?> g</td>



                                                        <td><?= $product["Sold"] ?> ks</td>

                                                        <td>~ <?= $materialPrice ?> Kč</td>

                                                        <td><?= $netProfit ?> Kč</td>

                                                        <td><?= $earnedOnProduct ?> Kč</td>

                                                        <td><?= $netEarnedOnProduct ?> Kč</td>

                                                    </tr>

                                                <?php endforeach; ?>

                                            </tbody>

                                        </table>

                                        <div class="admin-table-summary products-table" style="position: sticky; bottom: 0; width: 100%; z-index: 1;">

                                            <table class="table mb-0">

                                                <tr class="text-white fw-bold">

                                                    <th scope="row" class="border-0">Celkem:</th>

                                                    <td class="border-0"></td>

                                                    <td class="border-0"></td>

                                                    <td class="border-0"></td>

                                                    <td class="border-0 text-center"><?= $storageSum ?> ks</td>

                                                    <td class="border-0"></td>

                                                    <td class="border-0"></td>

                                                    <td class="border-0"></td>

                                                    <td class="border-0"></td>

                                                    <td class="border-0"></td>

                                                    <td class="border-0 text-center"><?= $soldSum ?> ks</td>

                                                    <td class="border-0 text-center"><?= $grossProfitSum - $netProfitSum ?> Kč</td>

                                                    <td class="border-0"></td>

                                                    <td class="border-0 text-center"><?= $grossProfitSum ?> Kč</td>

                                                    <td class="border-0 text-center"><?= $netProfitSum ?> Kč</td>

                                                </tr>

                                            </table>

                                        </div>

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

                <div id="sklad" class="tab-pane fade">

                    <div class="row">

                        <div class="mx-auto mt-5 mb-5">

                            <div class="col-12">

                                <h1 class="text-light">Sklad</h1>

                            </div>

                            <div class="col-12">

                                <div class="table-responsive mb-4" style="max-height: 500px; position: relative;">

                                    <table class="table table-hover table-striped table-dark rounded-5 shadow admin-table">

                                        <thead>

                                            <tr>

                                                <th scope="col">Jméno</th>

                                                <th scope="col">Obrázek</th>

                                                <th scope="col">Na skladě</th>

                                                <th scope="col">Očekávané</th>

                                                <th scope="col">Potřeba vyrobit</th>

                                            </tr>

                                        </thead>

                                        <tbody>

                                            <?php foreach ($stockData as $row): ?>

                                                <?php $diffColor = ((int)$row['Diff'] <= 0) ? '#198754' : '#fd7e14'; ?>

                                                <tr>

                                                    <td><?= htmlspecialchars($row['Name']) ?></td>

                                                    <td><img src="img/products/<?= htmlspecialchars($row['Img']) ?>" height="45px" loading="lazy" alt="<?= htmlspecialchars($row['Name']) ?>"></td>

                                                    <td>
                                                        <div class="stock-container" data-product="<?= htmlspecialchars($row['Name']) ?>">
                                                            <span class="stock-display" style="cursor: pointer; color: #28a745; text-decoration: underline;">
                                                                <?= (int)$row['Available'] ?> ks
                                                            </span>
                                                            <div class="stock-form" style="display: none;">
                                                                <form method="post" class="d-inline">
                                                                    <input type="hidden" name="productName" value="<?= htmlspecialchars($row['Name']) ?>">
                                                                    <select name="stockQuantity" class="form-select form-select-sm d-inline-block" style="width: auto; margin-right: 5px;">
                                                                        <?php 
                                                                        $selectedQuantity = isset($_POST['stockQuantity']) ? (int)$_POST['stockQuantity'] : 1;
                                                                        for($i = 1; $i <= 12; $i++): 
                                                                        ?>
                                                                            <option value="<?= $i ?>" <?= ($i == $selectedQuantity) ? 'selected' : '' ?>><?= $i ?></option>
                                                                        <?php endfor; ?>
                                                                    </select>
                                                                    <button type="submit" name="addStock" class="btn btn-success btn-sm">Přidat</button>
                                                                    <button type="button" class="btn btn-secondary btn-sm cancel-stock">Zrušit</button>
                                                                </form>
                                                            </div>
                                                        </div>
                                                    </td>

                                                    <td><?= (int)$row['Expected'] ?> ks</td>

                                                    <td style="color: <?= $diffColor ?>"><?= (int)$row['Diff'] ?> ks</td>

                                                </tr>

                                            <?php endforeach; ?>

                                        </tbody>

                                    </table>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

                <div id="pridatProdukt" class="tab-pane fade">

                    <div class="row">

                        <div class="col-12 px-3 px-md-5">

                            <div class="row">

                                <div class="col-12">

                                    <h1 class="text-light mt-5">Přidat produkt</h1>

                                </div>

                                <div class="col-12">

                                    <form class="row mt-5" method="POST" enctype='multipart/form-data'>

                                        <div class="col-md-6">

                                            <div class="mb-3">

                                                <label for="Name" class="form-label">Název produktu</label>

                                                <input type="text" name="Name" class="form-control form-control-lg bg-gray-800 border-dark" id="Name">

                                            </div>

                                            <div class="mb-3">

                                                <label for="Price" class="form-label">Cena</label>

                                                <input type="text" name="Price" class="form-control form-control-lg bg-gray-800 border-dark" id="Price">

                                            </div>

                                            <div class="mb-3">

                                                <label for="Cathegory" class="form-label">Kategorie</label>

                                                <input type="text" name="Cathegory" class="form-control form-control-lg bg-gray-800 border-dark" id="Cathegory">

                                            </div>

                                            <div class="mb-3">

                                                <label for="Color" class="form-label">Barva</label>

                                                <input type="text" name="Color" class="form-control form-control-lg bg-gray-800 border-dark" id="Color">

                                            </div>

                                            <div class="mb-3">

                                                <label for="Size" class="form-label">Velikost</label>

                                                <input type="text" name="Size" class="form-control form-control-lg bg-gray-800 border-dark" id="Size">

                                            </div>

                                            <div class="mb-3">

                                                <label for="Weight" class="form-label">Váha</label>

                                                <input type="text" name="Weight" class="form-control form-control-lg bg-gray-800 border-dark" id="Weight">

                                            </div>

                                            <div class="mb-3">

                                                <label for="TimeCosts" class="form-label">Časové náklady</label>

                                                <input type="text" name="TimeCosts" class="form-control form-control-lg bg-gray-800 border-dark" id="TimeCosts">

                                            </div>

                                            <div class="mb-3">

                                                <label for="MaterialCosts" class="form-label">Materiální náklady</label>

                                                <input type="text" name="MaterialCosts" class="form-control form-control-lg bg-gray-800 border-dark" id="MaterialCosts">

                                            </div>

                                            <div class="mb-3">

                                                <label for="ProductionCost" class="form-label">Výrobní cena</label>

                                                <input type="text" name="ProductionCost" class="form-control form-control-lg bg-gray-800 border-dark" id="ProductionCost">

                                            </div>

                                            <div class="mb-3">

                                                <label for="Available" class="form-label">Kusů na skladě</label>

                                                <input type="text" name="Available" class="form-control form-control-lg bg-gray-800 border-dark" id="Available">

                                            </div>

                                            <div class="mb-3">

                                                <label for="Sold" class="form-label">Prodáno kusů</label>

                                                <input type="text" name="Sold" class="form-control form-control-lg bg-gray-800 border-dark" id="Sold">

                                            </div>

                                            <div class="mb-3">

                                                <label for="Img" class="form-label">Obrázek</label>

                                                <input type="file" name="Img" class="form-control form-control-lg bg-gray-800 border-dark" id="Img">

                                            </div>

                                            <div class="mb-3">

                                                <label for="AltImg" class="form-label">Alternativní Obrázek</label>

                                                <input type="file" name="AltImg" class="form-control form-control-lg bg-gray-800 border-dark" id="AltImg">

                                            </div>

                                            <div class="mb-3">

                                                <label for="OtherImg" class="form-label">Další Obrázky</label>

                                                <input type="file" name="OtherImg[]" class="form-control form-control-lg bg-gray-800 border-dark" id="OtherImg" multiple="multiple">

                                            </div>

                                            <div class="mb-3">

                                                <label for="Description" class="form-label">Popis</label>

                                                <textarea name="Description" class="form-control form-control-lg bg-gray-800 border-dark" id="Description"></textarea>

                                            </div>

                                            <button type="submit" name="productForm" class="btn btn-success btn-xl mb-4">Přidat Produkt</button>

                                        </div>

                                    </form>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

                <div id="upravitProdukt" class="tab-pane fade">

                    <div class="row">

                        <div class="col-12 px-3 px-md-5">

                            <div class="row">

                                <div class="col-12">

                                    <h1 class="text-light mt-5">Upravit produkt</h1>

                                </div>

                                <div class="col-12">

                                    <form class="row mt-5" method="POST" enctype='multipart/form-data'>

                                        <div class="col-md-6">

                                            <div class="mb-3">

                                                <label for="Name" class="form-label">Název produktu</label>

                                                <input type="text" name="Name" class="form-control form-control-lg bg-gray-800 border-dark" id="Name">

                                            </div>

                                            <div class="mb-3">

                                                <label for="Available" class="form-label">Kusů na skladě</label>

                                                <input type="text" name="Available" class="form-control form-control-lg bg-gray-800 border-dark" id="Available">

                                                <button type="button" class="btn btn-warning btn-md rounded-5 mt-3 text-dark" data-toggle="collapse" data-target="#additionalSettings" aria-expanded="false" aria-controls="additionalSettings">Další úpravy</button>

                                            </div>



                                            <div class="additionalSettings collapse mt-0 justify-content-center" id="additionalSettings">

                                                <div class="mb-3">

                                                    <label for="Price" class="form-label">Cena</label>

                                                    <input type="text" name="Price" class="form-control form-control-lg bg-gray-800 border-dark" id="Price">

                                                </div>

                                                <div class="mb-3">

                                                    <label for="Cathegory" class="form-label">Kategorie</label>

                                                    <input type="text" name="Cathegory" class="form-control form-control-lg bg-gray-800 border-dark" id="Cathegory">

                                                </div>

                                                <div class="mb-3">

                                                    <label for="Color" class="form-label">Barva</label>

                                                    <input type="text" name="Color" class="form-control form-control-lg bg-gray-800 border-dark" id="Color">

                                                </div>

                                                <div class="mb-3">

                                                    <label for="Size" class="form-label">Velikost</label>

                                                    <input type="text" name="Size" class="form-control form-control-lg bg-gray-800 border-dark" id="Size">

                                                </div>

                                                <div class="mb-3">

                                                    <label for="Weight" class="form-label">Váha</label>

                                                    <input type="text" name="Weight" class="form-control form-control-lg bg-gray-800 border-dark" id="Weight">

                                                </div>

                                                <div class="mb-3">

                                                    <label for="TimeCosts" class="form-label">Časové náklady</label>

                                                    <input type="text" name="TimeCosts" class="form-control form-control-lg bg-gray-800 border-dark" id="TimeCosts">

                                                </div>

                                                <div class="mb-3">

                                                    <label for="MaterialCosts" class="form-label">Materiální náklady</label>

                                                    <input type="text" name="MaterialCosts" class="form-control form-control-lg bg-gray-800 border-dark" id="MaterialCosts">

                                                </div>

                                                <div class="mb-3">

                                                    <label for="ProductionCost" class="form-label">Výrobní cena</label>

                                                    <input type="text" name="ProductionCost" class="form-control form-control-lg bg-gray-800 border-dark" id="ProductionCost">

                                                </div>

                                                <div class="mb-3">

                                                    <label for="Sold" class="form-label">Prodáno kusů</label>

                                                    <input type="text" name="Sold" class="form-control form-control-lg bg-gray-800 border-dark" id="Sold">

                                                </div>

                                                <div class="mb-3">

                                                    <label for="Img" class="form-label">Obrázek</label>

                                                    <input type="file" name="Img" class="form-control form-control-lg bg-gray-800 border-dark" id="Img">

                                                </div>

                                                <div class="mb-3">

                                                    <label for="AltImg" class="form-label">Alternativní Obrázek</label>

                                                    <input type="file" name="AltImg" class="form-control form-control-lg bg-gray-800 border-dark" id="AltImg">

                                                </div>

                                                <div class="mb-3">

                                                    <label for="OtherImg" class="form-label">Další Obrázky</label>

                                                    <input type="file" name="OtherImg[]" class="form-control form-control-lg bg-gray-800 border-dark" id="OtherImg" multiple="multiple">

                                                </div>

                                                <div class="mb-3">

                                                    <label for="Description" class="form-label">Popis</label>

                                                    <textarea name="Description" class="form-control form-control-lg bg-gray-800 border-dark" id="Description"></textarea>

                                                </div>

                                            </div>



                                            <button type="submit" name="updateProductForm" class="btn btn-success btn-xl mb-4">Upravit Produkt</button>

                                        </div>

                                    </form>

                                </div>

                            </div>

                        </div>

                    </div>

                    <div class="row">

                        <div class="col-12 px-3 px-md-5">

                            <div class="row">

                                <div class="col-12">

                                    <h1 class="text-light mt-5">Přidat variantu produktu</h1>

                                </div>

                                <div class="col-12">

                                    <form class="row mt-5" method="POST">

                                        <div class="col-md-6">

                                            <div class="mb-3">

                                                <label for="ProductName" class="form-label">Název produktu</label>

                                                <input type="text" name="ProductName" class="form-control form-control-lg bg-gray-800 border-dark" id="ProductName" required>

                                            </div>

                                            <div class="mb-3">

                                                <label for="Variant" class="form-label">Název varianty</label>

                                                <input type="text" name="Variant" class="form-control form-control-lg bg-gray-800 border-dark" id="Variant" required>

                                            </div>

                                            <button type="submit" name="addVariantForm" class="btn btn-success btn-xl mb-4">Přidat Variantu</button>

                                        </div>

                                    </form>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

                <div id="discountCodes" class="tab-pane fade">

                    <div class="row">

                        <div class="col-12 px-3 px-md-5">

                            <div class="row">

                                <div class="col-12">

                                    <h1 class="text-light mt-5">Slevové kódy</h1>

                                </div>

                                <div class="col-12">

                                    <form class="row mt-5" method="POST" enctype='multipart/form-data'>

                                        <div class="col-md-6">

                                            <div class="mb-3">

                                                <label for="Code" class="form-label">Kód</label>

                                                <input type="text" name="Code" class="form-control form-control-lg bg-gray-800 border-dark" id="Code">

                                            </div>

                                            <div class="mb-3">

                                                <label for="Discount" class="form-label">Sleva %</label>

                                                <input type="text" name="Discount" class="form-control form-control-lg bg-gray-800 border-dark" id="Discount">

                                            </div>

                                            <button type="submit" name="addDiscountCode" class="btn btn-success btn-xl mb-4">Přidat kód</button>

                                        </div>

                                    </form>

                                </div>

                                <div class="col-12">

                                    <table class="table table-hover table-striped table-dark rounded-5 shadow admin-table">

                                        <thead>

                                            <tr>

                                                <th scope="col">Kód</th>

                                                <th scope="col">Sleva</th>

                                                <th scope="col">Odstranit</th>

                                            </tr>

                                        </thead>

                                        <tbody>

                                            <?php

                                            $discountCodes = selectDiscountCodes($pdo);

                                            foreach ($discountCodes as $discountCode):

                                            ?>

                                                <tr>

                                                    <td><?= $discountCode["Code"] ?></td>

                                                    <td><?= $discountCode["Discount"] ?> %</td>

                                                    <td>

                                                        <form method="post"><button class="btn" name="removeDiscountCode" value="<?= $discountCode["Id"] ?>" type="submit"><svg xmlns="http://www.w3.org/2000/svg" width="25" height="25" fill="Red" class="bi bi-trash" viewBox="0 0 16 16">

                                                                    <path d="M5.5 5.5A.5.5 0 0 1 6 6v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m2.5 0a.5.5 0 0 1 .5.5v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m3 .5a.5.5 0 0 0-1 0v6a.5.5 0 0 0 1 0z" />

                                                                    <path d="M14.5 3a1 1 0 0 1-1 1H13v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4h-.5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1H6a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1h3.5a1 1 0 0 1 1 1zM4.118 4 4 4.059V13a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4.059L11.882 4zM2.5 3h11V2h-11z" />

                                                                </svg></button>

                                                        </form>

                                                    </td>

                                                </tr>

                                            <?php endforeach; ?>

                                        </tbody>

                                    </table>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

                <div id="analyza" class="tab-pane fade">

                    <div class="row">

                        <div class="col-12">

                            <h1 class="text-light mt-5">Analýza</h1>

                        </div>

                        <div class="col-12 col-xl-6 mb-4">

                            <div class="bg-dark p-4 rounded-5 shadow">

                                <h4 class="text-light mb-4">Prodaní draci za poslední týden</h4>

                                <div id="lastWeekDragonsChart"></div>

                            </div>

                        </div>

                        <div class="col-12 col-xl-6 mb-4">

                            <div class="bg-dark p-4 rounded-5 shadow">

                                <h4 class="text-light mb-4">Prodeje za poslední 4 týdny</h4>

                                <div id="salesLast4Weeks"></div>

                            </div>

                        </div>

                        <div class="col-12 col-xl-6 mb-4">

                            <div class="bg-dark p-4 rounded-5 shadow">

                                <h4 class="text-light mb-4">Měsíční prodeje</h4>

                                <div id="monthlyChart"></div>

                            </div>

                        </div>

                        <div class="col-12 col-xl-6 mb-4">

                            <div class="bg-dark p-4 rounded-5 shadow">

                                <h4 class="text-light mb-4">Nejvýdělečnější produkty</h4>

                                <div id="productsChart"></div>

                            </div>

                        </div>



                        <div class="col-12 col-xl-6 mb-4">

                            <div class="bg-dark p-4 rounded-5 shadow">

                                <h4 class="text-light mb-4">Prodeje podle kategorií</h4>

                                <div id="categoryChart"></div>

                            </div>

                        </div>

                        <div class="col-12 col-xl-6 mb-4">

                            <div class="bg-dark p-4 rounded-5 shadow">

                                <h4 class="text-light mb-4">Porovnání prodejů E-shop vs Naživo</h4>

                                <div id="salesComparisonChart"></div>

                            </div>

                        </div>

                        <div class="col-12 col-xl-6 mb-4">

                            <div class="bg-dark p-4 rounded-5 shadow">

                                <h4 class="text-light mb-4">Prodeje za každý den v týdnu</h4>

                                <div id="weeklySalesChart"></div>

                            </div>

                        </div>

                        <div class="col-12 col-xl-6 mb-4">

                            <div class="bg-dark p-4 rounded-5 shadow">

                                <h4 class="text-light mb-4">Průměrné prodeje za každý den v týdnu</h4>

                                <div id="weeklyAvgSalesChart"></div>

                            </div>

                        </div>



                        <!-- Hrubé zisky od začátku aktuálního roku -->
                        <div class="col-12 mb-4">
                            <div class="bg-dark p-4 rounded-5 shadow">
                                <h4 class="text-light mb-3">Hrubé zisky od začátku roku</h4>
                                <?php
                                try {
                                    $startOfYear = (new DateTime('first day of january this year'))->format('Y-m-d 00:00:00');
                                    $stmt = $pdo->prepare("SELECT SUM(Price * Quantity) AS gross_sum FROM Transactions WHERE Date >= ?");
                                    $stmt->execute([$startOfYear]);
                                    $grossYtd = (float) ($stmt->fetchColumn() ?? 0);
                                } catch (Exception $e) {
                                    $grossYtd = 0;
                                }
                                ?>
                                <div class="d-flex align-items-center justify-content-between bg-gray-800 border border-dark p-4 rounded-5">
                                    <span class="text-light h5 mb-0">Součet tržeb od <?= date('1. 1. Y') ?>:</span>
                                    <span class="text-success h4 mb-0 fw-bold"><?= number_format($grossYtd, 0, ',', ' ') ?> Kč</span>
                                </div>
                            </div>
                        </div>

                        <!-- Nová sekce pro analýzu měst -->

                        <div class="col-12 mb-4">

                            <div class="bg-dark p-4 rounded-5 shadow">

                                <h4 class="text-light mb-4">Analýza prodejů podle města</h4>

                                <form method="GET" class="row">

                                    <div class="col-md-8">

                                        <input type="text" name="city_search" class="form-control form-control-lg bg-gray-800 border-dark" 

                                               placeholder="Zadejte název města..." 

                                               value="<?= isset($_GET['city_search']) ? htmlspecialchars($_GET['city_search']) : '' ?>">

                                    </div>

                                    <div class="col-md-4">

                                        <button type="submit" class="btn btn-success btn-lg">Vyhledat</button>

                                    </div>

                                </form>

                                

                                <?php if (isset($_GET['city_search']) && !empty($_GET['city_search'])): ?>

                                    <?php

                                    $city = $_GET['city_search'];

                                    $stmt = $pdo->prepare("

                                        SELECT 

                                            DATE(t.Date) as sale_date,

                                            SUM(t.Price * t.Quantity) as daily_revenue,

                                            SUM((t.Price * t.Quantity) - (p.`Production cost` * t.Quantity)) as daily_net

                                        FROM Transactions t

                                        JOIN Products p ON t.Product = p.Name

                                        WHERE t.Place LIKE ? AND t.Place != 'Nezaznamenáno'

                                        GROUP BY DATE(t.Date)

                                        ORDER BY sale_date DESC

                                    ");

                                    $stmt->execute(['%' . $city . '%']);

                                    $cityResults = $stmt->fetchAll(PDO::FETCH_ASSOC);

                                    ?>

                                    

                                    <?php if (!empty($cityResults)): ?>

                                        <div class="mt-4">

                                            <h5 class="text-light">Výsledky pro město: <span class="text-success"><?= htmlspecialchars($city) ?></span></h5>

                                            <div class="table-responsive">

                                                <table class="table table-dark table-striped">

                                                    <thead>

                                                        <tr>

                                                            <th>Datum</th>

                                                            <th>Výdělek za den</th>

                                                            <th>Čistý zisk za den</th>

                                                        </tr>

                                                    </thead>

                                                    <tbody>

                                                        <?php 

                                                        $totalRevenue = 0;

                                                        $totalNetRevenue = 0;

                                                        foreach ($cityResults as $result): 

                                                            $totalRevenue += $result['daily_revenue'];

                                                            $totalNetRevenue += ($result['daily_net'] ?? 0);

                                                        ?>

                                                            <tr>

                                                                <td><?= date('d.m.Y', strtotime($result['sale_date'])) ?></td>

                                                                <td><?= number_format($result['daily_revenue'], 0, ',', ' ') ?> Kč</td>

                                                                <td><?= number_format($result['daily_net'] ?? 0, 0, ',', ' ') ?> Kč</td>

                                                            </tr>

                                                        <?php endforeach; ?>

                                                        <tr class="table-success text-dark">

                                                            <td><strong>Celkem</strong></td>

                                                            <td><strong><?= number_format($totalRevenue, 0, ',', ' ') ?> Kč</strong></td>

                                                            <td><strong><?= number_format($totalNetRevenue, 0, ',', ' ') ?> Kč</strong></td>

                                                        </tr>

                                                    </tbody>

                                                </table>

                                            </div>

                                        </div>

                                    <?php else: ?>

                                        <div class="mt-4">

                                            <div class="alert alert-warning">

                                                Pro město "<?= htmlspecialchars($city) ?>" neexistují žádné záznamy.

                                            </div>

                                        </div>

                                    <?php endif; ?>

                                <?php endif; ?>

                            </div>

                        </div>

                        <!-- Kalkulačka zisku -->
                        <div class="col-12 mb-4">
                            <div class="bg-dark p-4 rounded-5 shadow">
                                <h4 class="text-light mb-4">Kalkulačka zisku</h4>
                                
                                <div class="row">
                                    <!-- Výdělky -->
                                    <div class="col-md-6 mb-4">
                                        <h5 class="text-light mb-3">Výdělky</h5>
                                        <div id="earnings-container">
                                            <div class="input-group mb-2">
                                                <input type="number" class="form-control form-control-lg bg-gray-800 border-dark text-light earnings-input" placeholder="Výdělek" step="0.01">
                                                <div class="input-group-append">
                                                    <button class="btn btn-secondary" type="button" onclick="removeEarningsInput(this)">×</button>
                                                </div>
                                            </div>
                                        </div>
                                        <button class="btn btn-outline-light btn-sm" onclick="addEarningsInput()">+ Přidat výdělek</button>
                                    </div>

                                    <!-- Výdaje /2 -->
                                    <div class="col-md-6 mb-4">
                                        <h5 class="text-light mb-3">Výdaje /2</h5>
                                        <div id="expenses-half-container">
                                            <div class="input-group mb-2">
                                                <input type="number" class="form-control form-control-lg bg-gray-800 border-dark text-light expenses-half-input" placeholder="Výdaj /2" step="0.01">
                                                <div class="input-group-append">
                                                    <button class="btn btn-secondary" type="button" onclick="removeExpensesHalfInput(this)">×</button>
                                                </div>
                                            </div>
                                        </div>
                                        <button class="btn btn-outline-light btn-sm" onclick="addExpensesHalfInput()">+ Přidat výdaj /2</button>
                    </div>

                                    <!-- Výdaje /4 -->
                                    <div class="col-md-6 mb-4">
                                        <h5 class="text-light mb-3">Výdaje /4</h5>
                                        <div id="expenses-quarter-container">
                                            <div class="input-group mb-2">
                                                <input type="number" class="form-control form-control-lg bg-gray-800 border-dark text-light expenses-quarter-input" placeholder="Výdaj /4" step="0.01">
                                                <div class="input-group-append">
                                                    <button class="btn btn-secondary" type="button" onclick="removeExpensesQuarterInput(this)">×</button>
                                                </div>
                                            </div>
                                        </div>
                                        <button class="btn btn-outline-light btn-sm" onclick="addExpensesQuarterInput()">+ Přidat výdaj /4</button>
                </div>

                                    <!-- Výsledky -->
                                    <div class="col-md-6 mb-4">
                                        <h5 class="text-light mb-3">Výsledky</h5>
                                        <div class="bg-gray-800 border border-dark p-4 rounded-5 shadow">
                                            <div class="text-light">
                                                <div class="d-flex justify-content-between align-items-center mb-2">
                                                    <span>Celkové výdělky:</span>
                                                    <span id="total-earnings" class="text-light font-weight-bold">0 Kč</span>
                                                </div>
                                                <div class="d-flex justify-content-between align-items-center mb-2">
                                                    <span>Celkové výdaje /2:</span>
                                                    <span id="total-expenses-half" class="text-light font-weight-bold">0 Kč</span>
                                                </div>
                                                <div class="d-flex justify-content-between align-items-center mb-2">
                                                    <span>Vydělený zisk:</span>
                                                    <span id="expenses-half-deduction" class="text-light font-weight-bold">0 Kč</span>
                                                </div>
                                                <div class="d-flex justify-content-between align-items-center mb-3">
                                                    <span>Odpočet výdajů /4:</span>
                                                    <span id="expenses-quarter-deduction" class="text-light font-weight-bold">0 Kč</span>
                                                </div>
                                                <hr class="border-secondary">
                                                <div class="d-flex justify-content-between align-items-center">
                                                    <span class="h5 mb-0">Celkem:</span>
                                                    <span id="final-result" class="h4 mb-0 text-light font-weight-bold">0 Kč</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>

                </div>

                <div id="historie-objednavek" class="tab-pane fade">

                    <div class="row">

                        <div class="mx-auto mt-5 mb-5">

                            <div class="col-12">

                                <h1 class="text-light">Historie objednávek</h1>

                            </div>

                            <div class="d-flex align-items-center justify-content-between">

                                <div>

                                    <a href="./admin.php?month=<?= $lowerMonth ?>&year=<?= $lowerYear ?>">

                                        <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" fill="white" class="bi bi-caret-left-fill" viewBox="0 0 16 16">

                                            <path d="m3.86 8.753 5.482 4.796c.646.566 1.658.106 1.658-.753V3.204a1 1 0 0 0-1.659-.753l-5.48 4.796a1 1 0 0 0 0 1.506z" />

                                        </svg>

                                    </a>

                                </div>

                                <div>

                                    <h1 class="text-light text-center m-0"><?= $monthString . " " . $_GET["year"] ?></h1>

                                </div>

                                <div>

                                    <a href="./admin.php?month=<?= $higherMonth ?>&year=<?= $higherYear ?>">

                                        <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" fill="white" class="bi bi-caret-right-fill" viewBox="0 0 16 16">

                                            <path d="m12.14 8.753-5.482 4.796c-.646.566-1.658.106-1.658-.753V3.204a1 1 0 0 1 1.659-.753l5.48 4.796a1 1 0 0 1 0 1.506z" />

                                        </svg>

                                    </a>

                                </div>

                            </div>

                            <div class="col-12">

                                <div class="table-responsive mb-4" style="max-height: 500px; position: relative;">

                                    <table class="table table-hover table-striped table-dark rounded-5 shadow admin-table">

                                        <thead>

                                            <tr>

                                                <th scope="col">Číslo</th>

                                                <th scope="col">Čas</th>

                                                <th scope="col">Jméno</th>

                                                <th scope="col">Zaplaceno</th>

                                                <th scope="col">Obnovit</th>

                                                <th scope="col">Faktura</th>

                                                <th scope="col">Zrušit</th>

                                               

                                            </tr>

                                        </thead>

                                        <tbody>

                                            <?php

                                            $yearMonth = $_GET["year"] . '-' . str_pad($_GET["month"], 2, '0', STR_PAD_LEFT);

                                            $orders = selectOrdersByMonth($pdo, $yearMonth);

                                            $earnedMonthlyGrossSum = 0;

                                            $earnedMonthlyNetSum = 0;

                                            $ordersMade = 0;

                                            foreach ($orders as $order):

                                                $products = selectTransactionByOrder($pdo, $order["Id"]);

                                                $earnedMonthlyGrossSum += $order["OrderSum"];

                                                $payGateFee = $order["OrderSum"] * 0.009;

                                                $ordersMade++;

                                                foreach ($products as $key => $value):

                                                    $product = selectSingleProduct($pdo, $value["Product"])[0];

                                                    $netProfit = ($product["Price"] - $product["Production cost"]) * $value["Quantity"];

                                                    $earnedMonthlyNetSum += $netProfit /*- ($netProfit * 0.15)*/;

                                                endforeach;

                                                $earnedMonthlyNetSum -= $payGateFee;

                                            ?>

                                                <tr>

                                                    <td><a target="_blank" href="order.php?order=<?= $order["Id"] ?>"><?= $order["Id"] ?></a></td>

                                                    <td><?= $order["Date"] ?></td>

                                                    <td><?= $order["Name"] . " " . $order["Surname"] ?></td>

                                                    <td><?= $order["OrderSum"] ?> Kč</td>

                                                    <td>

                                                        <form method="post"><button class="btn" name="orderRenewed" value="<?= $order["Id"] ?>" type="submit"><svg xmlns="http://www.w3.org/2000/svg" width="25" height="25" fill="Green" class="bi bi-arrow-clockwise" viewBox="0 0 16 16">

                                                                    <path fill-rule="evenodd" d="M8 3a5 5 0 1 0 4.546 2.914.5.5 0 0 1 .908-.417A6 6 0 1 1 8 2z" />

                                                                    <path d="M8 4.466V.534a.25.25 0 0 1 .41-.192l2.36 1.966c.12.1.12.284 0 .384L8.41 4.658A.25.25 0 0 1 8 4.466" />

                                                                </svg></button>

                                                        </form>

                                                    </td>

                                                    <td>
                                                        <a href="InvoiceGenerator.php?id=<?= $order["Id"] ?>&Name=<?= urlencode($order["Name"]) ?>&Surname=<?= urlencode($order["Surname"]) ?>&Address=<?= urlencode($order["Address"]) ?>&City=<?= urlencode($order["City"]) ?>&ZIP=<?= urlencode($order["Zip"]) ?>&phoneNumber=<?= urlencode($order["Phone"]) ?>&Email=<?= urlencode($order["Email"]) ?>&Payment=<?= urlencode($order["Payment"]) ?>&ShipmentType=<?= urlencode($order["ShipmentType"]) ?>&ShipmentPrice=<?= urlencode($order["ShipmentPrice"]) ?>&OrderSum=<?= urlencode($order["OrderSum"]) ?>&Note=<?= urlencode($order["Note"] ?? '') ?>" target="_blank" class="btn btn-success btn-sm">
                                                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="white" class="bi bi-file-earmark-pdf" viewBox="0 0 16 16">
                                                                <path d="M14 14V4.5L9.5 0H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2M9.5 3A1.5 1.5 0 0 0 11 4.5h2V14a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1h5.5z"/>
                                                                <path d="M4.603 14.087a.81.81 0 0 1-.438-.42c-.195-.388-.13-.776.08-1.102.198-.307.526-.568.897-.787a7.68 7.68 0 0 1 1.482-.645 19.697 19.697 0 0 0 1.062-2.227 7.269 7.269 0 0 1-.43-1.295c-.086-.4-.119-.796-.046-1.136.075-.354.274-.672.65-.823.192-.077.4-.12.602-.077a.7.7 0 0 1 .477.365c.088.164.12.356.127.538.007.188-.012.396-.047.614-.084.51-.27 1.134-.52 1.794a10.954 10.954 0 0 0 .98 1.686 5.753 5.753 0 0 1 1.334.05c.364.066.734.195.96.465.12.144.193.32.2.518.007.192-.047.382-.138.563a1.04 1.04 0 0 1-.354.416.856.856 0 0 1-.51.138c-.331-.014-.654-.196-.933-.417a5.716 5.716 0 0 1-.911-.95 11.651 11.651 0 0 0-1.997.406 11.716 11.716 0 0 1-1.764.435"/>
                                                            </svg>
                                                            PDF
                                                        </a>
                                                    </td>

                                                    <td>

                                                        <form method="post"><button class="btn" name="orderCancelled" value="<?= $order["Id"] ?>" type="submit"><svg xmlns="http://www.w3.org/2000/svg" width="25" height="25" fill="Red" class="bi bi-trash" viewBox="0 0 16 16">

                                                                    <path d="M5.5 5.5A.5.5 0 0 1 6 6v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m2.5 0a.5.5 0 0 1 .5.5v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m3 .5a.5.5 0 0 0-1 0v6a.5.5 0 0 0 1 0z" />

                                                                    <path d="M14.5 3a1 1 0 0 1-1 1H13v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4h-.5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1H6a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1h3.5a1 1 0 0 1 1 1zM4.118 4 4 4.059V13a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4.059L11.882 4zM2.5 3h11V2h-11z" />

                                                                </svg></button>

                                                        </form>

                                                    </td>

                                                  

                                                </tr>

                                            <?php endforeach; ?>

                                            </tbody>

                                        </table>

                                        <div class="admin-table-summary" style="position: sticky; bottom: 0; width: 100%; z-index: 1;">

                                            <table class="table mb-0">

                                                <tr class="text-white fw-bold">

                                                    <th scope="row" class="border-0">Celkem za <?= $monthString ?>:</th>

                                                    <td class="border-0 text-center"><?= $ordersMade ?> Objednávek</td>

                                                    <td class="border-0"></td>

                                                    <td class="border-0 text-center"><?= $earnedMonthlyGrossSum ?> Kč</td>

                                                    <td class="border-0 text-center"><?= $earnedMonthlyNetSum ?> Kč</td>

                                                    <td class="border-0"></td>

                                                </tr>

                                            </table>

                                        </div>

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

                <div id="pridat-event" class="tab-pane fade">

                    <div class="row">

                        <div class="col-12 px-3 px-md-5">

                            <div class="row">

                                <div class="col-12">

                                    <h1 class="text-light mt-5">Přidat event</h1>

                                </div>

                                <div class="col-12">

                                    <form class="row mt-5" method="POST">

                                        <div class="col-md-6">

                                            <div class="mb-3">

                                                <label for="name" class="form-label">Název akce</label>

                                                <input type="name" name="Name" class="form-control form-control-lg bg-gray-800 border-dark" id="Name" aria-describedby="Name">

                                            </div>

                                            <div class="mb-3">

                                                <label for="city" class="form-label">Město konání</label>

                                                <input type="city" name="City" class="form-control form-control-lg bg-gray-800 border-dark" id="city">

                                            </div>

                                            <div class="mb-3">

                                                <label for="date" class="form-label">Datum konání</label>

                                                <input type="date" name="Date" class="form-control form-control-lg bg-gray-800 border-dark" id="date" aria-describedby="date">

                                            </div>

                                            <button type="submit" name="eventForm" class="btn btn-success btn-xl mb-4">Přidat akci</button>

                                        </div>

                                    </form>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>



            </div>

        </div>

    </main>



    <footer class="bg-black border-top border-dark">

        <div class="container py-vh-4 text-secondary fw-lighter">

            <div class="row">

                <div class="col-12 col-lg-5 py-4 text-center text-lg-start">

                    <a class="navbar-brand pe-md-4 fs-4 col-12 col-md-auto text-center" href="index.php">

                        <img width="30" height="30" class="bi bi-stack" viewBox="0 0 16 16" src="img/icons/drackov logo white.png">

                        <span class="ms-md-1 mt-1 fw-bolder me-md-5">Dráčkov</span>

                    </a>



                </div>

                <div class="col border-end border-dark">

                    <span class="h6">Odkazy</span>

                    <ul class="nav flex-column">

                        <li class="nav-item">

                            <a href="index.php" class="link-fancy link-fancy-light">Domů</a>

                        </li>

                        <li class="nav-item">

                            <a href="products.php" class="link-fancy link-fancy-light">Produkty</a>

                        </li>



                        <li class="nav-item">

                            <a href="cart.php" class="link-fancy link-fancy-light">Košík</a>

                        </li>

                        <li class="nav-item">

                            <a href="profile.php" class="link-fancy link-fancy-light">Uživatelský Profil</a>

                        </li>

                    </ul>

                </div>

                <div class="col border-end border-dark">

                    <span class="h6">Informace</span>

                    <ul class="nav flex-column">

                        <li class="nav-item">

                            <a href="info.php#contact" class="link-fancy link-fancy-light">Kontakt</a>

                        </li>

                        <li class="nav-item">

                            <a href="info.php#legal-documents" class="link-fancy link-fancy-light">Ochrana údajů</a>

                        </li>

                        <li class="nav-item">

                            <a href="info.php#legal-documents" class="link-fancy link-fancy-light">Reklamační řád</a>

                        </li>

                        <li class="nav-item">

                            <a href="info.php#legal-documents" class="link-fancy link-fancy-light">Smluvní podmínky</a>

                        </li>

                    </ul>

                </div>

                <div class="col">

                    <span class="h6">Kontakty</span>

                    <ul class="nav flex-column">

                        <li class="nav-item">

                            <p class="link-fancy link-fancy-light mb-0">info@drackov.cz</a>

                        </li>

                        <br>

                        <li class="nav-item">

                            <p class="link-fancy link-fancy-light  mb-0">+420 777 324 235</a>

                        </li>

                        <li class="nav-item">

                            <p class="link-fancy link-fancy-light  mb-0">+420 774 599 235</a>

                        </li>





                    </ul>

                </div>

            </div>

        </div>

        <div class="container text-center small py-vh-2 border-top border-dark">
            Vytvořil <a href="https://www.instagram.com/mikinavlete/" class="link-fancy link-fancy-light" target="_blank">Ondřej Pokorný</a> 
            <span class="text-secondary ms-2 opacity-50">| S využitím <a href="https://templatedeck.com/templates/klar" class="text-secondary text-decoration-none" target="_blank">Klar</a></span>
        </div>
    </footer>

















    <script src="js/bootstrap.bundle.min.js"></script>

    <script src="js/aos.js"></script>

    <script>

        AOS.init({

            duration: 800, // values from 0 to 3000, with step 50ms

        });

        // Rozklikávací funkcionalita pro sklad
        document.addEventListener('DOMContentLoaded', function() {
            console.log('Stock functionality loaded');
            
            // Kliknutí na zobrazení skladu
            const stockDisplays = document.querySelectorAll('.stock-display');
            console.log('Found stock displays:', stockDisplays.length);
            
            stockDisplays.forEach(function(element) {
                element.addEventListener('click', function() {
                    console.log('Stock display clicked');
                    const container = this.closest('.stock-container');
                    if (!container) {
                        console.error('Container not found');
                        return;
                    }
                    const form = container.querySelector('.stock-form');
                    const display = container.querySelector('.stock-display');
                    
                    if (form && display) {
                        // Zachováme hodnoty před přepnutím
                        const select = form.querySelector('select[name="stockQuantity"]');
                        const selectedValue = select ? select.value : '1';
                        
                        display.style.display = 'none';
                        form.style.display = 'inline-block';
                        
                        // Obnovíme hodnotu
                        if (select) {
                            select.value = selectedValue;
                        }
                    }
                });
            });
            
            // Kliknutí na zrušit
            const cancelButtons = document.querySelectorAll('.cancel-stock');
            console.log('Found cancel buttons:', cancelButtons.length);
            
            cancelButtons.forEach(function(element) {
                element.addEventListener('click', function() {
                    console.log('Cancel clicked');
                    const container = this.closest('.stock-container');
                    if (!container) {
                        console.error('Container not found');
                        return;
                    }
                    const form = container.querySelector('.stock-form');
                    const display = container.querySelector('.stock-display');
                    
                    if (form && display) {
                        form.style.display = 'none';
                        display.style.display = 'inline-block';
                    }
                });
            });
            
            // Test odeslání formuláře
            // Pouze formuláře pro sklad - ty které mají button[name="addStock"]
            const allForms = document.querySelectorAll('form');
            const stockForms = Array.from(allForms).filter(form => form.querySelector('button[name="addStock"]'));
            console.log('Found stock forms:', stockForms.length);
            
            stockForms.forEach(function(form) {
                form.addEventListener('submit', function(e) {
                    console.log('Stock form submitted:', this);
                    console.log('Form data before:', new FormData(this));
                    
                    // Zkontrolujeme hodnoty před odesláním
                    const productName = this.querySelector('input[name="productName"]');
                    const stockQuantity = this.querySelector('select[name="stockQuantity"]');
                    const addStock = this.querySelector('button[name="addStock"]');
                    
                    console.log('Product name value:', productName ? productName.value : 'NOT FOUND');
                    console.log('Stock quantity value:', stockQuantity ? stockQuantity.value : 'NOT FOUND');
                    console.log('Add stock button:', addStock ? addStock.name : 'NOT FOUND');
                    
                    // Pokud jsou hodnoty prázdné, zabráníme odeslání
                    if (!productName || !productName.value || !stockQuantity || !stockQuantity.value) {
                        console.error('Stock form has empty values, preventing submission');
                        e.preventDefault();
                        return false;
                    }
                });
            });
        });



        let scrollpos = window.scrollY

        const header = document.querySelector(".navbar")

        const header_height = header.offsetHeight



        const add_class_on_scroll = () => header.classList.add("scrolled", "shadow-sm")

        const remove_class_on_scroll = () => header.classList.remove("scrolled", "shadow-sm")



        window.addEventListener('scroll', function() {

            scrollpos = window.scrollY;



            if (scrollpos >= header_height) {

                add_class_on_scroll()

            } else {

                remove_class_on_scroll()

            }

        })



        document.addEventListener('DOMContentLoaded', function() {

            <?php

            // Měsíční prodeje - posledních 12 měsíců včetně aktuálního

            $monthlyData = $pdo->query("

            SELECT DATE_FORMAT(Date, '%Y-%m') as month,

               COUNT(*) as count,

               SUM(Price * Quantity) as total

            FROM Transactions 

            GROUP BY DATE_FORMAT(Date, '%Y-%m')

            ORDER BY month ASC

        ")->fetchAll(PDO::FETCH_ASSOC);



            // Nejvýdělečnější produkty

            $topProducts = $pdo->query("

            SELECT 

                Product,

                SUM(Quantity) as total_sold,

                SUM(Price * Quantity) as total_revenue,

                ROUND(SUM(Price * Quantity) / SUM(Quantity), 0) as avg_price

            FROM Transactions

            GROUP BY Product

            ORDER BY total_revenue DESC

            LIMIT 5

        ")->fetchAll(PDO::FETCH_ASSOC);



            // Prodeje podle kategorií

            $categoryData = $pdo->query("

            SELECT p.Cathegory,

                   COUNT(*) as count,

                   SUM(t.Price * t.Quantity) as total

            FROM Transactions t

            JOIN Products p ON t.Product = p.Name

            GROUP BY p.Cathegory

            ORDER BY total DESC

        ")->fetchAll(PDO::FETCH_ASSOC);



            // Debug výpis

            echo "console.log('Monthly Data:', " . json_encode($monthlyData) . ");\n";

            echo "console.log('Top Products:', " . json_encode($topProducts) . ");\n";

            echo "console.log('Category Data:', " . json_encode($categoryData) . ");\n";

            ?>



            // Měsíční prodeje

            var monthlyOptions = {

                series: [{

                    name: 'Tržby',

                    data: <?php echo json_encode(array_column($monthlyData, 'total')); ?>

                }],

                chart: {

                    height: 350,

                    type: 'area',

                    fontFamily: 'Inter, sans-serif',

                    toolbar: {

                        show: false

                    },

                    dropShadow: {

                        enabled: true,

                        color: '#198754',

                        top: 0,

                        left: 0,

                        blur: 10,

                        opacity: 0.3

                    }

                },

                theme: {

                    mode: 'dark'

                },

                colors: ['#198754'],

                fill: {

                    type: 'gradient',

                    gradient: {

                        shade: 'dark',

                        type: 'vertical',

                        shadeIntensity: 0.5,

                        gradientToColors: ['#20c997'],

                        inverseColors: false,

                        opacityFrom: 0.8,

                        opacityTo: 0.2

                    }

                },

                dataLabels: {

                    enabled: false

                },

                stroke: {

                    curve: 'smooth',

                    width: 3,

                    colors: ['#198754']

                },

                xaxis: {

                    categories: <?php echo json_encode(array_column($monthlyData, 'month')); ?>,

                    labels: {

                        style: {

                            colors: '#fff',

                            fontSize: '12px',

                            fontFamily: 'Inter, sans-serif'

                        }

                    },

                    axisBorder: {

                        color: '#444'

                    },

                    axisTicks: {

                        color: '#444'

                    }

                },

                yaxis: {

                    labels: {

                        style: {

                            colors: '#fff',

                            fontSize: '12px',

                            fontFamily: 'Inter, sans-serif'

                        },

                        formatter: function(value) {

                            return value + ' Kč';

                        }

                    },

                    axisBorder: {

                        color: '#444'

                    }

                },

                tooltip: {

                    theme: 'dark',

                    style: {

                        fontSize: '14px'

                    },

                    y: {

                        formatter: function(val) {

                            return val + ' Kč'

                        }

                    }

                },

                grid: {

                    borderColor: '#444',

                    strokeDashArray: 5,

                    xaxis: {

                        lines: {

                            show: true,

                            color: '#333'

                        }

                    },

                    yaxis: {

                        lines: {

                            show: true,

                            color: '#333'

                        }

                    }

                }

            };



            // Top produkty podle tržeb

            var productsOptions = {

                series: [{

                    name: 'Celkové tržby',

                    data: <?php echo json_encode(array_column($topProducts, 'total_revenue')); ?>

                }],

                chart: {

                    type: 'bar',

                    height: 350,

                    fontFamily: 'Inter, sans-serif',

                    toolbar: {

                        show: false

                    },

                    dropShadow: {

                        enabled: true,

                        color: '#198754',

                        top: 0,

                        left: 0,

                        blur: 10,

                        opacity: 0.3

                    }

                },

                theme: {

                    mode: 'dark'

                },

                colors: ['#198754'],

                fill: {

                    type: 'gradient',

                    gradient: {

                        shade: 'dark',

                        type: 'horizontal',

                        shadeIntensity: 0.5,

                        gradientToColors: ['#20c997'],

                        inverseColors: false,

                        opacityFrom: 0.9,

                        opacityTo: 0.7

                    }

                },

                plotOptions: {

                    bar: {

                        horizontal: true,

                        borderRadius: 8,

                        distributed: false,

                        dataLabels: {

                            position: 'center'

                        }

                    }

                },

                dataLabels: {

                    enabled: true,

                    style: {

                        colors: ['#fff'],

                        fontSize: '12px',

                        fontFamily: 'Inter, sans-serif',

                        fontWeight: 'bold'

                    },

                    formatter: function(val) {

                        return val + ' Kč';

                    }

                },

                xaxis: {

                    categories: <?php echo json_encode(array_column($topProducts, 'Product')); ?>,

                    labels: {

                        style: {

                            colors: '#fff',

                            fontSize: '12px',

                            fontFamily: 'Inter, sans-serif'

                        }

                    },

                    axisBorder: {

                        color: '#444'

                    },

                    axisTicks: {

                        color: '#444'

                    }

                },

                yaxis: {

                    labels: {

                        style: {

                            colors: '#fff',

                            fontSize: '12px',

                            fontFamily: 'Inter, sans-serif'

                        }

                    },

                    axisBorder: {

                        color: '#444'

                    }

                },

                tooltip: {

                    theme: 'dark',

                    style: {

                        fontSize: '14px'

                    },

                    y: {

                        formatter: function(val) {

                            return val + ' Kč'

                        }

                    }

                },

                grid: {

                    borderColor: '#333'

                }

            };



            // Kategorie

            var categoryOptions = {

                series: [{

                    name: 'Celkové tržby',

                    data: <?php echo json_encode(array_column($categoryData, 'total')); ?>

                }],

                chart: {

                    type: 'bar',

                    height: 350,

                    fontFamily: 'Inter, sans-serif',

                    toolbar: {

                        show: false

                    },

                    dropShadow: {

                        enabled: true,

                        color: '#198754',

                        top: 0,

                        left: 0,

                        blur: 10,

                        opacity: 0.3

                    }

                },

                theme: {

                    mode: 'dark'

                },

                colors: ['#198754'],

                fill: {

                    type: 'gradient',

                    gradient: {

                        shade: 'dark',

                        type: 'horizontal',

                        shadeIntensity: 0.5,

                        gradientToColors: ['#20c997'],

                        inverseColors: false,

                        opacityFrom: 0.9,

                        opacityTo: 0.7

                    }

                },

                plotOptions: {

                    bar: {

                        horizontal: true,

                        borderRadius: 8,

                        distributed: false,

                        dataLabels: {

                            position: 'center'

                        }

                    }

                },

                dataLabels: {

                    enabled: true,

                    style: {

                        colors: ['#fff'],

                        fontSize: '12px',

                        fontFamily: 'Inter, sans-serif',

                        fontWeight: 'bold'

                    },

                    formatter: function(val) {

                        return val + ' Kč';

                    }

                },

                xaxis: {

                    categories: <?php echo json_encode(array_column($categoryData, 'Cathegory')); ?>,

                    labels: {

                        style: {

                            colors: '#fff',

                            fontSize: '12px',

                            fontFamily: 'Inter, sans-serif'

                        }

                    },

                    axisBorder: {

                        color: '#444'

                    },

                    axisTicks: {

                        color: '#444'

                    }

                },

                yaxis: {

                    labels: {

                        style: {

                            colors: '#fff',

                            fontSize: '12px',

                            fontFamily: 'Inter, sans-serif'

                        }

                    },

                    axisBorder: {

                        color: '#444'

                    }

                },

                tooltip: {

                    theme: 'dark',

                    style: {

                        fontSize: '14px'

                    },

                    y: {

                        formatter: function(val) {

                            return val + ' Kč'

                        }

                    }

                },

                grid: {

                    borderColor: '#444',

                    strokeDashArray: 5,

                    xaxis: {

                        lines: {

                            show: true,

                            color: '#333'

                        }

                    },

                    yaxis: {

                        lines: {

                            show: true,

                            color: '#333'

                        }

                    }

                }

            };



            // Porovnání prodejů E-shop vs Naživo

            var salesComparisonOptions = {

                series: [{

                    name: 'Celkové tržby',

                    data: <?php echo json_encode(array_column($salesComparison, 'total')); ?>

                }],

                chart: {

                    type: 'bar',

                    height: 350,

                    fontFamily: 'Inter, sans-serif',

                    toolbar: {

                        show: false

                    },

                    dropShadow: {

                        enabled: true,

                        color: '#198754',

                        top: 0,

                        left: 0,

                        blur: 10,

                        opacity: 0.3

                    }

                },

                theme: {

                    mode: 'dark'

                },

                colors: ['#198754'],

                fill: {

                    type: 'gradient',

                    gradient: {

                        shade: 'dark',

                        type: 'horizontal',

                        shadeIntensity: 0.5,

                        gradientToColors: ['#20c997'],

                        inverseColors: false,

                        opacityFrom: 0.9,

                        opacityTo: 0.7

                    }

                },

                plotOptions: {

                    bar: {

                        horizontal: true,

                        borderRadius: 8,

                        distributed: false,

                        dataLabels: {

                            position: 'center'

                        }

                    }

                },

                dataLabels: {

                    enabled: true,

                    style: {

                        colors: ['#fff'],

                        fontSize: '12px',

                        fontFamily: 'Inter, sans-serif',

                        fontWeight: 'bold'

                    },

                    formatter: function(val) {

                        return val + ' Kč';

                    }

                },

                xaxis: {

                    categories: <?php echo json_encode(array_column($salesComparison, 'sale_type')); ?>,

                    labels: {

                        style: {

                            colors: '#fff',

                            fontSize: '12px',

                            fontFamily: 'Inter, sans-serif'

                        }

                    },

                    axisBorder: {

                        color: '#444'

                    },

                    axisTicks: {

                        color: '#444'

                    }

                },

                yaxis: {

                    labels: {

                        style: {

                            colors: '#fff',

                            fontSize: '12px',

                            fontFamily: 'Inter, sans-serif'

                        }

                    },

                    axisBorder: {

                        color: '#444'

                    }

                },

                tooltip: {

                    theme: 'dark',

                    style: {

                        fontSize: '14px'

                    },

                    y: {

                        formatter: function(val) {

                            return val + ' Kč'

                        }

                    }

                },

                grid: {

                    borderColor: '#333'

                }

            };



            try {

                // Render monthly chart

                var monthlyChart = new ApexCharts(document.querySelector("#monthlyChart"), monthlyOptions);

                monthlyChart.render();

                console.log('Monthly chart rendered');



                // Render products chart

                var productsChart = new ApexCharts(document.querySelector("#productsChart"), productsOptions);

                productsChart.render();

                console.log('Products chart rendered');



                // Render category chart

                var categoryChart = new ApexCharts(document.querySelector("#categoryChart"), categoryOptions);

                categoryChart.render();

                console.log('Category chart rendered');



                // Render sales comparison chart

                var salesComparisonChart = new ApexCharts(document.querySelector("#salesComparisonChart"), salesComparisonOptions);

                salesComparisonChart.render();

            } catch (e) {

                console.error('Error creating charts:', e);

            }

        });



        // Konfigurace grafu

        var lastWeekDragonsOptions = {

            series: [{

                name: 'Počet prodaných kusů',

                data: <?php echo json_encode(array_column($lastWeekDragons, 'total_sold')); ?>

            }],

            chart: {

                type: 'bar',

                height: 350,

                fontFamily: 'Inter, sans-serif',

                toolbar: {

                    show: false

                },

                dropShadow: {

                    enabled: true,

                    color: '#198754',

                    top: 0,

                    left: 0,

                    blur: 10,

                    opacity: 0.3

                }

            },

            theme: {

                mode: 'dark'

            },

            colors: ['#198754'],

            fill: {

                type: 'gradient',

                gradient: {

                    shade: 'dark',

                    type: 'horizontal',

                    shadeIntensity: 0.5,

                    gradientToColors: ['#20c997'],

                    inverseColors: false,

                    opacityFrom: 0.9,

                    opacityTo: 0.7

                }

            },

            plotOptions: {

                bar: {

                    horizontal: true,

                    borderRadius: 4

                }

            },

            dataLabels: {

                enabled: true,

                style: {

                    colors: ['#fff'],

                    fontSize: '12px',

                    fontFamily: 'Inter, sans-serif',

                    fontWeight: 'bold'

                },

                formatter: function(val) {

                    return val + ' ks';

                }

            },

            xaxis: {

                categories: <?php echo json_encode(array_column($lastWeekDragons, 'dragon_name')); ?>,

                labels: {

                    style: {

                        colors: '#fff',

                        fontSize: '12px',

                        fontFamily: 'Inter, sans-serif'

                    }

                },

                axisBorder: {

                    color: '#444'

                },

                axisTicks: {

                    color: '#444'

                }

            },

            yaxis: {

                labels: {

                    style: {

                        colors: '#fff',

                        fontSize: '12px',

                        fontFamily: 'Inter, sans-serif'

                    }

                },

                axisBorder: {

                    color: '#444'

                }

            },

            tooltip: {

                theme: 'dark',

                style: {

                    fontSize: '14px'

                },

                y: {

                    formatter: function(val) {

                        return val + ' ks'

                    }

                }

            },

            grid: {

                borderColor: '#444',

                strokeDashArray: 5,

                xaxis: {

                    lines: {

                        show: true,

                        color: '#333'

                    }

                },

                yaxis: {

                    lines: {

                        show: true,

                        color: '#333'

                    }

                }

            }

        };



        // Přidat do sekce s ostatními grafy

        document.addEventListener('DOMContentLoaded', function() {

            try {

                var lastWeekDragonsChart = new ApexCharts(document.querySelector("#lastWeekDragonsChart"), lastWeekDragonsOptions);

                lastWeekDragonsChart.render();

            } catch (e) {

                console.error('Error creating last week dragons chart:', e);

            }

        });

    </script>







    <script>

        document.addEventListener('DOMContentLoaded', function() {

            var options = {

                series: [{

                    name: 'Průměrné prodeje',

                    data: <?= json_encode($averageSalesData) ?>

                }],

                chart: {

                    type: 'bar',

                    height: 350,

                    fontFamily: 'Inter, sans-serif',

                    toolbar: {

                        show: false

                    },

                    dropShadow: {

                        enabled: true,

                        color: '#198754',

                        top: 0,

                        left: 0,

                        blur: 10,

                        opacity: 0.3

                    }

                },

                theme: {

                    mode: 'dark'

                },

                colors: ['#198754'],

                fill: {

                    type: 'gradient',

                    gradient: {

                        shade: 'dark',

                        type: 'vertical',

                        shadeIntensity: 0.5,

                        gradientToColors: ['#20c997'],

                        inverseColors: false,

                        opacityFrom: 0.9,

                        opacityTo: 0.7

                    }

                },

                plotOptions: {

                    bar: {

                        borderRadius: 8,

                        distributed: false

                    }

                },

                dataLabels: {

                    enabled: true,

                    style: {

                        colors: ['#fff'],

                        fontSize: '12px',

                        fontFamily: 'Inter, sans-serif',

                        fontWeight: 'bold'

                    },

                    formatter: function(val) {

                        return val + ' Kč';

                    }

                },

                xaxis: {

                    categories: <?= json_encode($days) ?>,

                    title: {

                        text: 'Dny v týdnu',

                        style: {

                            color: '#fff',

                            fontSize: '14px',

                            fontFamily: 'Inter, sans-serif'

                        }

                    },

                    labels: {

                        style: {

                            colors: '#fff',

                            fontSize: '12px',

                            fontFamily: 'Inter, sans-serif'

                        }

                    },

                    axisBorder: {

                        color: '#444'

                    },

                    axisTicks: {

                        color: '#444'

                    }

                },

                yaxis: {

                    title: {

                        text: 'Průměrné tržby (Kč)',

                        style: {

                            color: '#fff',

                            fontSize: '14px',

                            fontFamily: 'Inter, sans-serif'

                        }

                    },

                    labels: {

                        style: {

                            colors: '#fff',

                            fontSize: '12px',

                            fontFamily: 'Inter, sans-serif'

                        }

                    },

                    axisBorder: {

                        color: '#444'

                    }

                },

                tooltip: {

                    theme: 'dark',

                    style: {

                        fontSize: '14px'

                    },

                    y: {

                        formatter: function(val) {

                            return val + ' Kč';

                        }

                    }

                },

                grid: {

                    borderColor: '#444',

                    strokeDashArray: 5,

                    xaxis: {

                        lines: {

                            show: true,

                            color: '#333'

                        }

                    },

                    yaxis: {

                        lines: {

                            show: true,

                            color: '#333'

                        }

                    }

                }

            };



            var chart = new ApexCharts(document.querySelector("#weeklyAvgSalesChart"), options);

            chart.render();

        });

    </script>



    <script>

        document.addEventListener('DOMContentLoaded', function() {

            var options = {

                series: [{

                    name: 'Celkové tržby',

                    data: <?= json_encode($totalSalesData) ?>

                }],

                chart: {

                    type: 'bar',

                    height: 350,

                    fontFamily: 'Inter, sans-serif',

                    toolbar: {

                        show: false

                    },

                    dropShadow: {

                        enabled: true,

                        color: '#198754',

                        top: 0,

                        left: 0,

                        blur: 10,

                        opacity: 0.3

                    }

                },

                theme: {

                    mode: 'dark'

                },

                colors: ['#198754'],

                fill: {

                    type: 'gradient',

                    gradient: {

                        shade: 'dark',

                        type: 'vertical',

                        shadeIntensity: 0.5,

                        gradientToColors: ['#20c997'],

                        inverseColors: false,

                        opacityFrom: 0.9,

                        opacityTo: 0.7

                    }

                },

                plotOptions: {

                    bar: {

                        borderRadius: 8,

                        distributed: false

                    }

                },

                dataLabels: {

                    enabled: true,

                    style: {

                        colors: ['#fff'],

                        fontSize: '12px',

                        fontFamily: 'Inter, sans-serif',

                        fontWeight: 'bold'

                    },

                    formatter: function(val) {

                        return val + ' Kč';

                    }

                },

                xaxis: {

                    categories: <?= json_encode($days) ?>,

                    title: {

                        text: 'Dny v týdnu',

                        style: {

                            color: '#fff',

                            fontSize: '14px',

                            fontFamily: 'Inter, sans-serif'

                        }

                    },

                    labels: {

                        style: {

                            colors: '#fff',

                            fontSize: '12px',

                            fontFamily: 'Inter, sans-serif'

                        }

                    },

                    axisBorder: {

                        color: '#444'

                    },

                    axisTicks: {

                        color: '#444'

                    }

                },

                yaxis: {

                    title: {

                        text: 'Celkové tržby (Kč)',

                        style: {

                            color: '#fff',

                            fontSize: '14px',

                            fontFamily: 'Inter, sans-serif'

                        }

                    },

                    labels: {

                        style: {

                            colors: '#fff',

                            fontSize: '12px',

                            fontFamily: 'Inter, sans-serif'

                        }

                    },

                    axisBorder: {

                        color: '#444'

                    }

                },

                tooltip: {

                    theme: 'dark',

                    style: {

                        fontSize: '14px'

                    },

                    y: {

                        formatter: function(val) {

                            return val + ' Kč';

                        }

                    }

                },

                grid: {

                    borderColor: '#444',

                    strokeDashArray: 5,

                    xaxis: {

                        lines: {

                            show: true,

                            color: '#333'

                        }

                    },

                    yaxis: {

                        lines: {

                            show: true,

                            color: '#333'

                        }

                    }

                }

            };



            var chart = new ApexCharts(document.querySelector("#weeklySalesChart"), options);

            chart.render();

        });

    </script>



    <script>

        document.addEventListener('DOMContentLoaded', function() {

            // Získání dat pro poslední 4 týdny

            var salesData = <?php

                            $salesData = $pdo->query($SalesLast4Weeks)->fetchAll(PDO::FETCH_ASSOC);

                            echo json_encode($salesData);

                            ?>;



            // Výpočet mediánu
            var medianSales = <?php
                            $salesValues = array_column($salesData, 'total_sales');
                            if (count($salesValues) > 0) {
                                sort($salesValues);
                                $count = count($salesValues);
                                $middle = floor(($count - 1) / 2);
                                if ($count % 2) {
                                    $median = $salesValues[$middle];
                                } else {
                                    $median = ($salesValues[$middle] + $salesValues[$middle + 1]) / 2;
                                }
                                echo $median;
                            } else {
                                echo 0;
                            }
                            ?>;

            // Příprava dat pro graf

            var salesDates = salesData.map(function(item) {

                return item.sale_date;

            });

            var salesTotals = salesData.map(function(item) {

                return item.total_sales;

            });



            // Vytvoření grafu pro poslední 4 týdny

            var weeklySalesOptions = {

                series: [{

                    name: 'Tržby',

                    data: salesTotals

                }, {

                    name: 'Průměrný denní výdělek',

                    type: 'line', // Změna typu na 'line'

                    data: Array(salesTotals.length).fill(<?= $averageDailyEarnings ?>) // Vytvoření pole s průměrným denním výdělkem

                }, {
                    name: 'Medián prodejů',
                    type: 'line',
                    data: Array(salesTotals.length).fill(medianSales)
                }],

                chart: {

                    height: 350,

                    type: 'line', // Změna hlavního typu grafu na 'line'

                    fontFamily: 'Inter, sans-serif',

                    toolbar: {

                        show: false

                    },

                    dropShadow: {

                        enabled: true,

                        color: '#198754',

                        top: 0,

                        left: 0,

                        blur: 10,

                        opacity: 0.3

                    }

                },

                theme: {

                    mode: 'dark'

                },

                colors: ['#198754', '#FF5733', '#0dcaf0'], // Barvy pro tržby, průměr a medián

                dataLabels: {

                    enabled: false

                },

                stroke: {

                    curve: 'smooth',

                    width: [3, 3, 3], // Šířka čáry pro všechny série

                    colors: ['#198754', '#FF5733', '#0dcaf0']

                },

                xaxis: {

                    categories: salesDates,

                    labels: {

                        style: {

                            colors: '#fff',

                            fontSize: '12px',

                            fontFamily: 'Inter, sans-serif'

                        }

                    },

                    axisBorder: {

                        color: '#444'

                    },

                    axisTicks: {

                        color: '#444'

                    }

                },

                yaxis: {

                    labels: {

                        style: {

                            colors: '#fff',

                            fontSize: '12px',

                            fontFamily: 'Inter, sans-serif'

                        },

                        formatter: function(value) {

                            return value + ' Kč';

                        }

                    },

                    axisBorder: {

                        color: '#444'

                    }

                },

                tooltip: {

                    theme: 'dark',

                    style: {

                        fontSize: '14px'

                    },

                    y: {

                        formatter: function(val) {

                            return val + ' Kč';

                        }

                    }

                },

                grid: {

                    borderColor: '#444',

                    strokeDashArray: 5,

                    xaxis: {

                        lines: {

                            show: true,

                            color: '#333'

                        }

                    },

                    yaxis: {

                        lines: {

                            show: true,

                            color: '#333'

                        }

                    }

                }

            };



            // Renderování grafu

            var weeklySalesChart = new ApexCharts(document.querySelector("#salesLast4Weeks"), weeklySalesOptions);

            weeklySalesChart.render();

        });

    </script>



    <script>

        document.addEventListener('DOMContentLoaded', function() {

            const printerFilter = document.getElementById('printerFilter');

            const technicianFilter = document.getElementById('technicianFilter');

            const table = document.getElementById('serviceTable');

            const rows = table.getElementsByTagName('tbody')[0].getElementsByTagName('tr');



            function filterTable() {

                const selectedPrinter = printerFilter.value.toLowerCase();

                const selectedTechnician = technicianFilter.value.toLowerCase();



                for (let row of rows) {

                    const printerCell = row.cells[1].textContent.toLowerCase();

                    const technicianCell = row.cells[2].textContent.toLowerCase();



                    const printerMatch = !selectedPrinter || printerCell.includes(selectedPrinter);

                    const technicianMatch = !selectedTechnician || technicianCell.includes(selectedTechnician);



                    row.style.display = (printerMatch && technicianMatch) ? '' : 'none';

                }

            }



            printerFilter.addEventListener('change', filterTable);

            technicianFilter.addEventListener('change', filterTable);

        });

    </script>



    <script>

        document.addEventListener('DOMContentLoaded', function() {

            // Remove active class from all tab panes first

            document.querySelectorAll('.tab-pane').forEach(function(tab) {

                tab.classList.remove('show', 'active');

            });

            // Add active class only to first tab

            const firstTab = document.querySelector('#prodeje');

            if (firstTab) {

                firstTab.classList.add('show', 'active');

            }

            // Initialize Bootstrap tabs properly

            if (typeof $ !== 'undefined' && $.fn.tab) {

                // Enable tab functionality

                $('[data-toggle="tab"]').on('click', function (e) {

                    e.preventDefault();

                    var target = $(this).attr('href');

                    // Hide all tab panes

                    $('.tab-pane').removeClass('show active');

                    // Show target tab pane

                    $(target).addClass('show active');

                    // Update nav links

                    $('[data-toggle="tab"]').parent().removeClass('active');

                    $(this).parent().addClass('active');

                });

            }

            // Rest of your existing script...

        });

    </script>

    <!-- Kalkulačka zisku JavaScript -->
    <script>
        // Funkce pro přidávání a odebírání inputů
        function addEarningsInput() {
            const container = document.getElementById('earnings-container');
            const newInput = document.createElement('div');
            newInput.className = 'input-group mb-2';
            newInput.innerHTML = `
                <input type="number" class="form-control form-control-lg bg-gray-800 border-dark text-light earnings-input" placeholder="Výdělek" step="0.01">
                <div class="input-group-append">
                    <button class="btn btn-secondary" type="button" onclick="removeEarningsInput(this)">×</button>
                </div>
            `;
            container.appendChild(newInput);
            addInputListeners();
        }

        function removeEarningsInput(button) {
            button.closest('.input-group').remove();
            calculateProfit();
        }

        function addExpensesHalfInput() {
            const container = document.getElementById('expenses-half-container');
            const newInput = document.createElement('div');
            newInput.className = 'input-group mb-2';
            newInput.innerHTML = `
                <input type="number" class="form-control form-control-lg bg-gray-800 border-dark text-light expenses-half-input" placeholder="Výdaj /2" step="0.01">
                <div class="input-group-append">
                    <button class="btn btn-secondary" type="button" onclick="removeExpensesHalfInput(this)">×</button>
                </div>
            `;
            container.appendChild(newInput);
            addInputListeners();
        }

        function removeExpensesHalfInput(button) {
            button.closest('.input-group').remove();
            calculateProfit();
        }

        function addExpensesQuarterInput() {
            const container = document.getElementById('expenses-quarter-container');
            const newInput = document.createElement('div');
            newInput.className = 'input-group mb-2';
            newInput.innerHTML = `
                <input type="number" class="form-control form-control-lg bg-gray-800 border-dark text-light expenses-quarter-input" placeholder="Výdaj /4" step="0.01">
                <div class="input-group-append">
                    <button class="btn btn-secondary" type="button" onclick="removeExpensesQuarterInput(this)">×</button>
                </div>
            `;
            container.appendChild(newInput);
            addInputListeners();
        }

        function removeExpensesQuarterInput(button) {
            button.closest('.input-group').remove();
            calculateProfit();
        }

        // Přidání event listenerů na inputy
        function addInputListeners() {
            document.querySelectorAll('.earnings-input, .expenses-half-input, .expenses-quarter-input').forEach(input => {
                input.addEventListener('input', calculateProfit);
            });
        }

        // Hlavní výpočetní funkce
        function calculateProfit() {
            // Výpočet celkových výdělků
            let totalEarnings = 0;
            document.querySelectorAll('.earnings-input').forEach(input => {
                const value = parseFloat(input.value) || 0;
                totalEarnings += value;
            });

            // Výpočet celkových výdajů /2
            let totalExpensesHalf = 0;
            document.querySelectorAll('.expenses-half-input').forEach(input => {
                const value = parseFloat(input.value) || 0;
                totalExpensesHalf += value;
            });

            // Výpočet celkových výdajů /4
            let totalExpensesQuarter = 0;
            document.querySelectorAll('.expenses-quarter-input').forEach(input => {
                const value = parseFloat(input.value) || 0;
                totalExpensesQuarter += value;
            });

            // Výpočet podle nové logiky:
            // 1. Odečteme výdaje /2 od zisků
            let resultAfterHalfExpenses = totalEarnings - totalExpensesHalf;
            
            // 2. Výsledek vydělíme 2
            let resultAfterDivision = resultAfterHalfExpenses / 2;
            
            // 3. Odečteme výdaje /4 (vydělené 4)
            const expensesQuarterDeduction = totalExpensesQuarter / 4;
            const finalResult = resultAfterDivision - expensesQuarterDeduction;

            // Aktualizace zobrazení
            document.getElementById('total-earnings').textContent = totalEarnings.toFixed(2) + ' Kč';
            document.getElementById('total-expenses-half').textContent = totalExpensesHalf.toFixed(2) + ' Kč';
            document.getElementById('expenses-half-deduction').textContent = resultAfterDivision.toFixed(2) + ' Kč';
            document.getElementById('expenses-quarter-deduction').textContent = expensesQuarterDeduction.toFixed(2) + ' Kč';
            document.getElementById('final-result').textContent = finalResult.toFixed(2) + ' Kč';

            // Barva finálního výsledku podle hodnoty
            const finalResultElement = document.getElementById('final-result');
            if (finalResult > 0) {
                finalResultElement.className = 'h4 mb-0 font-weight-bold';
            } else if (finalResult < 0) {
                finalResultElement.className = 'h4 mb-0 font-weight-bold';
            } else {
                finalResultElement.className = 'h4 mb-0 font-weight-bold';
            }
        }

        // Inicializace při načtení stránky
        document.addEventListener('DOMContentLoaded', function() {
            addInputListeners();
        });
    </script>

</body>



</html>