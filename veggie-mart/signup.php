<?php
require_once __DIR__ . '/includes/functions.php';

if (isLoggedIn()) {
    header('Location: index.php');
    exit;
}

$errors = [];
$old = ['full_name' => '', 'email' => '', 'phone' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $old['full_name'] = trim($_POST['full_name'] ?? '');
    $old['email']     = trim($_POST['email'] ?? '');
    $old['phone']     = trim($_POST['phone'] ?? '');
    $password         = $_POST['password'] ?? '';
    $confirm          = $_POST['confirm_password'] ?? '';

    if ($old['full_name'] === '') $errors[] = 'Please enter your full name.';
    if (!filter_var($old['email'], FILTER_VALIDATE_EMAIL)) $errors[] = 'Please enter a valid email address.';
    if (strlen($password) < 6) $errors[] = 'Password must be at least 6 characters.';
    if ($password !== $confirm) $errors[] = 'Passwords do not match.';

    if (!$errors) {
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$old['email']]);
        if ($stmt->fetch()) {
            $errors[] = 'An account with that email already exists.';
        }
    }

    if (!$errors) {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare(
            "INSERT INTO users (full_name, email, password, phone) VALUES (?, ?, ?, ?)"
        );
        $stmt->execute([$old['full_name'], $old['email'], $hash, $old['phone']]);

        $_SESSION['user_id']   = $pdo->lastInsertId();
        $_SESSION['user_name'] = $old['full_name'];

        setFlash('success', 'Welcome to Veggie Mart, ' . $old['full_name'] . '!');
        header('Location: index.php');
        exit;
    }
}

$pageTitle = 'Sign up';
include __DIR__ . '/includes/header.php';
?>

<div class="auth-wrap">
    <h1>Create your account</h1>
    <p class="sub">Join Veggie Mart and start shopping fresh produce.</p>

    <?php foreach ($errors as $err): ?>
        <div class="flash flash-error" style="margin-bottom:14px;"><?= e($err) ?></div>
    <?php endforeach; ?>

    <form method="POST" action="signup.php" novalidate>
        <div class="field">
            <label for="full_name">Full name</label>
            <input type="text" id="full_name" name="full_name" value="<?= e($old['full_name']) ?>" required>
        </div>
        <div class="field">
            <label for="email">Email address</label>
            <input type="email" id="email" name="email" value="<?= e($old['email']) ?>" required>
        </div>
        <div class="field">
            <label for="phone">Phone number</label>
            <input type="tel" id="phone" name="phone" value="<?= e($old['phone']) ?>" placeholder="Optional">
        </div>
        <div class="field">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" minlength="6" required>
        </div>
        <div class="field">
            <label for="confirm_password">Confirm password</label>
            <input type="password" id="confirm_password" name="confirm_password" minlength="6" required>
        </div>
        <button type="submit" class="btn btn-primary btn-block">Create account</button>
    </form>

    <p class="auth-switch">Already have an account? <a href="login.php">Log in</a></p>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
