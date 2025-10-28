<?php
require_once("modelo.php");
require_once("pessoa.php");
require_once("codigoOperacao.php");
require_once("origemNotaFiscal.php");
require_once("formaPagamento.php");
require_once("condicaoPagamento.php");

    class NotaFiscalEntrada{

        private string $chaveNFE;
        private int $numero;
        private string $serie;
        private Modelo $modelo;
        private Pessoa $pessoa;
        private DateTime $dataRecepcao;

        //Adicional
        private string $dataEmissao;
        private CodigoOperacao $codigoOperacao;
        private OrigemNotaFiscal $origemNotaFiscal;

        //Financeiro
        private FormaPagamento $formaPagamento;
        private CondicaoPagamento $condicaoPagamento;
        private int $numeroFatura;

        //Cálculo de Imposto
        

        //Itens

        //Informações finais
        

        public function __construct(){

        }

        //GET|SET

        public function getChaveNFE(){
            return $this->chaveNFE;
        }
        public function setChaveNFE(string $chaveNFE){
            $this->chaveNFE = $chaveNFE;
        }
        public function getNumero(){
            return $this->numero;
        }
        public function setNumero(int $numero){
            $this->numero = $numero;
        }
        public function getSerie(){
            return $this->serie;
        }
        public function setSerie(string $serie){
            $this->serie = $serie;
        }
        public function getModelo(){
            return $this->modelo;
        }
        public function setModelo(Modelo $modelo){
            $this->modelo = $modelo;
        }
        public function getPessoa(){
            return $this->pessoa;
        }
        public function setPessoa(Pessoa $pessoa){
            $this->pessoa = $pessoa;
        }
    }

?>