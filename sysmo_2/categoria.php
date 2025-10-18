<?php
require_once("departamento.php");

    class Categoria{

        private static int $contador = 0;
        private int $codigo;
        private Departamento $departamento;
        private string $descricao;

        public function __construct(Departamento $departamento, $descricao){

            self::$contador++;
            $this->codigo = self::$contador;

            $this->setDepartamento($departamento);
            $this->setDescricao($descricao);
        }

        //GET|SET
        public function getCodigo(){
            return $this->codigo;
        }
        public function getDepartamento(){
            return $this->departameto;
        }
        public function setDepartamento(Departamento $departamento){
            $this->departamento = $departamento;
        }
        public function getDescricao(){
            return $this->descricao;
        }
        public function setDescricao(string $descricao){
            $this->descricao = $descricao;
        }
    }

    $categoria = new Categoria($departamento, "Achocolatados e Cia");
    $categoria2 = new Categoria($departamento, "Acucares");
    $categoria3 = new Categoria($departamento, "Arroz e Feijao");
    $categoria4 = new Categoria($departamento, "Azeites");

?>