<?php
require_once __DIR__ . '/includes/functions.php';
requireLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: checkout.php');
    exit;
}

$fullName      = trim($_POST['full_name'] ?? '');
$address       = trim($_POST['address'] ?? '');
$phone         = trim($_POST['phone'] ?? '');
$paymentMethod = $_POST['payment_method'] ?? 'cod';

if ($fullName === '' || $address === '' || $phone === '') {
    setFlash('error', 'Please fill in all delivery details.');
    header('Location: checkout.php');
    exit;
}

// --- Simulated payment step -------------------------------------------------
// In production, replace this block with a real gateway call (Stripe, Razorpay,
// eSewa/Khalti for Nepal, etc.) and only mark the order "paid" after the
// gateway confirms the charge succeeded.
$paymentOk = true;
if ($paymentMethod === 'card') {
    $cardNumber = preg_replace('/\s+/', '', $_POST['card_number'] ?? '');
    $cardExpiry = trim($_POST['card_expiry'] ?? '');
    $cardCvv    = trim($_POST['card_cvv'] ?? '');

    if (strlen($cardNumber) < 12 || $cardExpiry === '' || strlen($cardCvv) < 3) {
        setFlash('error', 'Please enter valid card details.');
        header('Location: checkout.php');
        exit;
    }
    // Simulate gateway approval (always succeeds in this demo).
    $paymentOk = true;
}

$stmt = $pdo->prepare(
    "SELECT c.quantity, p.id AS product_id, p.name, p.price
     FROM cart c JOIN products p ON p.id = c.product_id
     WHERE c.user_id = ?"
);
$stmt->execute([$_SESSION['user_id']]);
$items = $stmt->fetchAll();

if (!$items) {
    setFlash('error', 'Your cart is empty.');
    header('Location: index.php');
    exit;
}

$subtotal = 0;
foreach ($items as $item) $subtotal += $item['price'] * $item['quantity'];
$total = $subtotal + 50; // flat delivery fee

if (!$paymentOk) {
    setFlash('error', 'Payment could not be processed. Please try again.');
    header('Location: checkout.php');
    exit;
}

try {
    $pdo->beginTransaction();

    $status = $paymentMethod === 'card' ? 'paid' : 'placed';
    $stmt = $pdo->prepare(
        "INSERT INTO orders (user_id, full_name, address, phone, payment_method, total_amount, status)
         VALUES (?, ?, ?, ?, ?, ?, ?)"
    );
    $stmt->execute([$_SESSION['user_id'], $fullName, $address, $phone, $paymentMethod, $total, $status]);
    $orderId = $pdo->lastInsertId();

    $itemStmt = $pdo->prepare(
        "INSERT INTO order_items (order_id, product_id, product_name, quantity, price)
         VALUES (?, ?, ?, ?, ?)"
    );
    foreach ($items as $item) {
        $itemStmt->execute([$orderId, $item['product_id'], $item['name'], $item['quantity'], $item['price']]);
    }

    $pdo->prepare("DELETE FROM cart WHERE user_id = ?")->execute([$_SESSION['user_id']]);

    $pdo->commit();
} catch (Exception $e) {
    $pdo->rollBack();
    setFlash('error', 'Something went wrong while placing your order. Please try again.');
    header('Location: checkout.php');
    exit;
}

header('Location: order_success.php?order_id=' . $orderId);
exit;
