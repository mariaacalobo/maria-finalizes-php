<?php
require 'admin_login_guard.php';
require 'db_connection.php';
$projetos = $pdo->query("SELECT id, titulo FROM projetos ORDER BY id DESC")->fetchAll();
?>


<!doctype html>
<html lang="pt">

<head>
    <title>Gestão de projetos [Administração]</title>
    <meta charset="utf-8">
    <meta name="author" content="Maria Lobo">
    <meta name="description" content="Gestão de projetos [Administração]">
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

                    <h3>Painel de administração</h3>

                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Título</th>
                                <th>Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($projetos as $p): ?>
                                <tr>
                                    <td><?= $p['id'] ?></td>
                                    <td><?= htmlspecialchars($p['titulo']) ?></td>
                                    <td>
                                        <a href="admin_projeto_form.php?id=<?= $p['id'] ?>" class="btn-profile btn-sm">
                                            <i class="bi bi-pencil-fill"></i> Editar
                                        </a>
                                        <a href="admin_projeto_delete.php?id=<?= $p['id'] ?>"
                                            onclick="return confirm('Apagar?');"
                                            class="btn-apagar">
                                            <i class="bi bi-trash-fill"></i> Apagar
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>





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