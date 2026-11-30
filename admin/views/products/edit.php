  <?php
$id =$_GET['id'];
require "DB/connection.php";
$query = "select * from products where id = $id";
$run = mysqli_query($connection , $query);
$products = mysqli_fetch_assoc($run);
extract($products);
$categoryResult = mysqli_query($connection, "SELECT id, name FROM categories ORDER BY name");
$categories = mysqli_fetch_all($categoryResult, MYSQLI_ASSOC);


?>


<main class="admin-content">
                <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
                    <div>
                        <h1 class="h5 mb-1"> Update User</h1>
                        <small class="text-muted">Update product details and category.</small>
                    </div>
                    <div class="d-flex flex-wrap gap-2 mt-2 mt-sm-0">
                        <button class="btn btn-outline-secondary btn-sm">
                            <i class="bi bi-arrow-counterclockwise me-1"></i> Reset (UI)
                        </button>
                    </div>
                </div>

                <div class="card admin-table-card">
                    <div class="card-body">
                           <form action="DB/products/update.php?id=<?= $id ?>" method="post" enctype="multipart/form-data">
                            <div class="row g-3">


                            <!-- name -->
                                <div class="col-md-6">
                                    <label for="userName" class="form-label">Product Name</label>
                                    <input type="text" name="name" value="<?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8') ?>" class="form-control" id="userName" placeholder="Product Name">
                                </div>

                                <div class="col-md-6">
                                    <label for="categoryId" class="form-label">Category</label>
                                    <?php if(isset($_SESSION['errors']['category_id'])) { ?>
                                        <p style="color:red;"><?= htmlspecialchars($_SESSION['errors']['category_id'], ENT_QUOTES, 'UTF-8') ?></p>
                                    <?php } ?>
                                    <select name="category_id" class="form-select" id="categoryId" required>
                                        <option value="">Choose a category</option>
                                        <?php foreach ($categories as $category) { ?>
                                            <option value="<?= (int)$category['id'] ?>" <?= (int)$category['id'] === (int)$category_id ? 'selected' : '' ?>>
                                                <?= htmlspecialchars($category['name'], ENT_QUOTES, 'UTF-8') ?>
                                            </option>
                                        <?php } ?>
                                    </select>
                                </div>

                                <!-- price  -->
                                <div class="col-md-6">
                                    <label for="price" class="form-label">Product Price</label>
                                    <input type="number" name="price" value="<?= $price ?>" class="form-control" id="price" placeholder="Product Price">
                                </div>



                                                                <!-- Sale  -->
                                <div class="col-md-6">
                                    <label for="Sale" class="form-label">Product Sale</label>
                                    <input type="number" name="sale" value="<?= $sale ?>" class="form-control" id="Sale" placeholder="Product Sale">
                                </div>



                                                                <!-- Count  -->
                                <div class="col-md-6">
                                    <label for="Count" class="form-label">Product Count</label>
                                    <input type="number" name="count" value="<?= $count ?>" class="form-control" id="Count" placeholder="Product Count">
                                </div>




    

                                <!-- phone -->
                                <div class="col-md-4">
                                    <label for="image" class="form-label">Image (Images)</label>
                                    <input type="file" name="img" class="form-control" id="image">
                                </div>
                            
                            </div>
                            <hr class="my-4">


                            <div class="d-flex justify-content-end gap-2">
                                <button type="button" class="btn btn-outline-secondary">Cancel</button>
                                <button  class="btn btn-primary">Edit</button>
                            </div>
                        </form>
                    </div>
                </div>
            </main> 