<?php
require 'admin_login_guard.php';
require 'db_connection.php';

$id = (int)$_GET['id'];
$pdo->prepare("DELETE FROM noticias WHERE id = ?")->execute([$id]);
header("Location: admin_noticias.php");
exit();

?>