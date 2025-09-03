<?php
require 'admin_login_guard.php';
require 'db_connection.php';

$id = (int)($_POST['id'] ?? 0);
$titulo = trim($_POST['titulo'] ?? '');
$corpo  = trim($_POST['corpo'] ?? '');

// Trata as imagens se forem enviadas 
$imgPath = '';
if (!empty($_FILES['imagem']['name'])) {
    $ext = strtolower(pathinfo($_FILES['imagem']['name'], PATHINFO_EXTENSION));
    if (in_array($ext, ['jpg', 'jpeg', 'png', 'webp'])) {
        $imgPath = 'imgs/' . uniqid() . '.' . $ext;
        move_uploaded_file($_FILES['imagem']['tmp_name'], $imgPath);
    }
}

if ($id === 0) {
    // Nova notícia
    $stmt = $pdo->prepare("INSERT INTO noticias (titulo, corpo, imagem) VALUES (?, ?, ?)");
    $stmt->execute([$titulo, $corpo, $imgPath]);
} else {
    // Atualização da notícia existente
    $stmt = $pdo->prepare("UPDATE noticias SET titulo = ?, corpo = ? WHERE id = ?");
    $stmt->execute([$titulo, $corpo, $id]);
    if ($imgPath) {
        $pdo->prepare("UPDATE noticias SET imagem = ? WHERE id = ?")->execute([$imgPath, $id]);
    }
}
header("Location: admin_noticias.php");
exit();