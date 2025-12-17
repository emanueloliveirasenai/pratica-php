<?php 
    require_once '../modelo/Validador.php';
    require_once '../modelo/Operacoes.php';
    require_once '../modelo/IOperacao.php';
    require_once '../modelo/Soma.php';
    require_once '../modelo/Subtracao.php';
    require_once '../modelo/Multiplicacao.php';
    require_once '../modelo/Divisao.php';

    $result = null;
    $error = null;
    $oper = null;
    $valor1 = null;
    $valor2 = null;
    $operacao = null;
    $val1 = null;
    $val2 = null;

    if($_SERVER['REQUEST_METHOD'] === 'POST'){

        $valor1 = $_POST['valor1'];
        $valor2 = $_POST['valor2'];
        $operacao = $_POST['operacao'];

        $val1 = Validador::parse_num($valor1);
        $val2 = Validador::parse_num($valor2);

        if($val1 === null || $val2 === null){
            $error = 'Entrada inválida. Certifique-se de informar números válidos.';
        } else {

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
                        $error = 'Divisão por zero não permitida.';
                    } else {
                        $oper = new Divisao();
                    }
                break;
                default:
                $error = 'Operação desconhecida.';
                 }

                 $oper->setNum1($val1);
                 $oper->setNum2($val2);
                 $result = $oper->Calcula();

        }

    }
        require_once '../visualizacao/Resultado.php';
?>