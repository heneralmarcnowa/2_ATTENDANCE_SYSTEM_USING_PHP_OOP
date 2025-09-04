<?php
require_once 'classloader.php';

$user = new User();
$user->logout();

header('Location: login.php');
exit();
?>
