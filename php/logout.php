<?php
require __DIR__ . '/includes/lib.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrf_ok()) { $_SESSION = []; session_destroy(); }
go('login.php');
