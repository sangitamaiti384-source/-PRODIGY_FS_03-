<?php
require_once "config.php";

// Ensure cart exists
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Handle add to cart
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['product_id'])) {
    $item = [
        "id" => $_POST['product_id'],
        "name" => $_POST['product_name'],
        "price" => $_POST['product_price'],
        "qty" => 1
    ];
    $_SESSION['cart'][] = $item;
    header("Location: cart.php");
    exit;
}

// Handle remove from cart
if (isset($_GET['remove'])) {
    $remove_id = $_GET['remove'];
    foreach ($_SESSION['cart'] as $key => $item) {
        if ($item['id'] == $remove_id) {
            unset($_SESSION['cart'][$key]);
        }
    }
    $_SESSION['cart'] = array_values($_SESSION['cart']); // reindex
    header("Location: cart.php");
    exit;
}

// Calculate total
$total = 0;
foreach ($_SESSION['cart'] as $item) {
    $total += $item['price'] * $item['qty'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Cart</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">

    <h2 class="mb-4">🛒 Your Shopping Cart</h2>

    <a href="products.php" class="btn btn-primary mb-3">⬅️ Continue Shopping</a>
    <a href="logout.php" class="btn btn-danger mb-3">Logout</a>

    <?php if (!empty($_SESSION['cart'])): ?>
        <table class="table table-bordered">
            <thead class="table-dark">
                <tr>
                    <th>Product</th>
                    <th>Price (BDT)</th>
                    <th>Quantity</th>
                    <th>Total</th>
                    <th>Remove</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($_SESSION['cart'] as $item): ?>
                    <tr>
                        <td><?php echo $item['name']; ?></td>
                        <td><?php echo $item['price']; ?></td>
                        <td><?php echo $item['qty']; ?></td>
                        <td><?php echo $item['price'] * $item['qty']; ?></td>
                        <td>
                            <a href="cart.php?remove=<?php echo $item['id']; ?>" class="btn btn-sm btn-danger">❌</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <tr>
                    <td colspan="3"><strong>Grand Total</strong></td>
                    <td colspan="2"><strong><?php echo $total; ?> BDT</strong></td>
                </tr>
            </tbody>
        </table>

        <a href="checkout.php" class="btn btn-success">✅ Proceed to Checkout</a>

    <?php else: ?>
        <div class="alert alert-info">Your cart is empty.</div>
    <?php endif; ?>

</body>
</html>
