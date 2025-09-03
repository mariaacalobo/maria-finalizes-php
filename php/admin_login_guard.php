<?php
// Inicia a sessão, se ainda não foi iniciada
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Verifica se o utilizador está logado e se tem privilégios de administrador
if (!isset($_SESSION['username']) || !isset($_SESSION['tipo']) || $_SESSION['tipo'] !== 'admin') {
    // Se não estiver autenticado como admin, redireciona para a página de login
    header("Location:login.php");
    exit();
}
?>