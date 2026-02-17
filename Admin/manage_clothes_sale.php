<?php
include 'db_config.php';

if (isset($_POST['upload'])) {
    $cloth_name = $_POST['cloth_name'];
    $cloth_category = $_POST['cloth_category'];
    $cloth_price = $_POST['cloth_price'];
    $cloth_size = $_POST['cloth_size'];
    $cloth_color = $_POST['cloth_color'];
    $cloth_desc = $_POST['cloth_desc'];

    $image = $_FILES['image']['name'];
    $temp_image = $_FILES['image']['tmp_name'];
    $folder = "uploads/" . $image;

    if (move_uploaded_file($temp_image, $folder)) {
        $sql = "INSERT INTO items_for_sale (image_path, cloth_name, cloth_category, cloth_price, cloth_size, cloth_color, cloth_desc) 
                VALUES ('$folder', '$cloth_name', '$cloth_category', '$cloth_price', '$cloth_size', '$cloth_color', '$cloth_desc')";

        if (mysqli_query($conn, $sql)) {
            echo "<script>alert('Cloth uploaded successfully!');</script>";
        } else {
            echo "<script>alert('Error uploading cloth.');</script>";
        }
    } else {
        echo "<script>alert('Image upload failed!');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Clothes for Sale</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
      body {
        background: linear-gradient(135deg, #6a11cb, #2575fc);
        min-height: 100vh;
      }
      .page-header {
        background: rgba(255,255,255,0.9);
        border-radius: 12px;
        padding: 16px 24px;
        box-shadow: 0 6px 20px rgba(0,0,0,.15);
      }
      .card-form {
        border: none;
        border-radius: 16px;
        box-shadow: 0 10px 30px rgba(0,0,0,.2);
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
<body class="d-flex flex-column">
  <nav class="navbar navbar-dark bg-dark">
    <div class="container">
      <a class="navbar-brand fw-bold" href="#">FASHION FLEX - Admin</a>
      <div class="d-flex">
        <a href="../admin_panel.php" class="btn btn-outline-light btn-sm">Back to Dashboard</a>
      </div>
    </div>
  </nav>

  <div class="container my-5">
    <div class="row justify-content-center">
      <div class="col-lg-8">
        <div class="page-header mb-4 d-flex justify-content-between align-items-center">
          <h2 class="mb-0">Upload Clothes for Sale</h2>
          <a href="../admin_panel.php" class="btn btn-outline-primary">← Back</a>
        </div>

        <div class="card card-form">
          <div class="card-body p-4">
            <form method="post" enctype="multipart/form-data">
              <div class="mb-3">
                <label class="form-label">Product Image</label>
                <input type="file" name="image" class="form-control" required>
              </div>

              <div class="row g-3">
                <div class="col-md-6">
                  <label class="form-label">Cloth Name</label>
                  <input type="text" name="cloth_name" class="form-control" required>
                </div>
                <div class="col-md-6">
                  <label class="form-label">Category</label>
                  <input type="text" name="cloth_category" class="form-control" required>
                </div>
              </div>

              <div class="row g-3 mt-0">
                <div class="col-md-4">
                  <label class="form-label">Price</label>
                  <input type="number" step="0.01" name="cloth_price" class="form-control" required>
                </div>
                <div class="col-md-4">
                  <label class="form-label">Size</label>
                  <input type="text" name="cloth_size" class="form-control" required>
                </div>
                <div class="col-md-4">
                  <label class="form-label">Color</label>
                  <input type="text" name="cloth_color" class="form-control" required>
                </div>
              </div>

              <div class="mt-3">
                <label class="form-label">Description</label>
                <textarea name="cloth_desc" rows="4" class="form-control" required></textarea>
              </div>

              <div class="d-grid mt-4">
                <button type="submit" name="upload" class="btn btn-gradient text-white py-2">Upload</button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
