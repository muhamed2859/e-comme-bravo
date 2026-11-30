<?php

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}
require_once __DIR__ . '/../admin/DB/connection.php';

$cartItems = [];
$cartTotal = 0.0;
$cartCount = 0;
$cart = $_SESSION['cart'] ?? [];
if ($cart) {
    $cartStatement = mysqli_prepare($connection, "SELECT id, name, price, img FROM products WHERE id = ?");
    foreach ($cart as $productId => $quantity) {
        $productId = (int)$productId;
        $quantity = max(0, (int)$quantity);
        if ($productId < 1 || $quantity < 1) {
            continue;
        }
        mysqli_stmt_bind_param($cartStatement, "i", $productId);
        mysqli_stmt_execute($cartStatement);
        $cartResult = mysqli_stmt_get_result($cartStatement);
        $cartProduct = mysqli_fetch_assoc($cartResult);
        if ($cartProduct) {
            $cartProduct['quantity'] = $quantity;
            $cartItems[] = $cartProduct;
            $cartCount += $quantity;
            $cartTotal += (float)$cartProduct['price'] * $quantity;
        }
    }
    mysqli_stmt_close($cartStatement);
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bravo - Modern E-Commerce</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm fixed-top bravo-navbar">
        <div class="container">
            <a class="navbar-brand fw-bold text-primary" href="index.php">Bravo</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar" aria-controls="mainNavbar" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="mainNavbar">
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0 align-items-lg-center">
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="index.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="products.php">Products</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="categories.php">Categories</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="contact.php">Contact</a>
                    </li>
                    <li class="nav-item ms-lg-3 me-lg-2 bravo-cart-nav">
                        <div class="bravo-cart-dropdown">
                            <button class="nav-link position-relative bg-transparent border-0 bravo-cart-toggle" type="button" aria-label="Shopping cart preview">
                                <i class="bi bi-cart3 fs-5"></i>
                                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger"><?= $cartCount ?></span>
                            </button>
                            <div class="bravo-cart-menu shadow-sm">
                                <div class="bravo-cart-items">
                                    <?php if (!$cartItems) { ?>
                                        <p class="p-3 mb-0 text-muted small">Your cart is empty.</p>
                                    <?php } ?>
                                    <?php foreach ($cartItems as $cartItem) { ?>
                                        <div class="bravo-cart-item">
                                            <img src="admin/imges/<?= htmlspecialchars($cartItem['img'], ENT_QUOTES, 'UTF-8') ?>" alt="" class="bravo-cart-item-image">
                                            <div class="flex-grow-1">
                                                <div class="bravo-cart-item-name fw-semibold"><?= htmlspecialchars($cartItem['name'], ENT_QUOTES, 'UTF-8') ?></div>
                                                <div class="bravo-cart-item-meta">Price: $<?= number_format((float)$cartItem['price'], 2) ?></div>
                                                <div class="bravo-cart-item-meta">Qty: <?= (int)$cartItem['quantity'] ?></div>
                                            </div>
                                        </div>
                                    <?php } ?>
                                </div>
                                <div class="bravo-cart-footer border-top p-3">
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <span class="fw-semibold">Total</span>
                                        <span class="fw-bold text-primary">$<?= number_format($cartTotal, 2) ?></span>
                                    </div>
                                    <div class="d-grid gap-2">
                                        <a href="cart.php" class="btn btn-outline-primary btn-sm">View Cart</a>
                                        <a href="cart.php" class="btn btn-primary btn-sm">Checkout</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </li>
                    <li class="nav-item">
                      <?php  
                        if(! isset($_SESSION['login'])){
                        ?>
                      <a href="login.php" class="btn btn-outline-primary ms-lg-2">Login</a>
                     <?php } else { ?>
                     
                     <div class="d-flex align-item-center justify-content-center gap-2">
                         <p class="ms-lg-2 text-primary">Welcome <?= htmlspecialchars($_SESSION['login']['name'], ENT_QUOTES, 'UTF-8') ?></p>
                        </div>
                        <a href="admin/DB/auth2/logout.php" class="btn btn-outline-danger ms-lg-2">Logout</a>
                          <?php  } ?> 
                    </li>
                </ul>
            </div>
        </div>
    </nav>