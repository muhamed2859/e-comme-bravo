<?php
require_once "DB/connection.php";
$productTotal = (int)mysqli_fetch_assoc(mysqli_query($connection, "SELECT COUNT(*) AS total FROM products"))['total'];
$userTotal = (int)mysqli_fetch_assoc(mysqli_query($connection, "SELECT COUNT(*) AS total FROM users WHERE role = 'user'"))['total'];
$orderStats = mysqli_fetch_assoc(mysqli_query($connection, "SELECT COUNT(*) AS total, COALESCE(SUM(total), 0) AS revenue FROM orders"));
$recentOrdersResult = mysqli_query(
    $connection,
    "SELECT o.id, o.total, o.status, u.name AS customer_name
     FROM orders o INNER JOIN users u ON u.id = o.user_id
     ORDER BY o.created_at DESC LIMIT 5"
);
$recentOrders = mysqli_fetch_all($recentOrdersResult, MYSQLI_ASSOC);
$statusResult = mysqli_query($connection, "SELECT status, COUNT(*) AS total FROM orders GROUP BY status");
$orderStatuses = ['completed' => 0, 'pending' => 0, 'cancelled' => 0];
while ($status = mysqli_fetch_assoc($statusResult)) {
    if (array_key_exists($status['status'], $orderStatuses)) {
        $orderStatuses[$status['status']] = (int)$status['total'];
    }
}
include "layout/sidebar.php";
?>

   

            <main class="admin-content">
                <!-- Stats row -->
                <div class="row g-3 mb-4">
                    <div class="col-12 col-sm-6 col-xl-3">
                        <div class="card stat-card">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="text-muted small">Total Products</span>
                                    <span class="badge badge-soft-primary">Catalog</span>
                                </div>
                                <h3 class="h4 mb-1"><?= $productTotal ?></h3>
                                <small class="text-muted">Products in catalog</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-sm-6 col-xl-3">
                        <div class="card stat-card">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="text-muted small">Total Users</span>
                                    <span class="badge badge-soft-success">Customers</span>
                                </div>
                                <h3 class="h4 mb-1"><?= $userTotal ?></h3>
                                <small class="text-muted">Registered customers</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-sm-6 col-xl-3">
                        <div class="card stat-card">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="text-muted small">Total Orders</span>
                                    <span class="badge badge-soft-warning">Sales</span>
                                </div>
                                <h3 class="h4 mb-1"><?= (int)$orderStats['total'] ?></h3>
                                <small class="text-muted">Orders placed</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-sm-6 col-xl-3">
                        <div class="card stat-card">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="text-muted small">Revenue</span>
                                    <span class="badge badge-soft-success">USD</span>
                                </div>
                                <h3 class="h4 mb-1">$<?= number_format((float)$orderStats['revenue'], 2) ?></h3>
                                <small class="text-muted">Total order value</small>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Charts row -->
                <div class="row g-3 mb-4">
                    <div class="col-12 col-xl-8">
                        <div class="card chart-placeholder h-100">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <h2 class="h6 mb-0">Revenue Overview</h2>
                                    <span class="badge bg-light text-muted">Chart Placeholder</span>
                                </div>
                                <p class="text-muted small mb-0">
                                    This area represents where a revenue line chart would appear in a live dashboard.
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-xl-4">
                        <div class="card chart-placeholder h-100">
                            <div class="card-body">
                                <h2 class="h6 mb-2">Orders by Status</h2>
                                <ul class="list-unstyled small mb-0">
                                    <li class="d-flex justify-content-between mb-1">
                                        <span><span class="badge bg-success me-1">&nbsp;</span>Completed</span>
                                        <span class="fw-semibold"><?= $orderStatuses['completed'] ?></span>
                                    </li>
                                    <li class="d-flex justify-content-between mb-1">
                                        <span><span class="badge bg-warning me-1">&nbsp;</span>Pending</span>
                                        <span class="fw-semibold"><?= $orderStatuses['pending'] ?></span>
                                    </li>
                                    <li class="d-flex justify-content-between">
                                        <span><span class="badge bg-danger me-1">&nbsp;</span>Cancelled</span>
                                        <span class="fw-semibold"><?= $orderStatuses['cancelled'] ?></span>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Recent orders table -->
                <div class="card admin-table-card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <div>
                            <h2 class="h6 mb-0">Recent Orders</h2>
                            <small class="text-muted">Most recent customer orders</small>
                        </div>
                        <a href="orders.php" class="btn btn-sm btn-outline-primary">View all</a>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table mb-0 align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th scope="col">Order ID</th>
                                        <th scope="col">Customer</th>
                                        <th scope="col">Total</th>
                                        <th scope="col">Order Status</th>
                                        <th scope="col" class="text-end">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($recentOrders as $order) { ?>
                                        <tr>
                                            <td>#<?= (int)$order['id'] ?></td>
                                            <td><?= htmlspecialchars($order['customer_name'], ENT_QUOTES, 'UTF-8') ?></td>
                                            <td>$<?= number_format((float)$order['total'], 2) ?></td>
                                            <td><span class="badge badge-soft-warning"><?= htmlspecialchars(ucfirst($order['status']), ENT_QUOTES, 'UTF-8') ?></span></td>
                                            <td class="text-end"><a class="btn btn-sm btn-outline-secondary" href="orders.php">View</a></td>
                                        </tr>
                                    <?php } ?>
                                    <?php if (!$recentOrders) { ?>
                                        <tr><td colspan="5" class="text-center text-muted py-4">No orders have been placed yet.</td></tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>




<?php
include "layout/footer.php" ;
?>