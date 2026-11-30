<?php
$id =$_GET['id'];
require "DB/connection.php";
$query = "select * from users where id = $id";
$run = mysqli_query($connection , $query);
$user = mysqli_fetch_assoc($run);
extract($user);



?>


<main class="admin-content">
                <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
                    <div>
                        <h1 class="h5 mb-1"> Update User</h1>
                        <small class="text-muted">Static form to demonstrate how a user creation flow would look.</small>
                    </div>
                    <div class="d-flex flex-wrap gap-2 mt-2 mt-sm-0">
                        <button class="btn btn-outline-secondary btn-sm">
                            <i class="bi bi-arrow-counterclockwise me-1"></i> Reset (UI)
                        </button>
                    </div>
                </div>

                <div class="card admin-table-card">
                    <div class="card-body">
                        <form action="DB/users/update.php?id=<?= $id ?>" method="post">
                            <div class="row g-3">


                            <!-- name -->
                                <div class="col-md-6">
                                    <label for="userName" class="form-label">Full Name</label>
                                    <input type="text" name="name" value="<?= $name ?> " class="form-control" id="userName" placeholder="Jane Cooper">
                                </div>

                                <!-- email  -->
                                <div class="col-md-6">
                                    <label for="userEmail" class="form-label">Email</label>
                                    <input type="email" name="email" value="<?= $email ?>" class="form-control" id="userEmail" placeholder="jane.cooper@example.com">
                                </div>


                                <!-- role  -->

                                <div class="col-md-4">
                                    <label for="userRole" class="form-label">Role</label>
                                    <select id="userRole" name="role" class="form-select">
                                        <option value="user" <?= ($role == 'user')? "selected" : "" ?> >User</option>
                                       <?php if($_SESSION['login']['role']=="owner"){ ?>
                                        <option  value="admin" <?= ($role == 'admin')? "selected" : "" ?>>Admin</option>
                                        <option value="owner" <?= ($role == 'owner')? "selected" : "" ?>>Owner</option>
                                       <?php } ?>
                                     </select>
                                </div>


                                <!--  gender  -->
                                <div class="col-md-4">
                                    <label for="userStatus" class="form-label">Gender</label>
                                    <select id="userStatus" name="gender" class="form-select">
                                        <option value ="male" <?= ($gender == 'male')? "selected" : "" ?>>Male</option>
                                        <option value ="female" <?= ($gender == 'female')? "selected" : "" ?>>Female</option>
                                    </select>
                                </div>


                                <!-- phone -->
                                <div class="col-md-4">
                                    <label for="userPhone" class="form-label">Phone (optional)</label>
                                    <input type="tel" name="phone" value="<?= $phone ?>" class="form-control" id="userPhone" placeholder="+1 (000) 000-0000">
                                </div>


  
                            <hr class="my-4">


                            <div class="d-flex justify-content-end gap-2">
                                <button type="button" class="btn btn-outline-secondary">Cancel</button>
                                <button  class="btn btn-primary">Edit </button>
                            </div>
                        </form>
                    </div>
                </div>
            </main>