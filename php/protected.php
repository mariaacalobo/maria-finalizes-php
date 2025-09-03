<?php
session_start();

// Verifica se o utilizador já está autenticado e se não estiver, redireciona para a página de login

if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

?>

<!doctype html>
<html lang="pt">

<head>
    <title>Área restrita</title>
    <meta charset="utf-8">
    <meta name="author" content="Maria Lobo">
    <meta name="description" content="Área restrita">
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

    <!--SECÇÃO 1-->
    <section id="section-1">
        <div class="container" id="contacts">
            <div class="row">
                <div class="container main-section-1">
                    <div class="wrapper">
                        <h3>Bem-vindo <?php echo htmlspecialchars($_SESSION['username']);?></h3>
                        <p>Está na área restrita do site</p>
                        <a href="logout.php" class="btn btn-danger">Sair</a>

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