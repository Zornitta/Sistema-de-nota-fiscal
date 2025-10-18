<?php

    class TipoPessoa{

        private string $codigo;
        private string $descricao;

        public function __construct(string $codigo, string $descricao){
            
            $this->setCodigo($codigo);
            $this->setDescricao($descricao);
        }

        //--------- GET|SET -----------
        public function getCodigo(){
            return $this->codigo;
        }
        public function setCodigo(string $codigo){
            if (preg_match('/^[A-Z]$/', $codigo)) {
                $this->codigo = $codigo;
            } else {
            throw new InvalidArgumentException("O código deve ser uma única letra maiúscula de A-Z.");
        }
        }
        public function getDescricao(){
            return $this->descricao;
        }
        public function setDescricao(string $descricao){
            $this->descricao = $descricao;
        }
}

    $tipo_pessoa = new TipoPessoa("F","Fornecedores");
    $tipo_pessoa2 = new TipoPessoa("C","Clientes");
    $tipo_pessoa3 = new TipoPessoa("B","Bancos");
    $tipo_pessoa4 = new TipoPessoa("Z","Clientes App");
    $tipo_pessoa5 = new TipoPessoa("D","Conveniados");
    $tipos_pessoa6 = new TipoPessoa("E","Empresas");
    $tipo_pessoa7 = new TipoPessoa("V","Vendedores");   
    $tipo_pessoa8 = new TipoPessoa("O","Outros");

?>