<?php
require_once __DIR__ . '/includes/bootstrap.php';
if ($user) { header('Location: dashboard.php'); exit; }
$errors = [];
$username = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';

    if (!preg_match('/^[a-zA-Z0-9_]{3,30}$/', $username)) $errors[] = 'Username must be 3–30 characters and use only letters, numbers, or underscores.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Enter a valid email address.';
    if (strlen($password) < 8) $errors[] = 'Password must be at least 8 characters.';
    if ($password !== $confirm) $errors[] = 'Passwords do not match.';

    if (!$errors) {
        try {
            $stmt = $pdo->prepare('INSERT INTO users (username, email, password) VALUES (?, ?, ?)');
            $stmt->execute([$username, $email, password_hash($password, PASSWORD_DEFAULT)]);
            session_regenerate_id(true);
            $_SESSION['user_id'] = (int)$pdo->lastInsertId();
            $_SESSION['flash'] = ['type'=>'success','message'=>'Welcome to Streamly! Your account is ready.'];
            header('Location: dashboard.php');
            exit;
        } catch (PDOException $exception) {
            if ($exception->getCode() === '23000') $errors[] = 'That username or email is already registered.';
            else { error_log($exception->getMessage()); $errors[] = 'Could not create the account. Please try again.'; }
        }
    }
}
$pageTitle = 'Create account';
require __DIR__ . '/includes/header.php';
?>
<section class="auth-layout">
  <div class="auth-promo"><p class="eyebrow">JOIN THE COMMUNITY</p><h1>Your next favorite creator is waiting.</h1><p class="muted">Create your free account to follow channels and build your own Streamly feed.</p><div class="promo-stat"><span>✦</span><div><strong>Your interests, your feed</strong><small>Follow the channels you care about.</small></div></div></div>
  <div class="auth-card"><p class="eyebrow">GET STARTED</p><h2>Create your account</h2><p class="muted">It only takes a minute.</p>
    <?php foreach ($errors as $error): ?><div class="alert error"><?= e($error) ?></div><?php endforeach; ?>
    <form method="post" class="form-stack">
      <?= csrf_field() ?>
      <label>Username<input name="username" value="<?= e($username) ?>" minlength="3" maxlength="30" required autocomplete="username" placeholder="e.g. nova_creator"></label>
      <label>Email address<input type="email" name="email" value="<?= e($email) ?>" required autocomplete="email" placeholder="you@example.com"></label>
      <label>Password<input type="password" name="password" minlength="8" required autocomplete="new-password" placeholder="At least 8 characters"></label>
      <label>Confirm password<input type="password" name="confirm_password" minlength="8" required autocomplete="new-password" placeholder="Repeat your password"></label>
      <button class="btn btn-primary btn-block" type="submit">Create account <span>→</span></button>
    </form>
    <p class="auth-switch">Already have an account? <a href="login.php">Log in</a></p>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>