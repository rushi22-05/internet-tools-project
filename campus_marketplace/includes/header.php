<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Campus Marketplace</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<header class="site-header">
    <div class="top-bar">
        <div class="logo-area">
            <div class="logo-icon">🛒</div>
            <div class="logo-text-wrap">
                <h1 class="logo-text">Campus Marketplace</h1>
                <p class="logo-subtext">Shop smart, live better</p>
            </div>
        </div>

        <nav class="nav-links">
            <a href="index.php">Home</a>
            <a href="products.php">Products</a>
            <a href="cart.php">Cart</a>
            <a href="my_orders.php">My Orders</a>
            <a href="logout.php">Logout</a>

            <?php if (isset($_SESSION['user_name'])): ?>
                <span class="welcome-text">Hi, <?php echo htmlspecialchars($_SESSION['user_name']); ?></span>
            <?php endif; ?>
        </nav>
    </div>
</header>

<div class="container">
