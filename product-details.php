<?php

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
require_once "admin/DB/connection.php";
if (!$id) {
    http_response_code(404);
    exit("Product not found.");
}
$statement = mysqli_prepare(
    $connection,
    "SELECT p.*, c.name AS category_name FROM products p
     LEFT JOIN categories c ON c.id = p.category_id WHERE p.id = ?"
);
mysqli_stmt_bind_param($statement, "i", $id);
mysqli_stmt_execute($statement);
$result = mysqli_stmt_get_result($statement);
$product = mysqli_fetch_assoc($result);
mysqli_stmt_close($statement);
if (!$product) {
    http_response_code(404);
    exit("Product not found.");
}
include "layout/navbar.php";

?>

    <main class="page-content">
        <section class="py-4 border-bottom bg-light-subtle">
            <div class="container">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-2">
                        <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                        <li class="breadcrumb-item"><a href="products.php">Products</a></li>
                        <li class="breadcrumb-item active" aria-current="page"><?= htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8') ?></li>
                    </ol>
                </nav>
                <h1 class="h3 mb-0"><?= htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8') ?></h1>
            </div>
        </section>

        <section class="py-5">
            <div class="container">
                <div class="row g-4">
                    <div class="col-lg-6">
                        <div class="card shadow-sm border-0">
                            <div class="ratio ratio-4x3">
                                <img src="admin/imges/<?= htmlspecialchars($product['img'], ENT_QUOTES, 'UTF-8') ?>" class="rounded-3" alt="<?= htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8') ?>">
                            </div>
                        </div>
                        <div class="row g-3 mt-3">
                            <div class="col-4">
                                <div class="ratio ratio-4x3">
                                    <img src="https://images.unsplash.com/photo-1496181133206-80ce9b88a853?w=400&h=300&fit=crop" class="rounded-3 border" alt="Laptop angle">
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="ratio ratio-4x3">
                                    <img src="https://images.unsplash.com/photo-1496181133206-80ce9b88a853?w=400&h=300&fit=crop" class="rounded-3 border" alt="Desk setup">
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="ratio ratio-4x3">
                                    <img src="https://images.unsplash.com/photo-1556742049-0cfed4f6a45d?w=400&h=300&fit=crop" class="rounded-3 border" alt="Lifestyle">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <?php if (!empty($product['category_name'])) { ?>
                            <span class="badge bg-primary-subtle text-primary mb-2"><?= htmlspecialchars($product['category_name'], ENT_QUOTES, 'UTF-8') ?></span>
                        <?php } ?>
                        <h2 class="h4 mb-2"><?= htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8') ?></h2>
                        <p class="text-muted mb-3">
                            Designed for creators and professionals, the UltraSlim Pro balances aesthetics with performance in a lightweight chassis.
                        </p>
                        <div class="d-flex align-items-center mb-3">
                            <div class="me-3">
                                <span class="h4 text-primary mb-0">$<?= number_format((float)$product['price'], 2) ?></span>
                            </div>
                            <span class="<?= (int)$product['count'] > 0 ? 'text-success' : 'text-danger' ?> small">
                                <i class="bi bi-check-circle me-1"></i><?= (int)$product['count'] > 0 ? 'In Stock (' . (int)$product['count'] . ')' : 'Out of stock' ?>
                            </span>
                        </div>
                        <div class="mb-3">
                            <span class="text-warning small"><i class="bi bi-star-fill me-1"></i>4.8</span>
                            <span class="text-muted small ms-2">132 reviews</span>
                        </div>
                        <hr>
                        <ul class="list-unstyled small text-muted mb-4">
                            <li class="mb-1"><i class="bi bi-dot"></i> 13.3&quot; FHD edge-to-edge display</li>
                            <li class="mb-1"><i class="bi bi-dot"></i> 16GB DDR4 RAM, 1TB NVMe SSD</li>
                            <li class="mb-1"><i class="bi bi-dot"></i> Backlit keyboard &amp; precision trackpad</li>
                            <li><i class="bi bi-dot"></i> All-day battery life with fast charging</li>
                        </ul>

                        <form method="post" action="admin/DB/cart/add.php">
                            <input type="hidden" name="product_id" value="<?= (int)$product['id'] ?>">
                        <div class="d-flex align-items-center mb-4">
                            <div class="me-3">
                                <label class="form-label small fw-semibold mb-1">Quantity</label>
                                <div class="input-group quantity-group">
                                    <button class="btn btn-outline-secondary qty-minus" type="button"><i class="bi bi-dash"></i></button>
                                    <input type="number" name="quantity" class="form-control text-center qty-input" value="1" min="1" max="<?= (int)$product['count'] ?>" aria-label="Quantity" required>
                                    <button class="btn btn-outline-secondary qty-plus" type="button"><i class="bi bi-plus"></i></button>
                                </div>
                            </div>
                            <div>
                                <label class="form-label small fw-semibold mb-1">Variant</label>
                                <div class="btn-group" role="group">
                                    <button type="button" class="btn btn-outline-primary btn-sm active">16GB / 1TB</button>
                                    <button type="button" class="btn btn-outline-primary btn-sm">32GB / 1TB</button>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex flex-wrap gap-3 mb-4">
                            <button class="btn btn-primary btn-lg" type="submit" <?= (int)$product['count'] < 1 ? 'disabled' : '' ?>>
                                <i class="bi bi-cart-plus me-2"></i>Add to Cart
                            </button>
                            <button class="btn btn-outline-secondary btn-lg" type="button">
                                <i class="bi bi-heart me-2"></i>Add to Wishlist
                            </button>
                        </div>
                        </form>

                        <div class="p-3 bg-light rounded-3 small">
                            <div class="d-flex align-items-center mb-1">
                                <i class="bi bi-truck me-2 text-primary"></i>
                                <span class="fw-semibold">Free shipping</span>
                            </div>
                            <p class="mb-1 text-muted">Estimated delivery between <strong>3–5 business days</strong>.</p>
                            <p class="mb-0 text-muted"><i class="bi bi-arrow-repeat me-1"></i> 30-day hassle-free returns.</p>
                        </div>
                    </div>
                </div>

                <!-- Static related products -->
                <div class="mt-5">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h3 class="h5 mb-0">Related Products</h3>
                    </div>
                    <div class="row g-4">
                        <div class="col-12 col-sm-6 col-lg-3">
                            <div class="card product-card h-100">
                                <div class="ratio ratio-4x3">
                                    <img src="https://images.unsplash.com/photo-1517694712202-14dd9538aa97?w=800&h=600&fit=crop" class="card-img-top" alt="Keyboard">
                                </div>
                                <div class="card-body d-flex flex-column">
                                    <h5 class="card-title small-title">Wireless Keyboard</h5>
                                    <p class="card-text text-muted mb-2">Slim &amp; silent keys</p>
                                    <span class="fw-bold text-primary mb-3">$69.00</span>
                                    <a href="products.php" class="btn btn-outline-primary w-100 mt-auto">View Products</a>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-sm-6 col-lg-3">
                            <div class="card product-card h-100">
                                <div class="ratio ratio-4x3">
                                    <img src="https://images.unsplash.com/photo-1516035069371-29a1b244cc32?w=800&h=600&fit=crop" class="card-img-top" alt="Camera">
                                </div>
                                <div class="card-body d-flex flex-column">
                                    <h5 class="card-title small-title">Desk Webcam HD</h5>
                                    <p class="card-text text-muted mb-2">For video calls</p>
                                    <span class="fw-bold text-primary mb-3">$89.00</span>
                                    <a href="products.php" class="btn btn-outline-primary w-100 mt-auto">View Products</a>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-sm-6 col-lg-3">
                            <div class="card product-card h-100">
                                <div class="ratio ratio-4x3">
                                    <img src="https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=800&h=600&fit=crop" class="card-img-top" alt="Desk Chair">
                                </div>
                                <div class="card-body d-flex flex-column">
                                    <h5 class="card-title small-title">Bravo Desk Chair</h5>
                                    <p class="card-text text-muted mb-2">Ergonomic comfort</p>
                                    <span class="fw-bold text-primary mb-3">$219.00</span>
                                    <a href="products.php" class="btn btn-outline-primary w-100 mt-auto">View Products</a>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-sm-6 col-lg-3">
                            <div class="card product-card h-100">
                                <div class="ratio ratio-4x3">
                                    <img src="https://images.unsplash.com/photo-1553062407-98eeb64c6a62?w=800&h=600&fit=crop" class="card-img-top" alt="Tech Pouch">
                                </div>
                                <div class="card-body d-flex flex-column">
                                    <h5 class="card-title small-title">Tech Organizer Pouch</h5>
                                    <p class="card-text text-muted mb-2">Cables &amp; adapters</p>
                                    <span class="fw-bold text-primary mb-3">$39.00</span>
                                    <a href="products.php" class="btn btn-outline-primary w-100 mt-auto">View Products</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

     <?php
include "layout/footer.php";

?>

  