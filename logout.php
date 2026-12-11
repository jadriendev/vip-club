<?php
session_start();
session_unset();
session_destroy();

$redirect = isset($_GET['redirect']) ? $_GET['redirect'] : 'vip_club.php';
header("Location: $redirect");
exit();
?>