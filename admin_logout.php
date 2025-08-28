<?php
require_once 'Auth.php';

$auth = new Auth();
$auth->logout();
header('Location: admin_login.php');
exit;
?>