<?php
require_once "admin/DB/connection.php";

$page = max(1, (int)($_GET['page'] ?? 1));
$categoryId = filter_input(INPUT_GET, 'category', FILTER_VALIDATE_INT) ?: 0;
$limit = 8;
$categoriesResult = mysqli_query($connection, "SELECT id, name FROM categories ORDER BY name");
$categories = mysqli_fetch_all($categoriesResult, MYSQLI_ASSOC);

if ($categoryId) {
    $countStatement = mysqli_prepare($connection, "SELECT COUNT(*) AS product_count FROM products WHERE category_id = ?");
    mysqli_stmt_bind_param($countStatement, "i", $categoryId);
    mysqli_stmt_execute($countStatement);
    $countResult = mysqli_stmt_get_result($countStatement);
    $productCount = (int)mysqli_fetch_assoc($countResult)['product_count'];
    mysqli_stmt_close($countStatement);
} else {
    $countResult = mysqli_query($connection, "SELECT COUNT(*) AS product_count FROM products");
    $productCount = (int)mysqli_fetch_assoc($countResult)['product_count'];
}

$numberOfPages = max(1, (int)ceil($productCount / $limit));
if ($page > $numberOfPages) {
    $target = "products.php?page=" . $numberOfPages . ($categoryId ? "&category=" . $categoryId : "");
    header("Location: " . $target);
    exit();
}

$offset = ($page - 1) * $limit;
if ($categoryId) {
    $statement = mysqli_prepare(
        $connection,
        "SELECT p.*, c.name AS category_name FROM products p
         LEFT JOIN categories c ON c.id = p.category_id
         WHERE p.category_id = ? ORDER BY p.id DESC LIMIT ? OFFSET ?"
    );
    mysqli_stmt_bind_param($statement, "iii", $categoryId, $limit, $offset);
} else {
    $statement = mysqli_prepare(
        $connection,
        "SELECT p.*, c.name AS category_name FROM products p
         LEFT JOIN categories c ON c.id = p.category_id
         ORDER BY p.id DESC LIMIT ? OFFSET ?"
    );
    mysqli_stmt_bind_param($statement, "ii", $limit, $offset);
}
mysqli_stmt_execute($statement);
$productsResult = mysqli_stmt_get_result($statement);
$products = mysqli_fetch_all($productsResult, MYSQLI_ASSOC);
mysqli_stmt_close($statement);

include "layout/navbar.php";

?>

    <main class="page-content">
        <section class="py-5 border-bottom bg-light-subtle">
            <div class="container">
                <div class="d-flex flex-wrap justify-content-between align-items-center">
                    <div>
                        <h1 class="h3 mb-1">All Products</h1>
                        <p class="text-muted mb-0">Browse our curated selection of premium products.</p>
                    </div>
                    <div class="mt-3 mt-sm-0">
                        <span class="badge bg-primary-subtle text-primary"><?= $productCount ?> products</span>
                    </div>
                </div>
            </div>
        </section>

        <section class="py-5">
            <div class="container">
                <div class="row mb-4 g-3 align-items-center">
                    <div class="col-md-4">
                        <div class="input-group">
                            <span class="input-group-text bg-white border-end-0"><i class="bi bi-search"></i></span>
                            <input type="text" class="form-control border-start-0" placeholder="Search products (UI only)">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <form method="get" action="products.php">
                            <select class="form-select" name="category" onchange="this.form.submit()">
                                <option value="">All Categories</option>
                                <?php foreach ($categories as $category) { ?>
                                    <option value="<?= (int)$category['id'] ?>" <?= $categoryId === (int)$category['id'] ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($category['name'], ENT_QUOTES, 'UTF-8') ?>
                                    </option>
                                <?php } ?>
                            </select>
                        </form>
                    </div>
                </div>

                <div class="row g-4">
                    <?php foreach($products as $key => $value ){ ?>
                    <div class="col-12 col-sm-6 col-lg-3">
                        <div class="card product-card h-100">
                            <div class="ratio ratio-4x3">
                                <img src="admin/imges/<?=htmlspecialchars($value['img'], ENT_QUOTES, 'UTF-8')?>" class="card-img-top" alt="<?=htmlspecialchars($value['name'], ENT_QUOTES, 'UTF-8')?>">
                            </div>
                            <div class="card-body d-flex flex-column">
                                <?php if (!empty($value['category_name'])) { ?>
                                    <span class="badge bg-primary-subtle text-primary mb-2"><?= htmlspecialchars($value['category_name'], ENT_QUOTES, 'UTF-8') ?></span>
                                <?php } ?>
                                <h5 class="card-title small-title"><?= htmlspecialchars($value['name'], ENT_QUOTES, 'UTF-8') ?></h5>
                                <p class="card-text text-muted mb-2">16GB RAM • 1TB SSD</p>
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <span class="fw-bold text-primary">$<?= number_format((float)$value['price'], 2) ?></span>
                                    <span class="text-warning small"><i class="bi bi-star-fill me-1"></i>4.8</span>
                                </div>
                                <a href="product-details.php?id=<?=$value['id']?>" class="btn btn-outline-primary w-100 mt-auto">View Details</a>
                            </div>
                        </div>
                    </div>
                      <?php } ?>
                </div>

 <nav class="mt-4 d-flex justify-content-center mt-3" aria-label="Page navigation">
                    <ul class="pagination">
    <li class="page-item  <?= ($page == 1)?"disabled":"" ?>">
    <a class="page-link" href="products.php?page=<?= $page - 1 ?><?= $categoryId ? '&category=' . $categoryId : '' ?>">Previous</a>
    </li>

    <?php for($x = $page - 2 ; $x <= $page + 2 ; $x++){
        
        if($x <= $numberOfPages && $x > 0){

        
        ?>
    <li class="page-item <?= $x === $page ? 'active' : '' ?>"><a class="page-link" href="products.php?page=<?= $x ?><?= $categoryId ? '&category=' . $categoryId : '' ?>"><?= $x ?></a></li>
     <?php } } ?>
   
    
    <li class="page-item <?= ($page == $numberOfPages)?"disabled":""?>"> <a class="page-link" href="products.php?page=<?= $page + 1 ?><?= $categoryId ? '&category=' . $categoryId : '' ?>">Next</a></li>
  </ul>
 </nav>
            </div>
        </section>
    </main>


    <?php
include "layout/footer.php";

?>

    
 
