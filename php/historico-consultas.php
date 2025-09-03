<?php
session_start();
require 'db_connection.php';

if(!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
// Buscar as consultas com data anterior à agora
$stmt = $pdo->prepare("
    SELECT data_consulta, observacoes, status
    FROM consultas
    WHERE utilizador_id = :utilizador_id
      AND data_consulta < NOW()
    ORDER BY data_consulta DESC
");
$stmt->execute(['utilizador_id' => $_SESSION['user_id']]);
$consultas = $stmt->fetchAll();
?>



<!doctype html>
<html lang="pt">

<head>
    <title>Histórico de consultas</title>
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
      <?php include 'header.php'; ?>

    <!--PRIMEIRA SECÇÃO, VER DEPOIS COMO COLOCAR UMA DIV ABAIXO DE OUTRA-->
    <main>
        <section id="section-1">
            <div class="container-fluid" id="about-me">
                <div class="row">
                    <div class="container main-section-1" id="ajax-um">

                        <h3>Consultas anteriores</h3><br>
                        <?php if (empty($consultas)): ?>
            <p class="alert alert-info">Ainda não tem consultas anteriores.</p>
        <?php else: ?>
            <table class="table">
                <thead>
                    <tr>
                        <th>Data</th>
                        <th>Observações</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($consultas as $consulta): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($consulta['data_consulta']); ?></td>
                            <td><?php echo htmlspecialchars($consulta['observacoes']); ?></td>
                            <td><?php echo htmlspecialchars(ucfirst($consulta['status'] ?? 'concluída')); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </main>
    </section>
    </div>
    </div>
    </div>
    <!--FOOTER-->

      <?php include 'footer.php'; ?>

</body>

</html>