<?php
session_start();
$cart = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];
$total = 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Shopping Cart - Velvet Vogue</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    .cart-image {
      width: 100px;
      height: auto;
      object-fit: cover;
      border-radius: 10px;
    }
  </style>
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand fw-bold" href="#">Velvet Vogue</a>
    <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse " id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="index.html">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="products.php">Shop</a></li>
        <li class="nav-item"><a class="nav-link active" href="cart.php">Cart</a></li>
      </ul>
    </div>
  </div>
</nav>

<div class="container my-5">
  <h2 class="mb-4">Your Shopping Cart</h2>
  <?php if (empty($cart)): ?>
    <p class="text-muted">Your cart is empty.</p>
    <a href="products.php" class="btn btn-dark">Continue Shopping</a>
  <?php else: ?>
    <table class="table table-bordered align-middle bg-white">
      <thead class="table-dark">
        <tr>
          <th scope="col">Image</th>
          <th scope="col">Product</th>
          <th scope="col">Price</th>
          <th scope="col">Quantity</th>
          <th scope="col">Total</th>
          <th scope="col">Action</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($cart as $item): 
          $item_total = $item['price'] * $item['quantity'];
          $total += $item_total;
        ?>
        <tr>
          <td><img src="uploads/<?php echo htmlspecialchars($item['image']); ?>" class="cart-image"></td>
          <td><?php echo htmlspecialchars($item['name']); ?></td>
          <td>$<?php echo number_format($item['price'], 2); ?></td>
          <td><?php echo $item['quantity']; ?></td>
          <td>$<?php echo number_format($item_total, 2); ?></td>
          <td>
            <a href="remove_from_cart.php?id=<?php echo $item['id']; ?>" class="btn btn-sm btn-danger">Remove</a>
          </td>
        </tr>
        <?php endforeach; ?>
        <tr>
          <td colspan="4" class="text-end fw-bold">Total:</td>
          <td colspan="2" class="fw-bold">$<?php echo number_format($total, 2); ?></td>
        </tr>
      </tbody>
    </table>

    <div class="text-end">
      <a href="checkout.php" class="btn btn-success btn-lg">Proceed to Checkout</a>
    </div>
  <?php endif; ?>
</div>

</body>
</html>
