<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Resultado da Contagem</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h1>Resultado</h1>

    <?php

    $inicio = $_POST["inicio"] ?? "";
    $fim = $_POST["fim"] ?? "";

    // Validação no servidor
    if ($inicio === "" || $fim === "") {
        echo "<p style='color:red;'>Erro: preencha todos os campos!</p>";
    } elseif (!is_numeric($inicio) || !is_numeric($fim)) {
        echo "<p style='color:red;'>Erro: apenas números são permitidos!</p>";
    } elseif ($inicio > $fim) {
        echo "<p style='color:red;'>Erro: o número inicial deve ser menor ou igual ao final!</p>";
    } else {
        $inicio = (int)$inicio;
        $fim = (int)$fim;

        echo "<p>Contando de <strong>$inicio</strong> até <strong>$fim</strong>:</p>";

        // Estrutura do...while()
        $contador = $inicio;
        echo "<div style='margin-top:10px;'>";
        do {
            echo $contador . "<br>";
            $contador++;
        } while ($contador <= $fim);
        echo "</div>";
    }
    ?>

    <a href="index.html"><button>Voltar</button></a>
</div>
</body>
</html>
