<?php
require 'admin_login_guard.php';
require 'db_connection.php';

$id = (int)($_POST['id'] ?? 0);

/*vê se a imagem foi enviada*/
$imgPath = '';
if (!empty($_FILES['img']['name'])) {
    $ext = strtolower(pathinfo($_FILES['img']['name'], PATHINFO_EXTENSION));
    if (in_array($ext, ['jpg', 'jpeg', 'png'])) {
        $imgPath = 'imgs/' . uniqid() . '.' . $ext;
        move_uploaded_file($_FILES['img']['tmp_name'], $imgPath);
    }
}

/* INSERIR */
if ($id === 0) {
    $pdo->prepare("INSERT INTO projetos(titulo,descricao,tecnologias,duracao,imagem)
                   VALUES(?,?,?,?,?)")
        ->execute([
            $_POST['titulo'],
            $_POST['descricao'],
            $_POST['tecnologias'],
            $_POST['duracao'],
            $imgPath
        ]);
}
/* UPDATE */ else {
    $pdo->prepare("UPDATE projetos SET titulo=?, descricao=?, tecnologias=?, duracao=? WHERE id=?")
        ->execute([
            $_POST['titulo'],
            $_POST['descricao'],
            $_POST['tecnologias'],
            $_POST['duracao'],
            $id
        ]);

    if ($imgPath) {
        $pdo->prepare("UPDATE projetos SET imagem=? WHERE id=?")->execute([$imgPath, $id]);
    }
}

header('Location: admin_projetos.php');  // volta à lista