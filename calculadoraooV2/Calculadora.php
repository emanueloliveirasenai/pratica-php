<?php 

// --- CLASS: Calculadora (métodos estáticos) ---

    final class Calculadora{
        //Método estático soma
        public static function somar(float $a, float $b) : float{
            return $a + $b;
        }

        //Método estático subtrair
        public static function subtrair(float $a, float $b) : float{
            return $a - $b;
        }

        //Método estático multiplicar
        public static function multiplicar(float $a, float $b) : float{
            return $a * $b;
        }

        //Método estático dividir
        public static function dividir(float $a, float $b) : float{
            if($b === 0.0){
                return "Erro: divisão por zero";
            }
             return $a / $b;
        }

    } //Fechando a classe estática Calculadora

?>