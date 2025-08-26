<?php
session_start();
require_once "config.php";

if (!isset($_GET['id'])) {
    die("❌ Invalid Product ID");
}

$product_id = intval($_GET['id']);

$sql = "SELECT * FROM products WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $product_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    die("❌ Product not found!");
}

$product = $result->fetch_assoc();

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// check if already in cart
$found = false;
foreach ($_SESSION['cart'] as &$item) {
    if ($item['id'] == $product['id']) {
        $item['quantity'] += 1;
        $found = true;
        break;
    }
}

if (!$found) {
    $product['quantity'] = 1;
    $_SESSION['cart'][] = $product;
}

echo "✅ Product added to cart!";
echo "<br><a href='products.php'>Continue Shopping</a> | <a href='view_cart.php'>View Cart</a>";

<?php
session_start();
require_once "config.php";

if (!isset($_GET['id'])) {
    die("❌ Invalid Product ID");
}

$product_id = intval($_GET['id']);

$sql = "SELECT * FROM products WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $product_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    die("❌ Product not found!");
}

$product = $result->fetch_assoc();

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// check if already in cart
$found = false;
foreach ($_SESSION['cart'] as &$item) {
    if ($item['id'] == $product['id']) {
        $item['quantity'] += 1;
        $found = true;
        break;
    }
}

if (!$found) {
    $product['quantity'] = 1;
    $_SESSION['cart'][] = $product;
}

echo "✅ Product added to cart!";
echo "<br><a href='products.php'>Continue Shopping</a> | <a href='view_cart.php'>View Cart</a>";

<?php
session_start();
require_once "config.php";

if (!isset($_GET['id'])) {
    die("❌ Invalid Product ID");
}

$product_id = intval($_GET['id']);

$sql = "SELECT * FROM products WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $product_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    die("❌ Product not found!");
}

$product = $result->fetch_assoc();

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// check if already in cart
$found = false;
foreach ($_SESSION['cart'] as &$item) {
    if ($item['id'] == $product['id']) {
        $item['quantity'] += 1;
        $found = true;
        break;
    }
}

if (!$found) {
    $product['quantity'] = 1;
    $_SESSION['cart'][] = $product;
}

echo "✅ Product added to cart!";
echo "<br><a href='products.php'>Continue Shopping</a> | <a href='view_cart.php'>View Cart</a>";

<?php
session_start();
require_once "config.php";

if (!isset($_GET['id'])) {
    die("❌ Invalid Product ID");
}

$product_id = intval($_GET['id']);

$sql = "SELECT * FROM products WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $product_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    die("❌ Product not found!");
}

$product = $result->fetch_assoc();

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// check if already in cart
$found = false;
foreach ($_SESSION['cart'] as &$item) {
    if ($item['id'] == $product['id']) {
        $item['quantity'] += 1;
        $found = true;
        break;
    }
}

if (!$found) {
    $product['quantity'] = 1;
    $_SESSION['cart'][] = $product;
}

echo "✅ Product added to cart!";
echo "<br><a href='products.php'>Continue Shopping</a> | <a href='view_cart.php'>View Cart</a>";

<?php
session_start();
require_once "config.php";

if (!isset($_GET['id'])) {
    die("❌ Invalid Product ID");
}

$product_id = intval($_GET['id']);

$sql = "SELECT * FROM products WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $product_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    die("❌ Product not found!");
}

$product = $result->fetch_assoc();

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// check if already in cart
$found = false;
foreach ($_SESSION['cart'] as &$item) {
    if ($item['id'] == $product['id']) {
        $item['quantity'] += 1;
        $found = true;
        break;
    }
}

if (!$found) {
    $product['quantity'] = 1;
    $_SESSION['cart'][] = $product;
}

echo "✅ Product added to cart!";
echo "<br><a href='products.php'>Continue Shopping</a> | <a href='view_cart.php'>View Cart</a>";

<?php
session_start();
require_once "config.php";

if (!isset($_GET['id'])) {
    die("❌ Invalid Product ID");
}

$product_id = intval($_GET['id']);

$sql = "SELECT * FROM products WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $product_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    die("❌ Product not found!");
}

$product = $result->fetch_assoc();

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// check if already in cart
$found = false;
foreach ($_SESSION['cart'] as &$item) {
    if ($item['id'] == $product['id']) {
        $item['quantity'] += 1;
        $found = true;
        break;
    }
}

if (!$found) {
    $product['quantity'] = 1;
    $_SESSION['cart'][] = $product;
}

echo "✅ Product added to cart!";
echo "<br><a href='products.php'>Continue Shopping</a> | <a href='view_cart.php'>View Cart</a>";

<?php
session_start();
require_once "config.php";

if (!isset($_GET['id'])) {
    die("❌ Invalid Product ID");
}

$product_id = intval($_GET['id']);

$sql = "SELECT * FROM products WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $product_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    die("❌ Product not found!");
}

$product = $result->fetch_assoc();

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// check if already in cart
$found = false;
foreach ($_SESSION['cart'] as &$item) {
    if ($item['id'] == $product['id']) {
        $item['quantity'] += 1;
        $found = true;
        break;
    }
}

if (!$found) {
    $product['quantity'] = 1;
    $_SESSION['cart'][] = $product;
}

echo "✅ Product added to cart!";
echo "<br><a href='products.php'>Continue Shopping</a> | <a href='view_cart.php'>View Cart</a>";

<?php
session_start();
require_once "config.php";

if (!isset($_GET['id'])) {
    die("❌ Invalid Product ID");
}

$product_id = intval($_GET['id']);

$sql = "SELECT * FROM products WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $product_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    die("❌ Product not found!");
}

$product = $result->fetch_assoc();

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// check if already in cart
$found = false;
foreach ($_SESSION['cart'] as &$item) {
    if ($item['id'] == $product['id']) {
        $item['quantity'] += 1;
        $found = true;
        break;
    }
}

if (!$found) {
    $product['quantity'] = 1;
    $_SESSION['cart'][] = $product;
}

echo "✅ Product added to cart!";
echo "<br><a href='products.php'>Continue Shopping</a> | <a href='view_cart.php'>View Cart</a>";

<?php
session_start();
require_once "config.php";

if (!isset($_GET['id'])) {
    die("❌ Invalid Product ID");
}

$product_id = intval($_GET['id']);

$sql = "SELECT * FROM products WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $product_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    die("❌ Product not found!");
}

$product = $result->fetch_assoc();

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// check if already in cart
$found = false;
foreach ($_SESSION['cart'] as &$item) {
    if ($item['id'] == $product['id']) {
        $item['quantity'] += 1;
        $found = true;
        break;
    }
}

if (!$found) {
    $product['quantity'] = 1;
    $_SESSION['cart'][] = $product;
}

echo "✅ Product added to cart!";
echo "<br><a href='products.php'>Continue Shopping</a> | <a href='view_cart.php'>View Cart</a>";

<?php
session_start();
require_once "config.php";

if (!isset($_GET['id'])) {
    die("❌ Invalid Product ID");
}

$product_id = intval($_GET['id']);

$sql = "SELECT * FROM products WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $product_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    die("❌ Product not found!");
}

$product = $result->fetch_assoc();

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// check if already in cart
$found = false;
foreach ($_SESSION['cart'] as &$item) {
    if ($item['id'] == $product['id']) {
        $item['quantity'] += 1;
        $found = true;
        break;
    }
}

if (!$found) {
    $product['quantity'] = 1;
    $_SESSION['cart'][] = $product;
}

echo "✅ Product added to cart!";
echo "<br><a href='products.php'>Continue Shopping</a> | <a href='view_cart.php'>View Cart</a>";

<?php
session_start();
require_once "config.php";

if (!isset($_GET['id'])) {
    die("❌ Invalid Product ID");
}

$product_id = intval($_GET['id']);

$sql = "SELECT * FROM products WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $product_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    die("❌ Product not found!");
}

$product = $result->fetch_assoc();

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// check if already in cart
$found = false;
foreach ($_SESSION['cart'] as &$item) {
    if ($item['id'] == $product['id']) {
        $item['quantity'] += 1;
        $found = true;
        break;
    }
}

if (!$found) {
    $product['quantity'] = 1;
    $_SESSION['cart'][] = $product;
}

echo "✅ Product added to cart!";
echo "<br><a href='products.php'>Continue Shopping</a> | <a href='view_cart.php'>View Cart</a>";

<?php
session_start();
require_once "config.php";

if (!isset($_GET['id'])) {
    die("❌ Invalid Product ID");
}

$product_id = intval($_GET['id']);

$sql = "SELECT * FROM products WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $product_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    die("❌ Product not found!");
}

$product = $result->fetch_assoc();

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// check if already in cart
$found = false;
foreach ($_SESSION['cart'] as &$item) {
    if ($item['id'] == $product['id']) {
        $item['quantity'] += 1;
        $found = true;
        break;
    }
}

if (!$found) {
    $product['quantity'] = 1;
    $_SESSION['cart'][] = $product;
}

echo "✅ Product added to cart!";
echo "<br><a href='products.php'>Continue Shopping</a> | <a href='view_cart.php'>View Cart</a>";

<?php
session_start();
require_once "config.php";

if (!isset($_GET['id'])) {
    die("❌ Invalid Product ID");
}

$product_id = intval($_GET['id']);

$sql = "SELECT * FROM products WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $product_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    die("❌ Product not found!");
}

$product = $result->fetch_assoc();

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// check if already in cart
$found = false;
foreach ($_SESSION['cart'] as &$item) {
    if ($item['id'] == $product['id']) {
        $item['quantity'] += 1;
        $found = true;
        break;
    }
}

if (!$found) {
    $product['quantity'] = 1;
    $_SESSION['cart'][] = $product;
}

echo "✅ Product added to cart!";
echo "<br><a href='products.php'>Continue Shopping</a> | <a href='view_cart.php'>View Cart</a>";

<?php
session_start();
require_once "config.php";

if (!isset($_GET['id'])) {
    die("❌ Invalid Product ID");
}

$product_id = intval($_GET['id']);

$sql = "SELECT * FROM products WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $product_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    die("❌ Product not found!");
}

$product = $result->fetch_assoc();

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// check if already in cart
$found = false;
foreach ($_SESSION['cart'] as &$item) {
    if ($item['id'] == $product['id']) {
        $item['quantity'] += 1;
        $found = true;
        break;
    }
}

if (!$found) {
    $product['quantity'] = 1;
    $_SESSION['cart'][] = $product;
}

echo "✅ Product added to cart!";
echo "<br><a href='products.php'>Continue Shopping</a> | <a href='view_cart.php'>View Cart</a>";

<?php
session_start();
require_once "config.php";

if (!isset($_GET['id'])) {
    die("❌ Invalid Product ID");
}

$product_id = intval($_GET['id']);

$sql = "SELECT * FROM products WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $product_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    die("❌ Product not found!");
}

$product = $result->fetch_assoc();

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// check if already in cart
$found = false;
foreach ($_SESSION['cart'] as &$item) {
    if ($item['id'] == $product['id']) {
        $item['quantity'] += 1;
        $found = true;
        break;
    }
}

if (!$found) {
    $product['quantity'] = 1;
    $_SESSION['cart'][] = $product;
}

echo "✅ Product added to cart!";
echo "<br><a href='products.php'>Continue Shopping</a> | <a href='view_cart.php'>View Cart</a>";

<?php
session_start();
require_once "config.php";

if (!isset($_GET['id'])) {
    die("❌ Invalid Product ID");
}

$product_id = intval($_GET['id']);

$sql = "SELECT * FROM products WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $product_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    die("❌ Product not found!");
}

$product = $result->fetch_assoc();

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// check if already in cart
$found = false;
foreach ($_SESSION['cart'] as &$item) {
    if ($item['id'] == $product['id']) {
        $item['quantity'] += 1;
        $found = true;
        break;
    }
}

if (!$found) {
    $product['quantity'] = 1;
    $_SESSION['cart'][] = $product;
}

echo "✅ Product added to cart!";
echo "<br><a href='products.php'>Continue Shopping</a> | <a href='view_cart.php'>View Cart</a>";

<?php
session_start();
require_once "config.php";

if (!isset($_GET['id'])) {
    die("❌ Invalid Product ID");
}

$product_id = intval($_GET['id']);

$sql = "SELECT * FROM products WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $product_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    die("❌ Product not found!");
}

$product = $result->fetch_assoc();

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// check if already in cart
$found = false;
foreach ($_SESSION['cart'] as &$item) {
    if ($item['id'] == $product['id']) {
        $item['quantity'] += 1;
        $found = true;
        break;
    }
}

if (!$found) {
    $product['quantity'] = 1;
    $_SESSION['cart'][] = $product;
}

echo "✅ Product added to cart!";
echo "<br><a href='products.php'>Continue Shopping</a> | <a href='view_cart.php'>View Cart</a>";

<?php
session_start();
require_once "config.php";

if (!isset($_GET['id'])) {
    die("❌ Invalid Product ID");
}

$product_id = intval($_GET['id']);

$sql = "SELECT * FROM products WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $product_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    die("❌ Product not found!");
}

$product = $result->fetch_assoc();

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// check if already in cart
$found = false;
foreach ($_SESSION['cart'] as &$item) {
    if ($item['id'] == $product['id']) {
        $item['quantity'] += 1;
        $found = true;
        break;
    }
}

if (!$found) {
    $product['quantity'] = 1;
    $_SESSION['cart'][] = $product;
}

echo "✅ Product added to cart!";
echo "<br><a href='products.php'>Continue Shopping</a> | <a href='view_cart.php'>View Cart</a>";

<?php
session_start();
require_once "config.php";

if (!isset($_GET['id'])) {
    die("❌ Invalid Product ID");
}

$product_id = intval($_GET['id']);

$sql = "SELECT * FROM products WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $product_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    die("❌ Product not found!");
}

$product = $result->fetch_assoc();

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// check if already in cart
$found = false;
foreach ($_SESSION['cart'] as &$item) {
    if ($item['id'] == $product['id']) {
        $item['quantity'] += 1;
        $found = true;
        break;
    }
}

if (!$found) {
    $product['quantity'] = 1;
    $_SESSION['cart'][] = $product;
}

echo "✅ Product added to cart!";
echo "<br><a href='products.php'>Continue Shopping</a> | <a href='view_cart.php'>View Cart</a>";

<?php
session_start();
require_once "config.php";

if (!isset($_GET['id'])) {
    die("❌ Invalid Product ID");
}

$product_id = intval($_GET['id']);

$sql = "SELECT * FROM products WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $product_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    die("❌ Product not found!");
}

$product = $result->fetch_assoc();

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// check if already in cart
$found = false;
foreach ($_SESSION['cart'] as &$item) {
    if ($item['id'] == $product['id']) {
        $item['quantity'] += 1;
        $found = true;
        break;
    }
}

if (!$found) {
    $product['quantity'] = 1;
    $_SESSION['cart'][] = $product;
}

echo "✅ Product added to cart!";
echo "<br><a href='products.php'>Continue Shopping</a> | <a href='view_cart.php'>View Cart</a>";

<?php
session_start();
require_once "config.php";

if (!isset($_GET['id'])) {
    die("❌ Invalid Product ID");
}

$product_id = intval($_GET['id']);

$sql = "SELECT * FROM products WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $product_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    die("❌ Product not found!");
}

$product = $result->fetch_assoc();

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// check if already in cart
$found = false;
foreach ($_SESSION['cart'] as &$item) {
    if ($item['id'] == $product['id']) {
        $item['quantity'] += 1;
        $found = true;
        break;
    }
}

if (!$found) {
    $product['quantity'] = 1;
    $_SESSION['cart'][] = $product;
}

echo "✅ Product added to cart!";
echo "<br><a href='products.php'>Continue Shopping</a> | <a href='view_cart.php'>View Cart</a>";

<?php
session_start();
require_once "config.php";

if (!isset($_GET['id'])) {
    die("❌ Invalid Product ID");
}

$product_id = intval($_GET['id']);

$sql = "SELECT * FROM products WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $product_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    die("❌ Product not found!");
}

$product = $result->fetch_assoc();

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// check if already in cart
$found = false;
foreach ($_SESSION['cart'] as &$item) {
    if ($item['id'] == $product['id']) {
        $item['quantity'] += 1;
        $found = true;
        break;
    }
}

if (!$found) {
    $product['quantity'] = 1;
    $_SESSION['cart'][] = $product;
}

echo "✅ Product added to cart!";
echo "<br><a href='products.php'>Continue Shopping</a> | <a href='view_cart.php'>View Cart</a>";

<?php
session_start();
require_once "config.php";

if (!isset($_GET['id'])) {
    die("❌ Invalid Product ID");
}

$product_id = intval($_GET['id']);

$sql = "SELECT * FROM products WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $product_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    die("❌ Product not found!");
}

$product = $result->fetch_assoc();

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// check if already in cart
$found = false;
foreach ($_SESSION['cart'] as &$item) {
    if ($item['id'] == $product['id']) {
        $item['quantity'] += 1;
        $found = true;
        break;
    }
}

if (!$found) {
    $product['quantity'] = 1;
    $_SESSION['cart'][] = $product;
}

echo "✅ Product added to cart!";
echo "<br><a href='products.php'>Continue Shopping</a> | <a href='view_cart.php'>View Cart</a>";

<?php
session_start();
require_once "config.php";

if (!isset($_GET['id'])) {
    die("❌ Invalid Product ID");
}

$product_id = intval($_GET['id']);

$sql = "SELECT * FROM products WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $product_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    die("❌ Product not found!");
}

$product = $result->fetch_assoc();

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// check if already in cart
$found = false;
foreach ($_SESSION['cart'] as &$item) {
    if ($item['id'] == $product['id']) {
        $item['quantity'] += 1;
        $found = true;
        break;
    }
}

if (!$found) {
    $product['quantity'] = 1;
    $_SESSION['cart'][] = $product;
}

echo "✅ Product added to cart!";
echo "<br><a href='products.php'>Continue Shopping</a> | <a href='view_cart.php'>View Cart</a>";
