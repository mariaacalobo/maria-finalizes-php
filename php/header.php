<?php
// Inicia sessão se necessário
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}
// Página atual (ex: "index.php", "lista-consultas.php", etc.)
$current = basename($_SERVER['PHP_SELF']);
?>
<!doctype html>
<html lang="pt">

<head>
  <meta charset="utf-8">
  <title><?= isset($pageTitle) ? htmlspecialchars($pageTitle) : 'Teste para portfólio em website'; ?></title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="author" content="Maria Lobo">
  <meta name="description" content="Teste para portfólio em website">

  <!-- CSS -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Roboto+Mono:ital,wght@0,100..700;1,100..700" rel="stylesheet">
  <link rel="stylesheet" href="../style.css">

  <!-- jQuery e Popper (Bootstrap) -->
  <script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>


</head>

<body>

  <header>
    <nav class="navbar navbar-expand-md sticky-top">
      <!-- BRAND -->
      <a class="navbar-brand <?= $current === 'index.php' ? 'active' : '' ?>" href="index.php">
        Webbies
      </a>

      <!-- TOGGLER -->
      <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarMain">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse" id="navbarMain">
        <!-- LINKS PRINCIPAIS -->
        <ul class="navbar-nav">
          <li class="nav-item <?= $current === 'index.php' ? 'active' : '' ?>">
            <a class="nav-link <?= $current === 'index.php' ? 'active' : '' ?>" href="index.php">Home</a>
          </li>
          <li class="nav-item <?= $current === 'portfolio.php' ? 'active' : '' ?>">
            <a class="nav-link <?= $current === 'portfolio.php' ? 'active' : '' ?>" href="portfolio.php">Portfólio</a>
          </li>
          <li class="nav-item <?= in_array($current, ['orcamento.php', 'orcamento.html'], true) ? 'active' : '' ?>">
            <a class="nav-link <?= in_array($current, ['orcamento.php', 'orcamento.html'], true) ? 'active' : '' ?>" href="orcamento.php">Orçamento</a>
          </li>
          <li class="nav-item <?= in_array($current, ['contactos.php', 'contactos.html'], true) ? 'active' : '' ?>">
            <a class="nav-link <?= in_array($current, ['contactos.php', 'contactos.html'], true) ? 'active' : '' ?>" href="contactos.php">Contactos</a>
          </li>

          <!-- DROPDOWN “Consulta” -->
          <?php
          $consultaPages = [
            'agenda-consulta.php',
            'lista-consultas.php',
            'historico-consultas.php',
            'modificar-consulta.php',
            'cancelar-consulta.php'
          ];
          $isConsulta = in_array($current, $consultaPages, true);
          ?>
          <li class="nav-item dropdown <?= $isConsulta ? 'active' : '' ?>">
            <a class="nav-link dropdown-toggle <?= $isConsulta ? 'active' : '' ?>"
              href="#"
              id="consultaMenu"
              role="button"
              data-toggle="dropdown"
              aria-haspopup="true"
              aria-expanded="false">
              Consulta
            </a>
            <div class="dropdown-menu" aria-labelledby="consultaMenu">
              <a class="dropdown-item <?= $current === 'agenda-consulta.php' ? 'active' : '' ?>"
                href="agenda-consulta.php">Agendar Consulta</a>
              <?php if (isset($_SESSION['tipo']) && $_SESSION['tipo'] === 'admin'): ?>
                <a class="dropdown-item <?= $current === 'lista-consultas.php'        ? 'active' : '' ?>"
                  href="lista-consultas.php">Lista de Consultas</a>
                <a class="dropdown-item <?= $current === 'historico-consultas.php'   ? 'active' : '' ?>"
                  href="historico-consultas.php">Histórico de Consultas</a>
                <a class="dropdown-item <?= $current === 'modificar-consulta.php'    ? 'active' : '' ?>"
                  href="modificar-consulta.php">Modificar Consulta</a>
                <a class="dropdown-item <?= $current === 'cancelar-consulta.php'     ? 'active' : '' ?>"
                  href="cancelar-consulta.php">Cancelar Consulta</a>
              <?php endif; ?>
            </div>
          </li>
        </ul>

        <!-- ITENS À DIREITA -->
        <ul class="navbar-nav ml-auto">
          <?php if (isset($_SESSION['username'])): ?>
            <li class="nav-item">
              <span class="nav-link">Olá, <?= htmlspecialchars($_SESSION['username']); ?>!</span>
            </li>
            <li class="nav-item <?= $current === 'profile.php' ? 'active' : '' ?>">
              <a class="nav-link <?= $current === 'profile.php' ? 'active' : '' ?>" href="profile.php">Perfil</a>
            </li>

            <!-- DROPDOWN “Administração” SÓ PARA ADMIN -->
            <?php
            $adminPages = [
              'admin_dashboard.php',
              'admin_utilizadores.php',
              'admin_projetos.php',
              'admin_noticias.php',
              'admin_consultas_list.php',
              'historico-consultas.php'
            ];
            $isAdminSection = in_array($current, $adminPages, true);
            ?>
            <li class="nav-item dropdown <?= $isAdminSection ? 'active' : '' ?>">
              <a class="nav-link dropdown-toggle <?= $isAdminSection ? 'active' : '' ?>"
                href="#"
                id="adminMenu"
                role="button"
                data-toggle="dropdown"
                aria-haspopup="true"
                aria-expanded="false">
                Administração
              </a>
              <div class="dropdown-menu" aria-labelledby="adminMenu">
                <a class="dropdown-item <?= $current === 'admin_dashboard.php'      ? 'active' : '' ?>"
                  href="admin_dashboard.php">Dashboard</a>
                <a class="dropdown-item <?= $current === 'admin_utilizadores.php'   ? 'active' : '' ?>"
                  href="admin_utilizadores.php">Utilizadores</a>
                <a class="dropdown-item <?= $current === 'admin_projetos.php'       ? 'active' : '' ?>"
                  href="admin_projetos.php">Projetos</a>
                <a class="dropdown-item <?= $current === 'admin_noticias.php'       ? 'active' : '' ?>"
                  href="admin_noticias.php">Notícias</a>
                <a class="dropdown-item <?= $current === 'admin_consultas_list.php' ? 'active' : '' ?>"
                  href="admin_consultas_list.php">Consultas</a>
                <a class="dropdown-item <?= $current === 'historico-consultas.php'  ? 'active' : '' ?>"
                  href="historico-consultas.php">Histórico</a>
              </div>
            </li>

            <li class="nav-item">
              <a class="nav-link" href="logout.php">Logout</a>
            </li>
          <?php else: ?>
            <li class="nav-item <?= $current === 'login.php' ? 'active' : '' ?>">
              <a class="nav-link <?= $current === 'login.php' ? 'active' : '' ?>" href="login.php">Login</a>
            </li>
            <li class="nav-item <?= $current === 'register.php' ? 'active' : '' ?>">
              <a class="nav-link <?= $current === 'register.php' ? 'active' : '' ?>" href="register.php">Registo</a>
            </li>
          <?php endif; ?>
        </ul>
      </div>
    </nav>
  </header>

  <!-- Scripts do Bootstrap -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>