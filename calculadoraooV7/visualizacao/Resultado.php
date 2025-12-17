<?php
/**
 * @var string|null $error
 * @var string|null $operacao
 * @var float|null $val1
 * @var float|null $val2
 * @var float|null $result
 */
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Resultado da Operação</title>
    <link rel="stylesheet" type="text/css" href="../css/style.css">
</head>
<body>
    <h1>Resultados</h1>

    <?php if (!empty($error)): ?>
        <p class="error">
            <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
        </p>
    <?php else: ?>
        <p>Operação: <strong><?= htmlspecialchars($operacao, ENT_QUOTES, 'UTF-8') ?></strong></p>
        <p>
            <?= htmlspecialchars($val1, ENT_QUOTES, 'UTF-8') ?> 
            <?php
                switch($operacao){
                    case 'somar':
                        echo '+';
                    break;
                    case 'subtrair':
                        echo '-';
                    break;
                    case 'multiplicar':
                        echo 'x';
                    break;
                    case 'dividir':
                        echo '÷';
                    break;
                }
            ?>
            <?= htmlspecialchars($val2, ENT_QUOTES, 'UTF-8') ?>
            = <strong><?= htmlspecialchars($result, ENT_QUOTES, 'UTF-8') ?></strong>
        </p>
    <?php endif; ?>

    <a href="../visualizacao/index.html">Voltar</a>
</body>
</html>