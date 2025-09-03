<?php require 'admin_login_guard.php'; 
require 'db_connection.php'; 

$users = $pdo->query ('SELECT id, username, email, tipo, ativo FROM utilizadores ORDER BY id ASC')->fetchAll();
?>



<!doctype html>
<html lang="pt">

<head>
    <title>Gestão de utilizadores [Administração]</title>
    <meta charset="utf-8">
    <meta name="author" content="Maria Lobo">
    <meta name="description" content="Gestão de utilizadores [Administração]">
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

    <section id="section-1">
        <div class="container" id="contacts">
            <div class="row">
                <div class="container main-section-1">

                    <h3>Utilizadores</h3>

                    <table>
<tr><th>ID</th><th>Username</th><th>Email</th><th>Tipo</th><th>Estado</th><th>Ações</th></tr>

<?php foreach ($users as $u): ?>
 <tr>
   <td><?= $u['id'] ?></td>
   <td><?= htmlspecialchars($u['username']) ?></td>
   <td><?= htmlspecialchars($u['email']) ?></td>
   <td class="<?= $u['tipo']=='admin'?'admin':'' ?>"><?= $u['tipo'] ?></td>
   <td class="<?= $u['ativo']?'':'bloq' ?>"><?= $u['ativo']?'ativo':'bloqueado' ?></td>
   <td>
     <?php if ($u['id'] != $_SESSION['user_id']): ?>
        <a href="admin_utilizador_toggle.php?id=<?= $u['id'] ?>">
           <?= $u['tipo']=='admin'?'Tornar user':'Tornar admin' ?>
        </a>
        |
        <a href="admin_utilizador_bloquear.php?id=<?= $u['id'] ?>"
           onclick="return confirm('Alterar estado?');">
           <?= $u['ativo']?'Bloquear':'Desbloquear' ?>
        </a>
     <?php else: ?>
        —
     <?php endif; ?>
   </td>
 </tr>
<?php endforeach; ?>

</table>
<p>
  <a href="admin_dashboard.php" class="btn btn-secondary">
    <i class="bi bi-arrow-left-circle"></i> Voltar ao Painel
  </a>
</p>


                   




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