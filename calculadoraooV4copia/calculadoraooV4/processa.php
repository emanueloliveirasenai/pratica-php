<?php

require_once 'Soma.php';
require_once 'Subtracao.php';
require_once 'Multiplicacao.php';
require_once 'Divisao.php';
require_once 'TrataeMostra.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    //recebendo os valores e a operaçao
    $valor1 = $_POST['valor1'] ?? '';
    $valor2 = $_POST['valor2'] ?? '';
    $operacao = $_POST['operacao'] ?? '';
    /*converte e valida os numeros recebidos a partir da chamada do metodo estatico parce_num()
    que encontra-se na classe estatica Calculadora */

    $val1 = TrataeMostra::parse_num($valor1); 
    $val2 = TrataeMostra::parse_num($valor2);

    $result = null;
    $error = null;

    //INTANCIA O OBJETO DA CALCULADORA
    //$calcoper = new Soma();

    //verifica se ha  erro de entrada ou de operação

    if ($val1 === null || $val2 === null) {
        $error = 'Entrada inválida. Certifique-se de informar números válidos.';
    } else {

            /*De acordo com a operação escolhida, execute a operaçao a partir da chamada
            do metodo estatico correspondente da operaçao que encontra-se na classe
            estatica Calculadora */

        switch ($operacao) {
            case 'somar':
                    $soma = new Soma();
                    $soma->setNum1($val1);
                    $soma->setNum2($val2);
                    $result = $soma->calculaSoma();
                break;
            case 'subtrair':
                    $subtracao = new Subtracao();
                    $subtracao->setNum1($val1);
                    $subtracao->setNum2($val2);
                    $result = $subtracao->calculaSubtracao();
                break;
            case 'multiplicar':
                    $multiplicacao = new Multiplicacao();
                    $multiplicacao->setNum1($val1);
                    $multiplicacao->setNum2($val2);
                    $result = $multiplicacao->calculaMultiplicacao();
                break;
            case 'dividir':
                    if ($val2 == 0) {
                        $error = 'Erro: Divisão por zero não é permitida.';
                    } else {
                        $divisao = new Divisao();
                        $divisao->setNum1($val1);
                        $divisao->setNum2($val2);
                        $result = $divisao->calculaDivisao();
                    }
                break;

        }//finaliza switch
    }//finaliza else

    /*  exibir resultado chamado o metodo estatico exibirResultado()
        que encontra-se na classe estatica Calculadora.
    */

    TrataeMostra::exibirResultado($error, $operacao, $val1, $val2, $result);
}