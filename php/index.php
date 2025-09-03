<?php
session_start();
require 'db_connection.php';

// Consulta para buscar as 5 últimas notícias
$query = "SELECT id, titulo, corpo, data, imagem FROM noticias ORDER BY data DESC LIMIT 5";
$stmt = $pdo->query($query);
$noticias = $stmt->fetchAll();
?>

<!doctype html>
<html lang="pt">
<head>
  <title>Homepage Exercício Final JavaScript</title>
  <meta charset="utf-8">
  <meta name="author" content="Maria Lobo">
  <meta name="description" content="Homepage Exercício Final JavaScript">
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
  
  <script>
    // Mensagem de boas-vindas
    function greetings() {
      setTimeout(function() {
        alert("Olá, bem-vindos ao Webbies!");
      }, 5000);
    }
    
    // AJAX na sidebar para carregar notícias via RSS
    function carregarNews() {
      let url = "https://www.wired.com/feed/tag/ai/latest/rss";
      
      $.ajax({
        url: "https://api.rss2json.com/v1/api.json?rss_url=" + encodeURIComponent(url),
        type: "GET",
        beforeSend: function() {
          $("#news-list").html("<p>A carregar notícias...</p>");
        },
        success: function(data) {
          let noticiasHtml = "";
          // Armazena os itens globalmente para acesso pelos cliques
          window.rssItems = data.items;
          for (let i = 0; i < Math.min(data.items.length, 5); i++) {
            noticiasHtml += `
              <div class="news-item" data-index="${i}" style="cursor:pointer; padding:10px; border:1px solid #ddd; margin-bottom:5px;">
                <h5>${data.items[i].title}</h5>
                <p>${data.items[i].description.substring(0, 150)}...</p>
                <small>${data.items[i].pubDate}</small>
              </div>
              <hr>`;
          }
          $("#news-list").html(noticiasHtml);
          
          // Configura evento de clique para cada notícia
          $(".news-item").on("click", function() {
            let index = $(this).data("index");
            let item = window.rssItems[index];
            let detailHtml = `<h4>${item.title}</h4>
                              <p>${item.description}</p>
                              <p><a href="${item.link}" target="_blank">Ver no site original</a></p>`;
            $("#news-detail").html(detailHtml);
          });
        },
        error: function() {
          $("#news-list").html("<p>Ocorreu um erro ao carregar as notícias.</p>");
        }
      });
    }
    
    $(document).ready(function() {
      carregarNews();
    });
    
    // XML na secção 2 (colaboradores)
    function carregarDados() {
      let xhttp = new XMLHttpRequest();
      xhttp.onreadystatechange = function() {
        if (this.readyState == 4 && this.status == 200) {
          mostrar(this);
        }
      };
      xhttp.open("GET", "../colaboradores.xml", true);
      xhttp.send();
    }
    
    function mostrar(xml) {
      let objHttp = xml.responseXML;
      let frase = "";
      let nomes = objHttp.getElementsByTagName('nome');
      let idades = objHttp.getElementsByTagName('idade');
      let cargos = objHttp.getElementsByTagName('cargo');
      for (let i = 0; i < nomes.length; i++) {
        frase += "Colaborador: <b>" + nomes[i].childNodes[0].nodeValue + "</b><br/>";
        frase += "Idade: <b>" + idades[i].childNodes[0].nodeValue + "</b><br/>";
        frase += "Cargo: <b>" + cargos[i].childNodes[0].nodeValue + "</b><br/><br/>";
      }
      document.getElementById("caixa").innerHTML = frase;
    }
  </script>
  
</head>
<body onload="greetings();">

  
  <?php include 'header.php'; ?>
  
  <!-- MAIN CONTENT -->
  <main>
    <!-- PRIMEIRA SECÇÃO: Conteúdo e separador de notícias (meia página) -->
    <section id="section-1">
      <div class="container-fluid" id="about-me">
        <div class="row">
          <!-- Coluna para o conteúdo principal (WEBBIES) -->
          <div class="col-md-6">
            <div class="main-section-1" id="ajax-um">
              <h3>O WEBBIES</h3><br>
              <img src="../imgs/homepage.jpg" id="pinklaptop" alt="imagem com código de programação" style="height: 600px;">
              <p>Bem-vindos ao Webbies, onde o nosso objetivo é criar soluções adaptadas às suas necessidades empresariais. Aqui desenvolvemos vários tipos de websites, desde plataformas e-Commerce, portfólios e outros.</p>
              <p>Vamos trabalhar juntos?</p>
            </div>
          </div>
          <!-- Coluna para o separador de notícias -->
          <div class="col-md-6" id="sidebar">
            <h3>Últimas Notícias</h3>
            <?php if (!empty($noticias)): ?>
              <?php foreach ($noticias as $news): ?>
                <div class="news-item" style="cursor:pointer; padding:10px; border:1px solid #ddd; margin-bottom:5px;">
                  <!-- O link aponta para o mesmo index com parâmetro GET news_id -->
                  <a href="index.php?news_id=<?= $news['id'] ?>" style="text-decoration: none; color: inherit;">
                    <h5><?= htmlspecialchars($news['titulo']) ?></h5>
                    <p><?= htmlspecialchars(substr(strip_tags($news['corpo']), 0, 150)) ?>...</p>
                    <small><?= $news['data'] ?></small>
                  </a>
                </div>
                <hr>
              <?php endforeach; ?>
            <?php else: ?>
              <p class="alert alert-info">Ainda não há notícias.</p>
            <?php endif; ?>
          </div>
          
          <!-- Coluna para exibir o detalhe completo da notícia selecionada -->
          <div class="col-md-6">
            <?php
            if (isset($_GET['news_id'])) {
              $news_id = (int)$_GET['news_id'];
              $stmt_detail = $pdo->prepare("SELECT titulo, corpo, data, imagem FROM noticias WHERE id = ?");
              $stmt_detail->execute([$news_id]);
              $news_detail = $stmt_detail->fetch();
              
              if ($news_detail) {
                echo '<div id="news-detail" style="margin-top:20px;">';
                echo '<h4>' . htmlspecialchars($news_detail['titulo']) . '</h4>';
                if (!empty($news_detail['imagem'])) {
                  echo '<img src="' . htmlspecialchars($news_detail['imagem']) . '" class="img-fluid" alt="' . htmlspecialchars($news_detail['titulo']) . '"/>';
                }
                echo '<p>' . nl2br(htmlspecialchars($news_detail['corpo'])) . '</p>';
                echo '<p><small>' . $news_detail['data'] . '</small></p>';
                echo '</div>';
              } else {
                echo '<p class="alert alert-warning">Notícia não encontrada.</p>';
              }
            } else {
              // Caso nenhum item tenha sido selecionado, pode-se exibir uma mensagem ou conteúdo padrão
              echo '<div id="news-detail" style="margin-top:20px;"><p>Clique numa notícia para ver os detalhes.</p></div>';
            }
            ?>

          </div>
        </div>
      </div>
    </section>
    
    <!-- SEGUNDA SECÇÃO: Colaboradores -->
    <section id="section-2">
      <div class="container-fluid" id="about-workers">
        <div class="row">
          <div class="col-md-12 main-section-2">
            <a href="#" id="link-colabs" onclick="carregarDados()" style="font-size: 20px; color: white; font-weight: bold;">Carregue para ver os dados dos nossos colaboradores!</a>
            <div id="caixa"></div>
          </div>
        </div>
      </div>
    </section>
    
    <!-- TERCEIRA SECÇÃO: Convite para trabalhar conosco -->
    <section id="section-3">
      <div class="container-fluid" id="about-something">
        <div class="row">
          <div class="col-md-12 main-section-2">
            <h3>Venha trabalhar connosco</h3>
            <p>Lorem ipsum odor amet, consectetuer adipiscing elit. Diam elementum leo mi phasellus, dui a a tellus. Dapibus ad nulla ultricies integer adipiscing tincidunt rutrum. Ullamcorper augue erat fermentum dolor pellentesque nascetur. Fermentum consectetur taciti nibh magnis nunc vehicula urna. Consequat fermentum molestie ad accumsan adipiscing vulputate dis. Non penatibus maximus natoque dui tempor viverra placerat?</p>
          </div>
        </div>
      </div>
    </section>
  </main>
  
  <!-- FOOTER -->
  <?php include 'footer.php'; ?>
</body>
</html>