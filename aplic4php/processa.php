<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Resultado - Múltiplos</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="container">
    <h1>Resultado</h1>

    <?php
    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        $numero = $_POST["numero"] ?? "";
        $limite = $_POST["limite"] ?? "";

        // Validação no lado do servidor
        if (!ctype_digit($numero) || !ctype_digit($limite)) {
            echo "<p style='color:red;'>Erro: Insira apenas números inteiros positivos.</p>";
            echo "<a href='index.html'>Voltar</a>";
            exit;
        }

        $numero = (int)$numero;
        $limite = (int)$limite;

        if ($limite <= $numero) {
            echo "<p style='color:red;'>Erro: O limite deve ser maior que o número.</p>";
            echo "<a href='index.html'>Voltar</a>";
            exit;
        }

        echo "<h2>Múltiplos de $numero até $limite:</h2>";
        echo "<ul style='text-align:left;'>";

        $i = $numero; // início
        while ($i <= $limite) {
            echo "<li>$i</li>";
            $i += $numero; // incrementa de acordo com o número base
        }

        echo "</ul>";
        echo "<a href='index.html'>Voltar</a>";
    }
    ?>
</div>
</body>
</html>
