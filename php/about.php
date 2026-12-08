<?php require __DIR__ . '/includes/lib.php'; $u = me(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title>About · My Dear Doll</title>
<meta name="description" content="My Dear Doll: shopping store for people who enjoy good lolita fashion.">
<link href="https://fonts.googleapis.com/css2?family=Pinyon+Script&family=Cormorant+Garamond:ital,wght@0,400;0,600;1,400&display=swap" rel="stylesheet">
<link rel="stylesheet" href="styles.css">
</head>
<body>
<header class="card">
  <span class="logo script">Dear Doll...</span>
  <p class="sub">"My Dressup darling"</p>
  <nav aria-label="Main">
    <a href="index.php">Home</a>
    <a href="about.php" class="on" aria-current="page">About our store</a>
    <a href="shop.php">Shop all</a>
    <?php if ($u): ?>
    <a href="account.php">Account</a>
    <form method="post" action="logout.php" style="display:contents"><input type="hidden" name="t" value="<?= h(csrf()) ?>"><button class="chip" type="submit">Log out</button></form>
    <?php else: ?>
    <a href="login.php">Log in</a>
    <?php endif; ?>
    <a href="magazine.php">Magazine</a>
  </nav>
</header>
<main class="page on card">
  <h2 class="title script">About our store</h2>
  <p class="ribbon">♡ Founded by a talented team. ♡</p>
  <p>My Dear Doll began as a sketchbook of dresses we could never find: pink enough to be sweet, but with a lace collar that remembers old cathedrals. We design for people who dress for themselves, whether that means a tea party, a church-steps photo or a quiet walk.</p>
  <p>Every dress is drawn in-house, sewn in small batches, and finished by hand with pearl buttons, satin bows and lined bodices.</p>
  <div class="three">
    <div><h3>Beauty first</h3><p>Our palette starts with warm blush and cream, then adds touches of wine, ivory and antique gold.</p></div>
    <div><h3>Made with Quality</h3><p>Shirring panels, hidden zips and adjustable straps, so the fantasy fits comfortably.</p></div>
    <div><h3>Sizes gracefully</h3><p>2XS to 3XL, plus custom hem lengths on request.</p></div>
  </div>
</main>
<footer class="card" style="padding:14px"><span class="script" style="font-size:26px;color:var(--deep)">My Dear Doll</span> · A doll's right is to be beautiful... To dress beautiful</footer>
</body></html>
