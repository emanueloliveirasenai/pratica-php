<?php 

    /*Descarrega o arquivo Calculadora.php e TrataeMostra.php, que
    respectivamente, contém as classes Calculadora e TrataeMostra neste script */

    require_once 'Operacoes.php';
    require_once 'IOperacao.php';
    require_once 'Soma.php';
    require_once 'Subtracao.php';
    require_once 'Multiplicacao.php';
    require_once 'Divisao.php';
    require_once 'TrataeMostra.php';

    if($_SERVER['REQUEST_METHOD'] === 'POST'){

        //Recebendo os valores e a operção
        $valor1 = $_POST['valor1'];
        $valor2 = $_POST['valor2'];
        $operacao = $_POST['operacao'];

        //Converte e valida os números recebidos a partir da chamada do método estático 
        //paese_num() que concentra-se na classe estática Calculadora
        $val1 = TrataeMostra::parse_num($valor1);
        $val2 = TrataeMostra::parse_num($valor2);

        $result = null;
        $error = null;

        /*Cria o objeto $oper e inicializa com null, pois este, dependendo 
        da opção escolhida, assumirá como valor essa operação */

        $oper = null;

        //Verifica se há erro de entrada ou de operação
        if($val1 === null || $val2 === null){
            $error = 'Entrada inválida. Certifique-se de informar números válidos.';
        } else {
            /* De Acordo com a operação escolhida, executa a operação a partir da chamada do método estático correspondente
            da operação que encontra-se na classe estática Calculadora */
            switch($operacao){
                case 'somar':
                    $oper = new Soma();
                break;
                case 'subtrair':
                    $oper = new Subtracao();
                break;
                case 'multiplicar':
                    $oper = new Multiplicacao();
                break;
                case 'dividir':
                    if($val2 == 0){
                        $error = 'Multiplicação por zero não permitida.';
                    } else {
                        $oper = new Divisao();
                    }
                break;
                default:
                $error = 'Operação desconhecida.';
                 }//end switch

                 $oper->setNum1($val1);
                 $oper->setNum2($val2);
                 $result = $oper->Calcula();

        }// end else

        /*Exibir resultado chamando o método estático exibirResultado()
        que encontra-se na classe estática Calculadora */
        TrataeMostra::exibirResultado($error, $operacao, $val1, $val2, $result);

    }

?>