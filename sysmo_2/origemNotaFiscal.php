<?php

    class OrigemNotaFiscal{
        
        private static int $contador = 0;
        private int $codigo;
        private string $descricao;

        public function __construct(string $descricao){
            
            self::$contador++;
            $this->codigo = self::$contador;

            $this->descricao = $descricao;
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

    $origem_nf = new OrigemNotaFiscal("Compra de Mercadoria");
    $origem_nf2 = new OrigemNotaFiscal("Venda Mercadorias Nota Fiscal");
    $origem_nf3 = new OrigemNotaFiscal("Compra MP Padaria");
    $origem_nf4 = new OrigemNotaFiscal("Desp. Mensalidades");

?>