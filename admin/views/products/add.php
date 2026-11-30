<?php
require_once "DB/connection.php";
$categoryResult = mysqli_query($connection, "SELECT id, name FROM categories ORDER BY name");
$categories = mysqli_fetch_all($categoryResult, MYSQLI_ASSOC);
?>
   <main class="admin-content">

                <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
                    <div>
                        <h1 class="h5 mb-1">Add New Product</h1>
                        <small class="text-muted">Save a product and assign it to a category.</small>
                    </div>
                    <div class="d-flex flex-wrap gap-2 mt-2 mt-sm-0">
                        <button class="btn btn-outline-secondary btn-sm">
                            <i class="bi bi-arrow-counterclockwise me-1"></i> Reset (UI)
                        </button>
                    </div>
                </div>

                <div class="card admin-table-card">
                    <div class="card-body">
                        <form action="DB/products/insert.php" method="post" enctype="multipart/form-data">
                            <div class="row g-3">


                            <!-- name -->
                                <div class="col-md-6">
                                     <?php if(isset($_SESSION['errors']['name'])){ ?>
                                    <p style="color:red;"><?= $_SESSION['errors']['name']?></p>
                                    <?php } ?>
                                    <label for="userName" class="form-label">Product Name</label>
                                    <input type="text" name="name" class="form-control" id="userName" placeholder="Product Name">
                                </div>

                                <div class="col-md-6">
                                    <label for="categoryId" class="form-label">Category</label>
                                    <?php if(isset($_SESSION['errors']['category_id'])) { ?>
                                        <p style="color:red;"><?= htmlspecialchars($_SESSION['errors']['category_id'], ENT_QUOTES, 'UTF-8') ?></p>
                                    <?php } ?>
                                    <select name="category_id" class="form-select" id="categoryId" required>
                                        <option value="">Choose a category</option>
                                        <?php foreach ($categories as $category) { ?>
                                            <option value="<?= (int)$category['id'] ?>"><?= htmlspecialchars($category['name'], ENT_QUOTES, 'UTF-8') ?></option>
                                        <?php } ?>
                                    </select>
                                    <?php if (!$categories) { ?>
                                        <small class="text-muted">Create a category before adding products. <a href="categories.php">Manage categories</a></small>
                                    <?php } ?>
                                </div>
                                <?php if(isset($_SESSION['errors']['database'])) { ?>
                                    <p style="color:red;"><?= htmlspecialchars($_SESSION['errors']['database'], ENT_QUOTES, 'UTF-8') ?></p>
                                <?php } ?>

                                <!-- price  -->
                                <div class="col-md-6">
                                     <?php if(isset($_SESSION['errors']['price'])){ ?>
                                    <p style="color:red;"><?= $_SESSION['errors']['price']?></p>
                                    <?php } ?>
                                    <label for="price" class="form-label">Product Price</label>
                                    <input type="number" name="price" class="form-control" id="price" placeholder="Product Price">
                                </div>



                                                                <!-- Sale  -->
                                <div class="col-md-6">
                                     <?php if(isset($_SESSION['errors']['sale'])){ ?>
                                    <p style="color:red;"><?= $_SESSION['errors']['sale']?></p>
                                    <?php } ?>
                                    <label for="Sale" class="form-label">Product Sale</label>
                                    <input type="number" name="sale" class="form-control" id="Sale" placeholder="Product Sale">
                                </div>



                                                                <!-- Count  -->
                                <div class="col-md-6">
                                    
                                    <?php if(isset($_SESSION['errors']['count'])){ ?>
                                    <p style="color:red;"><?= $_SESSION['errors']['count']?></p>
                                    <?php } ?>
                                    <label for="Count" class="form-label">Product Count</label>
                                    <input type="number" name="count" class="form-control" id="Count" placeholder="Product Count">
                                </div>




    

                                <!-- phone -->
                                <div class="col-md-4">
                                    <?php if(isset($_SESSION['errors']['img'])){ ?>
                                    <p style="color:red;"><?= $_SESSION['errors']['img']?></p>
                                    <?php } ?>
                                    <label for="image" class="form-label">Image (Images)</label>
                                    <input type="file" name="img" class="form-control" id="image" >
                                </div>
                            
                            </div>
                            <hr class="my-4">


                            <div class="d-flex justify-content-end gap-2">
                                <button type="button" class="btn btn-outline-secondary">Cancel</button>
                                <button class="btn btn-primary" <?= !$categories ? 'disabled' : '' ?>>Save Product</button>
                            </div>
                        </form>
                        <?php unset($_SESSION['errors']); ?>
                    </div>
                </div>
            </main>