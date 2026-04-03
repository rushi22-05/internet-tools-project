<?php
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    die("Please login first.");
}

if (empty($_SESSION['cart'])) {
    die("Cart is empty.");
}

$address = $_POST['address'];
$phone = $_POST['phone'];
$user_id = $_SESSION['user_id'];

$total = 0;

foreach ($_SESSION['cart'] as $product_id => $qty) {
    $stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->bind_param("i", $product_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        $total += $row['price'] * $qty;
    }
}

$stmt = $conn->prepare("INSERT INTO orders (user_id, total_amount, status, address, phone) VALUES (?, ?, 'Pending', ?, ?)");
$stmt->bind_param("idss", $user_id, $total, $address, $phone);
$stmt->execute();

$order_id = $conn->insert_id;

foreach ($_SESSION['cart'] as $product_id => $qty) {
    $stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->bind_param("i", $product_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        $stmt2 = $conn->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
        $stmt2->bind_param("iiid", $order_id, $product_id, $qty, $row['price']);
        $stmt2->execute();
    }
}

$_SESSION['cart'] = [];

header("Location: my_orders.php");
exit();
