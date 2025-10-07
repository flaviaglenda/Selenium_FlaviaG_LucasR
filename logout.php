<!-- Flávia Glenda e Lucas Randal -->
<?php
session_start();
session_unset();
$_SESSION['nome'] = '';
header('Location: login.php');
exit;
?>