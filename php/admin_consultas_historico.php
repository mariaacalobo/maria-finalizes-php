<?php
require 'admin_login_guard.php';
require 'db_connection.php';

$query = "SELECT id, utilizador_id, data_consulta, status FROM consultas WHERE status <> 'Pendente' ORDER BY data_consulta DESC";
$stmt = $pdo->query($query);

if ($stmt) {
    $historico = $stmt->fetchAll(PDO::FETCH_ASSOC);
} else {
    $historico = [];
    $errorInfo = $pdo->errorInfo();
    echo "<p>Erro na consulta: " . print_r($errorInfo, true) . "</p>";
}
?>




<!doctype html>
<html lang="pt">

<head>
    <title>Histórico de consultas [Administração]</title>
    <meta charset="utf-8">
    <meta name="author" content="Maria Lobo">
    <meta name="description" content="Histórico de consultas">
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
    <main>
        <section id="section-1">
            <div class="container" id="contacts">
                <div class="row">
                    <div class="container main-section-1">


                        <div class="admin-nav-btns my-4">
                            <a href="admin_dashboard.php" class="btn btn-custom-nav">
                                <i class="bi bi-speedometer2"></i> Dashboard
                            </a>
                            <a href="admin_consultas_list.php" class="btn btn-custom-nav">
                                <i class="bi bi-journal-medical"></i> Consultas
                            </a>

                        </div>

                        <main class="container mt-4">
                            <?php if (!empty($historico)): ?>
                                <table class="table table-bordered">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Cliente</th>
                                            <th>Data da Consulta</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($historico as $hc): ?>
                                            <tr>
                                                <td><?= htmlspecialchars($hc['id']); ?></td>
                                                <td><?= htmlspecialchars($hc['utilizador_id']); ?></td>
                                                <td><?= htmlspecialchars($hc['data_consulta']); ?></td>
                                                <td><?= htmlspecialchars($hc['status']); ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            <?php else: ?>
                                <p>Nenhum histórico encontrado.</p>
                            <?php endif; ?>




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