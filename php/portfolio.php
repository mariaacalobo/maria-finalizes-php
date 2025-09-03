<?php
require 'db_connection.php';

$stmt      = $pdo->query(
  "SELECT id, titulo, imagem, descricao, tecnologias, duracao 
     FROM projetos 
     ORDER BY id DESC"
);
$projetos  = $stmt->fetchAll();

// pára a execução // Remover esta linha quando não for mais necessário depurar
?>





<!doctype html>
<html lang="pt">

<head>
  <title>Portfólio de projetos</title>
  <meta charset="utf-8">
  <meta name="author" content="Maria Lobo">
  <meta name="description" content="Portfólio de projetos">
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

          <h3>Portfólio</h3>
          <div class="grid">
            <?php foreach ($projetos as $p): ?>
              <div class="projeto-item">
                <a href="projeto.php?id=<?= $p['id'] ?>">
                  <img class="thumb"
                    src="<?= htmlspecialchars($p['imagem']) ?>"
                    alt="<?= htmlspecialchars($p['titulo']) ?>"
                    loading="lazy">
                </a>

                <!--As imagens não estavam a aparecer, mudei o link para apenas imgs/canil.jpg a ver se funciona-->

                <h5><?= htmlspecialchars($p['titulo']) ?></h5>

                <p><?= nl2br(htmlspecialchars($p['descricao'])) ?></p>

                <?php if ($p['tecnologias']): ?>
                  <p><strong>Tecnologias:</strong>
                    <?= htmlspecialchars($p['tecnologias']) ?></p>
                <?php endif; ?>

                <?php if ($p['duracao']): ?>
                  <p><strong>Duração:</strong>
                    <?= htmlspecialchars($p['duracao']) ?></p>
                <?php endif; ?>
              </div>
            <?php endforeach; ?>


          </div>




        </div>


      </div>

    </div>
  </section>

  <!--SEGUNDA SECÇÃO-->


  <!--TERCEIRA SECÇÃO-->




  <!--FOOTER-->

  <footer>

      <?php include 'footer.php'; ?>

  <!--JAVASCRIPT-->

  <!-- JS  --------------------------------------------------------------->
  <script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>

  <script>
    /* lightbox apenas para as miniaturas da grid */
    const lightbox = document.createElement('div');
    lightbox.id = 'lightbox';
    document.body.appendChild(lightbox);

    const lbImg = document.createElement('img');
    const lbCaption = document.createElement('p');
    lbCaption.id = 'lightbox-caption';

    lightbox.append(lbImg, lbCaption);

    document.querySelectorAll('.grid .thumb').forEach(img => {
      img.addEventListener('click', e => {
        e.preventDefault(); // não segue o link
        lightbox.classList.add('active');
        lbImg.src = img.src.replace('/200', '/500');
        lbCaption.textContent = img.dataset.caption || '—';
      });
    });

    lightbox.addEventListener('click', e => {
      if (e.target === lightbox) lightbox.classList.remove('active');
    });
  </script>



</body>

</html>