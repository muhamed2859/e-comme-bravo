
<?php
session_start();
if(isset($_SESSION['login']) && in_array($_SESSION['login']['role'] ?? '', ['admin', 'owner'], true)){
    header("location:dashboard.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - Bravo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="../css/style.css">
</head>
<body class="auth-body">
    <!-- Simple top brand bar -->
    <nav class="navbar navbar-dark bg-transparent">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="../index.php">
                <span class="fw-bold text-primary">Bravo</span>
                <span class="badge bg-primary-subtle text-primary ms-2">Admin</span>
            </a>
        </div>
    </nav>

    <main class="auth-wrapper">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-6 col-lg-4">
                    <div class="card shadow-sm border-0 auth-card">
                        <div class="card-body p-4">
                            <div class="d-flex align-items-center mb-3">
                                <div class="rounded-circle bg-primary-subtle text-primary d-flex align-items-center justify-content-center me-2" style="width: 36px; height: 36px;">
                                    <i class="bi bi-shield-lock"></i>
                                </div>
                                <div>
                                    <h1 class="h5 mb-0">Admin Console</h1>
                                    <small class="text-muted">Admin and owner access</small>
                                </div>
                            </div>


                            <form action="DB/auth/check.php" method="post">
                                <?php if(isset($_SESSION['admin_error'])) { ?>
                                    <p class="text-danger"><?= htmlspecialchars($_SESSION['admin_error'], ENT_QUOTES, 'UTF-8') ?></p>
                                    <?php unset($_SESSION['admin_error']); ?>
                                <?php } ?>
                                <div class="mb-3">
                                    <?php if(isset($_SESSION['email'])) {?>
                                    <p style="color:red"><?= $_SESSION['email']?></p>
                                    <?php } unset($_SESSION['email']) ?>
                                    <label for="adminEmail" class="form-label">Email</label>
                                    <input type="email" name="email" class="form-control" id="adminEmail" placeholder="admin@bravo.com">
                                </div>
                                <div class="mb-3">
                                    <?php if(isset($_SESSION['password'])) { ?>
                                    <p style="color:red"><?= $_SESSION['password']?></p>
                                    <?php } unset($_SESSION['password']) ?>
                                    <label for="adminPassword" class="form-label">Password</label>
                                    <input type="password" name="password" class="form-control" id="adminPassword" placeholder="Enter your password">
                                </div>
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="adminRemember">
                                        <label class="form-check-label small" for="adminRemember">
                                            Remember this device
                                        </label>
                                    </div>
                                    <a href="#" class="small text-primary text-decoration-none">Need help?</a>
                                </div>
                                <button class="btn btn-primary w-100 mb-2">Login to Dashboard</button>
                            </form>
                            <p class="text-muted small mb-0 text-center">
                                This admin login is a visual prototype only.
                            </p>
                        </div>
                    </div>
                    <p class="text-center text-muted small mt-3 mb-0">
                        Back to storefront?
                        <a href="../index.html" class="text-primary text-decoration-none">Go to Bravo</a>
                    </p>
                </div>
            </div>
        </div>
    </main>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../js/main.js"></script>
</body>
</html>


