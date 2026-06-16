<?php
session_start();

// Clear all ThemeForge cookies
$cookies = ['tf_user', 'tf_role', 'tf_theme', 'tf_session', 'tf_mode'];
foreach ($cookies as $cookie) {
    setcookie($cookie, '', time() - 3600, '/');
    unset($_COOKIE[$cookie]);
}

session_destroy();
header('Location: index.php');
exit;
?>
