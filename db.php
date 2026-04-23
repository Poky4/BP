<?php
//inicializace .env
require_once realpath(__DIR__ . "/vendor/autoload.php");
$dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
$dotenv->load();
;

//načtení dat z pomocného souboru .env do proměnných
$servername = $_ENV['SERVERNAME'];
$username = $_ENV['USERNAME'];
$password = $_ENV['PASSWORD'];

//odstranění speciálních nežádoucích znaků z formulářů
$_POST = Arrayhtmlspecialchars($_POST);
$_GET = Arrayhtmlspecialchars($_GET);

//navázání spojení s databází pomocí PDO
try {
    $pdo = new PDO("mysql:host=$servername;dbname=drackov;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

} catch (PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
}

//vyhledání jednoho produktu pomocí atributu Name
function selectSingleProduct(PDO $pdo, $name)
{
    $stmt = $pdo->prepare("select * from Products where Name = ?");
    $result = $stmt->execute([$name]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
function selectSingleProductByID(PDO $pdo, $id)
{
    $stmt = $pdo->prepare("select * from Products where ID = ?");
    $result = $stmt->execute([$id]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function selectProducts(PDO $pdo, $order){
    if (empty($order)) { 
        $stmt = $pdo->prepare("select Name, Price, Available, Img, ImgSecondary from Products WHERE Active = 1");
        $result = $stmt->execute([]);
    return array_reverse($stmt->fetchAll(PDO::FETCH_ASSOC));
    } else {
        $stmt = $pdo->prepare("select Name, Price, Available, Img, ImgSecondary from Products WHERE Active = 1 ORDER BY $order");
        $result = $stmt->execute([]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
}

//registrace uživatele
function registerUser(PDO $pdo, $user)
{
    $passwdHash = password_hash($user["Password"], PASSWORD_BCRYPT);
    $sql = "INSERT INTO Users (`Email`, `Name`, `Surname`, `Password`) VALUES (?,?,?,?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$user["Email"], $user["Name"], $user["Surname"], $passwdHash]);
}

function selectUser(PDO $pdo, $email)
{
    $stmt = $pdo->prepare("select * from Users where Email = ?");
    $result = $stmt->execute([$email]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function selectTransaction(PDO $pdo, $id){
    $stmt = $pdo->prepare("select * from Transactions where ID = ?");
    $result = $stmt->execute([$id]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function selectTransactionByOrder(PDO $pdo, $orderId){
    $stmt = $pdo->prepare("select * from Transactions where OrderId = ?");
    $result = $stmt->execute([$orderId]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function deleteTransaction(PDO $pdo, $id){
    $sql = "DELETE FROM Transactions WHERE ID = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id]);
}

function selectAltImages(PDO $pdo, $name){
    $stmt = $pdo->prepare("select * from ProductImg where Product = ?");
    $result = $stmt->execute([$name]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}


function insertDiscountCode(PDO $pdo, $code, $discount)
{
    $sql = "INSERT INTO DiscountCodes (`Code`, `Discount`) VALUES (?,?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$code, $discount]);
}
function insertEvent(PDO $pdo, $name, $city, $date)
{
    $sql = "INSERT INTO Events (`Name`,`City`,`Date`) VALUES (?,?,?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$name, $city, $date]);
}

function selectDiscountCodes(PDO $pdo){
    $stmt = $pdo->prepare("select * from DiscountCodes");
    $result = $stmt->execute([]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
function selectEvents(PDO $pdo){
    $stmt = $pdo->prepare("select * from Events where Date > ? ORDER BY Date ASC LIMIT 3");
    $result = $stmt->execute([date("Y-m-d")]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function selectSingleDiscountCode(PDO $pdo, $code)
{
    $stmt = $pdo->prepare("select * from DiscountCodes where Code = ?");
    $result = $stmt->execute([$code]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function deleteDiscountCode(PDO $pdo, $id){
    $sql = "DELETE FROM DiscountCodes WHERE Id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id]);
}

function selectAllOrders(PDO $pdo)
{
    $stmt = $pdo->prepare("select * from EshopOrder ORDER BY Date DESC");
    $result = $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function selectOrdersByMonth(PDO $pdo, $date)
{
    $stmt = $pdo->prepare("SELECT * FROM EshopOrder WHERE DATE_FORMAT(Date, '%Y-%m') = ?");
    $result = $stmt->execute([$date]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function selectUnresolvedOrders(PDO $pdo)
{
    $stmt = $pdo->prepare("select * from EshopOrder where Resolved != ? ORDER BY Date ASC");
    $result = $stmt->execute([1]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function selectSingleOrderById(PDO $pdo, $id)
{
    $stmt = $pdo->prepare("select * from EshopOrder where Id = ?");
    $result = $stmt->execute([$id]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function insertOrder(PDO $pdo, $order)
{
    $sql = "INSERT INTO EshopOrder (`Id`, `Date`,`Email`, `Name`,`Surname`, `Phone`, `Address`, `City`, `Zip`, `Note`, `ShipmentType`, `Payment`, `DiscountCode`, `Price`, `Discount`, `ShipmentPrice`,`OrderSum`,`transactionId` ) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$order["id"], date('Y-m-d H:i:s'), $order["Email"], $order["Name"], $order["Surname"], $order["phoneNumber"], $order["Address"], $order["City"], $order["ZIP"], $order["Note"], $order["ShipmentType"], $order["Payment"], $order["DiscountCode"], $order["Price"], $order["Discount"], $order["ShipmentPrice"], $order["OrderSum"],$order["transactionId"] ]);
}

function updateOrderPayment(PDO $pdo, $order, $status)
{
    $sql = "UPDATE EshopOrder SET Paid = ? where Id = ? ";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$status,$order]);
}

function selectTransactionsByProductId(PDO $pdo, $id)
{
    $stmt = $pdo->prepare("select * from Transactions where Product = ?");
    $result = $stmt->execute([$id]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
function sumEshopEarnings(PDO $pdo)
{
    $stmt = $pdo->prepare("SELECT SUM(Price * Quantity)FROM Transactions WHERE Place = 'Eshop'");
    $result = $stmt->execute([]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
function sumNonEshopEarnings(PDO $pdo)
{
    $stmt = $pdo->prepare("SELECT SUM(Price * Quantity)FROM Transactions WHERE Place != 'Eshop'");
    $result = $stmt->execute([]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
function insertProductVariant(PDO $pdo, $productName, $variantName)
{
    $sql = "INSERT INTO ProductVariants (`ProductName`, `Variant`) VALUES (?,?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$productName, $variantName]);
}

function selectProductVariants(PDO $pdo, $productName)
{
    $stmt = $pdo->prepare("SELECT * FROM ProductVariants WHERE ProductName = ?");
    $stmt->execute([$productName]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// htmlspecialchars pro input
function Arrayhtmlspecialchars($input) {
    if (is_array($input)) {
        return array_map(function($item) {
            return is_array($item) ? Arrayhtmlspecialchars($item) : htmlspecialchars($item, ENT_QUOTES, 'UTF-8');
        }, $input);
    }
    return htmlspecialchars($input ?? '', ENT_QUOTES, 'UTF-8');
}

function selectProductsByCategoryAndOrder($pdo, $category, $orderBy) {
    if (empty($orderBy)) {
        $stmt = $pdo->prepare("SELECT * FROM Products WHERE Cathegory LIKE ? AND Active = 1");
    } else {
        $stmt = $pdo->prepare("SELECT * FROM Products WHERE Cathegory LIKE ? AND Active = 1 ORDER BY" . $orderBy);
    }
    $stmt->execute(['%' . $category . '%']);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getAllPrinters($pdo) {
    $stmt = $pdo->prepare("SELECT * FROM Printers ORDER BY name");
    $stmt->execute();
    return $stmt->fetchAll();
}

function getPrinter($pdo, $id) {
    $stmt = $pdo->prepare("SELECT * FROM Printers WHERE id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch();
}


function getServiceRecords($pdo, $printer_id = null) {
    $sql = "SELECT ps.*, p.name as printer_name, p.model as printer_model 
            FROM Printer_service ps 
            JOIN Printers p ON ps.printer_id = p.id";
    
    if ($printer_id) {
        $sql .= " WHERE printer_id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$printer_id]);
    } else {
        $stmt = $pdo->prepare($sql);
        $stmt->execute();
    }
    
    return $stmt->fetchAll();
}

function addServiceRecord($pdo, $printer_id, $repair_description, $technician, $price) {
    $stmt = $pdo->prepare("INSERT INTO Printer_service (printer_id, repair_description, technician, price) VALUES (?, ?, ?, ?)");
    return $stmt->execute([$printer_id, $repair_description, $technician, $price]);
}

function deleteServiceRecord($pdo, $record_id) {
    $stmt = $pdo->prepare("DELETE FROM Printer_service WHERE id = ?");
    return $stmt->execute([$record_id]);
}