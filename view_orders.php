<?php
require_once "config.php";

// Ensure admin login
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit;
}

if (!isset($_GET['id'])) {
    die("Invalid order!");
}

$order_id = $_GET['id'];
$sql = "SELECT * FROM order_items WHERE order_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $order_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Order Details</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">

    <h2 class="mb-4">📦 Order #<?php echo $order_id; ?> Details</h2>
    <a href="admin_dashboard.php" class="btn btn-secondary mb-3">⬅️ Back</a>

    <?php if ($result->num_rows > 0): ?>
        <table class="table table-bordered">
            <thead class="table-dark">
                <tr>
                    <th>Product</th>
                    <th>Price (BDT)</th>
                    <th>Quantity</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $grand_total = 0;
                while ($row = $result->fetch_assoc()):
                    $sub_total = $row['price'] * $row['qty'];
                    $grand_total += $sub_total;
                ?>
                    <tr>
                        <td><?php echo $row['product_name']; ?></td>
                        <td><?php echo $row['price']; ?></td>
                        <td><?php echo $row['qty']; ?></td>
                        <td><?php echo $sub_total; ?></td>
                    </tr>
                <?php endwhile; ?>
                <tr>
                    <td colspan="3"><strong>Grand Total</strong></td>
                    <td><strong><?php echo $grand_total; ?> BDT</strong></td>
                </tr>
            </tbody>
        </table>
    <?php else: ?>
        <div class="alert alert-warning">No items found for this order.</div>
    <?php endif; ?>

</body>
</html>
