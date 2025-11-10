<?php
    function sair(){
        echo "<a href='index.html'>Voltar</a>";
    }
    if($_SERVER['REQUEST_METHOD'] === 'POST'){

            if (isset($_POST['texto'])) {
            $texto = $_POST['texto'];

            $palavras = str_word_count($texto, 1);
            $total = count($palavras);

            echo "<p>Total de palavras: $total</p>";
            echo "<p>Palavras: " . implode(", ", $palavras) . "</p>";
        }

        

        if($total < 20){
            echo ("Texto curto<br>");
            sair();
            return false;
        } else if($total >= 20 && $total <= 50){
            echo ("Texto médio<br>");
            sair();
            return false;
        } else {
            echo ("Texto longo<br>");
            sair();
        }

    }
?>
