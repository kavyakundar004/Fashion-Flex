<?php
include 'db_config.php';

if (isset($_GET['id'])) {
  $id = $_GET['id'];

  // Fetch item details
  $sql = "SELECT * FROM cloth_rent WHERE id = $id";
  $result = $conn->query($sql);
  $item = $result->fetch_assoc();
} else {
  echo "❌ Invalid request.";
  exit();
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Edit Clothing Item</title>
  <style>
    body { font-family: Arial; padding: 20px; background: #f2f2f2; }
    .container { max-width: 700px; background: white; padding: 20px; margin: auto; border-radius: 10px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
    h2 { text-align: center; }
    label { display: block; margin-top: 10px; }
    input, select, textarea { width: 100%; padding: 8px; margin-top: 5px; }
    button { margin-top: 20px; padding: 10px 20px; background: #28a745; color: white; border: none; border-radius: 5px; }
  </style>
</head>
<body>
<div class="container">
  <h2>Edit Item - <?= $item['name'] ?></h2>
  <form action="update_clothes.php" method="POST">
    <input type="hidden" name="id" value="<?= $item['id'] ?>">

    <label>Name:</label>
    <input type="text" name="name" value="<?= $item['name'] ?>" required>

    <label>Category:</label>
    <select name="category">
      <option <?= $item['category'] == 'Ladies' ? 'selected' : '' ?>>Ladies</option>
      <option <?= $item['category'] == 'Mens' ? 'selected' : '' ?>>Mens</option>
      <option <?= $item['category'] == 'Kids' ? 'selected' : '' ?>>Kids</option>
    </select>

    <label>Subcategory:</label>
    <input type="text" name="subcategory" value="<?= $item['subcategory'] ?>" required>

    <label>Size:</label>
    <input type="text" name="size" value="<?= $item['size'] ?>" required>

    <label>Rent Price:</label>
    <input type="number" name="rent_price" value="<?= $item['rent_price'] ?>" step="0.01" required>

    <label>Deposit Amount:</label>
    <input type="number" name="deposit_amount" value="<?= $item['deposit_amount'] ?>" step="0.01">

    <label>Stock:</label>
    <input type="number" name="stock" value="<?= $item['stock'] ?>" required>

    <label>Condition:</label>
    <select name="condition">
      <option <?= $item['condition'] == 'New' ? 'selected' : '' ?>>New</option>
      <option <?= $item['condition'] == 'Good' ? 'selected' : '' ?>>Good</option>
      <option <?= $item['condition'] == 'Worn' ? 'selected' : '' ?>>Worn</option>
    </select>

    <label>Description:</label>
    <textarea name="description" rows="4"><?= $item['description'] ?></textarea>

    <label>Status:</label>
<select name="status">
  <option value="Available" <?= $item['status'] == 'Available' ? 'selected' : '' ?>>Available</option>
  <option value="Unavailable" <?= $item['status'] == 'Unavailable' ? 'selected' : '' ?>>Unavailable</option>
</select>


    <button type="submit">Update</button>
  </form>
</div>
</body>
</html>
