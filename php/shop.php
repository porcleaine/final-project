<?php require __DIR__ . '/includes/lib.php'; $u = me(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title>Shop all · My Dear Doll</title>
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
    <a href="shop.php" class="on" aria-current="page">Shop all</a>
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
  <h2 class="title script">Shop all dresses</h2>
  <p class="sub" style="text-align:center">shop by style</p>
  <div class="bar" id="bar" role="group" aria-label="Shop by style"></div>
  <p class="tag" id="count" style="text-align:center" aria-live="polite"></p>
  <div class="grid" id="grid"></div>
</main>
<footer class="card" style="padding:14px"><span class="script" style="font-size:26px;color:var(--deep)">My Dear Doll</span>  · A doll's right is to be beautiful... To dress beautiful</footer>
<script>
const S=["Sweet","Coquette","Classic","Gothic","Ryousangata"];
const blurb={Sweet:"Pastels, cherries and puffed sleeves.",Coquette:"Bows, ribbons and softly bared shoulders.",Classic:"Ivory lace and quiet, timeless shapes.",Gothic:"Wine velvet, crosses and midnight lace.",Ryousangata:"Refined, dreamy and gently melancholic."};
const I="https://i.pinimg.com/";
const P=[
["Letter to Helen","Ryousangata",158,I+"1200x/19/5d/88/195d88c79c9955099173ee54729c93f6.jpg",[]],
["Rose Garden Reverie","Ryousangata",149,I+"736x/68/c0/ba/68c0ba79917d0c34386c3fda4f6cb2b8.jpg",["Sweet"]],
["Quiet Petal OP","Ryousangata",153,I+"736x/6b/40/9d/6b409d46c961b2d318b76ef9f950351a.jpg",["Sweet"]],
["Midnight Rosary OP","Gothic",172,I+"736x/fd/9a/75/fd9a7526998cd29a9a27d162c5216000.jpg",[]],
["Vesper Velvet JSK","Gothic",181,I+"1200x/4a/e2/76/4ae276dda9f507c0b9887ab3a5525d56.jpg",[]],
["Black Lace Vigil OP","Gothic",176,I+"736x/09/50/d5/0950d5a5933368d9f6f575b7298d2482.jpg",[]],
["Pearl Bow Jumper Skirt","Coquette",132,I+"736x/bb/30/c0/bb30c0233eaea5c7f3409469ef23387e.jpg",["Sweet"]],
["Satin Ribbon Dress","Coquette",119,I+"736x/89/81/b4/8981b4ff60bcbdd5ab5e813bb15c5307.jpg",["Sweet"]],
["Blush Bowknot OP","Coquette",127,I+"736x/9b/94/81/9b9481548772d150e4690848dda5c4c5.jpg",[]],
["Cathedral Lace OP","Classic",164,I+"736x/35/de/f8/35def8edab10d98194a2858be3249380.jpg",[]],
["Ivory Tea Hour OP","Classic",156,I+"736x/e7/9b/a5/e79ba5699295c2fa78aec90d44695003.jpg",[]],
["Heirloom Ruffle JSK","Classic",161,I+"736x/92/22/0d/92220d4cd7764ecebd60f5da9797e02f.jpg",[]]];
let cur="All";
const find=h=>["All",...S].find(s=>s.toLowerCase()==h)||"All";
function render(){
  const l=P.filter(p=>cur=="All"||p[1]==cur||p[4].includes(cur));
  document.getElementById("grid").innerHTML=l.map(p=>`<article class="item"><img src="${p[3]}" alt="${p[0]}" loading="lazy" referrerpolicy="no-referrer"><h3>${p[0]}</h3><div class="tag">${[p[1],...p[4]].join(" · ")}</div><div class="price">$${p[2]}</div></article>`).join("");
  document.getElementById("count").textContent=(cur=="All"?"All styles":cur+" — "+blurb[cur])+" · "+l.length+(l.length==1?" dress":" dresses");
  document.querySelectorAll("#bar .chip").forEach(b=>b.classList.toggle("on",b.dataset.s==cur));
}
document.getElementById("bar").innerHTML=["All",...S].map(s=>`<button class="chip" data-s="${s}">${s}</button>`).join("");
document.getElementById("bar").onclick=e=>{const b=e.target.closest(".chip");if(b){cur=b.dataset.s;history.replaceState(null,"","#"+cur.toLowerCase());render()}};
addEventListener("hashchange",()=>{cur=find(location.hash.slice(1));render()});
cur=find(location.hash.slice(1));render();
</script>
</body></html>
