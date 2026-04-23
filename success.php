<?php
session_start();
include 'db.php';

$order = $_GET["refId"];
updateOrderPayment($pdo, $order, true);
header("Location: order.php?order=$order");
?>

