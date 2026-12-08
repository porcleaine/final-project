<?php
require __DIR__ . '/includes/lib.php';
if (me()) go('account.php');
$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $u = trim($_POST['username'] ?? ''); $e = trim($_POST['email'] ?? ''); $p = $_POST['pw'] ?? ''; $p2 = $_POST['pw2'] ?? '';
  if (!csrf_ok()) $err = 'Your session expired. Please try again.';
  elseif (!preg_match('/^[A-Za-z0-9_]{3,20}$/', $u)) $err = 'Username must be 3–20 letters, numbers or underscores.';
  elseif (!filter_var($e, FILTER_VALIDATE_EMAIL) || strlen($e) > 190) $err = 'Please enter a valid email address.';
  elseif (strlen($p) < 8) $err = 'Password must be at least 8 characters.';
  elseif ($p !== $p2) $err = 'The two passwords don’t match.';
  else {
    try {
      db()->prepare('INSERT INTO users (username,email,password_hash) VALUES (?,?,?)')->execute([$u, strtolower($e), password_hash($p, PASSWORD_DEFAULT)]);
      $_SESSION['flash'] = 'Your account is ready. Please log in.'; go('login.php');
    } catch (PDOException $x) {
      $err = $x->getCode() === '23000' ? 'That username or email is already taken.' : 'We couldn’t reach the database. Check includes/config.php.';
    }
  }
}
page_top('Create your account', $err);
?>
<form method="post">
  <input type="hidden" name="t" value="<?= h(csrf()) ?>">
  <label>Username<input name="username" value="<?= h($_POST['username'] ?? '') ?>" required autocomplete="username"></label>
  <label>Email<input type="email" name="email" value="<?= h($_POST['email'] ?? '') ?>" required autocomplete="email"></label>
  <label>Password<input type="password" name="pw" minlength="8" required autocomplete="new-password"></label>
  <label>Confirm password<input type="password" name="pw2" minlength="8" required autocomplete="new-password"></label>
  <button class="btn" type="submit">Sign up</button>
</form>
<p class="alt">Already a member? <a href="login.php">Log in</a></p>
<?php page_bottom();
