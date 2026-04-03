<?php include 'includes/header.php'; ?>

<h2 class="section-title">My Orders</h2>

<?php
if (!isset($_SESSION['user_id'])) {
    echo "<p>Please login first.</p>";
} else {
    $user_id = $_SESSION['user_id'];

    $stmt = $conn->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY id DESC");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 0) {
        echo "<p>No orders placed yet.</p>";
    } else {
        while ($row = $result->fetch_assoc()) {
            echo "<div class='product-card'>";
            echo "<h3>Order #" . $row['id'] . "</h3>";
            echo "<p><strong>Total:</strong> $" . number_format($row['total_amount'], 2) . "</p>";
            echo "<p><strong>Status:</strong> " . htmlspecialchars($row['status']) . "</p>";
            echo "<p><strong>Address:</strong> " . htmlspecialchars($row['address']) . "</p>";
            echo "<p><strong>Phone:</strong> " . htmlspecialchars($row['phone']) . "</p>";
            echo "<p><strong>Date:</strong> " . $row['created_at'] . "</p>";
            echo "</div><br>";
        }
    }
}
?>

<?php include 'includes/footer.php'; ?>
