<!doctype html>
<html lang="pt">

<head>
  <title>Contactos</title>
  <meta charset="utf-8">
  <meta name="author" content="Maria Lobo">
  <meta name="description" content="Contactos">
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
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.min.js"></script>




</head>

<body>


  <!--NAVIGATION-->

  <?php include 'header.php'; ?>

  <!--PRIMEIRA SECÇÃO, VER DEPOIS COMO COLOCAR UMA DIV ABAIXO DE OUTRA-->

  <section id="section-1">

    <div class="container main-section-1 d-flex flex-column align-items-center" id="gmaps">
      <h3>O nosso escritório</h3>
      <div class="map-container d-flex flex-column align-items-center">
        <div id="mapa"></div>
        <div id="rota" class="mt-3">
          <input id="partida" type="text" placeholder="Origem">
          <input id="destino" type="text" placeholder="Destino"><br><br>
          <button id="calc-rota" type="button" onclick="calcularRota()">Calcule a sua rota!</button><br><br>
          <div id="painel-rota"></div>
        </div>
      </div>
    </div>
  </section>

  <!--SEGUNDA SECÇÃO-->

  <section id="section-2">

    <div class="container main-section-2">

      <h3>FALE CONNOSCO!</h3>

      <div class="dados-container">
        <form id="myForm" action="pagina.php" method="post" target="_blank">

          <div id="form-dados">

            <div class="form-info">
              <label for="nome">Nome:</label><br>
              <input type="text" name="nome-form" placeholder="Nome" required>
              <small id="nomeError" class="perigo"></small>
            </div><br>

            <div class="form-info">
              <label for="apelido">Apelido:</label><br>
              <input type="text" name="apelido-form" placeholder="Apelido" srequired>
              <small id="apelidoError" class="perigo"></small>
            </div>

            <div class="form-info">
              <label for="telemovel">Telemóvel:</label><br>
              <input type="tel" name="telemovel-form" pattern="[0-9]{3}-[0-9]{3}-[0-9]{3}" placeholder="Ex.: 912-345-678" required>
              <small id="telemovelError" class="perigo"></small>
            </div>

            <div class="form-info">
              <label for="email">Email:</label><br>
              <input type="text" name="email-form" placeholder="exemplo@email.com" required>
              <small id="emailError" class="perigo"></small>
            </div>

          </div>

          <div id="motivo-text">

            <div class="form-info">
              <label for="ftexto">Motivo de contacto:</label><br>
              <textarea name="ftexto" placeholder="Escreva aqui o seu motivo de contacto..." rows="10" cols="50"></textarea>
            </div>

            <input type="button" id="send-msg" name="envio" value="Enviar" onClick="validateForm(this.form);">

          </div>


        </form>


      </div>
  </section>

  <!--TERCEIRA SECÇÃO-->




  <!--FOOTER-->

  <?php include 'footer.php'; ?>
  <!--GOOGLE MAPS-->

  <script async defer src="https://maps.googleapis.com/maps/api/js?key=AIzaSyBSAADXhnJaWEe-bXqHrUSOJ8A8c6YEs4A&callback=carregarMapa"></script>

  <!--JAVASCRIPT-->
  <script>
    let mapa;
    let mostrarDireccao;
    let servicoRota;
    let geocoder;
    let ultimoClick = "partida";

    function carregarMapa() {
      const ponto = new google.maps.LatLng(40.22197584745451, -8.435512916053423);

      mapa = new google.maps.Map(document.getElementById("mapa"), {
        zoom: 17,
        center: ponto,
        mapTypeId: google.maps.MapTypeId.ROADMAP,
      });

      const marca = new google.maps.Marker({
        position: ponto,
        map: mapa,
        title: "MasterD",
      });

      const caixa = new google.maps.InfoWindow({
        content: "<b>MasterD</b><br/> Estamos aqui!"
      });

      marca.addListener("click", function() {
        caixa.open(mapa, marca);
      });

      servicoRota = new google.maps.DirectionsService();
      mostrarDireccao = new google.maps.DirectionsRenderer();
      mostrarDireccao.setMap(mapa);
      mostrarDireccao.setPanel(document.getElementById("painel-rota"));
    }

    geocoder = new google.maps.Geocoder();

    mapa.addListener("click", function(event) {
      geocodeLatLng(event.latLng);
    });

    document.getElementById("destino").addEventListener("click", function() {
      ultimoClick = "destino";
    });

    function geocodeLatLng(latLng) {
      geocoder.geocode({
        location: latLng
      }, function(results, status) {
        if (status === "OK") {
          if (results[0]) {
            document.getElementById(ultimoClick).value = results[0].formatted_address;

            ultimoClick = ultimoClick === "partida" ? "destino" : "partida";
          } else {
            alert("Não encontrámos nenhum resultado.");
          }
        } else {
          alert("O Geocoder falhou por causa de:" + status);
        }
      });
    }


    function calcularRota() {
      const partida = document.getElementById("partida").value;
      const destino = document.getElementById("destino").value;

      if (!partida || !destino) {
        alert("Por favor, preencha os dois campos.");
        return;
      }

      const opcoes = {
        origin: partida,
        destination: destino,
        travelMode: google.maps.TravelMode.DRIVING,
      };

      servicoRota.route(opcoes, function(response, status) {
        if (status === google.maps.DirectionsStatus.OK) {
          mostrarDireccao.setDirections(response);
        } else {
          alert("Erro ao calcular rota: " + status);
        }
      });
    }


    function validateForm(form) {
      document.querySelectorAll(".perigo").forEach(el => el.textContent = "");

      const nome = form.elements["nome-form"].value.trim();
      const apelido = form.elements["apelido-form"].value.trim();
      const telemovel = form.elements["telemovel-form"].value.trim();
      const email = form.elements["email-form"].value.trim();
      const motivo = form.elements["ftexto"].value.trim();

      let simValido = true;

      if (nome === "") {
        document.getElementById("nomeError").textContent = "Não se esqueça de inserir o seu nome";
        simValido = false;

      }

      if (apelido === "") {
        document.getElementById("apelidoError").textContent = "Não se esqueça de inserir o seu apelido";
        simValido = false;

      }

      const validTelemovel = /^\d{3}-\d{3}-\d{3}$/;
      if (!validTelemovel.test(telemovel)) {
        document.getElementById("telemovelError").textContent = "Confirma o número e o formato (ex:.912-345-678)"
        simValido = false;
      }

      const validEmail = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
      if (!validEmail.test(email)) {
        document.getElementById("emailError").textContent = "Insira um email válido"
        simValido = false;
      }

      if (motivo === "") {
        alert("Não se esqueça de escrever a sua mensagem")
        simValido = false;
      }

      if (simValido) {
        form.submit();
      }

    }

    window.addEventListener("load", function() {
      const form = document.getElementById("myForm");
      form.reset();
    })
  </script>




</body>

</html>