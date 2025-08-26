<?php
require_once "config.php";

// Ensure user logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Ensure cart not empty
if (empty($_SESSION['cart'])) {
    echo "<div class='alert alert-warning'>Your cart is empty! <a href='products.php'>Shop Now</a></div>";
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id = $_SESSION['user_id'];
    $address = $_POST['address'];
    $total = 0;

    foreach ($_SESSION['cart'] as $item) {
        $total += $item['price'] * $item['qty'];
    }

    // Save order
    $stmt = $conn->prepare("INSERT INTO orders (user_id, total_price, address) VALUES (?, ?, ?)");
    $stmt->bind_param("ids", $user_id, $total, $address);
    $stmt->execute();
    $order_id = $stmt->insert_id;

    // Save order items
    foreach ($_SESSION['cart'] as $item) {
        $stmt = $conn->prepare("INSERT INTO order_items (order_id, product_name, price, qty) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("isdi", $order_id, $item['name'], $item['price'], $item['qty']);
        $stmt->execute();
    }

    // Clear cart
    $_SESSION['cart'] = [];

    echo "<div class='alert alert-success'>✅ Order placed successfully! <a href='products.php'>Continue Shopping</a></div>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Checkout</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">

    <h2 class="mb-4">✅ Checkout</h2>

    <form method="post">
        <div class="mb-3">
            <label for="address" class="form-label">Delivery Address:</label>
            <textarea name="address" id="address" class="form-control" required></textarea>
        </div>

        <button type="submit" class="btn btn-success">Place Order</button>
        <a href="cart.php" class="btn btn-secondary">Back to Cart</a>
    </form>

</body>
</html>
