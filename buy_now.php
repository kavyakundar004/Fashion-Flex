<?php
session_start();

// Accept details via POST (preferred) or GET as a fallback
$product_id = $_POST['product_id'] ?? $_GET['product_id'] ?? null;
$product_name = $_POST['product_name'] ?? $_GET['product_name'] ?? null;
$product_size = $_POST['product_size'] ?? $_GET['product_size'] ?? null;
$product_price = $_POST['product_price'] ?? $_GET['product_price'] ?? null;
$product_description = $_POST['product_description'] ?? $_GET['product_description'] ?? null;
$product_image = $_POST['product_image'] ?? $_GET['product_image'] ?? null;

if (!$product_id || !$product_name || !$product_price) {
    header("Location: buy_cloths.php");
    exit();
}

// Sanitize for output
function e($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
$priceFormatted = number_format((float)$product_price, 2);

// Resolve image path
$imageSrc = "images/" . ltrim((string)$product_image ?? "", "/");
if (!$product_image || !file_exists(__DIR__ . DIRECTORY_SEPARATOR . $imageSrc)) {
    $imageSrc = "https://via.placeholder.com/800x600.png?text=Product+Image";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Buy Now | <?php echo e($product_name); ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"/>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet"/>
  <style>
    body {
      background: linear-gradient(135deg, #6a11cb, #2575fc);
      min-height: 100vh;
      margin: 0;
      color: #333;
      display: flex;
      flex-direction: column;
    }
    .navbar-brand { color: #ff69b4 !important; font-weight: 700; }
    .navbar-nav .nav-link.active, .navbar-nav .nav-link:hover { color: #ff69b4 !important; }
    .product-wrapper {
      background: #fff;
      border-radius: 16px;
      box-shadow: 0 10px 30px rgba(0,0,0,.2);
      overflow: hidden;
      margin: 40px auto;
      max-width: 1000px;
    }
    .product-img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      min-height: 360px;
    }
    .price {
      font-size: 1.8rem;
      font-weight: 700;
      color: #0d6efd;
    }
    .badge-size {
      background: #f0f3ff;
      color: #0d6efd;
      border: 1px solid #cfe2ff;
    }
    .btn-gradient {
      background: linear-gradient(135deg, #6a11cb, #2575fc);
      border: none;
    }
    .btn-gradient:hover {
      background: linear-gradient(135deg, #2575fc, #6a11cb);
    }
  </style>
</head>
<body>
  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
      <a class="navbar-brand" href="#">FASHION FLEX</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
        <ul class="navbar-nav">
          <li class="nav-item"><a class="nav-link" href="welcome.php">Home</a></li>
          <li class="nav-item"><a class="nav-link" href="about.html">About</a></li>
          <li class="nav-item"><a class="nav-link" href="view_cart.php">View Cart</a></li>
          <li class="nav-item"><a class="nav-link text-danger" href="logout.php">Logout</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <div class="container product-wrapper">
    <div class="row g-0">
      <div class="col-md-6">
        <img src="<?php echo e($imageSrc); ?>" alt="<?php echo e($product_name); ?>" class="product-img">
      </div>
      <div class="col-md-6 p-4 p-md-5">
        <h2 class="mb-2"><?php echo e($product_name); ?></h2>
        <?php if ($product_size): ?>
          <span class="badge rounded-pill badge-size mb-3 px-3 py-2">
            Size: <?php echo e($product_size); ?>
          </span>
        <?php endif; ?>
        <div class="price mb-3">$<?php echo $priceFormatted; ?></div>
        <?php if ($product_description): ?>
          <p class="text-muted mb-4"><?php echo e($product_description); ?></p>
        <?php endif; ?>

        <div class="mb-3">
          <div class="d-flex justify-content-between">
            <span class="fw-semibold">Unit Price</span>
            <span id="unitPrice" data-value="<?php echo (float)$product_price; ?>" class="text-muted">$<?php echo $priceFormatted; ?></span>
          </div>
        </div>

        <form action="checkout.php" method="POST" class="mb-3" id="checkoutForm">
          <input type="hidden" name="product_id" value="<?php echo e($product_id); ?>">
          <input type="hidden" name="product_name" value="<?php echo e($product_name); ?>">
          <input type="hidden" name="product_size" value="<?php echo e($product_size); ?>">
          <input type="hidden" name="product_price" value="<?php echo e($product_price); ?>">
          <input type="hidden" name="product_description" value="<?php echo e($product_description); ?>">
          <input type="hidden" name="product_image" value="<?php echo e($product_image); ?>">
          <input type="hidden" name="total_amount" id="totalAmountInput" value="<?php echo $priceFormatted; ?>">
          <div class="mb-3">
            <label for="quantity" class="form-label fw-semibold">Quantity</label>
            <input type="number" id="quantity" name="quantity" class="form-control" value="1" min="1" required>
          </div>
          <div class="d-flex justify-content-between align-items-center mb-3">
            <span class="fw-semibold">Total</span>
            <span id="totalAmount" class="fs-5 text-primary">$<?php echo $priceFormatted; ?></span>
          </div>
          <button type="submit" class="btn btn-gradient text-white w-100 py-2">
            <i class="bi bi-bag-check-fill me-2"></i>Proceed to Checkout
          </button>
        </form>

        <a href="buy_cloths.php" class="btn btn-outline-secondary w-100">
          Continue Shopping
        </a>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    (function(){
      var qty = document.getElementById('quantity');
      var unitNode = document.getElementById('unitPrice');
      var totalNode = document.getElementById('totalAmount');
      var totalInput = document.getElementById('totalAmountInput');
      if (!qty || !unitNode || !totalNode || !totalInput) return;
      function update() {
        var unit = parseFloat(unitNode.getAttribute('data-value') || '0') || 0;
        var q = Math.max(1, parseInt(qty.value || '1', 10) || 1);
        var total = unit * q;
        totalNode.textContent = '$' + total.toFixed(2);
        totalInput.value = total.toFixed(2);
      }
      qty.addEventListener('input', update);
      qty.addEventListener('change', update);
      update();
    })();
  </script>
</body>
</html>
