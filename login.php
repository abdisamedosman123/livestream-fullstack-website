<?php
require_once __DIR__ . '/includes/bootstrap.php';
if ($user) { header('Location: dashboard.php'); exit; }
$errors = [];
$identity = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $identity = trim($_POST['identity'] ?? '');
    $password = $_POST['password'] ?? '';
    $stmt = $pdo->prepare('SELECT id, username, email, password FROM users WHERE username = ? OR email = ? LIMIT 1');
    $stmt->execute([$identity, $identity]);
    $account = $stmt->fetch();
    if ($account && password_verify($password, $account['password'])) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = (int)$account['id'];
        $_SESSION['flash'] = ['type'=>'success','message'=>'You are now signed in.'];
        $next = $_GET['next'] ?? 'dashboard.php';
        if (!is_string($next) || !preg_match('/^(index\.php|dashboard\.php)(#channels)?$/', $next)) $next = 'dashboard.php';
        header('Location: ' . $next);
        exit;
    }
    $errors[] = 'Incorrect username/email or password.';
}
$pageTitle = 'Log in';
require __DIR__ . '/includes/header.php';
?>
<section class="auth-layout">
  <div class="auth-promo"><p class="eyebrow">WELCOME BACK</p><h1>Pick up where your community left off.</h1><p class="muted">Sign in to manage the channels you follow.</p><div class="promo-stat"><span>♡</span><div><strong>Your followed channels</strong><small>All your communities in one place.</small></div></div></div>
  <div class="auth-card"><p class="eyebrow">WELCOME BACK</p><h2>Log in to Streamly</h2><p class="muted">Enter your account details below.</p>
    <?php foreach ($errors as $error): ?><div class="alert error"><?= e($error) ?></div><?php endforeach; ?>
    <form method="post" class="form-stack">
      <?= csrf_field() ?>
      <label>Username or email<input name="identity" value="<?= e($identity) ?>" required autocomplete="username" placeholder="Your username or email"></label>
      <label>Password<input type="password" name="password" required autocomplete="current-password" placeholder="Your password"></label>
      <button class="btn btn-primary btn-block" type="submit">Log in <span>→</span></button>
    </form>
    <p class="auth-switch">New to Streamly? <a href="register.php">Create an account</a></p>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>