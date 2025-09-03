<?php
require 'admin_login_guard.php';
require 'db_connection.php';

$id = (int)$_GET['id'];
$pdo->prepare("DELETE FROM projetos WHERE id=?")->execute([$id]);
header('Location: admin_projetos.php');