<?php
require_once __DIR__ . '/includes/functions.php';
requireLogin();

// Handle quantity updates / removals posted from this page.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'update') {
        $cartId = (int) ($_POST['cart_id'] ?? 0);
        $qty    = max(1, (int) ($_POST['quantity'] ?? 1));
        $stmt = $pdo->prepare("UPDATE cart SET quantity = ? WHERE id = ? AND user_id = ?");
        $stmt->execute([$qty, $cartId, $_SESSION['user_id']]);
    } elseif ($action === 'remove') {
        $cartId = (int) ($_POST['cart_id'] ?? 0);
        $stmt = $pdo->prepare("DELETE FROM cart WHERE id = ? AND user_id = ?");
        $stmt->execute([$cartId, $_SESSION['user_id']]);
        setFlash('success', 'Item removed from cart.');
    }
    header('Location: cart.php');
    exit;
}

$stmt = $pdo->prepare(
    "SELECT c.id AS cart_id, c.quantity, p.id AS product_id, p.name, p.icon, p.price, p.unit, p.stock
     FROM cart c JOIN products p ON p.id = c.product_id
     WHERE c.user_id = ?
     ORDER BY c.added_at DESC"
);
$stmt->execute([$_SESSION['user_id']]);
$items = $stmt->fetchAll();

$subtotal = 0;
foreach ($items as $item) {
    $subtotal += $item['price'] * $item['quantity'];
}
$deliveryFee = $subtotal > 0 ? 50 : 0;
$total = $subtotal + $deliveryFee;

$pageTitle = 'Your cart';
include __DIR__ . '/includes/header.php';
?>

<div class="wrap cart-page">
    <h1>Your cart</h1>

    <?php if (!$items): ?>
        <div class="empty-state">
            <span class="ic">🛒</span>
            <p>Your cart is empty right now.</p>
            <a href="index.php#shop" class="btn btn-primary">Browse vegetables</a>
        </div>
    <?php else: ?>
        <table class="cart-table">
            <thead>
                <tr>
                    <th>Item</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Line total</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($items as $item): ?>
                <tr>
                    <td>
                        <div class="cart-item-name">
                            <span class="ic"><?= $item['icon'] ?></span>
                            <?= e($item['name']) ?>
                        </div>
                    </td>
                    <td>Nrs <?= number_format($item['price'], 2) ?>/<?= e($item['unit']) ?></td>
                    <td>
                        <form method="POST" action="cart.php" class="qty-row" style="margin:0;">
                            <input type="hidden" name="action" value="update">
                            <input type="hidden" name="cart_id" value="<?= (int) $item['cart_id'] ?>">
                            <input type="number" name="quantity" value="<?= (int) $item['quantity'] ?>"
                                   min="1" max="<?= (int) $item['stock'] ?>"
                                   onchange="this.form.submit()" class="qty-input">
                        </form>
                    </td>
                    <td>Nrs <?= number_format($item['price'] * $item['quantity'], 2) ?></td>
                    <td>
                        <form method="POST" action="cart.php">
                            <input type="hidden" name="action" value="remove">
                            <input type="hidden" name="cart_id" value="<?= (int) $item['cart_id'] ?>">
                            <button type="submit" class="remove-link" style="background:none;border:none;cursor:pointer;">Remove</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>

        <div class="cart-summary">
            <div class="summary-row"><span>Subtotal</span><span>Nrs <?= number_format($subtotal, 2) ?></span></div>
            <div class="summary-row"><span>Delivery fee</span><span>Nrs <?= number_format($deliveryFee, 2) ?></span></div>
            <div class="summary-row total"><span>Total</span><span>Nrs <?= number_format($total, 2) ?></span></div>
            <a href="checkout.php" class="btn btn-primary btn-block" style="margin-top:16px;">Proceed to checkout</a>
        </div>
    <?php endif; ?>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
