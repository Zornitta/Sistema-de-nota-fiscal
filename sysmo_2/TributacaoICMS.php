<?php

    class TributacaoICMS{

        private int $codigo;
        private string $descricao;

        public function __construct(int $codigo,string $descricao){

            $this->setCodigo($codigo);
            $this->setDescricao($descricao);
        }

        //GET|SET
        public function getCodigo(){
            return $this->codigo;
        }
        public function setCodigo(int $codigo){
            if($codigo >= 0 && $codigo<=99){
                $this->codigo = $codigo;
            } else{
                throw new InvalidArgumentException("O código apenas recebe 2 digítos.");
            }
        }
        public function getDescricao(){
            return $this->descricao;
        }
        public function setDescricao(string $descricao){
            $this->descricao = $descricao;
        }
    }

    $tributacao0 = new TributacaoICMS(0,"Tributada integralmente.");
    $tributacao1 = new TributacaoICMS(10,"Tributada e com cobrança do ICMS por substituição tributária.");
    $tributacao2 = new TributacaoICMS(20,"Com redução de base de cálculo.");
    $tributacao3 = new TributacaoICMS(30,"Isenta ou não tributada e com cobranças do ICMS por substituição tributária.");
    $tributacao4 = new TributacaoICMS(40,"Isenta");
    $tributacao41 = new TributacaoICMS(41,"Não tributada.");
    $tributacao5 = new TributacaoICMS(50,"Suspensão");
    $tributacao51 = new TributacaoICMS(51,"Diferimento");
    $tributacao6 = new TributacaoICMS(60,"ICMS cobrado anteriormente por substituição tributária.");
    $tributacao7 = new TributacaoICMS(70,"Com redução de base de cálculo e cobrança do ICMS por substituição tributária.");
    $tributacao9 = new TributacaoICMS(90,"Outros");

?>