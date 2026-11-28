<?php
require_once __DIR__ . '/functions.php';
$flash = getFlash();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= isset($pageTitle) ? e($pageTitle) . ' · Veggie Mart' : 'Veggie Mart' ?></title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,wght@0,500;0,600;1,500&family=Work+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="css/style.css">
</head>
<body>

<header class="site-header">
    <div class="wrap header-inner">
        <a href="index.php" class="brand">
            <span class="brand-mark">🥕</span>
            <span class="brand-text">Veggie<em>Mart</em></span>
        </a>

        <nav class="main-nav">
            <a href="index.php#shop">Shop</a>
            <a href="cart.php" class="cart-link">
                Cart
                <?php $c = cartCount(); if ($c > 0): ?>
                    <span class="cart-badge"><?= $c ?></span>
                <?php endif; ?>
            </a>

            <?php if (isLoggedIn()): ?>
                <span class="nav-user">Hi, <?= e(explode(' ', $_SESSION['user_name'])[0]) ?></span>
                <a href="logout.php" class="btn btn-ghost">Log out</a>
            <?php else: ?>
                <a href="login.php" class="btn btn-ghost">Log in</a>
                <a href="signup.php" class="btn btn-primary">Sign up</a>
            <?php endif; ?>
        </nav>
    </div>
</header>

<?php if ($flash): ?>
<div class="wrap">
    <div class="flash flash-<?= e($flash['type']) ?>"><?= e($flash['message']) ?></div>
</div>
<?php endif; ?>
