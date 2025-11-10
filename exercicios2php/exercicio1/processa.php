<?php

    function sair(){
        echo "<br><a href='index.html'>Voltar</a>";
    }

    if($_SERVER['REQUEST_METHOD'] === 'POST'){

        $nome = $_POST['nome'] ?? '';
        $email = $_POST['email'] ?? '';
        $idade = $_POST['idade'] ?? '';

        if(!preg_match('/^[A-Za-zÀ-ÿ\s]+$/', $nome)){
            echo("O nome está incorreto!");
            sair();
        } else if(!preg_match('/^[A-Za-z0-9._%+-]+@[A-Za-z0-9.-]+\.[A-Za-z]{2,}$/', $email)){
            echo("O e-mail está incorreto");
            sair();
        } else if(!preg_match('/^[0-9]+$/', $idade)){
            echo("O campo idade deve conter apenas números!");
            sair();
        } else {
            echo("<h1>Sucesso!</h1>");
            sair();
        }
    }

?>