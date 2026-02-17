<?php
include 'db_config.php';

$search = $_GET['search'] ?? '';
$category = $_GET['category'] ?? '';
$subcategory = $_GET['subcategory'] ?? '';

// Filters
$filters = "";
if (!empty($search)) {
  $filters .= " AND name LIKE '%$search%'";
}
if (!empty($category)) {
  $filters .= " AND category = '$category'";
}
if (!empty($subcategory)) {
  $filters .= " AND subcategory = '$subcategory'";
}

$rentQuery = "SELECT * FROM cloth_rent WHERE 1=1 $filters";
$saleQuery = "SELECT * FROM items_for_sale WHERE 1=1 $filters";

$rentResult = $conn->query($rentQuery);
$saleResult = $conn->query($saleQuery);
?>

<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Manage Clothes Inventory - Admin Panel</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { font-family: Arial, sans-serif; background: #f4f4f4; }
    .navbar { position: fixed; top: 0; width: 100%; z-index: 1000; }
    .sidebar {
      position: fixed;
      top: 56px;
      left: 0;
      width: 200px;
      height: 100%;
      background-color: #343a40;
      padding-top: 20px;
    }
    .sidebar button {
      width: 100%;
      padding: 10px;
      color: white;
      background: none;
      border: none;
      text-align: left;
    }
    .sidebar button.active {
      background-color: #007BFF;
    }
    .content {
      margin-top: 80px;
      margin-left: 220px;
      padding: 20px;
    }
    table { width: 100%; border-collapse: collapse; background: white; display: none; }
    th, td { padding: 10px; border: 1px solid #ccc; text-align: center; }
    th { background: #007BFF; color: white; }
    img { height: 80px; }
    .action-buttons a { margin: 0 5px; text-decoration: none; color: white; padding: 5px 10px; border-radius: 4px; }
    .edit { background: #28a745; }
    .delete { background: #dc3545; }
  </style>
  <script>
    function showTable(type) {
      document.getElementById('rentTable').style.display = (type === 'rent') ? 'table' : 'none';
      document.getElementById('saleTable').style.display = (type === 'sale') ? 'table' : 'none';
      document.getElementById('rentBtn').classList.toggle('active', type === 'rent');
      document.getElementById('saleBtn').classList.toggle('active', type === 'sale');
    }
    window.onload = () => showTable('rent');
  </script>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">FASHION FLEX - Admin</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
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
<div class="sidebar">
  <button id="rentBtn" onclick="showTable('rent')">Rent Clothes</button>
  <button id="saleBtn" onclick="showTable('sale')">Sale Clothes</button>
</div>

<div class="content">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="mb-0">Manage Clothes Inventory</h2>
    <a href="../admin_panel.php" class="btn btn-outline-primary">← Back to Dashboard</a>
  </div>

  <form method="GET" class="filter-form">
    <input type="text" name="search" placeholder="Search by name..." value="<?= htmlspecialchars($search) ?>" style="padding:5px; width: 200px;">
    <select name="category" onchange="this.form.submit()" style="padding:5px;">
      <option value="">All Categories</option>
      <option value="Ladies" <?= $category == 'Ladies' ? 'selected' : '' ?>>Ladies</option>
      <option value="Mens" <?= $category == 'Mens' ? 'selected' : '' ?>>Mens</option>
      <option value="Kids" <?= $category == 'Kids' ? 'selected' : '' ?>>Kids</option>
    </select>
    <select name="subcategory" onchange="this.form.submit()" style="padding:5px;">
      <option value="">All Subcategories</option>
      <option value="Kurtis" <?= $subcategory == 'Kurtis' ? 'selected' : '' ?>>Kurtis</option>
      <option value="Jeans" <?= $subcategory == 'Jeans' ? 'selected' : '' ?>>Jeans</option>
      <option value="Tops" <?= $subcategory == 'Tops' ? 'selected' : '' ?>>Tops</option>
      <option value="Party Wear" <?= $subcategory == 'Party Wear' ? 'selected' : '' ?>>Party Wear</option>
    </select>
    <button type="submit" style="padding:5px 10px;">Search</button>
  </form>

  
    </div>

  <!-- RENT TABLE -->
  <table id="rentTable">
    <tr>
      <th>ID</th><th>Image</th><th>Name</th><th>Category</th><th>Subcategory</th>
      <th>Size</th><th>Rent</th><th>Deposit</th><th>Stock</th><th>Condition</th><th>Description</th><th>Actions</th>
    </tr>
    <?php while ($row = $rentResult->fetch_assoc()) { ?>
      <tr>
        <td><?= $row['id'] ?></td>
        <td><img src="<?= $row['image_url'] ?>" alt=""></td>
        <td><?= $row['name'] ?></td>
        <td><?= $row['category'] ?></td>
        <td><?= $row['subcategory'] ?></td>
        <td><?= $row['size'] ?></td>
        <td>₹<?= $row['rent_price'] ?></td>
        <td>₹<?= $row['deposit_amount'] ?></td>
        <td><?= $row['stock'] ?></td>
        <td><?= $row['condition'] ?></td>
        <td><?= $row['description'] ?></td>
        <td class="action-buttons">
          <a href="edit_clothes.php?id=<?= $row['id'] ?>" class="edit">Edit</a>
          <a href="delete_clothes.php?id=<?= $row['id'] ?>" class="delete" onclick="return confirm('Delete this rent item?')">Delete</a>
        </td>
      </tr>
    <?php } ?>
  </table>

  <!-- SALE TABLE -->
  <table id="saleTable">
    <tr>
      <th>ID</th><th>Image</th><th>Name</th><th>Category</th><th>Size</th>
      <th>Price</th><th>Description</th><th>Actions</th>
    </tr>
    <?php while ($row = $saleResult->fetch_assoc()) { ?>
      <tr>
        <td><?= $row['id'] ?></td>
        <td><img src="<?= $row['image_path'] ?>" alt=""></td>
        <td><?= $row['cloth_name'] ?></td>
        <td><?= $row['cloth_category'] ?></td>
        <td><?= $row['cloth_size'] ?></td>
        <td>₹<?= $row['cloth_price'] ?></td>
        <td><?= $row['cloth_desc'] ?></td>
        <td class="action-buttons">
          <a href="edit_sale.php?id=<?= $row['id'] ?>" class="edit">Edit</a>
          <a href="delete_sale.php?id=<?= $row['id'] ?>" class="delete" onclick="return confirm('Delete this sale item?')">Delete</a>
        </td>
      </tr>
    <?php } ?>
  </table>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php $conn->close(); ?>
