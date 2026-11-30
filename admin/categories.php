<?php
require_once "DB/connection.php";
include "layout/sidebar.php";

$query = "SELECT c.id, c.name, c.description, COUNT(p.id) AS product_count
          FROM categories c
          LEFT JOIN products p ON p.category_id = c.id
          GROUP BY c.id, c.name, c.description
          ORDER BY c.name";
$result = mysqli_query($connection, $query);
$categories = mysqli_fetch_all($result, MYSQLI_ASSOC);
?>
<main class="admin-content">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
        <div>
            <h1 class="h5 mb-1">Categories</h1>
            <small class="text-muted">Create categories and assign products to them.</small>
        </div>
    </div>

    <?php if (!empty($_SESSION['category_error'])) { ?>
        <div class="alert alert-danger"><?= htmlspecialchars($_SESSION['category_error'], ENT_QUOTES, 'UTF-8') ?></div>
        <?php unset($_SESSION['category_error']); ?>
    <?php } ?>

    <div class="card admin-table-card mb-4">
        <div class="card-body">
            <form action="DB/categories/insert.php" method="post">
                <div class="row g-3">
                    <div class="col-md-4">
                        <label for="categoryName" class="form-label">Category name</label>
                        <input type="text" name="name" class="form-control" id="categoryName" maxlength="120" required>
                    </div>
                    <div class="col-md-6">
                        <label for="categoryDescription" class="form-label">Description</label>
                        <input type="text" name="description" class="form-control" id="categoryDescription">
                    </div>
                    <div class="col-md-2 d-flex align-items-end">
                        <button class="btn btn-primary w-100" type="submit">Add Category</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="card admin-table-card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead class="table-light">
                        <tr><th>Category</th><th>Description</th><th>Products</th></tr>
                    </thead>
                    <tbody>
                    <?php foreach ($categories as $category) { ?>
                        <tr>
                            <td class="fw-semibold"><?= htmlspecialchars($category['name'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars($category['description'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= (int)$category['product_count'] ?></td>
                        </tr>
                    <?php } ?>
                    <?php if (!$categories) { ?>
                        <tr><td colspan="3" class="text-center text-muted py-4">No categories have been created yet.</td></tr>
                    <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</main>
<?php include "layout/footer.php"; ?>
