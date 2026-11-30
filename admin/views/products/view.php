 <?php
require "DB/connection.php";
$query = "select p.*, c.name as category_name from products p left join categories c on c.id = p.category_id";
$run = mysqli_query($connection , $query);
$products = mysqli_fetch_all($run , MYSQLI_ASSOC);


?>
 
 
 
 
 
 
 
 <main class="admin-content">
                <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
                    <div>
                        <h1 class="h5 mb-1">Product</h1>
                        <small class="text-muted">Manage how products are grouped in the storefront.</small>
                    </div>
                    <div class="d-flex flex-wrap gap-2 mt-2 mt-sm-0">
                        <button class="btn btn-outline-secondary btn-sm">
                            <i class="bi bi-arrow-repeat me-1"></i> Refresh (UI)
                        </button>
                        <a href="?products=add" class="btn btn-primary btn-sm">
                            <i class="bi bi-plus-lg me-1"></i> Add Product
                        </a>
                    </div>
                </div>

                <div class="card admin-table-card">
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th scope="col">Image</th>
                                        <th scope="col">Name</th>
                                        <th scope="col">Category</th>
                                        <th scope="col">Price</th>
                                        <th scope="col">Sale</th>
                                        <th scope="col">Count</th>
                                        <th scope="col" class="text-end">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach($products as $key => $value){ ?>
                                    <tr>
                                        <td>
                                            <div class="fw-semibold small">
                                                <img width="60px" src="imges/<?=htmlspecialchars($value['img'], ENT_QUOTES, 'UTF-8')?>" alt="">
                                            </div>
                                        </td>
                                        <td><?= htmlspecialchars($value['name'], ENT_QUOTES, 'UTF-8') ?></td>
                                        <td><?= htmlspecialchars($value['category_name'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
                                        <td><?= $value['price']?></td>
                                        <td><span class="badge badge-soft-success"><?= $value['sale']?></span></td>
                                        <td><span class="badge badge-soft-success"><?= $value['count']?></span></td>
                                        <td class="text-end">
                                            <a href="?products=edit&id=<?= $value['id']?>" class="btn btn-sm btn-outline-secondary me-1">Edit</a>
                                            <a href="DB/products/delete.php?id=<?=$value['id']?>" class="btn btn-sm btn-outline-danger">Delete</a>
                                        </td>
                                    </tr>
                                    <?php }?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="card-footer small d-flex justify-content-between">
                        <span><?= count($products) ?> products shown.</span>
                        <a href="categories.php" class="text-decoration-none">Manage categories</a>
                    </div>
                </div>
            </main>