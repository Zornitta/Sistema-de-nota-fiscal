<?php
require_once("estado.php");

    class Cidade{

        private static int $contador = 0;
        private int $codigo;
        private string $descricao;
        private Estado $estado;

        public function __construct(string $descricao,Estado $estado){

            self::$contador++;
            $this->codigo = self::$contador;

            $this->setDescricao($descricao);
            $this->setEstado($estado);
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
        public function getEstado(){
            return $this->estado;
        }
        public function setEstado(Estado $estado){
            $this->estado = $estado;
        }
    }

    $cidade = new Cidade("Videira", $estado);
    $cidade2 = new Cidade("Salto Veloso", $estado);

?>