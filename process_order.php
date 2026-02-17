<?php
session_start();

// Ensure user is logged in
if (!isset($_SESSION['user_id'])) {
    echo json_encode(["status" => "error", "message" => "User not logged in"]);
    exit();
}

$user_id = $_SESSION['user_id']; // Get logged-in user ID

// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "clothies_rental";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    echo json_encode(["status" => "error", "message" => "Database connection failed"]);
    exit();
}

// Debug: Log incoming POST data
error_log("Raw POST Data: " . print_r($_POST, true));

// Get and sanitize payment method
$paymentMethod = isset($_POST['paymentMethod']) ? trim($_POST['paymentMethod']) : '';
$paymentDetails = json_encode($_POST['paymentInfo'] ?? ''); // Store as JSON

// Validate input
if (empty($paymentMethod)) {
    error_log("❌ Payment method missing! Raw POST: " . print_r($_POST, true));
    echo json_encode([
        "status" => "error", 
        "message" => "Payment method is required", 
        "debug" => $_POST // Return POST data to debug
    ]);
    exit();
}

// Fetch cart items and calculate total amount
$totalAmount = 0;
$cart_items = [];
$sql = "SELECT * FROM cart WHERE user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

while ($row = $result->fetch_assoc()) {
    $totalAmount += $row['product_price'] * $row['quantity'];
    $cart_items[] = $row;
}

if (empty($cart_items)) {
    echo json_encode(["status" => "error", "message" => "Cart is empty"]);
    exit();
}

// Debugging: Print total amount
error_log("Total Amount: " . $totalAmount);

// Insert order into the orders table
$order_sql = "INSERT INTO orders (user_id, payment_method, payment_details, total_price, order_status, created_at) 
              VALUES (?, ?, ?, ?, 'Pending', NOW())";

$order_stmt = $conn->prepare($order_sql);
if (!$order_stmt) {
    error_log("Prepare failed: " . $conn->error);
    echo json_encode(["status" => "error", "message" => "Order insertion failed"]);
    exit();
}

$order_stmt->bind_param("issd", $user_id, $paymentMethod, $paymentDetails, $totalAmount);
if (!$order_stmt->execute()) {
    error_log("Execute failed: " . $order_stmt->error);
    echo json_encode(["status" => "error", "message" => "Order execution failed"]);
    exit();
}

$order_id = $conn->insert_id;

// Insert order items and tracking details
$orderTrackingSql = "INSERT INTO order_tracking (order_id, product_id, order_type, status) 
                     VALUES (?, ?, 'Purchase', 'Pending')";
$orderTrackingStmt = $conn->prepare($orderTrackingSql);

foreach ($cart_items as $item) {
    // Check if product exists in 'clothes' table
    $check_product_sql = "SELECT id FROM clothes WHERE id = ?";
    $check_product_stmt = $conn->prepare($check_product_sql);
    $check_product_stmt->bind_param("i", $item['product_id']);
    $check_product_stmt->execute();
    $check_product_stmt->store_result();

    if ($check_product_stmt->num_rows == 0) {
        error_log("Invalid product ID: " . $item['product_id']);
        echo json_encode(["status" => "error", "message" => "One or more products no longer exist."]);
        exit();
    }

    // Insert into order_items
    $insert_items_sql = "INSERT INTO order_items (order_id, product_id, quantity, price)
                         VALUES (?, ?, ?, ?)";
    $insert_stmt = $conn->prepare($insert_items_sql);
    if (!$insert_stmt) {
        error_log("Prepare failed for order_items: " . $conn->error);
        echo json_encode(["status" => "error", "message" => "Order items insertion failed"]);
        exit();
    }

    $insert_stmt->bind_param("iiid", $order_id, $item['product_id'], $item['quantity'], $item['product_price']);

    if (!$insert_stmt->execute()) {
        error_log("Execute failed for order_items: " . $insert_stmt->error);
        echo json_encode(["status" => "error", "message" => "Order items execution failed"]);
        exit();
    }

    // ✅ Insert order tracking for "Purchase"
    $orderTrackingStmt->bind_param("ii", $order_id, $item['product_id']);
    $orderTrackingStmt->execute();
}

// ✅ Insert order tracking for "Rental" (if applicable)
if (isset($rent_order_id) && isset($item_id)) {
    $rentTrackingSql = "INSERT INTO order_tracking (order_id, product_id, order_type, status) 
                        VALUES (?, ?, 'Rental', 'Pending')";
    $rentTrackingStmt = $conn->prepare($rentTrackingSql);

    if ($rentTrackingStmt) {
        $rentTrackingStmt->bind_param("ii", $rent_order_id, $item_id);
        $rentTrackingStmt->execute();
    } else {
        error_log("Prepare failed for rent order tracking: " . $conn->error);
    }
}

// Clear the user's cart
$conn->query("DELETE FROM cart WHERE user_id = $user_id");

// Return success response
echo json_encode(["status" => "success", "message" => "Order placed successfully!"]);
$conn->close();
?>
