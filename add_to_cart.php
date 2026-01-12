<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!isset($_POST['product_id'], $_POST['quantity'])) {
        header("Location: products.php?error=Missing product data");
        exit;
    }

    $product_id = intval($_POST['product_id']);
    $quantity = intval($_POST['quantity']);

    if ($quantity < 1) {
        header("Location: product_details.php?id=$product_id&error=Invalid quantity");
        exit;
    }


    $conn = new mysqli("localhost", "root", "", "velvet_vogue");
    if ($conn->connect_error) {
        die("Database connection failed: " . $conn->connect_error);
    }

    $stmt = $conn->prepare("SELECT id, name, price, stock, image FROM products WHERE id = ?");
    $stmt->bind_param("i", $product_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows !== 1) {
        $conn->close();
        header("Location: products.php?error=Product not found");
        exit;
    }

    $product = $result->fetch_assoc();

    if ($quantity > $product['stock']) {
        $conn->close();
        header("Location: product_details.php?id=$product_id&error=Not enough stock available");
        exit;
    }

    // Initialize cart if not set
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    // Add/update product in cart
    if (isset($_SESSION['cart'][$product_id])) {
        $_SESSION['cart'][$product_id]['quantity'] += $quantity;
    } else {
        $_SESSION['cart'][$product_id] = [
            'id' => $product['id'],
            'name' => $product['name'],
            'price' => $product['price'],
            'image' => $product['image'],
            'quantity' => $quantity
        ];
    }

    $conn->close();
    header("Location: cart.php?success=Product added to cart");
    exit;
} else {
    // If not POST, redirect to products page
    header("Location: products.php");
    exit;
}
