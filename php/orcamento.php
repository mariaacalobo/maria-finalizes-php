<!doctype html>
<html lang="pt">
  <head>
    <title>Orçamento</title>
    <meta charset="utf-8"> 
    <meta name="author" content="Maria Lobo">
    <meta name="description" content="Orçamento">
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

<!--JAVASCRIPT-->
  
    <script>

    
     

    </script>


  </head>
  <body>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta1/dist/js/bootstrap.bundle.min.js" integrity="sha384-ygbV9kiqUc6oa4msXn9868pTtWMgiQaeYH7/t7LECLbyPA2x65Kgf80OJFdroafW" crossorigin="anonymous"></script>

<!--NAVIGATION-->

  <?php include 'header.php'; ?>

<!--SECTION 1-->

<section id="budget">


<div class="container">
  <div class="main-section-1 wrapper-outer">

    <div class="wrapper">
      <h3 class="text-center">ORÇAMENTO WEBBIES</h3>

      <h6>Dados</h6>

      <div class="information">
      <form id="formBudget" action="pagina.php" method="post">

        <div id="form-dados">

        <div class="row">
          <div class="col-md-6">
          <label for="nome">Nome:</label>
          <input type="text" name="nome-form" placeholder="Nome" required>
          <small id="nomeError" class="perigo"></small>
        </div>
        </div><br>

        <div class="row">
          <div class="col-md-6">
          <label for="apelido">Apelido:</label><br>
          <input type="text" name="apelido-form" placeholder="Apelido" required>
          <small id="apelidoError" class="perigo"></small>
        </div>
        </div><br>

        <div class="row">
          <div class="col-md-6">
          <label for="telemovel">Telemóvel:</label><br>
          <input type="tel" name="telemovel-form" pattern="[0-9]{3}-[0-9]{3}-[0-9]{3}" placeholder="Ex.: 912-345-678" required>
          <small id="telemovelError" class="perigo"></small>
          </div>
        </div>

        </div>
        </div>

        <hr>

        <div id="type-page">
  
          
              <h6>Tipo de Página</h6>
              
              <select name="pages" id="pages">
                  <option value="option-1" data-preco="2000">Blog 2000€</option>
                  <option value="option-2" data-preco="2500">Loja 2500€</option>
                  <option value="option-3" data-preco="3000">Institucional</option>
                  <option value="option-4" data-preco="4000">Personalizado</option>
              </select><br><br>
              
              <label for="prazo">Prazo em meses</label><br>
              <input type="text" id="prazo" name="prazo" min="0" oninput="calcularOrcamento()">
              <p><small>Recebe 5% de desconto por cada mês de prazo, máximo 20%!</small></p><br>
  
        </div>
        
        <hr>

        <div id="tabs">

          <h6>Marque os separadores desejados</h6>

          <input type="checkbox" id="whoarewe" name="whoarewe" value="Quem Somos" onchange="calcularOrcamento()">
          <label for="whoarewe"> Quem somos</label> 
          <input type="checkbox" id="wherearewe" name="wherearewe" value="Onde Estamos" onchange="calcularOrcamento()">
          <label for="wherearewe">Onde Estamos</label><br>
          <input type="checkbox" id="photogal" name="photogal" value="Galeria" onchange="calcularOrcamento()">
          <label for="photogal"> Galeria de Fotos</label>
          <input type="checkbox" id="ecommerce" name="ecommerce" value="eCommerce" onchange="calcularOrcamento()">
          <label for="photogal"> eCommerce</label><br>
          <input type="checkbox" id="int-man" name="int-man" value="Management" onchange="calcularOrcamento()">
          <label for="photogal"> Gestão Interna</label>
          <input type="checkbox" id="news" name="news" value="News" onchange="calcularOrcamento()">
          <label for="photogal"> Notícias</label><br>
          <input type="checkbox" id="socialnet" name="socialnet" value="Social Network" onchange="calcularOrcamento()">
          <label for="photogal"> Redes Sociais</label>  
      

    </div>

    <hr>

    <div id="estimated-budget">

      <h6>Orçamento Estimado</h6>
      <p>(É um valor meramente indicativo, pode sofrer alterações.)</p>


      <input type="" id="preco-orcamento" name="preco-orcamento">

      <div id="resumo-orcamento" class="mt-3">
        <p><strong>Subtotal:</strong><span id="subtotal">0 €</span></p>
        <p><strong>Desconto aplicado</strong><span id="desconto">0 € (0%)</span></p>
        <p><strong>Subtotal:</strong><span id="total-final">0 €</span></p>

      </div>
    </div>

    <hr>

        <input type="button" id="send-budget" name="envio" value="Pedir" onClick="validateForm(this.form);">
        </form>
      </div>

    </section>
      

<!--FOOTER-->

  <?php include 'footer.php'; ?>

<script>

  function calcularOrcamento() {
    const select = document.getElementById("pages");
    const basePreco = parseFloat(select.options[select.selectedIndex].dataset.preco);

    const checkboxes = document.querySelectorAll("#tabs input[type='checkbox']");
    let adicionais = 0;
    checkboxes.forEach(checkbox => {
      if (checkbox.checked) adicionais += 400;
    });

    const prazo = parseInt(document.getElementById("prazo").value) || 0;
    const descontoPercent = Math.min(prazo * 5,20);

    const subtotal = basePreco + adicionais;
    const desconto = subtotal * (descontoPercent /100);
    const total = subtotal - desconto;

    document.getElementById("preco-orcamento").value = total.toFixed(2) + "€";

    document.getElementById("subtotal").textContent = subtotal.toFixed(2) + "€";
    document.getElementById("desconto").textContent = subtotal.toFixed(2) + "€ (" + descontoPercent + "%)";
    document.getElementById("total-final").textContent = total.toFixed(2) + "€";
  }

  window.addEventListener("load", calcularOrcamento);



  function validateForm(form) {
    document.querySelectorAll(".perigo").forEach(el => el.textContent = "");

    const nome = form.elements["nome-form"].value.trim();
    const apelido = form.elements["apelido-form"].value.trim();
    const telemovel = form.elements["telemovel-form"].value.trim();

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

    calcularOrcamento();
    const orcamentoFinal = document.getElementById("preco-orcamento").value;
    if (!orcamentoFinal || parseFloat(orcamentoFinal.replace("€", "").replace(",", "."))<= 0) {
      alert("Erro no cálculo do orçamento. Verifica os dados.");
      simValido = false;
    }


    if (simValido) {
      form.submit();
    }

  }

  window.addEventListener("load", function(){
    const form = document.getElementById("formBudget");
    form.reset();
   })


  const precoSelecionado = parseInt(document.getElementById("pages").value);


</script>

</body>
 
</html>