<?php
session_start();
require_once "../connection.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../../../cart.php");
    exit();
}

if (!isset($_SESSION['login']) || $_SESSION['login']['role'] !== 'user') {
    $_SESSION['redirect_after_login'] = 'cart.php';
    header("Location: ../../../login.php?next=cart.php");
    exit();
}

$cart = $_SESSION['cart'] ?? [];
if (!$cart) {
    $_SESSION['cart_message'] = "Your cart is empty.";
    header("Location: ../../../cart.php");
    exit();
}

mysqli_begin_transaction($connection);

try {
    $items = [];
    $total = 0.0;
    $selectProduct = mysqli_prepare(
        $connection,
        "SELECT id, name, price, `count` FROM products WHERE id = ? FOR UPDATE"
    );

    foreach ($cart as $productId => $quantity) {
        $productId = filter_var($productId, FILTER_VALIDATE_INT);
        $quantity = filter_var($quantity, FILTER_VALIDATE_INT);
        if (!$productId || !$quantity || $quantity < 1) {
            throw new RuntimeException("Your cart contains an invalid item.");
        }

        mysqli_stmt_bind_param($selectProduct, "i", $productId);
        mysqli_stmt_execute($selectProduct);
        $result = mysqli_stmt_get_result($selectProduct);
        $product = mysqli_fetch_assoc($result);

        if (!$product || $quantity > (int)$product['count']) {
            throw new RuntimeException("A product in your cart is no longer available in that quantity.");
        }

        $items[] = [
            'id' => (int)$product['id'],
            'name' => $product['name'],
            'price' => (float)$product['price'],
            'quantity' => $quantity,
        ];
        $total += (float)$product['price'] * $quantity;
    }
    mysqli_stmt_close($selectProduct);

    $userId = (int)$_SESSION['login']['id'];
    $orderStatement = mysqli_prepare($connection, "INSERT INTO orders (user_id, total) VALUES (?, ?)");
    mysqli_stmt_bind_param($orderStatement, "id", $userId, $total);
    mysqli_stmt_execute($orderStatement);
    $orderId = mysqli_insert_id($connection);
    mysqli_stmt_close($orderStatement);

    $itemStatement = mysqli_prepare(
        $connection,
        "INSERT INTO order_items (order_id, product_id, product_name, unit_price, quantity)
         VALUES (?, ?, ?, ?, ?)"
    );
    $stockStatement = mysqli_prepare(
        $connection,
        "UPDATE products SET `count` = `count` - ? WHERE id = ? AND `count` >= ?"
    );

    foreach ($items as $item) {
        $productId = $item['id'];
        $name = $item['name'];
        $price = $item['price'];
        $quantity = $item['quantity'];
        mysqli_stmt_bind_param($itemStatement, "iidsi", $orderId, $productId, $name, $price, $quantity);
        mysqli_stmt_execute($itemStatement);

        mysqli_stmt_bind_param($stockStatement, "iii", $quantity, $productId, $quantity);
        mysqli_stmt_execute($stockStatement);
        if (mysqli_stmt_affected_rows($stockStatement) !== 1) {
            throw new RuntimeException("A product in your cart is no longer available in that quantity.");
        }
    }

    mysqli_stmt_close($itemStatement);
    mysqli_stmt_close($stockStatement);
    mysqli_commit($connection);
    unset($_SESSION['cart']);
    $_SESSION['cart_message'] = "Your order was placed successfully.";
    header("Location: ../../../cart.php?ordered=1");
    exit();
} catch (RuntimeException $exception) {
    mysqli_rollback($connection);
    $_SESSION['cart_message'] = $exception->getMessage();
    header("Location: ../../../cart.php");
    exit();
} catch (mysqli_sql_exception $exception) {
    mysqli_rollback($connection);
    error_log($exception->getMessage());
    $_SESSION['cart_message'] = "We couldn't place your order. Please try again.";
    header("Location: ../../../cart.php");
    exit();
}
