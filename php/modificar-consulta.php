<?php
session_start();
require 'db_connection.php';

// Se o utilizador não estiver autenticado, redireciona para a página de login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Verifica se o login foi feito
if (!isset($_GET['id'])) {
    header("Location: lista-consultas.php");
    exit();
}

$consulta_id = $_GET['id'];
$message = '';

// Busca os dados atuais da consulta
$stmt = $pdo->prepare("SELECT data_consulta, observacoes FROM consultas WHERE id = :id AND utilizador_id = :utilizador_id");
$stmt->execute([
    'id' => $consulta_id,
    'utilizador_id' => $_SESSION['user_id']
]);
$consulta = $stmt->fetch();

// Se a consulta não for encontrada, redireciona
if (!$consulta) {
    header("Location: lista-consultas.php");
    exit();
}

// Processa a atualização quando o formulário for submetido
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nova_data = trim($_POST['data_consulta'] ?? '');
    $novas_observacoes = trim($_POST['observacoes'] ?? '');

    if ($nova_data) {
        $stmt = $pdo->prepare("UPDATE consultas SET data_consulta = :data_consulta, observacoes = :observacoes WHERE id = :id AND utilizador_id = :utilizador_id");
        $executou = $stmt->execute([
            'data_consulta' => $nova_data,
            'observacoes' => $novas_observacoes,
            'id' => $consulta_id,
            'utilizador_id' => $_SESSION['user_id']
        ]);

        $message = $executou ? "Consulta atualizada com sucesso!" : "Erro ao atualizar a consulta.";
    } else {
        $message = "Por favor, selecione uma nova data.";
    }
}
?>

<!doctype html>
<html lang="pt">

<head>
    <title>Modificar consulta</title>
    <meta charset="utf-8">
    <meta name="author" content="Maria Lobo">
    <meta name="description" content="Modificar consulta">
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

                        <h3>Alterar consulta</h3><br>
                        <?php if ($message): ?>
            <div class="alert alert-info"><?php echo htmlspecialchars($message); ?></div>
        <?php endif; ?>

        <form action="modificar-consulta.php?id=<?php echo $consulta_id; ?>" method="POST">
            <div class="form-group">
                <label for="data_consulta">Nova Data:</label>
                <input type="datetime-local" name="data_consulta" id="data_consulta" class="form-control" value="<?php echo htmlspecialchars($consulta['data_consulta']); ?>" required>
            </div>

            <div class="form-group">
                <label for="observacoes">Novas Observações:</label>
                <textarea name="observacoes" id="observacoes" class="form-control"><?php echo htmlspecialchars($consulta['observacoes']); ?></textarea>
            </div>

            <button type="submit" class="btn-profile">Atualizar Consulta</button>
        </form>
    </div>
    </div>
    </div>
    </section>
     </main>
    <!--FOOTER-->

      <?php include 'footer.php'; ?>

</body>

</html>