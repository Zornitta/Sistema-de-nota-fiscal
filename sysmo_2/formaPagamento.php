<?php

    class FormaPagamento{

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

    $formaPagamento = new FormaPagamento("Dinheiro");
    $formaPagamento2 = new FormaPagamento("Cheque a Vista");
    $formaPagamento3 = new FormaPagamento("Duplicata");
    $formaPagamento4 = new FormaPagamento("Cobrança Bancaria");
    $formaPagamento5 = new FormaPagamento("Negociação Parcelada Devolvida");
    $formaPagamento6 = new FormaPagamento("Boleto");
    $formaPagamento7 = new FormaPagamento("Cheque Pre-Pago");
    $formaPagamento8 = new FormaPagamento("Cartao");
    $formaPagamento9 = new FormaPagamento("Sem Pagamento");

?>