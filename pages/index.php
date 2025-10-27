<?php
include('../connection/connection.php');

?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <title>Product Inventory</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
  </head>

  <body>
    <div class="container mt-4">
      <div class="d-flex justify-content-between mb-3">
        <h2>Product Inventory</h2>
        <a href="add.php" class="btn btn-primary">+ Add Product</a>
      </div>

      <table class="table table-bordered table-striped">
        <thead class="table-dark">
          <tr>
            <th>Id</th>
            <th>Name</th>
            <th>Category</th>
            <th>Price ($)</th>
            <th>Quantity</th>
            <th>Status</th>
            <th colspan="2">Action</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $query = $pdo->query("SELECT * FROM products");
          $result = $query->fetchAll(PDO::FETCH_ASSOC);
          foreach($result as $product){ ?>
            <tr>
              <td><?= $product['id'] ?></td>
              <td><?= $product['name'] ?></td>
              <td><?= $product['category'] ?></td>
              <td><?= $product['price'] ?></td>
              <td><?= $product['quantity'] ?></td>
              <td>
                <?php if($product['quantity'] < 10): ?>
                  <span class="badge bg-danger">Low Stock</span>
                <?php else: ?>
                  <span class="badge bg-success">OK</span>
                <?php endif; ?>
              </td>
              <td><a href="update.php?id=<?= $product['id'] ?>" class="btn btn-success btn-sm">Edit</a></td>
              <td><a href="delete.php?id=<?= $product['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete this product?')">Delete</a></td>
            </tr>
          <?php } ?>
        </tbody>
      </table>
    </div>
  </body>
</html>
