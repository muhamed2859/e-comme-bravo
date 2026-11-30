<?php
require_once "admin/DB/connection.php";

$query = "SELECT c.id, c.name, c.description, COUNT(p.id) AS product_count,
                 (SELECT img FROM products WHERE category_id = c.id ORDER BY id DESC LIMIT 1) AS image
          FROM categories c
          LEFT JOIN products p ON p.category_id = c.id
          GROUP BY c.id, c.name, c.description
          ORDER BY c.name";
$result = mysqli_query($connection, $query);
$categories = mysqli_fetch_all($result, MYSQLI_ASSOC);

include "layout/navbar.php";
?>
<main class="page-content">
    <section class="py-4 border-bottom bg-light-subtle">
        <div class="container">
            <h1 class="h3 mb-1">Shop by Category</h1>
            <p class="text-muted mb-0">Explore products grouped by category.</p>
        </div>
    </section>
    <section class="py-5">
        <div class="container">
            <?php if (!$categories) { ?>
                <p class="text-muted">No categories have been added yet.</p>
            <?php } else { ?>
                <div class="row g-4">
                    <?php foreach ($categories as $category) { ?>
                        <div class="col-12 col-md-6 col-lg-4">
                            <div class="card category-card h-100">
                                <?php if ($category['image']) { ?>
                                    <div class="ratio ratio-4x3 rounded-3 overflow-hidden">
                                        <img src="admin/imges/<?= htmlspecialchars($category['image'], ENT_QUOTES, 'UTF-8') ?>" class="w-100 h-100 object-fit-cover" alt="">
                                    </div>
                                <?php } ?>
                                <div class="card-body d-flex flex-column">
                                    <h2 class="h5 card-title"><?= htmlspecialchars($category['name'], ENT_QUOTES, 'UTF-8') ?></h2>
                                    <p class="card-text text-muted small mb-3"><?= htmlspecialchars($category['description'], ENT_QUOTES, 'UTF-8') ?></p>
                                    <p class="small text-muted"><?= (int)$category['product_count'] ?> products</p>
                                    <a href="products.php?category=<?= (int)$category['id'] ?>" class="btn btn-outline-primary btn-sm mt-auto">View Products</a>
                                </div>
                            </div>
                        </div>
                    <?php } ?>
                </div>
            <?php } ?>
        </div>
    </section>
</main>
<?php include "layout/footer.php"; ?>
