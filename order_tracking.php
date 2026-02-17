<?php
session_start();
require_once 'config.php'; // Contains database connection details

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$user_id = $_SESSION['user_id'];

try {
    $conn = new PDO("mysql:host=".DB_HOST.";dbname=".DB_NAME, DB_USER, DB_PASS);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Get purchase orders
    $purchase_query = "SELECT 
                        o.id AS order_id,
                        p.name AS product_name,
                        o.order_status AS status,
                        'Purchase' AS order_type,
                        o.created_at,
                        o.total_price,
                        oi.quantity
                    FROM orders o
                    JOIN order_items oi ON o.id = oi.order_id
                    JOIN products p ON oi.product_id = p.id
                    WHERE o.user_id = :user_id
                    ORDER BY o.created_at DESC";
    
    $purchase_stmt = $conn->prepare($purchase_query);
    $purchase_stmt->bindParam(':user_id', $user_id);
    $purchase_stmt->execute();
    $purchases = $purchase_stmt->fetchAll(PDO::FETCH_ASSOC);

    // Get rental orders - UPDATED COLUMN NAMES
    $rental_query = "SELECT 
                        ro.id AS order_id,
                        p.name AS product_name,
                        ro.payment_status AS status,  // Changed from ro.status
                        'Rental' AS order_type,
                        ro.created_at,
                        ro.total_amount AS total_price,
                        roi.quantity,
                        ro.issued_date,
                        ro.return_date
                    FROM rental_orders ro
                    JOIN rental_order_items roi ON ro.id = roi.order_id
                    JOIN products p ON roi.product_id = p.id
                    WHERE ro.user_id = :user_id
                    ORDER BY ro.created_at DESC";
    
    $rental_stmt = $conn->prepare($rental_query);
    $rental_stmt->bindParam(':user_id', $user_id);
    $rental_stmt->execute();
    $rentals = $rental_stmt->fetchAll(PDO::FETCH_ASSOC);

    // Combine both order types
    $all_orders = array_merge($purchases, $rentals);

} catch(PDOException $e) {
    $error = "Database error: " . $e->getMessage();
}
?>

<!-- Rest of your HTML remains the same -->

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Tracking - Clothies Rental</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .order-card {
            background: white;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            margin-bottom: 20px;
            transition: transform 0.3s;
        }
        .order-card:hover {
            transform: translateY(-5px);
        }
        .order-header {
            background-color: #f1f1f1;
            border-top-left-radius: 10px;
            border-top-right-radius: 10px;
            padding: 15px;
        }
        .order-type-badge {
            font-size: 0.8rem;
            padding: 5px 10px;
            border-radius: 20px;
        }
        .purchase-badge {
            background-color: #d4edda;
            color: #155724;
        }
        .rental-badge {
            background-color: #d1ecf1;
            color: #0c5460;
        }
        .status-badge {
            font-size: 0.8rem;
            padding: 5px 10px;
            border-radius: 20px;
        }
        .status-pending {
            background-color: #fff3cd;
            color: #856404;
        }
        .status-processing {
            background-color: #cce5ff;
            color: #004085;
        }
        .status-shipped {
            background-color: #d1e7dd;
            color: #0f5132;
        }
        .status-delivered {
            background-color: #d1e7dd;
            color: #0f5132;
        }
        .status-cancelled {
            background-color: #f8d7da;
            color: #842029;
        }
        .order-dates {
            font-size: 0.9rem;
            color: #6c757d;
        }
        .no-orders {
            text-align: center;
            padding: 50px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body>
    <div class="container py-5">
        <div class="row mb-4">
            <div class="col-12">
                <h1 class="display-5 fw-bold">Your Orders</h1>
                <p class="text-muted">Track your purchase and rental orders</p>
            </div>
        </div>

        <?php if (isset($error)): ?>
            <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <?php if (empty($all_orders)): ?>
            <div class="no-orders">
                <h3>No orders found</h3>
                <p class="text-muted">You haven't placed any orders yet.</p>
                <a href="products.php" class="btn btn-primary">Browse Products</a>
            </div>
        <?php else: ?>
            <div class="row">
                <div class="col-12">
                    <div class="d-flex justify-content-between mb-3">
                        <div>
                            <span class="badge bg-light text-dark me-2">Total Orders: <?php echo count($all_orders); ?></span>
                            <span class="badge purchase-badge me-2">Purchases: <?php echo count($purchases); ?></span>
                            <span class="badge rental-badge">Rentals: <?php echo count($rentals); ?></span>
                        </div>
                        <div>
                            <input type="text" class="form-control" id="order-search" placeholder="Search orders...">
                        </div>
                    </div>

                    <?php foreach ($all_orders as $order): ?>
                        <div class="order-card mb-4">
                            <div class="order-header d-flex justify-content-between align-items-center">
                                <div>
                                    <span class="fw-bold">Order #<?php echo htmlspecialchars($order['order_id']); ?></span>
                                    <span class="order-type-badge <?php echo strtolower($order['order_type']) == 'purchase' ? 'purchase-badge' : 'rental-badge'; ?> ms-2">
                                        <?php echo htmlspecialchars($order['order_type']); ?>
                                    </span>
                                </div>
                                <div>
                                    <span class="status-badge status-<?php echo strtolower($order['status']); ?>">
                                        <?php echo htmlspecialchars($order['status']); ?>
                                    </span>
                                </div>
                            </div>
                            <div class="p-4">
                                <div class="row">
                                    <div class="col-md-6">
                                        <h5><?php echo htmlspecialchars($order['product_name']); ?></h5>
                                        <?php if ($order['order_type'] == 'Purchase'): ?>
                                            <p class="mb-1">Quantity: <?php echo htmlspecialchars($order['quantity']); ?></p>
                                        <?php else: ?>
                                            <p class="mb-1">Rental Period: 
                                                <?php echo date('M j, Y', strtotime($order['issued_date'])); ?> to 
                                                <?php echo date('M j, Y', strtotime($order['return_date'])); ?>
                                            </p>
                                        <?php endif; ?>
                                        <p class="order-dates mb-0">
                                            Ordered on <?php echo date('F j, Y \a\t g:i A', strtotime($order['created_at'])); ?>
                                        </p>
                                    </div>
                                    <div class="col-md-6 text-md-end">
                                        <h4 class="text-primary">$<?php echo number_format($order['total_price'], 2); ?></h4>
                                        <?php if ($order['status'] == 'Shipped'): ?>
                                            <p class="text-success mb-0">Estimated delivery: <?php echo date('M j, Y', strtotime('+3 days')); ?></p>
                                        <?php elseif ($order['status'] == 'Processing'): ?>
                                            <p class="text-info mb-0">Preparing your order</p>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                            <div class="px-4 pb-3">
                                <a href="order_details.php?order_id=<?php echo $order['order_id']; ?>&type=<?php echo strtolower($order['order_type']); ?>" 
                                   class="btn btn-outline-primary btn-sm">
                                    View Order Details
                                </a>
                                <?php if ($order['status'] == 'Pending' || $order['status'] == 'Processing'): ?>
                                    <button class="btn btn-outline-danger btn-sm ms-2">Cancel Order</button>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Simple order search functionality
        document.getElementById('order-search').addEventListener('input', function(e) {
            const searchTerm = e.target.value.toLowerCase();
            const orderCards = document.querySelectorAll('.order-card');
            
            orderCards.forEach(card => {
                const cardText = card.textContent.toLowerCase();
                if (cardText.includes(searchTerm)) {
                    card.style.display = 'block';
                } else {
                    card.style.display = 'none';
                }
            });
        });
    </script>
</body>
</html>