<?php
session_start();
if(isset($_SESSION['login']) && $_SESSION['login']['role'] === 'user'){
    header("location:index.php");
    exit();
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Bravo</title>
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
                <div class="col-md-6 col-lg-4">
                    <div class="card shadow-sm border-0 auth-card">
                        <div class="card-body p-4">
                            <h1 class="h4 mb-1">Welcome back</h1>
                            <p class="text-muted small mb-4">Log in to continue shopping with Bravo.</p>
                            <form action="admin/DB/auth2/check.php" method="post">
                                <?php if (($_GET['next'] ?? '') === 'cart.php') { ?>
                                    <input type="hidden" name="next" value="cart.php">
                                <?php } ?>
                                <div class="mb-3">
                                      <?php if(isset($_SESSION['email'])) {?>
                                    <p style="color:red"><?= $_SESSION['email']?></p>
                                    <?php } unset($_SESSION['email']) ?>
                                    <label for="loginEmail" class="form-label">Email</label>
                                    <input type="email" name="email" class="form-control" id="loginEmail" placeholder="you@example.com">
                                </div>
                                <div class="mb-3">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <?php if(isset($_SESSION['password'])) { ?>
                                    <p style="color:red"><?= $_SESSION['password']?></p>
                                    <?php } unset($_SESSION['password']) ?>
                                        <label for="loginPassword" class="form-label mb-0">Password</label>
                                        <a href="#" class="small text-primary text-decoration-none">Forgot?</a>
                                    </div>
                                    <input type="password" name="password" class="form-control" id="loginPassword" placeholder="Enter your password">
                                </div>
                                <div class="mb-3 form-check">
                                    <input type="checkbox" class="form-check-input" id="rememberMe">
                                    <label class="form-check-label small" for="rememberMe">Remember me on this device</label>
                                </div>
                                <button type="submit" class="btn btn-primary w-100 mb-3">Login</button>
                            </form>
                            <p class="text-muted small mb-0 text-center">
                                Don’t have an account?
                                <a href="register.php" class="text-primary text-decoration-none">Create one</a>
                            </p>
                        </div>
                    </div>
                    <p class="text-center text-muted small mt-3 mb-0">
                        Looking for the admin panel?
                        <a href="admin/login.php" class="text-primary text-decoration-none">Admin Login</a>
                    </p>
                </div>
            </div>
        </div>
    </main>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/main.js"></script>
</body>
</html>


