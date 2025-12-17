<?php

/*Implements na declaração da classe significa que esta classe significa 
que esta classe implementa as assinaturas, ou seja, os métodos declarados na
interfac IOperacao*/

    final class Soma implements IOperacao{

        /*Criando os atributos(Variável criada direto na classe) paara o objeto $soma, seja, estes valores
        só podem ser acessados a partir do objeto, são atributos do objeto*/

        private float $num1;
        private float $num2;

        /*Método que permite retirar o valor do atributo num1 e retornar o seu valor para quem estiver solicitando*/

        public function getNum1() : float{
            return $this->num1;
        }

        /*Método que permite receber valor para que seja armazenado no atributo $num1*/

        public function setNum1(float $num1) : void{
            $this->num1 = $num1;
        }

        /*Método que permite retirar o valor do atributo num2 e retornar seu valor para quem estiver solicitando*/

        public function getNum2() : float{
            return $this->num2;
        }

        /*Método que pemrmite receber o valor para que seja armazenado no atributo $num2*/

        public function setNum2(float $num2) : void{
            $this->num2 = $num2;
        }

        /*Método que faz o cálculo da soma dos valores armazenados nos atributos $num1 e $num2*/

        public function calcula() : float{
            return $this->num1 + $this->num2;
        }

    }

?>