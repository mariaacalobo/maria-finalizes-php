<?php

session_start();
require 'db_connection.php'; //inclui o arquivo da conexão com o banco de dados
$message = ''; //variável para armazenar mensagens de erro ou sucesso

//Quando o formulário for submetido via POST

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    //recolhe e limpa os dados do formulário
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if ($username && $password) {
        //criptografa a password
        $encrypted_password = md5($password);

        //consulta preparada para evitar injeções de SQL
        $stmt = $pdo->prepare("SELECT id, username, password, tipo, ativo FROM utilizadores WHERE username = :username AND password = :password");
        $stmt->execute(['username' => $username, 'password' => $encrypted_password]);

        $user = $stmt->fetch();

        if ($user && !$user['ativo']) {
            //verifica se o utilizador foi encontrado e se a conta está bloqueada
            $message = 'A sua conta está bloqueada. Por favor, contacte o administrador.';
        } elseif ($user) {
            //credenciais válidas: armazena as informações na sessão
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['tipo']     = $user['tipo'];
            header("Location: index.php");
            exit();

        } else {
            //credenciais inválidas
            $message = 'Nome de utilizador ou password incorretos. Por favor, tente novamente.';
        }
    } else {
        //se os campos não forem preenchidos
        $message = 'Por favor, preencha todos os campos obrigatórios.';
    }
}



?>


<!doctype html>
<html lang="pt">

<head>
    <title>Login</title>
    <meta charset="utf-8">
    <meta name="author" content="Maria Lobo">
    <meta name="description" content="Login">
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
                        <h3>LOGIN</h3>

                        <form action="login.php" method="POST">

                            <?php if ($message): ?>
                                <p class="alert alert-danger"><?php echo htmlspecialchars($message); ?></p>
                            <?php endif; ?>

                            <label>
                                Username: <input type="text" name="username" required>
                            </label><br>

                            <label>
                                Password: <br><input type="password" name="password" required>
                            </label><br>

                            <button type="submit" id="login">Login</button>
                        </form>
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