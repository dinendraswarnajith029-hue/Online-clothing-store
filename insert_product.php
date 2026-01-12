<?php

$host = "localhost";
$username = "root";
$password = ""; 
$database = "velvet_vogue"; 

$conn = new mysqli($host, $username, $password, $database);

if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

$image_name = "";
if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
  $image_name = basename($_FILES['image']['name']);
  $target_dir = "uploads/";
  $target_file = $target_dir . $image_name;

  if (!is_dir($target_dir)) {
    mkdir($target_dir, 0777, true);
  }

  move_uploaded_file($_FILES['image']['tmp_name'], $target_file);
}
$name = $conn->real_escape_string($_POST['name']);
$description = $conn->real_escape_string($_POST['description']);
$price = floatval($_POST['price']);
$size = $conn->real_escape_string($_POST['size']);

$gender = $conn->real_escape_string($_POST['gender']);
$category = $conn->real_escape_string($_POST['category']);
$stock = intval($_POST['stock']);

$sql = "INSERT INTO products (name, description, price, image, size, gender, category, stock)
        VALUES ('$name', '$description', $price, '$image_name', '$size', '$gender', '$category', $stock)";

if ($conn->query($sql) === TRUE) {
  echo "<script>
          alert('Product added successfully!');
          window.location.href = 'add_product.html';
        </script>";
} else {
  echo "Error: " . $sql . "<br>" . $conn->error;
}

$conn->close();
?>
