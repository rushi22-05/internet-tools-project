<?php include 'includes/header.php'; ?>

<h2 class="section-title">Checkout</h2>

<?php
if (empty($_SESSION['cart'])) {
    echo "<p>Your cart is empty.</p>";
} else {
?>

<form action="place_order.php" method="POST">
    <label>Full Address</label>
    <textarea name="address" required></textarea>

    <label>Phone Number</label>
    <input type="text" name="phone" required>

    <button type="submit">Place Order</button>
</form>

<?php
}
?>

<?php include 'includes/footer.php'; ?>
