<?php

    class Origem{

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
            if($codigo >= 0 || $codigo<=9){
                $this->codigo = $codigo;
            } else{
                throw new InvalidArgumentException("Código deve possuír apenas 1 digíto.");
            }
        }
        public function getDescricao(){
            return $this->descricao;
        }
        public function setDescricao(string $descricao){
            $this->descricao = $descricao;
        }
    }

    $origem0 = new Origem(0,"Nacional, exceto as indicadas nos códigos 3,4,5 e 8.");
    $origem1 = new Origem(1,"Estrangeiro, importação direta, exceto a indicada no código 6.");
    $origem2 = new Origem(2,"Estrangeiro, adquirida no mercado interno, exceto a indicada no código 7.");
    $origem3 = new Origem(3,"Nacional, mercadoria ou bem com conteúdo de importação superior a 40% e inferior.");
    $origem4 = new Origem(4,"Nacional, cuja producação tenha sido feita em conformidade com os processos produtivos básicos.");
    $origem5 = new Origem(5,"Nacional, mercadoria ou bem com conteúdo e importação inferior ou igual a 40%.");
    $origem6 = new Origem(6,"Estrangeiro, importação direta, sem similar nacional, constante em lista de resolução Camex.");
    $origem7 = new Origem(7,"Estrangeiro, adquirida no mercado interno sem similar nacional, constante em lista de resolução Camex.");
    $origem8 = new Origem(8,"Nacional, mercadoria ou bem com conteúdo de importação superior a 70%.");

?>