<?php include 'includes/header.php'; ?>

<?php
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['product_id'])) {
    $product_id = (int) $_POST['product_id'];

    if (isset($_SESSION['cart'][$product_id])) {
        $_SESSION['cart'][$product_id]++;
    } else {
        $_SESSION['cart'][$product_id] = 1;
    }

    echo "<div class='notice-box success-box'>Product added to cart successfully!</div>";
}

if (isset($_GET['remove'])) {
    $remove_id = (int) $_GET['remove'];
    unset($_SESSION['cart'][$remove_id]);
    echo "<div class='notice-box success-box'>Product removed from cart.</div>";
}
?>

<h2 class="section-title">Your Cart</h2>

<?php
if (empty($_SESSION['cart'])) {
    echo "<p>Your cart is empty.</p>";
} else {
    echo "<div class='product-grid'>";

    $total = 0;

    foreach ($_SESSION['cart'] as $product_id => $qty) {
        $stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
        $stmt->bind_param("i", $product_id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($row = $result->fetch_assoc()) {
            $subtotal = $row['price'] * $qty;
            $total += $subtotal;
            ?>
            
            <div class="product-card">
                <img src="<?php echo htmlspecialchars($row['image']); ?>" alt="product">

                <h3><?php echo htmlspecialchars($row['name']); ?></h3>
                <p><?php echo htmlspecialchars($row['description']); ?></p>
                <p><strong>Quantity:</strong> <?php echo $qty; ?></p>
                <p><strong>Price:</strong> $<?php echo number_format($row['price'], 2); ?></p>
                <p><strong>Subtotal:</strong> $<?php echo number_format($subtotal, 2); ?></p>

                <a class="btn-link" href="cart.php?remove=<?php echo $row['id']; ?>">Remove</a>
            </div>

            <?php
        }
    }

    echo "</div>";
    echo "<h3 style='margin-top: 25px;'>Total: $" . number_format($total, 2) . "</h3>";
    echo "<br><a class='btn-link' href='checkout.php'>Proceed to Checkout</a>";
}
?>

<?php include 'includes/footer.php'; ?>
