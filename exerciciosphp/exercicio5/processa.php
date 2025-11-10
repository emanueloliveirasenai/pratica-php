<?php

    function sair(){
        echo "<a href='index.html'>Voltar</a>";
    }

    if($_SERVER['REQUEST_METHOD'] === 'POST'){

        $email = $_POST['email'];
        
        if(empty($email)){
            echo "<h2>Preencha o campo E-mail</h2>";
            sair();
            return false;
        }

        if(filter_var($email, FILTER_VALIDATE_EMAIL)){
            echo("<h2>O endereço de E-mail $email é válido!</h2>");
            sair();
        } else {
            echo("<h2>O endereço de E-mail $email é inválido</h2>");
            sair();
        }

    }

?>