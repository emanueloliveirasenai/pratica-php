<?php
    class Cliente {
        private $nome;


        public function registrarNome($nome) {
            $this->nome = $nome; // $this se refere ao objeto que chamou o método
        }


        public function mostrarNome() {
            return $this->nome;
        }
    }


    $cliente = new Cliente();
    $cliente->registrarNome("Marcos");
?>