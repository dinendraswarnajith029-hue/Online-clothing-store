<?php
session_start();
$conn = new mysqli("localhost", "root", "", "velvet_vogue");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: products.php?error=Product ID is missing or invalid");
    exit;
}

$product_id = intval($_GET['id']);
$stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
$stmt->bind_param("i", $product_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows !== 1) {
    header("Location: products.php?error=Product not found");
    exit;
}

$product = $result->fetch_assoc();
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title><?php echo htmlspecialchars($product['name']); ?> - Velvet Vogue</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    .product-image {
      max-height: 500px;
      object-fit: cover;
      border-radius: 10px;
    }
    .product-info-card {
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
      border-radius: 15px;
      padding: 25px;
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
    <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
      <ul class="navbar-nav">
        <li class="nav-item"><a class="nav-link" href="index.html">Home</a></li>
        <li class="nav-item"><a class="nav-link active" href="products.php">Shop</a></li>
        <li class="nav-item"><a class="nav-link" href="cart.php">Cart</a></li>
        <li class="nav-item"><a class="nav-link" href="contact.html">Contact</a></li>
      </ul>
    </div>
  </div>
</nav>
<div class="container my-5">
  <div class="row g-5">
    <div class="col-md-6">
      <img src="uploads/<?php echo htmlspecialchars($product['image']); ?>" 
           alt="<?php echo htmlspecialchars($product['name']); ?>" 
           class="img-fluid product-image w-100">
    </div>
    <div class="col-md-6">
      <div class="bg-white product-info-card">
        <h2 class="mb-3"><?php echo htmlspecialchars($product['name']); ?></h2>
        <p class="text-muted"><?php echo nl2br(htmlspecialchars($product['description'])); ?></p>
        <p><strong>Category:</strong> <?php echo htmlspecialchars($product['category']); ?></p>
        <p><strong>Gender:</strong> <?php echo htmlspecialchars($product['gender']); ?></p>
        <p><strong>Size:</strong> <?php echo htmlspecialchars($product['size']); ?></p>
        <p><strong>Stock:</strong> <?php echo htmlspecialchars($product['stock']); ?></p>
        <p class="fs-4 fw-bold text-primary">$<?php echo number_format($product['price'], 2); ?></p>

        <?php if ($product['stock'] > 0): ?>
          <form action="add_to_cart.php" method="POST">
            <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
            <div class="mb-3">
              <label for="quantity" class="form-label">Quantity:</label>
              <input type="number" name="quantity" id="quantity" value="1" min="1" max="<?php echo $product['stock']; ?>" class="form-control w-50" required>
            </div>
            <button type="submit" class="btn btn-dark btn-lg mt-2">Add to Cart</button>
          </form>
        <?php else: ?>
          <p class="text-danger fw-bold mt-4">Out of Stock</p>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>

</body>
</html>
