<?php require __DIR__ . '/includes/lib.php'; $u = me(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title>Magazine · My Dear Doll</title>
<meta name="description" content="My Dear Doll: soft coquette, lolita, pastel and gothic dresses with a ryousangata mood.">
<link href="https://fonts.googleapis.com/css2?family=Pinyon+Script&family=Cormorant+Garamond:ital,wght@0,400;0,600;1,400&display=swap" rel="stylesheet">
<link rel="stylesheet" href="styles.css">
</head>
<body>
<header class="card">
  <span class="logo script">My Dear Doll</span>
  <p class="sub">"My Dressup darling"</p>
  <nav aria-label="Main">
    <a href="index.php">Home</a>
    <a href="about.php">About our store</a>
    <a href="shop.php">Shop all</a>
    <?php if ($u): ?>
    <a href="account.php">Account</a>
    <form method="post" action="logout.php" style="display:contents"><input type="hidden" name="t" value="<?= h(csrf()) ?>"><button class="chip" type="submit">Log out</button></form>
    <?php else: ?>
    <a href="login.php">Log in</a>
    <?php endif; ?>
    <a href="magazine.php" class="on" aria-current="page">Magazine</a>
  </nav>
</header>
<main class="page on card">
  <h2 class="title script">The Dear Doll Gazette</h2>
  <p class="ribbon">♡ stories &amp; styling ♡</p>
  <details open><summary>How to wear gothic without losing the pink<small>Styling · 4 min read</small></summary><p>Start with one dark note, such as a black velvet ribbon, wine tights or a cross charm, and let the dress stay blush. A little shadow makes the sweetness look deliberate.</p></details>
  <details><summary>A brief love letter to ryousangata<small>Culture · 6 min read</small></summary><p>Ryousangata means “refined young lady,” and it is all about softness: perfect hair, and quiet colors. This is the mood our newest dresses chase.</p></details>
  <details><summary>Coquette or lolita? A gentle guide<small>Guide · 3 min read</small></summary><p>Coquette plays with bows, ribbons and bare shoulders. Lolita builds a silhouette: a bell skirt, a blouse, a headdress. We love when the two share a closet.</p></details>
  <details><summary>Caring for lace, satin &amp; pearls<small>Care · 2 min read</small></summary><p>Hand wash cold, dry flat, and keep bows steamed from the reverse side. Store dresses on padded hangers so the skirt keeps its bell.</p></details>
</main>
<footer class="card" style="padding:14px"><span class="script" style="font-size:26px;color:var(--deep)">My Dear Doll</span> · A doll's right is to be beautiful... To dress beautiful</footer>
</body></html>