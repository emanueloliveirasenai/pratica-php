<?php

    if($_SERVER['REQUEST_METHOD'] === 'POST'){

    $nome = $_POST['nome'];

    function sair(){
        echo "<br><a href='index.html'>Voltar</a>";
    }

    if($nome === ""){
        echo "<h2>Por Favor digite seu nome:<h2>";
        sair();
    } else {
        echo "<h2>Bem vindo(a) $nome<h2>";
        sair();
    }
}

?>