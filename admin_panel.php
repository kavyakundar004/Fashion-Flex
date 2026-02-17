<?php
session_start();
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "clothies_rental";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard - Fashion Flex</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            margin: 0;
            padding: 0;
        }
        .navbar {
            position: fixed;
            top: 0;
            width: 100%;
            z-index: 1000;
        }
        .wrapper {
            display: flex;
            margin-top: 56px;
        }
        .sidebar {
            width: 250px;
            height: calc(100vh - 56px);
            background-color: #343a40;
            color: white;
            padding-top: 20px;
            position: fixed;
        }
        .sidebar a {
            color: white;
            display: block;
            padding: 15px;
            text-decoration: none;
        }
        .sidebar a:hover {
            background-color: #495057;
        }
        .content {
            margin-left: 260px;
            padding: 20px;
            width: 100%;
        }
        .card {
            cursor: pointer;
            transition: transform 0.2s ease;
        }
        .card:hover {
            transform: scale(1.03);
        }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container-fluid">
        <a class="navbar-brand" href="#">FASHION FLEX - Admin</a>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="welcome.php">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="about.html">About</a></li>
                <li class="nav-item"><a class="nav-link" href="help.html">Help</a></li>
                <li class="nav-item"><a class="nav-link" href="feedback.php">Feedback</a></li>
                <li class="nav-item"><a class="nav-link" href="order_history.php">History</a></li>
                <li class="nav-item"><a class="nav-link text-danger" href="logout.php">Logout</a></li>
            </ul>
        </div>
    </div>
</nav>

<!-- Sidebar -->
<div class="wrapper">
    <div class="sidebar">
        <h5 class="text-center">Admin Panel</h5>
        <a href="<?php echo basename($_SERVER['PHP_SELF']); ?>">Dashboard</a>
        <a href="?view=buy">Buy Orders</a>
        <a href="?view=rent">Rent Orders</a>
    </div>

    <!-- Main Content -->
    <div class="content">
        <h2>Welcome, Admin</h2>
        <p class="text-muted">Choose an action below:</p>

        <div class="row g-4">
            <div class="col-md-6 col-lg-3">
            <a href="admin/manage_clothes.html" class="text-decoration-none">
    <div class="card text-white bg-primary text-center p-3">
        <div class="card-body">
            <h5 class="card-title">Manage Rent Clothes</h5>
            <p class="card-text">Edit or delete rented clothes listings.</p>
        </div>
    </div>
</a>

            </div>

            <div class="col-md-6 col-lg-3">
                <a href="admin/manage_clothes_sale.php" class="text-decoration-none">
                    <div class="card text-white bg-success text-center p-3">
                        <div class="card-body">
                            <h5 class="card-title">Manage Sales Clothes</h5>
                            <p class="card-text">Edit or delete clothes for sale.</p>
                        </div>
                    </div>
                </a>
            </div>

            <div class="col-md-6 col-lg-3">
                <a href="admin/view_clothes.php" class="text-decoration-none">
                    <div class="card text-white bg-warning text-center p-3">
                        <div class="card-body">
                            <h5 class="card-title">View All Clothes</h5>
                            <p class="card-text">See listings for both rent and sale.</p>
                        </div>
                    </div>
                </a>
            </div>

            <div class="col-md-6 col-lg-3">
                <a href="Admin/order_status.php" class="text-decoration-none">
                    <div class="card text-white bg-danger text-center p-3">
                        <div class="card-body">
                            <h5 class="card-title">Order Status</h5>
                            <p class="card-text">Track orders and update delivery status.</p>
                        </div>
                    </div>
                </a>
            </div>
        </div>

        <!-- Buy or Rent Orders -->
        <div class="mt-5">
            <?php
            if (isset($_GET['view']) && $_GET['view'] == 'buy') {
                echo "<h3>Buy Orders</h3>";
                $sql = "SELECT * FROM order_items";
                $result = $conn->query($sql);
                if ($result->num_rows > 0) {
                    echo "<table class='table table-bordered table-striped'>";
                    echo "<thead class='table-dark'><tr><th>Order ID</th><th>Product ID</th><th>Quantity</th><th>Price</th></tr></thead>";
                    echo "<tbody>";
                    while ($row = $result->fetch_assoc()) {
                        echo "<tr><td>{$row['order_id']}</td><td>{$row['product_id']}</td><td>{$row['quantity']}</td><td>\${$row['price']}</td></tr>";
                    }
                    echo "</tbody></table>";
                } else {
                    echo "<p>No buy orders found.</p>";
                }
            } elseif (isset($_GET['view']) && $_GET['view'] == 'rent') {
                echo "<h3>Rent Orders</h3>";
                $sql = "SELECT * FROM rental_order_items";
                $result = $conn->query($sql);
                if ($result->num_rows > 0) {
                    echo "<table class='table table-bordered table-striped'>";
                    echo "<thead class='table-dark'><tr><th>Order ID</th><th>Product Name</th><th>Category</th><th>Size</th><th>Quantity</th><th>Price</th></tr></thead>";
                    echo "<tbody>";
                    while ($row = $result->fetch_assoc()) {
                        echo "<tr><td>{$row['order_id']}</td><td>{$row['product_name']}</td><td>{$row['category']}</td><td>{$row['size']}</td><td>{$row['quantity']}</td><td>\${$row['price']}</td></tr>";
                    }
                    echo "</tbody></table>";
                } else {
                    echo "<p>No rent orders found.</p>";
                }
            }
            ?>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php $conn->close(); ?>
