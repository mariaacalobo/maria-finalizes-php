<?php
session_start();
require 'db_connection.php'; // Include the database connection file

//Se o utilizador não estiver autenticado, redireciona para a página de login
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$message = '';


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data_consulta = trim($_POST['data_consulta'] ?? '');
    $observacoes = trim($_POST['observacoes'] ?? '');

    if ($data_consulta && $observacoes) {
        // Verifica se o utilizador existe
        $stmtUser = $pdo->prepare("SELECT id FROM utilizadores WHERE id = :id");
        $stmtUser->execute(['id' => $_SESSION['user_id']]);
        if ($stmtUser->fetch()) {
            // Utilizador existe, pode agendar consulta
            $stmt = $pdo->prepare("INSERT INTO consultas (utilizador_id, data_consulta, observacoes) VALUES (:utilizador_id, :data_consulta, :observacoes)");
            $executados = $stmt->execute([
                'utilizador_id' => $_SESSION['user_id'],
                'data_consulta' => $data_consulta,
                'observacoes' => $observacoes
            ]);
            $message = $executados ? 'Consulta agendada com sucesso!' : 'Erro ao agendar consulta. Por favor, tente novamente.';
        } else {
            $message = 'Utilizador não existe. Por favor, faça login novamente.';
        }
    } else {
        $message = 'Por favor, preencha todos os campos obrigatórios.';
    }
}

?>

<!doctype html>
<html lang="pt">

<head>
    <title>Agendar consulta</title>
    <meta charset="utf-8">
    <meta name="author" content="Maria Lobo">
    <meta name="description" content="Agendar consulta">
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

    <!--SECÇÃO 1-->
    <section id="section-1">
        <div class="container" id="contacts">
            <div class="row">
                <div class="container main-section-1">
                    <div class="wrapper">
                        <h3>Agendar consulta</h3>
                        <?php if ($message): ?>
                            <div class="alert alert-info"><?php echo htmlspecialchars($message); ?></div>
                        <?php endif; ?>

                        <form action="agenda-consulta.php" method="POST">
                            <div class="form-group">
                                <label for="data_consulta">Data da Consulta:</label>
                                <input type="datetime-local" name="data_consulta" id="data_consulta" class="form-control" required>
                            </div>

                            <div class="form-group">
                                <label for="observacoes">Observações:</label>
                                <textarea name="observacoes" id="observacoes" class="form-control"></textarea>
                            </div>

                            <button type="submit" class="btn-profile">Agendar Consulta</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        </div>
        </div>
    </section>




    <!--FOOTER-->

    <?php include 'footer.php'; ?>

</body>

</html>