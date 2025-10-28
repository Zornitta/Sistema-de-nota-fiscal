<?php

    class Marca{

        private static int $contador = 0;
        private int $codigo;
        private string $nome;

        public function __construct(string $nome){

            self::$contador++;
            $this->codigo = self::$contador;
            $this->setNome($nome);
        }

        // ------------- GET | SET -------------------

        public function getCodigo(){
            return $this->codigo;
        }
        public function getNome(){
            return $this->nome; 
        }
        public function setNome(string $nome){
            $this->nome = $nome;
        }
    }

    $marca = new Marca("Nestlé");
    $marca2 = new Marca("Coamo");
    $marca3 = new Marca("Perdigão");
    $marca4 = new Marca("Seara");
    $marca5 = new Marca("Coca-Cola");
    $marca6 = new Marca("Zapelini");

?>