<?php
session_start();
$conn = new mysqli("localhost", "root", "", "velvet_vogue");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    header("Location: cart.php?error=Cart is empty");
    exit;
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $conn->real_escape_string($_POST['name']);
    $email = $conn->real_escape_string($_POST['email']);
    $address = $conn->real_escape_string($_POST['address']);
    $total = 0;
    foreach ($_SESSION['cart'] as $item) {
        $total += $item['price'] * $item['quantity'];
    }
    $stmt = $conn->prepare("INSERT INTO orders (name, email, address, total, order_date) VALUES (?, ?, ?, ?, NOW())");
    $stmt->bind_param("sssd", $name, $email, $address, $total);
    $stmt->execute();
    $order_id = $stmt->insert_id;
    $item_stmt = $conn->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
    foreach ($_SESSION['cart'] as $item) {
        $item_stmt->bind_param("iiid", $order_id, $item['id'], $item['quantity'], $item['price']);
        $item_stmt->execute();
    }
    $_SESSION['cart'] = []; 
    $conn->close();
    header("Location: thank_you.php?order_id=$order_id");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Checkout - Velvet Vogue</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
  <h2 class="mb-4">Checkout</h2>
  <div class="row">
    <div class="col-md-6">
      <form method="POST">
        <div class="mb-3">
          <label for="name" class="form-label">Full Name</label>
          <input type="text" class="form-control" name="name" required>
        </div>
        <div class="mb-3">
          <label for="email" class="form-label">Email Address</label>
          <input type="email" class="form-control" name="email" required>
        </div>
        <div class="mb-3">
          <label for="address" class="form-label">Shipping Address</label>
          <textarea class="form-control" name="address" rows="3" required></textarea>
        </div>
        <button type="submit" class="btn btn-dark">Place Order</button>
      </form>
    </div>
    <div class="col-md-6">
      <h4>Your Cart</h4>
      <ul class="list-group mb-3">
        <?php
          $total = 0;
          foreach ($_SESSION['cart'] as $item):
            $subtotal = $item['price'] * $item['quantity'];
            $total += $subtotal;
        ?>
        <li class="list-group-item d-flex justify-content-between lh-sm">
          <div>
            <h6 class="my-0"><?php echo htmlspecialchars($item['name']); ?> x <?php echo $item['quantity']; ?></h6>
          </div>
          <span class="text-muted">$<?php echo number_format($subtotal, 2); ?></span>
        </li>
        <?php endforeach; ?>
        <li class="list-group-item d-flex justify-content-between">
          <span>Total (USD)</span>
          <strong>$<?php echo number_format($total, 2); ?></strong>
        </li>
      </ul>
    </div>
  </div>
</div>
</body>
</html>
