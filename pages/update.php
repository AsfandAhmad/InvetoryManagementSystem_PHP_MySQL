<?php
include('../connection/connection.php');

$id = $_GET['id'];

$stmt = $pdo->prepare("SELECT * FROM products WHERE id=:id");
$stmt->execute(['id'=>$id]);
$product = $stmt->fetch(PDO::FETCH_ASSOC);

if(isset($_POST['update'])){
  $price = $_POST['price'];
  $quantity = $_POST['quantity'];

  $update = $pdo->prepare("UPDATE products SET price=:p, quantity=:q WHERE id=:id");
  $update->execute(['p'=>$price, 'q'=>$quantity, 'id'=>$id]);

  header("Location: index.php");
}
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <title>Update Product</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
  </head>
  <body>
    <div class="container mt-4">
      <h2>Update Product</h2>
      <form method="POST" class="mt-3">
        <div class="mb-3">
          <label class="form-label">Name</label>
          <input type="text" value="<?= $product['name'] ?>" class="form-control" disabled>
        </div>
        <div class="mb-3">
          <label class="form-label">Category</label>
          <input type="text" value="<?= $product['category'] ?>" class="form-control" disabled>
        </div>
        <div class="mb-3">
          <label class="form-label">Price ($)</label>
          <input type="number" step="0.01" name="price" value="<?= $product['price'] ?>" class="form-control">
        </div>
        <div class="mb-3">
          <label class="form-label">Quantity</label>
          <input type="number" name="quantity" value="<?= $product['quantity'] ?>" class="form-control">
        </div>
        <button type="submit" name="update" class="btn btn-warning">Update</button>
        <a href="index.php" class="btn btn-secondary">Cancel</a>
      </form>
    </div>
  </body>
</html>
