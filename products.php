<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Add Product - Velvet Vogue</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
  <h2></h2>
<section class="hero text-center text-white d-flex align-items-center justify-content-center background-image" 
  style="background-image: url('fb.jpeg'); height: 60vh; background-size: cover;background-position: center; background-repeat: no-repeat ">
  <div class="container">
    <h1 class="display-4 fw-bold ;" style="color: rgb(218, 12, 125);">Product</h1>
  </div>
</section>

  
<div class="container mt-4">
  <h2 class="mb-4">Our Collection</h2>
  <form method="GET" class="row mb-4">
    <div class="col-md-3">
      <select class="form-select" name="gender">
        <option value="">All Genders</option>
        <option value="male">Male</option>
        <option value="female">Female</option>
        <option value="unisex">Unisex</option>
      </select>
    </div>
    <div class="col-md-3">
      <select class="form-select" name="size">
        <option value="">All Sizes</option>
        <option value="S">S</option>
        <option value="M">M</option>
        <option value="L">L</option>
        <option value="XL">XL</option>
      </select>
    </div>
    <div class="col-md-3">
      <select class="form-select" name="price">
        <option value="">All Prices</option>
        <option value="low">Under $50</option>
        <option value="medium">$50-$100</option>
        <option value="high">Over $100</option>
      </select>
    </div>
    <div class="col-md-3">
      <button type="submit" class="btn btn-dark w-100">Apply Filters</button>
    </div>
  </form>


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
 <a class="nav-link" href="add_product.php">ADD iteam </a>
</footer>
</body>
</html>