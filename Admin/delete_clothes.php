<?php
include 'db_config.php';

if (isset($_GET['id'])) {
  $id = $_GET['id'];

  // Optional: Delete image file from uploads folder
  $result = $conn->query("SELECT image_url FROM cloth_rent WHERE id = $id");
  if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $image_path = $row['image_url'];
    if (file_exists($image_path)) {
      unlink($image_path); // delete image
    }
  }

  // Delete record from DB
  $sql = "DELETE FROM cloth_rent WHERE id = $id";
  if ($conn->query($sql) === TRUE) {
    header("Location: view_clothes.php"); // redirect back to dashboard
    exit();
  } else {
    echo "❌ Error deleting item: " . $conn->error;
  }
} else {
  echo "❌ Invalid request.";
}

$conn->close();
?>
