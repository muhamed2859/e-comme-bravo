            <main class="admin-content">
                <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
                    <div>
                        <h1 class="h5 mb-1">Create New User</h1>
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
                        <form action="DB/users/insert.php" method="post">
                            <div class="row g-3">


                            <!-- name -->
                                <div class="col-md-6">
                                    <?php if(isset($_SESSION['errors']['name'])){ ?>
                                    <p style="color:red;"><?= $_SESSION['errors']['name']?></p>
                                    <?php } ?>
                                    <label for="userName" class="form-label">Full Name</label>
                                    <input type="text" name="name" class="form-control" id="userName" placeholder="Jane Cooper">
                                </div>

                                <!-- email  -->
                                <div class="col-md-6">
                                     <?php if(isset($_SESSION['errors']['email'])){ ?>
                                    <p style="color:red;"><?= $_SESSION['errors']['email']?></p>
                                    <?php } ?>
                                    <label for="userEmail" class="form-label">Email</label>
                                    <input type="email" name="email" class="form-control" id="userEmail" placeholder="jane.cooper@example.com">
                                </div>


                                <!-- role  -->

                                <div class="col-md-4">
                                     <?php if(isset($_SESSION['errors']['role'])){ ?>
                                    <p style="color:red;"><?= $_SESSION['errors']['role']?></p>
                                    <?php } ?>
                                    <label for="userRole" class="form-label">Role</label>
                                    <select id="userRole" name="role" class="form-select">
                                        <option value="user" >User</option>
                                        <?php if($_SESSION['login']['role']=="owner"){ ?>
                                        <option value ="admin">Admin</option>
                                        <option value = "owner" >Owner</option>
                                         <?php }?>
                                    </select>
                                </div>


                                <!--  gender  -->
                                <div class="col-md-4">
                                     <?php if(isset($_SESSION['errors']['gender'])){ ?>
                                    <p style="color:red;"><?= $_SESSION['errors']['gender']?></p>
                                    <?php } ?>
                                    <label for="userStatus" class="form-label">Gender</label>
                                    <select id="userStatus" name="gender" class="form-select">
                                        <option value ="male" >Male</option>
                                        <option value ="female">Female</option>
                                    </select>
                                </div>


                                <!-- phone -->
                                <div class="col-md-4">
                                     <?php if(isset($_SESSION['errors']['phone'])){ ?>
                                    <p style="color:red;"><?= $_SESSION['errors']['phone']?></p>
                                    <?php } ?>
                                    <label for="userPhone" class="form-label">Phone (optional)</label>
                                    <input type="tel" name="phone" class="form-control" id="userPhone" placeholder="+1 (000) 000-0000">
                                </div>


                                <!-- password  -->
                                <div class="col-md-6">
                                     <?php if(isset($_SESSION['errors']['password'])){ ?>
                                    <p style="color:red;"><?= $_SESSION['errors']['password']?></p>
                                    <?php } ?>
                                    <label class="form-label">Password</label>
                                    <div class="form-check">
                                        <input type="password" name="password" class="form-control" id="userPassword" placeholder="Create a password">
                                    </div>
                                </div>


                                <!-- confirm -->
                                <div class="col-md-6">
                                     <?php if(isset($_SESSION['errors']['confirm'])){ ?>
                                    <p style="color:red;"><?= $_SESSION['errors']['confirm']?></p>
                                    <?php
                                    
                                    unset($_SESSION['errors']);
                                    } ?>
                                    <label class="form-label">Confirm Password</label>
                                    <input type="password" name="confirm" class="form-control" id="userPasswordConfirm" placeholder="Re-enter password">
                                </div>
                            </div>
                            <hr class="my-4">


                            <div class="d-flex justify-content-end gap-2">
                                <button type="button" class="btn btn-outline-secondary">Cancel</button>
                                <button  class="btn btn-primary">Save (UI only)</button>
                            </div>
                        </form>
                    </div>
                </div>
            </main>