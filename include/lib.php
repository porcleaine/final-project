<?php
require __DIR__ . '/config.php';
session_set_cookie_params(['lifetime'=>0,'path'=>'/','secure'=>!empty($_SERVER['HTTPS']),'httponly'=>true,'samesite'=>'Lax']);
session_start();
function db(): PDO {
  static $p;
  return $p ??= new PDO('mysql:host='.DB_HOST.';dbname='.DB_NAME.';charset=utf8mb4', DB_USER, DB_PASS,
    [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC, PDO::ATTR_EMULATE_PREPARES=>false]);
}
function h($s){ return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function csrf(){ return $_SESSION['t'] ??= bin2hex(random_bytes(32)); }
function csrf_ok(){ return hash_equals($_SESSION['t'] ?? '', $_POST['t'] ?? ''); }
function go($u){ header('Location: '.$u); exit; }
function me(){
  if (empty($_SESSION['uid'])) return null;
  try { $s = db()->prepare('SELECT id,username,email,created_at FROM users WHERE id=?'); $s->execute([$_SESSION['uid']]); return $s->fetch() ?: null; }
  catch (PDOException $e) { return null; }
}
function page_top($title, $err = '') {
  $ok = $_SESSION['flash'] ?? ''; unset($_SESSION['flash']);
  echo '<!DOCTYPE html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">';
  echo '<title>'.h($title).' · My Dear Doll</title>';
  echo '<link href="https://fonts.googleapis.com/css2?family=Pinyon+Script&family=Cormorant+Garamond:ital,wght@0,400;0,600;1,400&display=swap" rel="stylesheet">';
  echo '<link rel="stylesheet" href="styles.css"><link rel="stylesheet" href="auth.css"></head><body class="auth"><div class="stage">';
  echo '<aside class="side"><img src="https://i.pinimg.com/1200x/30/e4/3a/30e43a6cc28d332dbf5e217cf285ecf3.jpg" alt="" referrerpolicy="no-referrer"></aside>';
  echo '<main class="mid"><div class="card login"><a class="logo script" href="index.php">My Dear Doll</a><p class="sub">'.h($title).'</p>';
  if ($ok)  echo '<p class="msg ok" role="status">'.h($ok).'</p>';
  if ($err) echo '<p class="msg err" role="alert">'.h($err).'</p>';
}
function page_bottom() {
  echo '</div></main><aside class="side"><img src="https://i.pinimg.com/1200x/a3/c2/b7/a3c2b77013ceba94113a771de32ee046.jpg" alt="" referrerpolicy="no-referrer"></aside></div></body></html>';
}