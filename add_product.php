<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once "config.php";
session_start();

// Only Admin check (later we can extend)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $description = $_POST['description'];
    $price = $_POST['price'];

    $sql = "INSERT INTO products (name, description, price) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssd", $name, $description, $price);

    if ($stmt->execute()) {
        echo "✅ Product added successfully!";
    } else {
        echo "❌ Error: " . $conn->error;
    }
}
?>

<h2>Add Product</h2>
<form method="post">
    Name: <input type="text" name="name" required><br><br>
    Description: <textarea name="description"></textarea><br><br>
    Price: <input type="number" step="0.01" name="price" required><br><br>
    <button type="submit">Add Product</button>
</form>
