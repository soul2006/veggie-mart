<?php
require_once __DIR__ . '/includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

if (!isLoggedIn()) {
    $_SESSION['redirect_after_login'] = 'index.php';
    setFlash('error', 'Please log in to add items to your cart.');
    header('Location: login.php');
    exit;
}

$productId = (int) ($_POST['product_id'] ?? 0);
$quantity  = max(1, (int) ($_POST['quantity'] ?? 1));

$stmt = $pdo->prepare("SELECT id, name, stock FROM products WHERE id = ?");
$stmt->execute([$productId]);
$product = $stmt->fetch();

if (!$product) {
    setFlash('error', 'That product could not be found.');
    header('Location: index.php');
    exit;
}

$quantity = min($quantity, (int) $product['stock']);

// Upsert: if already in cart, increase the quantity instead of duplicating a row.
$stmt = $pdo->prepare("SELECT id, quantity FROM cart WHERE user_id = ? AND product_id = ?");
$stmt->execute([$_SESSION['user_id'], $productId]);
$existing = $stmt->fetch();

if ($existing) {
    $newQty = min($existing['quantity'] + $quantity, (int) $product['stock']);
    $stmt = $pdo->prepare("UPDATE cart SET quantity = ? WHERE id = ?");
    $stmt->execute([$newQty, $existing['id']]);
} else {
    $stmt = $pdo->prepare("INSERT INTO cart (user_id, product_id, quantity) VALUES (?, ?, ?)");
    $stmt->execute([$_SESSION['user_id'], $productId, $quantity]);
}

setFlash('success', e($product['name']) . ' added to your cart.');
header('Location: ' . ($_SERVER['HTTP_REFERER'] ?? 'index.php'));
exit;
