<?php
$order_id = isset($_GET['order_id']) ? intval($_GET['order_id']) : 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Thank You - Velvet Vogue</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(135deg, #f8f9fa, #f0f0f0);
      height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
    }
    .thank-you-card {
      background-color: white;
      border-radius: 20px;
      padding: 40px;
      box-shadow: 0 10px 25px rgba(0,0,0,0.1);
      text-align: center;
      max-width: 600px;
    }
    .thank-you-card h1 {
      font-size: 2.5rem;
      color: #343a40;
    }
    .thank-you-card p {
      font-size: 1.2rem;
      color: #6c757d;
    }
    .btn-home {
      background-color: #343a40;
      color: white;
      padding: 10px 25px;
      border-radius: 50px;
      margin-top: 20px;
      text-decoration: none;
      transition: background-color 0.3s;
    }
    .btn-home:hover {
      background-color: #212529;
    }
    .icon {
      font-size: 4rem;
      color: #198754;
      margin-bottom: 20px;
    }
  </style>
</head>
<body>

<div class="thank-you-card">
  <div class="icon">✔️</div>
  <h1>Thank You for Your Order!</h1>
  <p>Your order has been placed successfully.</p>
  <?php if ($order_id): ?>
    <p><strong>Order ID:</strong> #<?php echo $order_id; ?></p>
  <?php endif; ?>
  <p>We’ll send you a confirmation email shortly.</p>
  <a href="index.html" class="btn-home">Return to Home</a>
</div>

</body>
</html>
