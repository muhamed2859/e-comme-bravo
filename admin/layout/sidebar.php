<?php
require_once __DIR__ . '/../DB/auth/guard.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Users Management - Bravo Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="../css/style.css">
</head>
<body class="admin-body">
    <div class="admin-layout">
        <aside class="admin-sidebar">
            <div class="admin-sidebar-header d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center">
                    <span class="text-primary fw-bold brand-text">Bravo</span>
                    <span class="badge bg-primary-subtle text-primary ms-2 brand-text"><?=$_SESSION['login']['role']?></span>
                </div>
            </div>
            <ul class="admin-menu">
                <li>
                    <a href="dashboard.php">
                        <i class="bi bi-speedometer2"></i>
                        <span>Dashboard</span>
                    </a>
                </li>
                <li>
                    <a href="products.php">
                        <i class="bi bi-box-seam"></i>
                        <span>Products</span>
                    </a>
                </li>
                <li>
                    <a href="categories.php">
                        <i class="bi bi-grid"></i>
                        <span>Categories</span>
                    </a>
                </li>
                <li>
                    <a href="orders.php">
                        <i class="bi bi-receipt"></i>
                        <span>Orders</span>
                    </a>
                </li>
                <li>
                    <a href="users.php" >
                        <i class="bi bi-people"></i>
                        <span>Users</span>
                    </a>
                </li>
                <li>
                    <a href="DB/auth/logout.php">
                        <i class="bi bi-box-arrow-left"></i>
                        <span>Logout</span>
                    </a>
                </li>
            </ul>
            <div class="admin-sidebar-footer">
                <span>User roles &amp; status are static examples.</span>
            </div>
        </aside>



                <div class="admin-main">
            <header class="admin-topbar d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div class="d-flex align-items-center gap-2">
                    <button class="btn btn-sm btn-outline-secondary admin-sidebar-toggle" type="button" aria-label="Toggle sidebar">
                        <i class="bi bi-layout-sidebar-inset"></i>
                    </button>
                    <div class="input-group d-none d-md-flex" style="max-width: 280px;">
                        <span class="input-group-text bg-white border-end-0"><i class="bi bi-search text-muted"></i></span>
                        <input type="text" class="form-control border-start-0" placeholder="Search...">
                    </div>
                </div>
                <div class="d-flex align-items-center gap-3">
                    <button class="btn btn-light btn-sm position-relative" type="button" aria-label="Notifications">
                        <i class="bi bi-bell"></i>
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 0.65rem;">3</span>
                    </button>
                    <span class="text-muted small d-none d-lg-inline">Users</span>
                    <div class="user-pill d-flex align-items-center gap-2">
                        <span class="badge bg-primary-subtle text-primary">BA</span>
                        <span><?= $_SESSION['login']['name']?></span>
                    </div>
                </div>
            </header>