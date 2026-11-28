<?php
require_once __DIR__ . '/includes/functions.php';

$products = $pdo->query("SELECT * FROM products ORDER BY name ASC")->fetchAll();

$pageTitle = 'Home';
include __DIR__ . '/includes/header.php';
?>

<section class="hero wrap">
    <div>
        <h1>Farm-fresh <span class="underline">vegetables</span>,<br>delivered to your door.</h1>
        <p class="lede">Hand-picked produce sourced straight from local growers every morning. No middlemen, no wilted shelves — just what's in season.</p>
        <div class="hero-actions">
            <a href="#shop" class="btn btn-primary">Start shopping</a>
            <a href="signup.php" class="btn btn-ghost">Create an account</a>
        </div>
    </div>
    <div class="hero-crate">
        <span>🥕</span><span>🍅</span><span>🥦</span>
        <span>🌽</span><span>🥬</span><span>🫑</span>
    </div>
</section>

<div class="wrap" id="shop">
    <div class="section-title">
        <h2>Today's harvest</h2>
        <span><?= count($products) ?> items available</span>
    </div>

    <div class="product-grid">
        <?php foreach ($products as $p): ?>
            <form class="product-card add-to-cart-form" method="POST" action="add_to_cart.php">
                <div class="price-tag">Nrs <?= number_format($p['price'], 2) ?>/<?= e($p['unit']) ?></div>
                <div class="product-icon"><?= $p['icon'] ?></div>
                <div class="product-name"><?= e($p['name']) ?></div>
                <div class="product-desc"><?= e($p['description']) ?></div>

                <input type="hidden" name="product_id" value="<?= (int) $p['id'] ?>">

                <div class="qty-row">
                    <button type="button" class="qty-minus" aria-label="Decrease quantity">−</button>
                    <input type="number" name="quantity" value="1" min="1" max="<?= (int) $p['stock'] ?>" class="qty-input">
                    <button type="button" class="qty-plus" aria-label="Increase quantity">+</button>
                </div>

                <button type="submit" class="btn btn-primary btn-block">Add to cart</button>
            </form>
        <?php endforeach; ?>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
