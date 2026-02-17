<?php
session_start();

// Database connection
$servername = "localhost";
$username = "root"; // Replace with your MySQL username
$password = ""; // Replace with your MySQL password
$dbname = "clothies_rental"; // Use your existing database name

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    die("User not logged in.");
}

$user_id = $_SESSION['user_id']; // Get user ID from session

// If arriving from Buy Now, compute total from posted product data.
$from_buy_now = ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['product_id']));
$total = 0.0;

if ($from_buy_now) {
    $posted_price = isset($_POST['product_price']) ? (float)$_POST['product_price'] : 0.0;
    $posted_qty = isset($_POST['quantity']) ? max(1, (int)$_POST['quantity']) : 1;
    $posted_total = isset($_POST['total_amount']) ? (float)$_POST['total_amount'] : null;
    // Prefer client-calculated total if provided, else compute server-side
    $total = $posted_total !== null ? (float)$posted_total : ($posted_price * $posted_qty);

    // Ensure the selected item exists in the DB cart so process_order.php can place the order
    $product_id = (int)($_POST['product_id'] ?? 0);
    $product_name = $_POST['product_name'] ?? '';
    $product_size = $_POST['product_size'] ?? '';
    $product_description = $_POST['product_description'] ?? '';
    $product_image = $_POST['product_image'] ?? '';

    if ($product_id > 0) {
        // Avoid duplicate insert on refresh using a session flag per product
        $alreadyAdded = $_SESSION['buy_now_added'][$product_id] ?? false;
        if (!$alreadyAdded) {
            // Check if cart row exists for this user and product
            $check_sql = "SELECT id, quantity FROM cart WHERE user_id = ? AND product_id = ?";
            $check_stmt = $conn->prepare($check_sql);
            $check_stmt->bind_param("ii", $user_id, $product_id);
            $check_stmt->execute();
            $res = $check_stmt->get_result();
            if ($row = $res->fetch_assoc()) {
                // Update to the requested quantity (not additive to avoid duplication)
                $new_qty = $posted_qty;
                $upd_sql = "UPDATE cart SET quantity = ?, product_price = ?, product_name = ?, product_size = ?, product_description = ?, product_image = ? WHERE id = ?";
                $upd_stmt = $conn->prepare($upd_sql);
                $upd_stmt->bind_param("idssssi", $new_qty, $posted_price, $product_name, $product_size, $product_description, $product_image, $row['id']);
                $upd_stmt->execute();
                $upd_stmt->close();
            } else {
                // Insert new row
                $ins_sql = "INSERT INTO cart (product_id, product_name, product_size, product_price, product_description, product_image, quantity, user_id)
                            VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
                $ins_stmt = $conn->prepare($ins_sql);
                $ins_stmt->bind_param("issdssii", $product_id, $product_name, $product_size, $posted_price, $product_description, $product_image, $posted_qty, $user_id);
                $ins_stmt->execute();
                $ins_stmt->close();
            }
            $check_stmt->close();
            $_SESSION['buy_now_added'][$product_id] = true;
        }
    }
} else {
    // Fallback: build total from the user's cart
    $sql = "SELECT product_price, quantity FROM cart WHERE user_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $total += ((float)$row['product_price']) * ((int)$row['quantity']);
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .payment-option { display: none; } /* Hide payment input fields by default */
    </style>
</head>
<body>
<div class="container">

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark w-100">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">FASHION FLEX</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link active" href="welcome.php">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="about.html">About Us</a></li>
                    <li class="nav-item"><a class="nav-link" href="feedback.php">Feedback</a></li>
                    <li class="nav-item"><a class="nav-link text-danger" href="logout.php">Logout</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <h2 class="my-4">Checkout</h2>

    <!-- Cart Items -->
    <div class="card p-4">
        <h4>Total Amount: $<?php echo number_format($total, 2); ?></h4>

        <!-- Payment Options -->
        <div class="mb-3">
            <label><strong>Select Payment Method:</strong></label>
            <select id="paymentMethod" class="form-control">
                <option value="">Select an option</option>
                
                <option value="cod">Cash on Delivery</option>
            </select>
        </div>

        <!-- Debit Card Input Fields -->
        <div id="debit" class="payment-option">
            <div class="mb-3">
                <label>Card Number</label>
                <input type="text" class="form-control" placeholder="Enter card number">
            </div>
            <div class="mb-3">
                <label>Expiry Date</label>
                <input type="text" class="form-control" placeholder="MM/YY">
            </div>
            <div class="mb-3">
                <label>CVV</label>
                <input type="text" class="form-control" placeholder="Enter CVV">
            </div>
        </div>

        <!-- Credit Card Input Fields -->
        <div id="credit" class="payment-option">
            <div class="mb-3">
                <label>Card Number</label>
                <input type="text" class="form-control" placeholder="Enter card number">
            </div>
            <div class="mb-3">
                <label>Expiry Date</label>
                <input type="text" class="form-control" placeholder="MM/YY">
            </div>
            <div class="mb-3">
                <label>CVV</label>
                <input type="text" class="form-control" placeholder="Enter CVV">
            </div>
        </div>

        <!-- GPay Input Fields -->
        <div id="gpay" class="payment-option">
            <div class="mb-3">
                <label>GPay UPI ID</label>
                <input type="text" class="form-control" placeholder="Enter UPI ID">
            </div>
        </div>

        <!-- Cash on Delivery Message -->
        <div id="cod" class="payment-option">
            <p>No payment is required now. Pay when your order is delivered.</p>
        </div>

        <!-- Place Order Button -->
        <button id="placeOrder" class="btn btn-success w-100" disabled>Place Order</button>
    </div>
</div>

<!-- Add jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
    // Show/hide payment input fields based on selected payment method
    $("#paymentMethod").change(function() {
        const selectedMethod = $(this).val();

        // Hide all payment options
        $(".payment-option").hide();

        // Show the selected payment option
        if (selectedMethod) {
            $("#" + selectedMethod).show();
            $("#placeOrder").prop("disabled", false); // Enable the "Place Order" button
        } else {
            $("#placeOrder").prop("disabled", true); // Disable the "Place Order" button
        }
    });

    // Handle "Place Order" button click
    $("#placeOrder").click(function() {
        const paymentMethod = $("#paymentMethod").val();

        if (!paymentMethod) {
            alert("Please select a payment method.");
            return;
        }

        // Collect payment details (only for non-COD methods)
        let paymentDetails = {};
        if (paymentMethod === "debit" || paymentMethod === "credit") {
            paymentDetails = {
                cardNumber: $("#" + paymentMethod + " input[placeholder='Enter card number']").val(),
                expiryDate: $("#" + paymentMethod + " input[placeholder='MM/YY']").val(),
                cvv: $("#" + paymentMethod + " input[placeholder='Enter CVV']").val()
            };
        } else if (paymentMethod === "gpay") {
            paymentDetails = {
                upiId: $("#gpay input[placeholder='Enter UPI ID']").val()
            };
        } else if (paymentMethod === "cod") {
            paymentDetails = {}; // No details needed for COD
        }

        // Send payment details to the server
        $.ajax({
            url: "process_order.php",
            type: "POST",
            data: {
                user_id: "<?php echo $user_id; ?>",
                paymentMethod: paymentMethod,
                paymentDetails: paymentDetails
            },
            dataType: "json",
            success: function(response) {
                if (response.status === "success") {
                    alert("Order placed successfully!");
                    window.location.href = "order_confirmation.php"; // Redirect to confirmation page
                } else {
                    alert("Error: " + response.message);
                }
            },
            error: function() {
                alert("An error occurred. Please try again.");
            }
        });
    });
});
</script>
</body>
</html>

<?php $conn->close(); ?>
