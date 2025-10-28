<?php

    class CodigoOperacao{

        private static int $contador = 1000;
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

    $cod_op = new CodigoOperacao("Compra Mercadorias");
    $cod_op2 = new CodigoOperacao("Compra Material Uso ou Consumo");
    $cod_op3 = new CodigoOperacao("Compra Mercadoria Produtor");

?>