<?php
require_once __DIR__ . '/includes/functions.php';
requireLogin();

$orderId = (int) ($_GET['order_id'] ?? 0);

$stmt = $pdo->prepare("SELECT * FROM orders WHERE id = ? AND user_id = ?");
$stmt->execute([$orderId, $_SESSION['user_id']]);
$order = $stmt->fetch();

if (!$order) {
    header('Location: index.php');
    exit;
}

$pageTitle = 'Order confirmed';
include __DIR__ . '/includes/header.php';
?>

<div class="wrap">
    <div class="success-wrap">
        <span class="ic">✅</span>
        <h1>Order confirmed!</h1>
        <p>Thanks, <?= e($order['full_name']) ?> — your fresh vegetables are on the way.</p>
        <div class="order-id">Order #<?= (int) $order['id'] ?></div>

        <div style="text-align:left; margin-top:28px;">
            <div class="order-line"><span class="muted">Payment method</span><span><?= $order['payment_method'] === 'card' ? '💳 Card' : '💵 Cash on delivery' ?></span></div>
            <div class="order-line"><span class="muted">Status</span><span style="text-transform:capitalize;"><?= e($order['status']) ?></span></div>
            <div class="order-line" style="font-weight:700; border-bottom:none;"><span>Total paid</span><span>Nrs <?= number_format($order['total_amount'], 2) ?></span></div>
        </div>

        <a href="index.php" class="btn btn-primary" style="margin-top:26px;">Continue shopping</a>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
