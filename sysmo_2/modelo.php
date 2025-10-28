<?php

    class Modelo{

        private static int $contador = 0;
        private int $codigo;
        private string $nome;

        public function __construct(string $nome){

            self::$contador++;
            $this->codigo = self::$contador;

            $this->setNome($nome);
        }

        //GET|SET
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

    $modelo = new Modelo("Nota Fiscal");
    $modelo2 = new Modelo("Nota Fiscal de Venda a Consumidor");
    $modelo3 = new Modelo("Nota Fiscal de Entrada");
    $modelo4 = new Modelo("Nota Fiscal de Produtor");
    $modelo5 = new Modelo("Conta de Energia Elétrica");
    $modelo6 = new Modelo("Nota Fiscal Eletrônica");

?>