<?php
require_once __DIR__ . '/includes/functions.php';

if (isLoggedIn()) {
    header('Location: index.php');
    exit;
}

$errors = [];
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email === '' || $password === '') {
        $errors[] = 'Please enter both email and password.';
    } else {
        $stmt = $pdo->prepare("SELECT id, full_name, password FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if (!$user || !password_verify($password, $user['password'])) {
            $errors[] = 'Incorrect email or password.';
        } else {
            $_SESSION['user_id']   = $user['id'];
            $_SESSION['user_name'] = $user['full_name'];

            $redirect = $_SESSION['redirect_after_login'] ?? 'index.php';
            unset($_SESSION['redirect_after_login']);

            setFlash('success', 'Welcome back, ' . $user['full_name'] . '!');
            header('Location: ' . $redirect);
            exit;
        }
    }
}

$pageTitle = 'Log in';
include __DIR__ . '/includes/header.php';
?>

<div class="auth-wrap">
    <h1>Welcome back</h1>
    <p class="sub">Log in to keep shopping for fresh vegetables.</p>

    <?php foreach ($errors as $err): ?>
        <div class="flash flash-error" style="margin-bottom:14px;"><?= e($err) ?></div>
    <?php endforeach; ?>

    <form method="POST" action="login.php" novalidate>
        <div class="field">
            <label for="email">Email address</label>
            <input type="email" id="email" name="email" value="<?= e($email) ?>" required>
        </div>
        <div class="field">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" required>
        </div>
        <button type="submit" class="btn btn-primary btn-block">Log in</button>
    </form>

    <p class="auth-switch">New to Veggie Mart? <a href="signup.php">Create an account</a></p>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
