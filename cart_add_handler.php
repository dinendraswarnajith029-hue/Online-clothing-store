<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['product_id'], $_POST['quantity'])) {
    header("Location: products.php");
    exit;
}

$product_id = intval($_POST['product_id']);
$quantity = intval($_POST['quantity']);


if ($quantity < 1) {
    echo "Invalid quantity selected.";
    exit;
}


$conn = new mysqli("localhost", "root", "", "velvetvogue");
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

$sql = "SELECT * FROM products WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $product_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows !== 1) {
    echo "Product not found.";
    exit;
}

$product = $result->fetch_assoc();

if ($product['stock'] < $quantity) {
    echo "Only {$product['stock']} item(s) in stock.";
    exit;
}


if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

if (isset($_SESSION['cart'][$product_id])) {
    $_SESSION['cart'][$product_id]['quantity'] += $quantity;
} else {
    $_SESSION['cart'][$product_id] = [
        'name' => $product['name'],
        'price' => $product['price'],
        'quantity' => $quantity,
        'image' => $product['image']
    ];
}

$conn->close();


header("Location: cart.php");
exit;
?>
