<?php
require_once __DIR__ . '/includes/functions.php';
requireLogin();

$stmt = $pdo->prepare(
    "SELECT c.id AS cart_id, c.quantity, p.id AS product_id, p.name, p.icon, p.price, p.unit
     FROM cart c JOIN products p ON p.id = c.product_id
     WHERE c.user_id = ?"
);
$stmt->execute([$_SESSION['user_id']]);
$items = $stmt->fetchAll();

if (!$items) {
    setFlash('error', 'Your cart is empty — add something before checking out.');
    header('Location: index.php');
    exit;
}

$subtotal    = 0;
foreach ($items as $item) $subtotal += $item['price'] * $item['quantity'];
$deliveryFee = 50;
$total       = $subtotal + $deliveryFee;

$pageTitle = 'Checkout';
include __DIR__ . '/includes/header.php';
?>

<div class="wrap checkout-grid">
    <div class="checkout-card">
        <h3>Delivery details</h3>
        <form method="POST" action="process_order.php" id="checkout-form">
            <div class="field">
                <label for="full_name">Full name</label>
                <input type="text" id="full_name" name="full_name" value="<?= e($_SESSION['user_name']) ?>" required>
            </div>
            <div class="field">
                <label for="address">Delivery address</label>
                <textarea id="address" name="address" rows="3" required placeholder="Street, city, landmark"></textarea>
            </div>
            <div class="field">
                <label for="phone">Phone number</label>
                <input type="tel" id="phone" name="phone" required>
            </div>

            <h3 style="margin-top:28px;">Payment method</h3>
            <div class="pay-options">
                <label class="pay-option active" id="opt-cod">
                    <input type="radio" name="payment_method" value="cod" checked> 💵 Cash on delivery
                </label>
                <label class="pay-option" id="opt-card">
                    <input type="radio" name="payment_method" value="card"> 💳 Card
                </label>
            </div>

            <div class="card-fields" id="card-fields">
                <div class="field">
                    <label for="card_number">Card number</label>
                    <input type="text" id="card_number" name="card_number" maxlength="19" placeholder="4242 4242 4242 4242">
                </div>
                <div class="field-row">
                    <div class="field">
                        <label for="card_expiry">Expiry (MM/YY)</label>
                        <input type="text" id="card_expiry" name="card_expiry" maxlength="5" placeholder="MM/YY">
                    </div>
                    <div class="field">
                        <label for="card_cvv">CVV</label>
                        <input type="text" id="card_cvv" name="card_cvv" maxlength="4" placeholder="123">
                    </div>
                </div>
                <div class="badge-note">This is a demo checkout — card details are simulated and not sent to a real payment processor. Plug in a provider like Stripe or a local payment gateway for production use.</div>
            </div>

            <button type="submit" class="btn btn-primary btn-block" style="margin-top:22px;">Place order — Nrs <?= number_format($total, 2) ?></button>
        </form>
    </div>

    <div class="checkout-card">
        <h3>Order summary</h3>
        <?php foreach ($items as $item): ?>
            <div class="order-line">
                <span><?= $item['icon'] ?> <?= e($item['name']) ?> <span class="muted">× <?= (int) $item['quantity'] ?></span></span>
                <span>Nrs <?= number_format($item['price'] * $item['quantity'], 2) ?></span>
            </div>
        <?php endforeach; ?>
        <div class="order-line"><span class="muted">Delivery fee</span><span>Nrs <?= number_format($deliveryFee, 2) ?></span></div>
        <div class="order-line" style="font-weight:700; border-bottom:none;"><span>Total</span><span>Nrs <?= number_format($total, 2) ?></span></div>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
