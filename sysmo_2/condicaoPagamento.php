<?php

    class CondicaoPagamento{

        private static int $contador = 0;
        private int $codigo;
        private string $descricao;

        public function __construct(string $descricao){

            self::$contador++;
            $this->codigo = self::$contador;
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

    $condicaoPagamento = new CondicaoPagamento("1x(30)");
    $condicaoPagamento2 = new CondicaoPagamento("2x(15,30)");
    $condicaoPagamento3 = new CondicaoPagamento("3x(10,20,30)");

?>