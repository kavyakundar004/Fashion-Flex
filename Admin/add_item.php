<?php
include 'db_config.php'; // Connects to database

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $category = $_POST['category'];
    $subcategory = $_POST['subcategory'];
    $size = $_POST['size'];
    $rent_price = $_POST['rent_price'];
    $deposit_amount = $_POST['deposit_amount'];
    $stock = $_POST['stock'];
    $condition = $_POST['condition'];
    $description = $_POST['description'];
    $image_url = $_POST['image_url'];
    $status = $_POST['status'];

    $sql = "INSERT INTO cloth_rent (name, category, subcategory, size, rent_price, deposit_amount, stock, `condition`, description, image_url, status) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssddissss", $name, $category, $subcategory, $size, $rent_price, $deposit_amount, $stock, $condition, $description, $image_url, $status);

    if ($stmt->execute()) {
        echo "Cloth item added successfully!";
    } else {
        echo "Error: " . $stmt->error;
    }
}
?>

<h2>Add New Clothing Item</h2>
<form method="POST">
  <label>Name:</label><input type="text" name="name" required><br>
  <label>Category:</label><input type="text" name="category" required><br>
  <label>Subcategory:</label><input type="text" name="subcategory" required><br>
  <label>Size:</label><input type="text" name="size" required><br>
  <label>Rent Price:</label><input type="number" step="0.01" name="rent_price" required><br>
  <label>Deposit Amount:</label><input type="number" step="0.01" name="deposit_amount" required><br>
  <label>Stock:</label><input type="number" name="stock" required><br>
  <label>Condition:</label><input type="text" name="condition" required><br>
  <label>Description:</label><textarea name="description" required></textarea><br>
  <label>Image URL:</label><input type="text" name="image_url" required><br>

  <label>Status:</label>
  <select name="status" required>
    <option value="Available">Available</option>
    <option value="Unavailable">Unavailable</option>
  </select><br><br>

  <input type="submit" value="Add Item">
</form>