<?php include 'includes/header.php'; ?>

<?php
$category = isset($_GET['category']) ? $_GET['category'] : '';

if ($category != '') {
    $stmt = $conn->prepare("SELECT * FROM products WHERE category = ?");
    $stmt->bind_param("s", $category);
    $stmt->execute();
    $result = $stmt->get_result();
    $title = $category . " Products";
} else {
    $result = $conn->query("SELECT * FROM products");
    $title = "All Products";
}
?>

<h2 class="section-title"><?php echo htmlspecialchars($title); ?></h2>

<div class="product-grid">

<?php while ($row = $result->fetch_assoc()): ?>
    <div class="product-card">
        <img src="<?php echo htmlspecialchars($row['image']); ?>" alt="product">

        <h3><?php echo htmlspecialchars($row['name']); ?></h3>

        <p><?php echo htmlspecialchars($row['description']); ?></p>

        <div class="price">$<?php echo number_format($row['price'], 2); ?></div>

        <form action="cart.php" method="POST">
            <input type="hidden" name="product_id" value="<?php echo $row['id']; ?>">
            <button type="submit">Add to Cart</button>
        </form>
    </div>
<?php endwhile; ?>

</div>

<?php include 'includes/footer.php'; ?>
