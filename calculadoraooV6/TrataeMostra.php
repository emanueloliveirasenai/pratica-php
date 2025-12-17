<?php 

    final class TrataeMostra{
        //Exibir resultado - deve ser método estático conforme solicitado
        //Recebe o resultado (float|string) e retorna um html set_magic_quotes_runtime

        public static function exibirResultado(?string $er, string $oper, ?float $v1, ?float $v2, ?float $resultado) : void{

            echo "<h1>Resultados</h1>";

            if(!empty($er)){

                echo '<p class="error">' . htmlspecialchars($er, ENT_QUOTES, 'UTF-8') . '</p>';

            } else {

                echo '<p>Operação: <strong>' . htmlspecialchars($oper, ENT_QUOTES, 'UTF-8') . '</strong></p>';
                echo '<p>' . htmlspecialchars($v1, ENT_QUOTES, 'UTF-8') . ' ';

                switch($oper){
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

                echo ' ' . htmlspecialchars($v2, ENT_QUOTES, 'UTF-8');
                echo ' = <strong>' . htmlspecialchars($resultado, ENT_QUOTES, 'UTF-8') . '</strong></p>';
            }

            echo '<a href="index.html">Voltar</a>';
        }
        //Método estático que limpa/valida os dados de entrada
        public static function parse_num($val) : ?float{
            //Remove espaços
            $s = trim($val);

            //Troca virgula por ponto (aceitar 1,5)
            $s = str_replace(',', '.', $s);

            //Remover qualquer caractere que não seja digito, sinal ou ponto - assim manteremos a entrada simples
            //Importante: para os fins didáticos - em produção, use validação mais robusta
            if( !preg_match('/^\s*[+-]?\d+(?:[\.,]\d+)?\s*$/', $s)){
                return null;
            }
            return floatval($s);
        }
        
    }

?>

