<?php
require 'admin_login_guard.php';
require 'db_connection.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

/* valores vazios por defeito */
$proj = ['titulo' => '', 'descricao' => '', 'tecnologias' => '', 'duracao' => '', 'imagem' => ''];

if ($id) {                               // edição
    $s = $pdo->prepare("SELECT * FROM projetos WHERE id=?");
    $s->execute([$id]);
    $proj = $s->fetch() ?: $proj;
}
?>



<!doctype html>
<html lang="pt">

<head>
    <title>Formulário de projetos [Administração]</title>
    <meta charset="utf-8">
    <meta name="author" content="Maria Lobo">
    <meta name="description" content="Formulário de projetos [Administração]">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <link href="https://fonts.googleapis.com/css2?family=Roboto+Mono:wght@600&family=Silkscreen&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="../style.css">

    <!-- jQuery library -->
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>

    <!-- Popper JS -->
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>

    <!-- Latest compiled JavaScript -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>




</head>

<body>


    <!--NAVIGATION-->

    <?php include 'header.php'; ?>

    <!--PRIMEIRA SECÇÃO, VER DEPOIS COMO COLOCAR UMA DIV ABAIXO DE OUTRA-->

    <section id="section-1">
        <div class="container" id="contacts">
            <div class="row">
                <div class="container main-section-1">

                    <h3><?= $id ? 'Editar' : 'Novo' ?> Projeto</h3>

                    <form action="admin_projeto_save.php" method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="id" value="<?= $id ?>">

                        Título:<br>
                        <input name="titulo" value="<?= htmlspecialchars($proj['titulo']) ?>" required><br><br>

                        Descrição:<br>
                        <textarea name="descricao" rows="4"><?= htmlspecialchars($proj['descricao']) ?></textarea><br><br>

                        Tecnologias:<br>
                        <input name="tecnologias" value="<?= htmlspecialchars($proj['tecnologias']) ?>"><br><br>

                        Duração:<br>
                        <input name="duracao" value="<?= htmlspecialchars($proj['duracao']) ?>"><br><br>

                        Imagem (.jpg/.png):<br>
                        <input type="file" name="imagem"><br>
                        <?= $proj['imagem'] ? 'Atual: <img src="' . $proj['imagem'] . '" style="max-height:60px">' : '' ?><br><br>

                        <button class="btn-profile">Guardar</button>
                    </form>




                </div>
            </div>

        </div>

        </div>
    </section>
    </main>

    <!--SEGUNDA SECÇÃO-->


    <!--TERCEIRA SECÇÃO-->




    <!--FOOTER-->

    <?php include 'footer.php'; ?>

</body>

</html>