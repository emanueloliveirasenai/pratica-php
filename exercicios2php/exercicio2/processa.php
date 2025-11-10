<?php

    function sair(){
        echo "<br><a href='index.html'>Voltar</a>";
    }

    if($_SERVER['REQUEST_METHOD'] === 'POST'){

        $numero = $_POST['numeroMax'] ?? '';
        if(!$numero){
            echo "Preencha o campo número";
            sair();
        }

        

    }

?>