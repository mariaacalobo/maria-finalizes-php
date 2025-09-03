<?php

//é aqui que estarão os dados para o registo
//o documento tb processa o formulário assim que for submetido, inserido os dados na base de dados

require 'db_connection.php'; //inclui o arquivo da conexão com o banco de dados

$message = ''; //variável para armazenar mensagens de erro ou sucesso

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    //recolhe e limpa os dados do formulário
    $nome = trim($_POST['nome'] ?? '');
    $apelido = trim($_POST['apelido'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $telefone = trim($_POST['telefone'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');


    if ($nome && $apelido && $email && $telefone && $username && $password) {

        //vamos criptografar a password a usar md5

        $encrypted_password = md5($password);

        //esta parte verifica se o nome do utilizador já existe

        $stmt = $pdo->prepare("SELECT COUNT(*) FROM utilizadores WHERE username = :username");
        $stmt->execute(['username' => $username]);
        $count = $stmt->fetchColumn();

        if ($count > 0) {
            //esta mensagem já chamei lá em cima, para colocar estas mensagens de erro ou sucesso
            $message = 'Este nome de utilizador já existe. Por favor, escolha outro.';
        } else {
            //vamos inserir os dados recolhidos na tabela "utilizadores"

            $stmt = $pdo->prepare("INSERT INTO utilizadores (nome, apelido, email, telefone, username, password)
            VALUES (:nome, :apelido, :email, :telefone, :username, :password)");
            $executado = $stmt->execute([
                'nome' => $nome,
                'apelido' => $apelido,
                'email' => $email,
                'telefone' => $telefone,
                'username' => $username,
                'password' => $encrypted_password
            ]);

            $message = $executado ? "Utilizador registado com sucesso!" : "Houve um erro ao registar o utilizador. Por favor, tente novamente.";
        }
    } else {
        $message = "Por favor, preencha todos os campos obrigatórios.";
    }
}
?>

<!DOCTYPE html>
<html lang="pt">

<head>
    <title>Área de registo</title>
    <meta charset="utf-8">
    <meta name="author" content="Maria Lobo">
    <meta name="description" content="Área de registo">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <link href="https://fonts.googleapis.com/css2?family=Roboto+Mono:wght@600&family=Silkscreen&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="style.css">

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
                        <h3>Registo de utilizador</h3>

                        <?php if ($message): ?>
                            <p><?php echo htmlspecialchars($message); ?></p>
                        <?php endif; ?>

                        <form method="POST" action="register.php">

                            <label>
                                Nome: <input type="text" name="nome" required>
                            </label><br>

                            <label>
                                Apelido: <input type="text" name="apelido" required>
                            </label><br>

                            <label>
                                Email: <br><input type="email" name="email" required>
                            </label><br>

                            <label>
                                Telefone: <input type="tel" name="telefone" required>
                            </label><br>

                            <label>
                                Username: <input type="text" name="username" required>
                            </label><br>

                            <label>
                                Password: <br><input type="password" name="password" required>
                            </label><br>

                            <button type="submit" id="registar">Registar</button>


                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--FOOTER-->

  <?php include 'footer.php'; ?>

</body>