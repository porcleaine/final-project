<?php
require __DIR__ . '/includes/lib.php';
if (me()) go('account.php');
$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  try {
    $id = trim($_POST['id'] ?? ''); $pw = $_POST['pw'] ?? '';
    if (!csrf_ok()) { $err = 'Your session expired. Please try again.'; }
    else {
      $s = db()->prepare('SELECT *, (locked_until > NOW()) AS locked FROM users WHERE email=? OR username=? LIMIT 1');
      $s->execute([$id, $id]); $u = $s->fetch();
      if ($u && $u['locked']) { $err = 'Too many attempts. Please try again in 15 minutes.'; }
      elseif ($u && password_verify($pw, $u['password_hash'])) {
        session_regenerate_id(true); $_SESSION['uid'] = $u['id'];
        db()->prepare('UPDATE users SET failed_logins=0, locked_until=NULL WHERE id=?')->execute([$u['id']]);
        go('account.php');
      } else {
        if ($u) db()->prepare('UPDATE users SET failed_logins=failed_logins+1, locked_until=IF(failed_logins>=5, DATE_ADD(NOW(), INTERVAL 15 MINUTE), NULL) WHERE id=?')->execute([$u['id']]);
        $err = 'That email, username or password doesn’t match.';
      }
    }
  } catch (PDOException $e) { $err = 'We couldn’t reach the database. Check includes/config.php.'; }
}
page_top('Welcome back, dear', $err);
?>
<form method="post" autocomplete="on">
  <input type="hidden" name="t" value="<?= h(csrf()) ?>">
  <label>Email or username<input name="id" value="<?= h($_POST['id'] ?? '') ?>" required autofocus autocomplete="username"></label>
  <label>Password<input type="password" name="pw" required autocomplete="current-password"></label>
  <button class="btn" type="submit">Log in</button>
</form>
<p class="alt">New here? <a href="register.php">Create an account</a></p>
<?php page_bottom();
