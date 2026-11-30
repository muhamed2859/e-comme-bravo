<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Bravo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="auth-body">
    <nav class="navbar navbar-light bg-transparent">
        <div class="container">
            <a class="navbar-brand fw-bold text-primary" href="index.php">Bravo</a>
        </div>
    </nav>

    <main class="auth-wrapper">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-7 col-lg-5">
                    <div class="card shadow-sm border-0 auth-card">
                        <div class="card-body p-4">
                            <h1 class="h4 mb-1">Create your account</h1>
                            <p class="text-muted small mb-4">Create an account to start shopping with Bravo.</p>
                            <form action="admin/DB/auth2/register.php" method="post">
                                <div class="row g-3">
                                    <div class="col-12">
                                        <?php if(isset($_SESSION['errors']['name'])){ ?>
                                    <p style="color:red;"><?= $_SESSION['errors']['name']?></p>
                                    <?php } ?>
                                        <label for="registerName" class="form-label">Full Name</label>
                                        <input type="text" name="name" class="form-control" id="registerName" placeholder="Jane Doe">
                                    </div>
                                    <div class="col-12">
                                        <?php if(isset($_SESSION['errors']['email'])){ ?>
                                    <p style="color:red;"><?= $_SESSION['errors']['email']?></p>
                                    <?php } ?>
                                        <label for="registerEmail" class="form-label">Email</label>
                                        <input type="email" name="email" class="form-control" id="registerEmail" placeholder="you@example.com">
                                    </div>
                                    <div class="col-12">
                                           <?php if(isset($_SESSION['errors']['password'])){ ?>
                                    <p style="color:red;"><?= $_SESSION['errors']['password']?></p>
                                    <?php } ?>
                                        <label for="registerPassword" class="form-label">Password</label>
                                        <input type="password" name="password" class="form-control" id="registerPassword" placeholder="Create a password">
                                    </div>
                                    <div class="col-12">
                                         <?php if(isset($_SESSION['errors']['confirm'])){ ?>
                                    <p style="color:red;"><?= $_SESSION['errors']['confirm']?></p>
                                    <?php } ?>
                                        <label for="registerConfirmPassword" class="form-label">Confirm Password</label>
                                        <input type="password" name="confirm" class="form-control" id="registerConfirmPassword" placeholder="Re-enter your password">
                                    </div>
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
                                 <div class="col-md-4">
                                     <?php if(isset($_SESSION['errors']['phone'])){ ?>
                                    <p style="color:red;"><?= $_SESSION['errors']['phone']?></p>
                                    <?php } ?>
                                    <label for="userPhone" class="form-label">Phone (optional)</label>
                                    <input type="tel" name="phone" class="form-control" id="userPhone" placeholder="01xxxxxxxxx">
                                </div>
                                </div>
                                <div class="form-check mt-3 mb-3">
                                    <input class="form-check-input" type="checkbox" value="" id="termsCheck">
                                    <label class="form-check-label small" for="termsCheck">
                                        I agree to Bravo's terms and privacy policy.
                                    </label>
                                </div>
                                <button type="submit" class="btn btn-primary w-100 mb-3">Register</button>
                            </form>
                            <?php unset($_SESSION['errors']); ?>
                            <p class="text-muted small mb-0 text-center">
                                Already have an account?
                                <a href="login.php" class="text-primary text-decoration-none">Login</a>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/main.js"></script>
</body>
</html>


