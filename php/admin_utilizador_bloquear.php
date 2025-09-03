<?php
require 'admin_login_guard.php';
require 'db_connection.php';

$id = (int)$_GET['id'];
if ($id == $_SESSION['user_id']) die('Não pode bloquear a sua própria conta.');

$ativo = $pdo->prepare("SELECT ativo FROM utilizadores WHERE id=?");
$ativo->execute([$id]);
$estado = $ativo->fetchColumn() ?? die('Utilizador não existe');

$novo = $estado ? 0 : 1;
$pdo->prepare("UPDATE utilizadores SET ativo=? WHERE id=?")->execute([$novo, $id]);

header('Location: admin_utilizadores.php');