<?php
require_once "config.php";

// Ensure admin login
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit;
}

// Fetch all orders
$sql = "SELECT orders.id, users.username, orders.total_price, orders.address, orders.created_at
        FROM orders
        JOIN users ON orders.user_id = users.id
        ORDER BY orders.created_at DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">

    <h2 class="mb-4">📊 Admin Dashboard - Orders</h2>

    <a href="logout.php" class="btn btn-danger mb-3">Logout</a>

    <?php if ($result->num_rows > 0): ?>
        <table class="table table-bordered">
            <thead class="table-dark">
                <tr>
                    <th>Order ID</th>
                    <th>Customer</th>
                    <th>Total (BDT)</th>
                    <th>Address</th>
                    <th>Date</th>
                    <th>View Items</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $row['id']; ?></td>
                        <td><?php echo $row['username']; ?></td>
                        <td><?php echo $row['total_price']; ?></td>
                        <td><?php echo $row['address']; ?></td>
                        <td><?php echo $row['created_at']; ?></td>
                        <td>
                            <a href="view_order.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-primary">🔍 View</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <div class="alert alert-info">No orders yet.</div>
    <?php endif; ?>

</body>
</html>
