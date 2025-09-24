<?php
session_start();

// 1. Odstrani vse sejne spremenljivke
session_unset();
session_destroy();

// 2. Izbriši cookie
setcookie('username', '', time() - 3600, '/');
unset($_COOKIE['username']);

// 3. Preusmeri nazaj na index
header("Location: index.php");
exit;
