<?php
//conexão à base de dados 

//definir as credenciais de acesso
$host = 'localhost'; // ou o endereço do servidor de banco de dados
$dbname = 'projeto_php_final';
$username = 'root';
$password = 'mysql'; //palavra passe padrão do AMPPS

try {
    //cria conexão utilizado PDO
    //o PDO é uma classe do PHP que permite a conexão com bancos de dados e é tudo mais robusto e seguro

    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);

    //configura o pdo para lançar exceções em caso de erro
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    //echo "Conexão realizada com sucesso!";
    
    }catch(PDOException $e){
        //Em caso de erro, mostra a mensagem
        die("Erro na conexão:" . $e->getMessage());
    
}