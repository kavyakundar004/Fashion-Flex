<?php
session_start();
include 'db_config.php';

$purchase_orders = [];
$rental_orders = [];

$purchase_sql = "
    SELECT 
        o.id,
        u.name AS customer,
        o.payment_method,
        o.order_status,
        o.total_price,
        o.created_at,
        COUNT(oi.id) AS items_count,
        IFNULL(SUM(oi.quantity),0) AS total_qty
    FROM orders o
    LEFT JOIN users u ON o.user_id = u.id
    LEFT JOIN order_items oi ON oi.order_id = o.id
    GROUP BY o.id
    ORDER BY o.created_at DESC
";
$purchase_res = $conn->query($purchase_sql);
if ($purchase_res) {
    while ($row = $purchase_res->fetch_assoc()) {
        $purchase_orders[] = $row;
    }
}

$rental_sql = "
    SELECT 
        ro.id,
        u.name AS customer,
        ro.payment_method,
        ro.payment_status AS order_status,
        ro.total_amount,
        ro.rental_days,
        ro.created_at,
        COUNT(roi.id) AS items_count,
        IFNULL(SUM(roi.quantity),0) AS total_qty
    FROM rental_orders ro
    LEFT JOIN users u ON ro.user_id = u.id
    LEFT JOIN rental_order_items roi ON roi.order_id = ro.id
    GROUP BY ro.id
    ORDER BY ro.created_at DESC
";
$rental_res = $conn->query($rental_sql);
if ($rental_res) {
    while ($row = $rental_res->fetch_assoc()) {
        $rental_orders[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Status - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .badge-status { text-transform: capitalize; }
        .badge-status.pending { background-color: #ffc107; }
        .badge-status.completed { background-color: #28a745; }
        .badge-status.cancelled, .badge-status.failed { background-color: #dc3545; }
        .page-header { display: flex; align-items: center; justify-content: space-between; }
        .table thead th { background: #212529; color: #fff; }
        .card-shadow { border: none; border-radius: 12px; box-shadow: 0 8px 24px rgba(0,0,0,.12); }
    </style>
    <script>
      function fmtStatus(s){ return s ? s.toString().toLowerCase() : ''; }
    </script>
</head>
<body>
    <nav class="navbar navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#">FASHION FLEX - Admin</a>
            <a href="../admin_panel.php" class="btn btn-outline-light btn-sm">Back to Dashboard</a>
        </div>
    </nav>

    <div class="container my-4">
        <div class="page-header mb-3">
            <h2 class="mb-0">Order Status</h2>
        </div>

        <div class="card card-shadow mb-4">
            <div class="card-header bg-white">
                <h5 class="mb-0">Purchase Orders</h5>
            </div>
            <div class="card-body">
                <?php if (count($purchase_orders) > 0): ?>
                <div class="table-responsive">
                    <table class="table table-striped align-middle">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Customer</th>
                                <th>Items</th>
                                <th>Total Qty</th>
                                <th>Total</th>
                                <th>Payment</th>
                                <th>Status</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($purchase_orders as $o): ?>
                                <tr>
                                    <td>#<?= htmlspecialchars($o['id']) ?></td>
                                    <td><?= htmlspecialchars($o['customer'] ?? '—') ?></td>
                                    <td><?= (int)$o['items_count'] ?></td>
                                    <td><?= (int)$o['total_qty'] ?></td>
                                    <td>$<?= number_format((float)($o['total_price'] ?? 0), 2) ?></td>
                                    <td><?= htmlspecialchars($o['payment_method'] ?? '—') ?></td>
                                    <td>
                                        <?php $st = strtolower($o['order_status'] ?? 'pending'); ?>
                                        <span class="badge badge-status <?= $st ?>"><?= htmlspecialchars($o['order_status'] ?? 'Pending') ?></span>
                                    </td>
                                    <td><?= htmlspecialchars(isset($o['created_at']) ? date('Y-m-d H:i', strtotime($o['created_at'])) : '—') ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php else: ?>
                    <p class="text-muted mb-0">No purchase orders found.</p>
                <?php endif; ?>
            </div>
        </div>

        <div class="card card-shadow">
            <div class="card-header bg-white">
                <h5 class="mb-0">Rental Orders</h5>
            </div>
            <div class="card-body">
                <?php if (count($rental_orders) > 0): ?>
                <div class="table-responsive">
                    <table class="table table-striped align-middle">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Customer</th>
                                <th>Items</th>
                                <th>Total Qty</th>
                                <th>Rental Days</th>
                                <th>Total</th>
                                <th>Payment</th>
                                <th>Status</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($rental_orders as $o): ?>
                                <tr>
                                    <td>#<?= htmlspecialchars($o['id']) ?></td>
                                    <td><?= htmlspecialchars($o['customer'] ?? '—') ?></td>
                                    <td><?= (int)$o['items_count'] ?></td>
                                    <td><?= (int)$o['total_qty'] ?></td>
                                    <td><?= htmlspecialchars($o['rental_days'] ?? '—') ?></td>
                                    <td>$<?= number_format((float)($o['total_amount'] ?? 0), 2) ?></td>
                                    <td><?= htmlspecialchars($o['payment_method'] ?? '—') ?></td>
                                    <td>
                                        <?php $st = strtolower($o['order_status'] ?? 'pending'); ?>
                                        <span class="badge badge-status <?= $st ?>"><?= htmlspecialchars($o['order_status'] ?? 'Pending') ?></span>
                                    </td>
                                    <td><?= htmlspecialchars(isset($o['created_at']) ? date('Y-m-d H:i', strtotime($o['created_at'])) : '—') ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php else: ?>
                    <p class="text-muted mb-0">No rental orders found.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
