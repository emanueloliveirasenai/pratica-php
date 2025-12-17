<?php 

    // --- Classe Calculadora (Métodos de Instancia)

    final class Calculadora {

        //Método diâmico soma
        public function somar(float $a, float $b) : float{
            return $a + $b;
        }
        
        //Método dinâmico subtrair
        public function subtrair(float $a, float $b) : float{
            return $a - $b;
        }

        //Método dinâmico multiplicar
        public function multiplicar(float $a, float $b) : float{
            return $a * $b;
        }

        //Método dinâmico dividir
        public function dividir(float $a, float $b) : float{
            if($b === 0.0) {
                //Retornamos string com erro para manter o tipo informativo
                return 'Erro, divisão por zero';
            }
            return $a / $b;
        }
    } //Fechando a classe Calculadora

?>