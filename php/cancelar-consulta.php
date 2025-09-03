<?php
session_start();
require 'db_connection.php';

// Verifica se o utilizador fez login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Verifica se o ID da consulta foi feito
if (!isset($_GET['id'])) {
    header("Location: lista-consultas.php");
    exit();
}

$consulta_id = $_GET['id'];

// Elimina a consulta da base de dados
$stmt = $pdo->prepare("DELETE FROM consultas WHERE id = :id AND utilizador_id = :utilizador_id");
$executou = $stmt->execute([
    'id' => $consulta_id,
    'utilizador_id' => $_SESSION['user_id']
]);

// Redireciona após a exclusão
header("Location: lista-consultas.php");
exit();