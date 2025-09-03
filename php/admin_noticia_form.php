<?php
require 'admin_login_guard.php';
require 'db_connection.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$noticia = ['titulo' => '', 'corpo' => '', 'imagem' => ''];

if ($id) {
    $stmt = $pdo->prepare("SELECT * FROM noticias WHERE id = ?");
    $stmt->execute([$id]);
    $noticia = $stmt->fetch() ?: $noticia;
}
?>


<!doctype html>
<html lang="pt">

<head>
    <title>Gestão de notícias [Administração]</title>
    <meta charset="utf-8">
    <meta name="author" content="Maria Lobo">
    <meta name="description" content="Gestão de notícias [Administração]">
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

                    <h3><?= $id ? 'Editar' : 'Nova' ?> Notícia</h3>
                    <form action="admin_noticia_save.php" method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="id" value="<?= $id ?>">

                        <div class="form-group">
                            <label>Título</label>
                            <input type="text" name="titulo" class="form-control" value="<?= htmlspecialchars($noticia['titulo']) ?>" required>
                        </div>

                        <div class="form-group">
                            <label>Corpo</label>
                            <textarea name="corpo" class="form-control" rows="6" required><?= htmlspecialchars($noticia['corpo']) ?></textarea>
                        </div>

                        <div class="form-group">
                            <label>Imagem (opcional)</label>
                            <input type="file" name="imagem" accept="image/*" class="form-control-file">
                            <?php if (!empty($noticia['imagem'])): ?>
                                <p>Atual: <img src="<?= $noticia['imagem'] ?>" style="max-height:60px"></p>
                            <?php endif; ?>
                        </div>

                        <button type="submit" class="btn-profile">Guardar</button>
                    </form>

                      <div class="mt-4">
                        <a href="admin_dashboard.php" class="btn-profile btn-secondary">
                            <i class="bi bi-arrow-left-circle"></i> Voltar ao Painel
                        </a>
                    </div>

            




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