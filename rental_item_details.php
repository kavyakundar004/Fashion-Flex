<?php
session_start();
if (!isset($_GET['id'])) {
    header('Location: buy_for_rent.php');
    exit;
}

$host = 'localhost';
$dbname = 'clothies_rental';
$username = 'root';
$password = '';

try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    $stmt = $conn->prepare("SELECT * FROM items_for_rent WHERE id = :id");
    $stmt->execute([':id' => $_GET['id']]);
    $item = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$item) {
        echo "Item not found.";
        exit;
    }
} catch (PDOException $e) {
    die("Error: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Item Details</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container py-5">
    <div class="row">
        <div class="col-md-6">
            <img src="<?= htmlspecialchars($item['image_path']) ?>" class="img-fluid" alt="Clothing Image">
        </div>
        <div class="col-md-6">
            <h2><?= htmlspecialchars($item['item_name']) ?></h2>
            <p><strong>Category:</strong> <?= htmlspecialchars($item['category']) ?></p>
            <p><strong>Subcategory:</strong> <?= htmlspecialchars($item['subcategory']) ?></p>
            <p><strong>Size:</strong> <?= htmlspecialchars($item['size']) ?></p>
            <p><strong>Description:</strong> <?= htmlspecialchars($item['description']) ?></p>
            <p><strong>Price:</strong> $<?= htmlspecialchars($item['price']) ?>/day</p>
            <p><strong>Owner:</strong> <?= htmlspecialchars($item['owner_name']) ?> (<?= htmlspecialchars($item['contact_info']) ?>)</p>

            <a href="rental_confirmation.php?item_id=<?= $item['id'] ?>" class="btn btn-success mt-3">
    Proceed to Payment
</a>

        </div>
    </div>
</div>
</body>
</html>
