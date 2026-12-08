<?php require __DIR__ . '/includes/lib.php'; $u = me(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title>My Dear Doll</title>
<meta name="description" content="My Dear Doll: soft coquette, lolita, pastel and gothic dresses with a ryousangata mood.">
<link href="https://fonts.googleapis.com/css2?family=Pinyon+Script&family=Cormorant+Garamond:ital,wght@0,400;0,600;1,400&display=swap" rel="stylesheet">
<link rel="stylesheet" href="styles.css">
</head>
<body>
<header class="card">
  <span class="logo script">My Dear Doll</span>
  <p class="sub">"My Dressup darling"</p>
  <nav aria-label="Main">
    <a href="index.php" class="on" aria-current="page">Home</a>
    <a href="about.php">About our store</a>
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
  <div class="hero">
    <div>
      <h2 class="script">My dearest, you are cordially invited…</h2>
      <p>Dress with elegance in only the finest</p>
      <a class="btn" href="shop.php">Browse dresses</a>
    </div>
    <div class="ph"><img src="https://i.pinimg.com/1200x/19/5d/88/195d88c79c9955099173ee54729c93f6.jpg" alt="Letter to Helen dress" referrerpolicy="no-referrer"><div class="script" style="font-size:30px;color:var(--deep)">Letter to Helen</div></div>
  </div>
  <div class="ribbon">⏔⏔⏔ ꒰ ᧔ෆ᧓ ꒱ ⏔⏔⏔</div>
  <h2 class="title script">Browse by style</h2>
  <div class="three">
<div><h3 class="script" style="font-size:28px;color:var(--deep)">Sweet</h3><p>"Ma cheri, are you missing me?" Dress like a french princess.</p><a href="shop.php#sweet" style="color:var(--deep)">Shop sweet</a></div>
<div><h3 class="script" style="font-size:28px;color:var(--deep)">Coquette / Dollette</h3><p>"Just a doll in this world." Dress like a Ball-jointed doll.</p><a href="shop.php#coquette" style="color:var(--deep)">Shop coquette</a></div>
<div><h3 class="script" style="font-size:28px;color:var(--deep)">Classic</h3><p>Classic Lolita attire.</p><a href="shop.php#classic" style="color:var(--deep)">Shop classic</a></div>
<div><h3 class="script" style="font-size:28px;color:var(--deep)">Gothic</h3><p>Gothic Lolita attire.</p><a href="shop.php#gothic" style="color:var(--deep)">Shop gothic</a></div>
<div><h3 class="script" style="font-size:28px;color:var(--deep)">Ryousangata</h3><p>Ground control to psychoelectric angel. Adorable ryousangata attire.</p><a href="shop.php#ryousangata" style="color:var(--deep)">Shop ryousangata</a></div>
  </div>
  <div class="ribbon" style="margin-top:22px">♡</div>
  <h2 class="title script">New this season</h2>
  <div class="grid">
<article class="item"><a href="shop.php"><img src="https://i.pinimg.com/1200x/19/5d/88/195d88c79c9955099173ee54729c93f6.jpg" alt="Letter to Helen" loading="lazy" referrerpolicy="no-referrer"><h3>Letter to Helen</h3><div class="tag">Ryousangata</div><div class="price">$158</div></a></article>
<article class="item"><a href="shop.php"><img src="https://i.pinimg.com/736x/fd/9a/75/fd9a7526998cd29a9a27d162c5216000.jpg" alt="Midnight Rosary OP" loading="lazy" referrerpolicy="no-referrer"><h3>Midnight Rosary OP</h3><div class="tag">Gothic</div><div class="price">$172</div></a></article>
<article class="item"><a href="shop.php"><img src="https://i.pinimg.com/736x/bb/30/c0/bb30c0233eaea5c7f3409469ef23387e.jpg" alt="Pearl Bow Jumper Skirt" loading="lazy" referrerpolicy="no-referrer"><h3>Pearl Bow Jumper Skirt</h3><div class="tag">Coquette</div><div class="price">$132</div></a></article>
<article class="item"><a href="shop.php"><img src="https://i.pinimg.com/736x/35/de/f8/35def8edab10d98194a2858be3249380.jpg" alt="Cathedral Lace OP" loading="lazy" referrerpolicy="no-referrer"><h3>Cathedral Lace OP</h3><div class="tag">Classic</div><div class="price">$164</div></a></article>
  </div>
</main>
<footer class="card" style="padding:14px"><span class="script" style="font-size:26px;color:var(--deep)">My Dear Doll</span> · A doll's right is to be beautiful... To dress beautiful</footer>
</body></html>
