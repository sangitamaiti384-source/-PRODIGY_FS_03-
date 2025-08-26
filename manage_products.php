<?php
session_start();
require_once "config.php";

if (!isset($_SESSION['admin'])) {
    die("❌ Access Denied! <a href='admin_login.php'>Login as Admin</a>");
}

// Handle Delete
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM products WHERE id = $id");
    echo "✅ Product Deleted!<br>";
}

// Handle Add
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add'])) {
    $name = $_POST['name'];
    $price = $_POST['price'];
    $sql = "INSERT INTO products (name, price) VALUES (?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sd", $name, $price);
    $stmt->execute();
    echo "✅ Product Added!<br>";
}

// Fetch products
$result = $conn->query("SELECT * FROM products");
?>

<h2>📦 Manage Products</h2>

<h3>Add Product</h3>
<form method="post">
    Name: <input type="text" name="name" required>
    Price: <input type="number" step="0.01" name="price" required>
    <button type="submit" name="add">Add Product</button>
</form>

<hr>

<h3>All Products</h3>
<table border="1" cellpadding="10">
    <tr>
        <th>ID</th><th>Name</th><th>Price</th><th>Action</th>
    </tr>
    <?php while ($row = $result->fetch_assoc()) { ?>
        <tr>
            <td><?= $row['id']; ?></td>
            <td><?= $row['name']; ?></td>
            <td>$<?= $row['price']; ?></td>
            <td>
                <a href="manage_products.php?delete=<?= $row['id']; ?>">❌ Delete</a>
            </td>
        </tr>
    <?php } ?>
</table>
