<?php

// --- CLASS: Calculadora (métodos estáticos) ---

    final class Calculadora{
        //Método estático soma
        public static function somar(float $a, float$b) : float{
            return $a + $b;
        }
        // Método estático subtração
        public static function subtrair(float $a, float $b) : float{
            return $a - $b;
        }
        //Método estático multiplicação
        public static function multiplicar(float $a, float $b) : float{
            return $a * $b;
        }
        //Método estático divisão
        public static function dividir(float $a, float $b) : float{
            if($b === 0.0){
                //retornamos a string com erro para manter tipo informativo
                return "Erro: divisão por zero";
            }
            return $a / $b;
        }

        
    //Exibir resultado - deve ser método estático conforme solicitado
    //Recebe o resultado (float|string) e retorna a um HTML seguro.

    public static function exibirResultado(?string $er, ?string $oper, ?float $v1, ?float $v2, ?float $resultado){

       // echo "<h1>Resultado</h1>";

        if(!empty($er)){
           // echo "<p class='error'>" . htmlspecialchars($oper, ENT_QUOTES, 'UTF-8') . "</p>";
        } else {
           // echo '<p>Operação: <strong>' . htmlspecialchars($oper, ENT_QUOTES, 'UTF-8') . '</strong></p>';
           // echo '<p>' . htmlspecialchars($v1, ENT_QUOTES, 'UTF-8') . " ";

            switch($oper){
                case 'somar':
                    //echo '+';
                break;
                case 'subtrair':
                    //echo '-';
                break;
                case 'multiplicar':
                   // echo 'x';
                break;
                case 'dividir':
                    //echo '÷';
                break;
            }

           // echo ' ' . htmlspecialchars($v2, ENT_QUOTES, 'UTF-8');
           // echo ' = <strong>' . htmlspecialchars($resultado, ENT_QUOTES, 'UTF-8') . '</strong></p>';
        }

       // echo '<p><a href="index.html">Voltar</a></p>';
    }

    //Método estático que limpa|valida os dados de entrada
    public static function parse_num($val) : ?float{
        //remove espaço
        $s = trim($val);
        //troca virgula por ponto (aceitar 1,5)
        $s = str_replace(',', '.', $s);
        //remove qualquer caractere que não seja dígito, sinal, ou ponto - assim mantemos entrada simples
        //importante: para fins didáticos - em produção, use validação mais robusta

        if(!preg_match('/^\s*[+-]?\d+(?:[\.,]\d+)?\s*$/', $s)){
            return null;
        }
        return floatval($s);
    }

    } //Fechando a classe estática calculadora


/*
Neste trecho de programa temos o programa principal da solução ou Código de controle,
este, por sua vez é resposável por receber dados, validar e exibir o resultado
*/

//Recepção de dados

if($_SERVER['REQUEST_METHOD'] === 'POST'){

    //Recebendo os valores da operação

    $valor1 = $_POST['valor1'] ?? '';
    $valor2 = $_POST['valor2'] ?? '';
    $operacao = $_POST['operacao'] ?? '';

    /*
    Converte e valida os números recebidos a partir da chamada do método estático
    parse_num() que encontra-se na classe estática Calculadora
    */

    $val1 = Calculadora::parse_num($valor1);
    $val2 = Calculadora::parse_num($valor2); 

    $result = null;
    $error = null;

    //Verifica se há erro de entrada ou de operação

    if($val1 === null || $val2 === null){
        $error = 'Entrada inválida. Certifique-se de informar números válidos';
    } else {

        /*
        De acordo com a operação escolhida, executa a operaçao a partir da chamadado
        do método estático correspondente da operação que encontra-se na classe estática
        calculadora.
        */

        switch($operacao){
            case 'somar':
                $result = Calculadora::somar($val1, $val2);
            break;
            case 'subtrair':
                $result = Calculadora::subtrair($val1, $val2);
            break;
            case 'multiplicar':
                $result = Calculadora::multiplicar($val1, $val2);
            break;
            case 'dividir':
                if($val2 == 0){
                    $error = 'Divisão por zero não permitida';
                } else {
                    $result = Calculadora::dividir($val1, $val2);
                }
            break;
            default:
            $error = 'Operação desconhecida.';
        }   
    }
    /*Resposta*/

    Calculadora::exibirResultado($error, $operacao, $val1, $val2, $result);

}

?>

<!DOCTYPE html>
<html lang="pt-br">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Resultado - Calculadora</title>
        <link rel="stylesheet" type="text/css" href="css/style.css">
    </head>
    <body>
        <main class="container">
            <h1>Resultado</h1>

            <?php if($error !== null): ?>
                <p class="error"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></p>
            <?php else: ?>
                <p>Operação: <strong><?php echo htmlspecialchars($operacao); ?></strong></p>
                <p><?php echo htmlspecialchars($val1); ?>
                <?php
                    switch($operacao){
                        case 'somar': echo '+'; break;
                        case 'subtrair': echo '-'; break;
                        case 'multiplicar': echo 'x'; break;
                        case 'dividir': echo '÷'; break;
                    }
                ?>
                <?php echo htmlspecialchars($val2); ?> =
                <strong><?php echo htmlspecialchars($result); ?></strong>
                </p>
            <?php endif; ?>

            <p><a class="btnvoltar" href="index.html">Voltar</a></p>
        </main>
    </body> 
</html>