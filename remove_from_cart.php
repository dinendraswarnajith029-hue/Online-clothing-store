<?php
session_start();

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $product_id = intval($_GET['id']);

    // Check if the product exists in the cart
    if (isset($_SESSION['cart'][$product_id])) {
        unset($_SESSION['cart'][$product_id]); // Remove it
    }
}

// Redirect back to cart page
header("Location: cart.php");
exit;
