<?php include 'includes/header.php'; ?>

<section class="hero">
    <h2>Welcome to Campus Marketplace</h2>
    <p>
        Discover great products, shop easily, manage your cart, and enjoy a smooth online
        buying experience. This project is designed like a mini Amazon or Facebook Marketplace website.
    </p>

    <div class="hero-buttons">
        <a href="products.php" class="btn-primary">Start Shopping</a>
        <a href="register.php" class="btn-secondary">Create Account</a>
    </div>
</section>

<h2 class="section-title">Shop by Category</h2>

<div class="category-grid category-grid-new">
    <a href="products.php?category=Electronics" class="category-card category-link-card">
        <div class="icon">💻</div>
        <h3>Electronics</h3>
        <p>Laptops, phones, headphones, speakers, and more gadgets.</p>
        <span class="shop-now-text">Explore Electronics →</span>
    </a>

    <a href="products.php?category=Fashion" class="category-card category-link-card">
        <div class="icon">👕</div>
        <h3>Fashion</h3>
        <p>Men and women clothing, jackets, shirts, dresses, and shoes.</p>
        <span class="shop-now-text">Explore Fashion →</span>
    </a>

    <a href="products.php?category=Home" class="category-card category-link-card">
        <div class="icon">🏠</div>
        <h3>Home</h3>
        <p>Decor, lamps, cushions, curtains, furniture, and daily home items.</p>
        <span class="shop-now-text">Explore Home →</span>
    </a>

    <a href="products.php?category=Books" class="category-card category-link-card">
        <div class="icon">📚</div>
        <h3>Books</h3>
        <p>Motivational, finance, fiction, self-growth, and study books.</p>
        <span class="shop-now-text">Explore Books →</span>
    </a>
</div>

<h2 class="section-title">Featured Products</h2>

<div class="product-grid">
    <?php
    $featured = $conn->query("SELECT * FROM products LIMIT 4");
    while ($row = $featured->fetch_assoc()):
    ?>
        <div class="product-card">
            <img src="<?php echo htmlspecialchars($row['image']); ?>" alt="<?php echo htmlspecialchars($row['name']); ?>">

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
