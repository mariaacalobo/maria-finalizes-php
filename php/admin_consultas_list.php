<?php


require 'admin_login_guard.php'; // Verifica se o utilizador é admin
require 'db_connection.php';


// Consulta para obter todas as consultas dos utilizadores
$query = "SELECT id, utilizador_id, data_consulta, observacoes, status status FROM consultas ORDER BY data_consulta DESC";
$stmt = $pdo->query($query);

if ($stmt) {
    $consultas = $stmt->fetchAll(PDO::FETCH_ASSOC);
} else {
    $consultas = [];
    $errorInfo = $pdo->errorInfo();
    echo "<p>Erro na consulta: " . print_r($errorInfo, true) . "</p>";
}
?>



<!doctype html>
<html lang="pt">

<head>
    <title>Lista de consultas [Administração]</title>
    <meta charset="utf-8">
    <meta name="author" content="Maria Lobo">
    <meta name="description" content="Lista de consultas [Administração]">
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
                            <a href="admin_consultas_historico.php" class="btn btn-custom-nav">
                                <i class="bi bi-clock-history"></i> Histórico
                            </a>
                        </div>

                        <div class="container mt-4">
                            <?php if (!empty($consultas)): ?>
                                <table class="table table-bordered">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Cliente</th>
                                            <th>Data da Consulta</th>
                                            <th>Status</th>
                                            <th>Ações</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($consultas as $consulta): ?>
                                            <tr>
                                                <td><?= htmlspecialchars($consulta['id']); ?></td>
                                                <td><?= htmlspecialchars($consulta['utilizador_id']); ?></td>
                                                <td><?= htmlspecialchars($consulta['data_consulta']); ?></td>
                                                <td><?= htmlspecialchars($consulta['status']); ?></td>
                                                <td>
                                                    <a href="admin_consulta_modificar.php?id=<?= $consulta['id']; ?>" class="btn btn-success btn-sm">
                                                        <i class="bi bi-pencil-fill"></i> Modificar
                                                    </a>
                                                    <a href="admin_consulta_cancelar.php?id=<?= $consulta['id']; ?>"
                                                        onclick="return confirm('Tem certeza que deseja cancelar esta consulta?');"
                                                        class="btn btn-outline-danger btn-sm ml-2">
                                                        <i class="bi bi-x-circle"></i> Cancelar
                                                    </a>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>

                                <!-- Botões abaixo da tabela -->
                                
                            <?php else: ?>
                                <p>Nenhuma consulta encontrada.</p>
                            <?php endif; ?>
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