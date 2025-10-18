<?php

    class Departamento{

        private static int $contador = 0;
        private int $codigo;
        private string $descricao;

        public function __construct(string $descricao){

            self::$contador++;
            $this->codigo = self::$contador;
            $this->setDescricao($descricao);
        }

        //GET|SET

        public function getCodigo(){
            return $this->codigo;
        }
        public function getDescricao(){
            return $this->descricao;
        }
        public function setDescricao(string $descricao){
            $this->descricao = $descricao;
        }
    }

    $departamento = new Departamento("Mercearia");
    $departamento2 = new Departamento("Bazar");
    $departamento3 = new Departamento("Bebidas");
    $departamento4 = new Departamento("Biscoitos");
    $departamento5 = new Departamento("Bomboniere");
    $departamento6 = new Departamento("Congelados");

?>