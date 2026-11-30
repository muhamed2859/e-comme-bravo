<?php
require_once "DB/connection.php";
include "layout/sidebar.php";

$query = "SELECT o.id, o.total, o.status, o.created_at, u.name AS customer_name,
                 COUNT(oi.id) AS item_count
          FROM orders o
          INNER JOIN users u ON u.id = o.user_id
          LEFT JOIN order_items oi ON oi.order_id = o.id
          GROUP BY o.id, o.total, o.status, o.created_at, u.name
          ORDER BY o.created_at DESC";
$result = mysqli_query($connection, $query);
$orders = mysqli_fetch_all($result, MYSQLI_ASSOC);
?>
<main class="admin-content">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
        <div>
            <h1 class="h5 mb-1">Orders</h1>
            <small class="text-muted">Orders placed by registered customers.</small>
        </div>
    </div>
    <div class="card admin-table-card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead class="table-light">
                        <tr><th>Order ID</th><th>Customer</th><th>Items</th><th>Total</th><th>Status</th><th>Placed</th></tr>
                    </thead>
                    <tbody>
                    <?php foreach ($orders as $order) { ?>
                        <tr>
                            <td>#<?= (int)$order['id'] ?></td>
                            <td><?= htmlspecialchars($order['customer_name'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= (int)$order['item_count'] ?></td>
                            <td>$<?= number_format((float)$order['total'], 2) ?></td>
                            <td><span class="badge badge-soft-warning"><?= htmlspecialchars(ucfirst($order['status']), ENT_QUOTES, 'UTF-8') ?></span></td>
                            <td><?= htmlspecialchars($order['created_at'], ENT_QUOTES, 'UTF-8') ?></td>
                        </tr>
                    <?php } ?>
                    <?php if (!$orders) { ?>
                        <tr><td colspan="6" class="text-center text-muted py-4">No orders have been placed yet.</td></tr>
                    <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</main>
<?php include "layout/footer.php"; ?>
