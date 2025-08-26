<?php
require_once 'db.php';

// Customer must be logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Get orders of this customer
$res = $conn->query("SELECT * FROM orders WHERE user_id = $user_id ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>My Orders</title>
</head>
<body>
<h1>My Orders</h1>
<a href="index.php">🏠 Home</a> |
<a href="cart.php">🛒 Cart</a> |
<a href="logout.php">🚪 Logout</a>
<hr>

<?php if ($res->num_rows > 0): ?>
    <?php while($order = $res->fetch_assoc()): ?>
        <div style="border:1px solid #ccc; padding:10px; margin-bottom:10px;">
            <h3>Order #<?= $order['id'] ?> </h3>
            <p><b>Date:</b> <?= $order['created_at'] ?></p>
            <p><b>Total:</b> $<?= number_format($order['total'], 2) ?></p>
            <p><b>Status:</b> <?= ucfirst($order['status']) ?></p>
            <p><b>Shipping Address:</b> <?= $order['shipping_address'] ?></p>

            <!-- Order items -->
            <ul>
            <?php
            $oid = $order['id'];
            $items = $conn->query("SELECT oi.*, p.name FROM order_items oi
                                   JOIN products p ON oi.product_id = p.id
                                   WHERE oi.order_id = $oid");
            while($item = $items->fetch_assoc()):
            ?>
                <li><?= $item['name'] ?> (x<?= $item['quantity'] ?>) -
                    $<?= number_format($item['price'] * $item['quantity'], 2) ?>
                </li>
            <?php endwhile; ?>
            </ul>
        </div>
    <?php endwhile; ?>
<?php else: ?>
    <p>No orders found.</p>
<?php endif; ?>

</body>
</html>
