<?php 

    /*Descarrega o arquivo Calculadora.php e TrataeMostra.php, que, respectivamente
    contém as classes Calculadora.php e TrataeMostra.php neste script */

    require_once 'Calculadora.php';
    require_once 'TrataeMostra.php';

    //Recepção dos dados:

    if($_SERVER['REQUEST_METHOD'] === 'POST'){

        //Recebendo valores e a operaçãoo.

        $valor1 = $_POST['valor1'] ?? '';
        $valor2 = $_POST['valor2'] ?? '';
        $operacao = $_POST['operacao'] ?? '';

        /*Converte e valida os números recebidos a partir da chamada do método estático
        parse_num() que encontra-se na classe estática Calculadora.php*/

        $val1 = TrataeMostra::parse_num($valor1);
        $val2 = TrataeMostra::parse_num($valor2);

        $result = null;
        $error = null;

        /*Verifica se há erros de entrada ou de operação*/

        if($val1 === null || $val2 === null){
            $error = 'Entrada inválida. Certifique-se de informar números válidos.';
        } else {
            /* De acordo com a operação escolhida, executa a operação a partir da chamada 
            de méetodo estático correspondente da operação que encontra-se na sua classe
            estática Calculadora*/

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
                        $error = 'Divisão por zero não permitida.';
                    } else {
                        $result = Calculadora::dividir($val1, $val2);
                    }
                break;
                default:
                $error = 'Operação desconhecida.';
            }//Finaliza o switch
        }//Filaniza o else

        /*Exibir resultado chamando o método estático exibirResultado()
        que encontra-se na classe estática Calculadora */

        TrataeMostra::exibirResultado($error, $operacao, $val1, $val2, $result);
    }
?>