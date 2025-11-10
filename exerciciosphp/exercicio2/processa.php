<?php



    if($_SERVER['REQUEST_METHOD'] === 'POST'){

        $numero = $_POST['num'];

        if($numero % 2 == 0){
            echo "O número $numero é Par.";
        } else {
            echo "o número $numero é Ímpar.";
        }

    }

?>