<?php
require_once("cidade.php");

    class Bairro{

        private static int $contador = 0;
        private int $codigo;
        private string $descricao;
        private Cidade $cidade;

        public function __construct(string $descricao, Cidade $cidade){

            $this->setDescricao($descricao);
            $this->setCidade($cidade);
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
        public function getCidade(){
            return $this->cidade;
        }
        public function setCidade(Cidade $cidade){
            $this->cidade = $cidade;
        }
    }

    $bairro = new Bairro("São Cristóvão", $cidade);
    $bairro2 = new Bairro("Matriz", $cidade);
    $bairro3 = new Bairro("Amarante", $cidade);

    $bairro4 = new Bairro("Linha Alto Veloso",$cidade2);

?>