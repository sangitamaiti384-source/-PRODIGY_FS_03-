<?php
require_once 'guard.php'; // only logged in admin can access

echo "<h2>Manage Orders</h2>";

$res = $conn->query("
    SELECT o.*, u.name AS customer
    FROM orders o
    JOIN users u ON o.user_id = u.id
    ORDER BY o.id DESC
");

echo "<table border='1' cellpadding='8'>";
echo "<tr><th>ID</th><th>Customer</th><th>Total</th><th>Status</th><th>Change</th></tr>";

while($row = $res->fetch_assoc()) {
    echo "<tr>
        <td>{$row['id']}</td>
        <td>{$row['customer']}</td>
        <td>{$row['total']}</td>
        <td>{$row['status']}</td>
        <td>
            <form method='post'>
                <input type='hidden' name='order_id' value='{$row['id']}'>
                <select name='status'>
                    <option value='pending' " . ($row['status']=='pending'?'selected':'') . ">Pending</option>
                    <option value='processing' " . ($row['status']=='processing'?'selected':'') . ">Processing</option>
                    <option value='completed' " . ($row['status']=='completed'?'selected':'') . ">Completed</option>
                    <option value='cancelled' " . ($row['status']=='cancelled'?'selected':'') . ">Cancelled</option>
                </select>
                <button type='submit'>Update</button>
            </form>
        </td>
    </tr>";
}
echo "</table>";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $order_id = (int)$_POST['order_id'];
    $status = $_POST['status'];
    $conn->query("UPDATE orders SET status='$status' WHERE id=$order_id");
    header("Location: orders.php"); // refresh
    exit;
}
?>
