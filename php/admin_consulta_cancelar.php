<?php
require 'admin_login_guard.php';
require 'db_connection.php';

if (isset($_GET['id'])) {
    $id = (int) $_GET['id'];
    // Atualiza o status para "cancelado" conforme definido no ENUM
    $stmt = $pdo->prepare("UPDATE consultas SET status = 'cancelado' WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: admin_consultas_list.php?msg=Consulta+cancelada");
    exit();
} else {
    header("Location: admin_consultas_list.php");
    exit();
}
?>