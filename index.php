<?php require_once 'header.php'; ?>
<?php
$res = $conn->query("SELECT * FROM products ORDER BY id DESC");
?>
<div class="row">
<?php while($p = $res->fetch_assoc()): ?>
  <div class="col-md-3">
    <div class="card">
      <img src="uploads/<?php echo $p['image']; ?>" class="card-img-top">
      <div class="card-body">
        <h5><?php echo $p['name']; ?></h5>
        <p><?php echo $p['price']; ?> USD</p>
        <a href="product.php?id=<?php echo $p['id']; ?>" class="btn btn-sm btn-secondary">View</a>
        <a href="add_to_cart.php?id=<?php echo $p['id']; ?>" class="btn btn-sm btn-primary">Add to Cart</a>
      </div>
    </div>
  </div>
<?php endwhile; ?>
</div>
<?php require_once 'footer.php'; ?>
