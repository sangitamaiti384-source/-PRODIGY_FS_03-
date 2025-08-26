<?php
session_start();

if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    die("🛒 Your cart is empty! <a href='products.php'>Shop Now</a>");
}

echo "<h2>Your Shopping Cart</h2>";
$total = 0;

foreach ($_SESSION['cart'] as $index => $item) {
    echo "<div style='border:1px solid #ccc; margin:10px; padding:10px;'>";
    echo "<h3>" . $item['name'] . "</h3>";
    echo "<p>Price: $" . $item['price'] . "</p>";
    echo "<p>Quantity: " . $item['quantity'] . "</p>";

    echo "<a href='remove_from_cart.php?index=$index'>❌ Remove</a>";
    echo "</div>";

    $total += $item['price'] * $item['quantity'];
}

echo "<h3>Total: $" . $total . "</h3>";
echo "<a href='checkout.php'>Proceed to Checkout</a>";
