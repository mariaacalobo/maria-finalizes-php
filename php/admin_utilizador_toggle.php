<?php
require 'admin_login_guard.php';
require 'db_connection.php';

$id = (int)$_GET['id'];
if ($id == $_SESSION['user_id']) die('Impossível alterar a sua própria conta.');

$tipoAtual = $pdo->prepare("SELECT tipo FROM utilizadores WHERE id=?");
$tipoAtual->execute([$id]);
$tipo = $tipoAtual->fetchColumn() ?: die('Utilizador não encontrado');

$novoTipo = ($tipo === 'admin') ? 'user' : 'admin';

$pdo->prepare("UPDATE utilizadores SET tipo=? WHERE id=?")->execute([$novoTipo, $id]);

header('Location: admin_utilizadores.php');