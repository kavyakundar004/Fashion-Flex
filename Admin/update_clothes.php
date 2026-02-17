<?php
include 'db_config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $id = $_POST['id'];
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

  $sql = "UPDATE cloth_rent SET 
            name=?, 
            category=?, 
            subcategory=?, 
            size=?, 
            rent_price=?, 
            deposit_amount=?, 
            stock=?, 
            `condition`=?, 
            description=?, 
            image_url=?,
            status=?
          WHERE id=?";

  $stmt = $conn->prepare($sql);
  $stmt->bind_param(
    "ssssddissssi", 
    $name, $category, $subcategory, $size, $rent_price, $deposit_amount, 
    $stock, $condition, $description, $image_url, $status, $id
  );

  if ($stmt->execute()) {
    header("Location: view_clothes.php");
    exit();
  } else {
    echo "❌ Error updating item: " . $stmt->error;
  }

  $stmt->close();
} else {
  echo "❌ Invalid request.";
}

$conn->close();
?>
