<?php

    class Estado{

        private string $codigo;
        private string $descricao;

        public function __construct(string $codigo,string $descricao){

            $this->setCodigo($codigo);
            $this->setDescricao($descricao);
        }

        // GET|SET
        public function getCodigo(){
            return $this->codigo;
        }
        public function setCodigo(string $codigo){
            if(preg_match('/^[A-Z]{2}$/', $codigo)){
                $this->codigo = $codigo;
            } else{
                throw new InvalidArgumentException("O código do estado deve conter apenas 2 letras.<br>");
            }
        }
        public function getDescricao(){
            return $this->descricao;
        }
        public function setDescricao(string $descricao){
            $this->descricao = $descricao;
        }
    }

    $estado = new Estado("SC","Santa Catarina");
    $estado2 = new Estado("SP","São Paulo");
    $estado3 = new Estado("RS","Rio Grande do Sul");
    $estado4 = new Estado("PR","Paraná");
    $estado5 = new Estado("RJ","Rio de Janeiro");

?>