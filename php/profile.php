<?php
session_start();
require 'db_connection.php';

//Se o usuário não estiver logado, redireciona para a página do login
//METER A CENA DE SE NÃO TIVER LOGIN, PARA REGISTAR

if (!isset($_SESSION['username'])) {
  header("Location: login.php");
  exit();
}

$message = '';

//Se o formulário foi submetido, irá processar a atualização do perfil
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  //limpa os dados recebidos do formulário
  $nome = trim($_POST['nome'] ?? '');
  $apelido = trim($_POST['apelido'] ?? '');
  $email = trim($_POST['email'] ?? '');
  $telefone = trim($_POST['telefone'] ?? '');


  //validar os dados de forma simples: todos os campos são obrigatórios
  if ($nome && $apelido && $email && $telefone) {
    //Atualiza os dados na tabela de utilizadores

    $stmt = $pdo->prepare("UPDATE utilizadores SET nome = :nome, apelido = :apelido, 
        email = :email, telefone = :telefone WHERE username = :username");
    $executou = $stmt->execute([
      ':nome' => $nome,
      ':apelido' => $apelido,
      ':email' => $email,
      ':telefone' => $telefone,
      ':username' => $_SESSION['username']
    ]);

    $message = $executou ? 'Perfil atualizado com sucesso!' : 'Erro ao atualizar o perfil.';
  } else {
    $message = 'Por favor, preencha todos os campos.';
  }
}

//Vai buscar os dados do utilizador para preencher o formulário
$stmt = $pdo->prepare("SELECT nome, apelido, email, telefone, username FROM utilizadores WHERE username = :username");
$stmt->execute([':username' => $_SESSION['username']]);
$user = $stmt->fetch();

//Se não houver dados,, finaliza a sessão e redireciona para o login
if (!$user) {
  session_destroy();
  header("Location: login.php");
  exit();
}
?>

<!--NAVIGATION-->

<?php
session_start();
?>

<!doctype html>
<html lang="pt">

<head>
  <title>O seu perfil</title>
  <meta charset="utf-8">
  <meta name="author" content="Maria Lobo">
  <meta name="description" content="O seu perfil">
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

            <h3>O meu perfil</h3><br>


            <?php if ($message): ?>
              <div class="alert alert-info"><?php echo htmlspecialchars($message); ?></div>
            <?php endif; ?>

            <form action="profile.php" method="POST">
              <div class="form-group">
                <label for="nome">Nome:</label>
                <input
                  type="text"
                  name="nome"
                  id="nome"
                  class="form-control"
                  value="<?php echo htmlspecialchars($user['nome']); ?>"
                  required>
              </div>

              <div class="form-group">
                <label for="apelido">Apelido:</label>
                <input
                  type="text"
                  name="apelido"
                  id="apelido"
                  class="form-control"
                  value="<?php echo htmlspecialchars($user['apelido']); ?>"
                  required>
              </div>

              <div class="form-group">
                <label for="email">E-mail:</label>
                <input
                  type="email"
                  name="email"
                  id="email"
                  class="form-control"
                  value="<?php echo htmlspecialchars($user['email']); ?>"
                  required>
              </div>

              <div class="form-group">
                <label for="telefone">Telefone:</label>
                <input
                  type="text"
                  name="telefone"
                  id="telefone"
                  class="form-control"
                  value="<?php echo htmlspecialchars($user['telefone']); ?>"
                  required>
              </div>

              <!-- Exemplo: Exibir o username, mas sem permitir a edição -->
              <div class="form-group">
                <label for="username">Username:</label>
                <input
                  type="text"
                  name="username"
                  id="username"
                  class="form-control"
                  value="<?php echo htmlspecialchars($user['username']); ?>"
                  disabled>
              </div>

              <button type="submit" class="btn-profile">Atualizar Dados</button>
            </form>

  </main>
  </section>
  </div>
  </div>
  </div>
  <!--FOOTER-->

    <?php include 'footer.php'; ?>

</body>

</html>