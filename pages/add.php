<?php
include('../connection/connection.php');


if(isset($_POST['submit'])){
  $name = $_POST['name'];
  $category = $_POST['category'];
  $price = $_POST['price'];
  $quantity = $_POST['quantity'];

  $stmt = $pdo->prepare("INSERT INTO products (name, category, price, quantity) VALUES (:n, :c, :p, :q)");
  $stmt->execute(['n'=>$name, 'c'=>$category, 'p'=>$price, 'q'=>$quantity]);

  header("Location: index.php");
}
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <title>Add Product</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
  </head>
  <body>
    <div class="container mt-4">
      <h2>Add New Product</h2>
      <form method="POST" class="mt-3">
        <div class="mb-3">
          <label class="form-label">Name</label>
          <input type="text" name="name" class="form-control" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Category</label>
          <input type="text" name="category" class="form-control" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Price ($)</label>
          <input type="number" step="0.01" name="price" class="form-control" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Quantity</label>
          <input type="number" name="quantity" class="form-control" required>
        </div>
        <button type="submit" name="submit" class="btn btn-success">Add</button>
        <a href="index.php" class="btn btn-secondary">Back</a>
      </form>
    </div>
  </body>
</html>
