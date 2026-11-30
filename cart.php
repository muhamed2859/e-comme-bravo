<?php
session_start();
require_once "admin/DB/connection.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $productId = filter_input(INPUT_POST, 'product_id', FILTER_VALIDATE_INT);

    if ($action === 'remove' && $productId) {
        unset($_SESSION['cart'][$productId]);
    } elseif ($action === 'update' && isset($_POST['quantity']) && is_array($_POST['quantity'])) {
        $newCart = [];
        $statement = mysqli_prepare($connection, "SELECT `count` FROM products WHERE id = ?");
        foreach ($_POST['quantity'] as $id => $quantity) {
            $id = filter_var($id, FILTER_VALIDATE_INT);
            $quantity = filter_var($quantity, FILTER_VALIDATE_INT);
            if (!$id || !$quantity || $quantity < 1) {
                continue;
            }

            mysqli_stmt_bind_param($statement, "i", $id);
            mysqli_stmt_execute($statement);
            $result = mysqli_stmt_get_result($statement);
            $product = mysqli_fetch_assoc($result);
            if ($product && $quantity <= (int)$product['count']) {
                $newCart[$id] = $quantity;
            } else {
                $_SESSION['cart_message'] = "One or more quantities exceeded available stock.";
                $newCart = $_SESSION['cart'] ?? [];
                break;
            }
        }
        mysqli_stmt_close($statement);
        $_SESSION['cart'] = $newCart;
    }

    header("Location: cart.php");
    exit();
}

$cart = $_SESSION['cart'] ?? [];
$items = [];
$total = 0.0;
$statement = mysqli_prepare($connection, "SELECT id, name, price, `count`, img FROM products WHERE id = ?");
foreach ($cart as $id => $quantity) {
    $id = (int)$id;
    $quantity = (int)$quantity;
    mysqli_stmt_bind_param($statement, "i", $id);
    mysqli_stmt_execute($statement);
    $result = mysqli_stmt_get_result($statement);
    $product = mysqli_fetch_assoc($result);
    if (!$product) {
        unset($_SESSION['cart'][$id]);
        continue;
    }
    $product['quantity'] = $quantity;
    $items[] = $product;
    $total += (float)$product['price'] * $quantity;
}
mysqli_stmt_close($statement);

include "layout/navbar.php";
?>
<main class="page-content py-5">
    <div class="container">
        <h1 class="h3 mb-4">Your Cart</h1>
        <?php if (!empty($_SESSION['cart_message'])) { ?>
            <div class="alert alert-info"><?= htmlspecialchars($_SESSION['cart_message'], ENT_QUOTES, 'UTF-8') ?></div>
            <?php unset($_SESSION['cart_message']); ?>
        <?php } ?>
        <?php if (!$items) { ?>
            <p class="text-muted">Your cart is empty.</p>
            <a class="btn btn-primary" href="products.php">Browse products</a>
        <?php } else { ?>
            <form method="post" action="cart.php">
                <input type="hidden" name="action" value="update">
                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead><tr><th>Product</th><th>Price</th><th>Quantity</th><th>Subtotal</th><th></th></tr></thead>
                        <tbody>
                        <?php foreach ($items as $item) { ?>
                            <tr>
                                <td>
                                    <img src="admin/imges/<?= htmlspecialchars($item['img'], ENT_QUOTES, 'UTF-8') ?>" width="56" height="56" class="rounded object-fit-cover me-2" alt="">
                                    <?= htmlspecialchars($item['name'], ENT_QUOTES, 'UTF-8') ?>
                                </td>
                                <td>$<?= number_format((float)$item['price'], 2) ?></td>
                                <td><input class="form-control" type="number" min="1" max="<?= (int)$item['count'] ?>" name="quantity[<?= (int)$item['id'] ?>]" value="<?= (int)$item['quantity'] ?>" style="max-width: 90px"></td>
                                <td>$<?= number_format((float)$item['price'] * (int)$item['quantity'], 2) ?></td>
                                <td>
                                    <button class="btn btn-sm btn-outline-danger" type="submit" form="remove-<?= (int)$item['id'] ?>">Remove</button>
                                </td>
                            </tr>
                        <?php } ?>
                        </tbody>
                    </table>
                </div>
                <div class="d-flex justify-content-between align-items-center">
                    <button class="btn btn-outline-primary" type="submit">Update Cart</button>
                    <strong>Total: $<?= number_format($total, 2) ?></strong>
                </div>
            </form>
            <?php foreach ($items as $item) { ?>
                <form id="remove-<?= (int)$item['id'] ?>" method="post" action="cart.php">
                    <input type="hidden" name="action" value="remove">
                    <input type="hidden" name="product_id" value="<?= (int)$item['id'] ?>">
                </form>
            <?php } ?>
            <div class="text-end mt-3">
                <form method="post" action="admin/DB/orders/checkout.php">
                    <button class="btn btn-primary" type="submit">Place Order</button>
                </form>
            </div>
        <?php } ?>
    </div>
</main>
<?php include "layout/footer.php"; ?>
