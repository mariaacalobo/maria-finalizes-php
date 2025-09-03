<?php require 'admin_login_guard.php';
require 'db_connection.php';

$noticias = $pdo->query('SELECT id, titulo, data FROM noticias ORDER BY data DESC')->fetchAll();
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


                    <h3>Notícias <a href="admin_noticia_form.php" class="btn btn-success btn-sm">[Nova Notícia]</a></h3>
                    <table class="table table-bordered mt-3">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Título</th>
                                <th>Data</th>
                                <th>Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($noticias as $n): ?>
                                <tr>
                                    <td><?= $n['id'] ?></td>
                                    <td><?= htmlspecialchars($n['titulo']) ?></td>
                                    <td><?= $n['data'] ?></td>
                                    <td>
                                        <a href="admin_noticia_form.php?id=<?= $n['id'] ?>" class="btn-profile btn-sm">
                                            <i class="bi bi-pencil-fill"></i> Editar
                                        </a>
                                        <a href="admin_noticia_delete.php?id=<?= $n['id'] ?>"
                                            onclick="return confirm('Apagar esta notícia?');"
                                            class="btn-apagar">
                                            <i class="bi bi-trash-fill"></i> Apagar
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>

                    <div class="mt-4">
                        <a href="admin_noticia_form.php" class="btn-profile">
                            <i class="bi bi-plus-circle"></i> Nova Notícia
                        </a>
                    </div>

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