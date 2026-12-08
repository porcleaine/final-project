<?php
require __DIR__ . '/includes/lib.php';
$u = me(); if (!$u) go('login.php');
page_top('Your account');
?>
<p>Hello, <strong><?= h($u['username']) ?></strong> ♡</p>
<p class="alt" style="text-align:left">Email: <?= h($u['email']) ?><br>Member since <?= h(substr($u['created_at'], 0, 10)) ?></p>
<a class="btn" href="shop.php">Shop all dresses</a>
<form method="post" action="logout.php" style="margin-top:12px"><input type="hidden" name="t" value="<?= h(csrf()) ?>"><button class="btn ghost" type="submit">Log out</button></form>
<?php page_bottom();
