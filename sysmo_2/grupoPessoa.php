<?php

    class GrupoPessoa{

        private static int $contador = 0;
        private int $codigo;
        private string $descricao;

        public function __construct(string $descricao){

            self::$contador++;
            $this->codigo = self::$contador;
            $this->descricao = $descricao;
        }

        // GET|SET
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

    $grupo_pessoa = new GrupoPessoa("Industrias");
    $grupo_pessoa2 = new GrupoPessoa("Atacados");
    $grupo_pessoa3 = new GrupoPessoa("Distribuidoras");
    $grupo_pessoa4 = new GrupoPessoa("Outros Fornecedores");

?>