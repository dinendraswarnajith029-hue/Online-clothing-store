
<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Velvet Vogue</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
</head>
<body class="bg-light">


<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand fw-bold" href="#">Velvet Vogue</a>
    <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse " id="navbarNav">
      <ul class="navbar-nav">
        <li class="nav-item"><a class="nav-link active" href="index.php">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="products.php">Shop</a></li>
        <li class="nav-item"><a class="nav-link" href="cart.php">Cart</a></li>
        <li class="nav-item"><a class="nav-link" href="contact.html">Contact</a></li>
      </ul>
    </div>
  </div>
</nav>

<
<section class="hero text-center text-white d-flex align-items-center justify-content-center background-image"
 style="background-image: url('fb.jpeg'); height: 60vh; background-size: cover;background-position: center; background-repeat: no-repeat">
  <div class="container">
    <h1 class="display-4 fw-bold" style="color: rgb(218, 12, 125);">Style that Speaks</h1>
    <h4 class="lead" style="color: rgb(236, 19, 225);">Discover the latest fashion trends at Velvet Vogue</h4>
    <a href="products.php" class="btn btn-light btn-lg mt-3">Shop Now</a>
  </div>
</section>

<section class="container my-5">
  <h2 class="text-center mb-4">Our Products</h2>
  <div class="row">
    <?php

      $conn = new mysqli("localhost", "root", "", "velvet_vogue");
      if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
      }
      $conditions = [];
      if (!empty($_GET['gender'])) {
        $gender = $conn->real_escape_string($_GET['gender']);
        $conditions[] = "gender = '$gender'";
      }
      if (!empty($_GET['size'])) {
        $size = $conn->real_escape_string($_GET['size']);
        $conditions[] = "size = '$size'";
      }
      if (!empty($_GET['price'])) {
        if ($_GET['price'] == 'low') {
          $conditions[] = "price < 50";
        } elseif ($_GET['price'] == 'medium') {
          $conditions[] = "price BETWEEN 50 AND 100";
        } elseif ($_GET['price'] == 'high') {
          $conditions[] = "price > 100";
        }
      }
      $query = "SELECT * FROM products";
      if (count($conditions) > 0) {
        $query .= " WHERE " . implode(" AND ", $conditions);
      }
      $result = $conn->query($query);
      if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
          echo '<div class="col-md-4 mb-4">';
          echo '  <div class="card h-100">';
          echo '    <img src="uploads/' . $row['image'] . '" class="card-img-top" alt="' . $row['name'] . '">';
          echo '    <div class="card-body">';
          echo '      <h5 class="card-title">' . $row['name'] . '</h5>';
          echo '      <p class="card-text">$' . $row['price'] . '</p>';
          echo '      <a href="product-details.php?id=' . $row['id'] . '" class="btn btn-dark">View Details</a>';
          echo '    </div>';
          echo '  </div>';
          echo '</div>';
        }
      } else {
        echo "<p class='text-muted'>No products found.</p>";
      }

      $conn->close();
    ?>
  </div>
</div>


<footer class="bg-dark text-white text-center p-3 mt-5">
      <-----------------------------------------WELLCOME---------------------------------------->
</footer>

</body>
</html>