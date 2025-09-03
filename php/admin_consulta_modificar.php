<?php
require 'admin_login_guard.php';
require 'db_connection.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if (!$id) {
    header("Location: admin_consultas_list.php");
    exit();
}

$stmt = $pdo->prepare("SELECT * FROM consultas WHERE id = ?");
$stmt->execute([$id]);
$consulta = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$consulta) {
    echo "Consulta não encontrada.";
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $cliente = trim($_POST['utilizador_id']);
    $data_consulta = trim($_POST['data_consulta']);
    
    // Atualiza a consulta (você pode incluir outras validações conforme necessário)
    $updateStmt = $pdo->prepare("UPDATE consultas SET utilizador_id = ?, data_consulta = ? WHERE id = ?");
    $updateStmt->execute([$cliente, $data_consulta, $id]);
    header("Location:admin_consultas_list.php?msg=Consulta+modificada+com+sucesso");
    exit();
}
?>





<!doctype html>
<html lang="pt">

<head>
    <title>Modificar consultas [Administração]</title>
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

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta1/dist/js/bootstrap.bundle.min.js" integrity="sha384-ygbV9kiqUc6oa4msXn9868pTtWMgiQaeYH7/t7LECLbyPA2x65Kgf80OJFdroafW" crossorigin="anonymous"></script>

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
                      
                        <form method="POST" action="admin_consulta_modificar.php?id=<?= $id ?>">
      <div class="form-group">
        <label>Cliente:</label>
        <input type="text" name="cliente" class="form-control" value="<?= htmlspecialchars($consulta['cliente']) ?>" required>
      </div>
      <div class="form-group">
        <label>Data da Consulta:</label>
        <!-- Converte a data para o formato do input datetime-local -->
        <input type="datetime-local" name="data_consulta" class="form-control"
               value="<?= date("Y-m-d\TH:i", strtotime($consulta['data_consulta'])) ?>" required>
      </div>
      <button type="submit" class="btn-profile">Salvar Alterações</button>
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