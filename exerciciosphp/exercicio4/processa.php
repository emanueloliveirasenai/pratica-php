<?php

    function sair(){
        echo "<a href='index.html'>Voltar</a>";
    }

    if($_SERVER['REQUEST_METHOD'] === 'POST'){

    $num1 = $_POST['num1'] ?? "";
    $num2 = $_POST['num2'] ?? "";
    $i = 0;

    if(empty($num1)){
        echo "<h2>O campo inicial está vazio</h2>";
        sair();
    } else if(empty($num2)){
        echo "<h2>O campo final está vazio</h2>";
        sair();
    } else if($num2 < $num1){
        echo "<h2>O número inicial deve ser menor que o número final</h2>";
        sair();
    } else {
        

        $contador = 0;
        
        for($i = $num1; $i < $num2; $i++){
          echo  $contador++ . " - ";
        }

        echo "<h2>A distancia numérica entre o número $num1 e o número $num2 é de $contador números!</h2>";
        sair();
    }

    }
?>