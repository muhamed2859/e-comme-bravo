<?php
session_start();
require_once "../connection.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../../../products.php");
    exit();
}

$productId = filter_input(INPUT_POST, 'product_id', FILTER_VALIDATE_INT);
$quantity = filter_input(INPUT_POST, 'quantity', FILTER_VALIDATE_INT);

if (!$productId || !$quantity || $quantity < 1) {
    $_SESSION['cart_message'] = "Choose a valid product quantity.";
    header("Location: ../../../products.php");
    exit();
}

$statement = mysqli_prepare($connection, "SELECT `count` FROM products WHERE id = ?");
mysqli_stmt_bind_param($statement, "i", $productId);
mysqli_stmt_execute($statement);
$result = mysqli_stmt_get_result($statement);
$product = mysqli_fetch_assoc($result);
mysqli_stmt_close($statement);

if (!$product) {
    $_SESSION['cart_message'] = "This product is no longer available.";
    header("Location: ../../../products.php");
    exit();
}

$currentQuantity = (int)($_SESSION['cart'][$productId] ?? 0);
if ($quantity + $currentQuantity > (int)$product['count']) {
    $_SESSION['cart_message'] = "The requested quantity is not available in stock.";
    header("Location: ../../../product-details.php?id=" . $productId);
    exit();
}

$_SESSION['cart'][$productId] = $currentQuantity + $quantity;
header("Location: ../../../cart.php");
exit();
