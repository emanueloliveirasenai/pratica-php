<?php

function sair(){
    echo"<br><a href='index.html'>Voltar</a>";
}
    if($_SERVER['REQUEST_METHOD'] === 'POST'){
 
        $nota1 = $_POST['nota1'];
        $nota2 = $_POST['nota2'];
        $nota3 = $_POST['nota3'];
        $nota4 = $_POST['nota4'];
        $resultado = 0;

        $notas = [$nota1, $nota2, $nota3, $nota4];
        
        if(!$nota1){
            echo("Preencha o campo nota 1 corretamente");
            sair();
            return false;
        } else if (!$nota2){
            echo("Preencha o campo nota 2 corretamente");
            sair();
            return false;
        } else if (!$nota3){
            echo("Preencha o campo nota 3 corretamente");
            sair();
            return false;
        } else if (!$nota4){
            echo("Preencha o campo nota 4 corretamente");
            sair();
            return false;
        }

        $contador = 0;
        $i = 0;

        for($i = 0; $i < 4; $i ++){
           $contador++;           
           $resultado = $resultado + $notas[$i];
        }

        for($i = 0; $i < 4; $i ++){
            echo "<h2>Nota " . ($i+1) . ": $notas[$i]</h2>";
        }
        $media = $resultado / $contador;

        echo "<h2><br>Média: $media</h2>";

        if($media < 7){
            echo "<h1>REPROVADO!!!</h1>";
        } else {
            echo "<h1>APROVADO!!!</h1>";
        }

        sair();
        
    }
?>