<?php
require_once("marca.php");
require_once("pessoa.php");
require_once("departamento.php");
require_once("categoria.php");
require_once("OrigemProduto.php");
require_once("TributacaoICMS.php");

    class Produto{

        //Atributos Próprios:
        private static int $contador = 0;
        private int $codigo;
        private string $gtin;
        private string $nome;
        private Marca $marca;
        private int $conteudo;
        private string $tipoConteudo;
        private array $pessoas = [];
        private bool $situacao = true;
        private DateTime $dataCadastro;
        
        //Estrutura Mercadólogica
        private Departamento $departamento;
        private Categoria $categoria;

        //Precificação
        private float $precoVenda;
        private float $margem; // em %

        //Controladoria [CST]
        private Origem $origem;
        private TributacaoICMS $tributacaoICMS;

        //-------------- Construtor ------------------
        
        public function __construct(string $gtin,string $nome,Marca $marca,int $conteudo,string $tipoConteudo,array $pessoas,Departamento $departamento,Categoria $categoria, float $precoVenda, float $margem,Origem $origem,TributacaoICMS $tributacaoICMS){

            self::$contador++;
            $this->codigo = self::$contador;
            $this->dataCadastro = new DateTime();

            $this->setGTIN($gtin);
            $this->setNome($nome);
            $this->setMarca($marca);
            $this->setConteudo($conteudo);
            $this->setTipoConteudo($tipoConteudo);

            // set fornecedores()
            foreach ($pessoas as $pessoa) {
                $this->addFornecedor($pessoa);
            }
            

            $this->setDepartamento($departamento);
            $this->setCategoria($categoria);

            $this->setPrecoVenda($precoVenda);
            $this->setMargem($margem);

            $this->setOrigem($origem);
            $this->setTributacaoICMS($tributacaoICMS);

            $this->setSituacao(true);
        }

        public function mostrarProduto(){
            echo "Código: ".$this->getCodigo().
            "<br> GTIN: ".$this->getGTIN().
            "<br> Nome: ".$this->getNome().
            "<br> Marca: ".$this->marca->getNome().
            "<br> Conteúdo: ".$this->getConteudo()." ".$this->getTipoConteudo().
            "<br> Fornecedores: ";
            foreach($this->getFornecedores() as $pessoa){
                echo $pessoa->getNome()."; ";
            }
            echo "<br> Data Cadastro: ".$this->getDataCadastro()->format('d/m/Y H:i:s').
            "<br> Departamento: ".$this->getDepartamento()->getDescricao().
            "<br> Categoria: ".$this->getCategoria()->getDescricao().
            "<br> Preço de Venda: R$ ".number_format($this->getPrecoVenda(),2,",",".").
            "<br> Margem: ".number_format($this->getMargem(),2,",",".")."%".
            "<br> Origem: ". $this->origem->getCodigo() . ", " . $this->getOrigem()->getDescricao().
            "<br> Tributação ICMS: ". $this->tributacaoICMS->getCodigo() .", " . $this->getTributacaoICMS()->getDescricao()."<br>".
            "<br> Situação: ".($this->getSituacao() ? "Ativo" : "Inativo");
        }

        // ------------- GET | SET -------------------

        public function getCodigo(){
            return $this->codigo;
        }
        public function getGTIN(){
            return $this->gtin;
        }
        public function setGTIN(string $gtin){
            if(strlen($gtin) == 14){
               $this->gtin = $gtin; 
            } else{
                throw new InvalidArgumentException("GTIN deve conter 14 digítos.");
            }
        }
        public function getNome(){
            return $this->nome; 
        }
        public function setNome(string $nome){
            $this->nome = $nome;
        }
        public function getMarca(){
            return $this->marca;
        }
        public function setMarca(Marca $marca){
            $this->marca = $marca;
        }
        public function getConteudo(){
            return $this->conteudo;
        }
        public function setConteudo(int $conteudo){
            $this->conteudo = $conteudo;
        }
        public function getTipoConteudo(){
            return $this->tipoConteudo;
        }
        public function setTipoConteudo(string $tipoConteudo){
            $this->tipoConteudo = $tipoConteudo;
        }
        public function getFornecedores(){
            return $this->pessoas;
        }
        public function addFornecedor(Pessoa $pessoa){
            $this->pessoas[] = $pessoa;
        }
        public function removeFornecedor(Pessoa $pessoa){
            $index = array_search($pessoa, $this->pessoa);
            if ($index !== false) {
                unset($this->pessoas[$index]);
                $this->pessoas = array_values($this->pessoas); // Reindexa o array
            }
        }
        public function getSituacao(){
            return $this->situacao;
        }
        public function setSituacao(bool $situacao){
            $this->situacao = $situacao;
        }
        public function getDataCadastro(){
            return $this->dataCadastro;
        }

        // ------------- Estrutura Mercadólogica -------------------

        public function getDepartamento(){
            return $this->departamento;
        }
        public function setDepartamento(Departamento $departamento){
            $this->departamento = $departamento;
        }
        public function getCategoria(){
            return $this->categoria;
        }
        public function setCategoria(Categoria $categoria){
            $this->categoria = $categoria;
        }
        // ------------- Precificação -------------------

        public function getPrecoVenda(){
            return $this->precoVenda;
        }
        public function setPrecoVenda(float $precoVenda){
            $this->precoVenda = $precoVenda;
        }
        public function getMargem(){
            return $this->margem;
        }
        public function setMargem(float $margem){
            $this->margem = $margem;
        }
        // ------------- Controladoria [CST] -------------------    

        public function getOrigem(){
            return $this->origem;
        }
        public function setOrigem(Origem $origem){
            $this->origem = $origem;
        }
        public function getTributacaoICMS(){
            return $this->tributacaoICMS;
        }
        public function setTributacaoICMS(TributacaoICMS $tributacaoICMS){
            $this->tributacaoICMS = $tributacaoICMS;
        }
        // --------------- FIM DO GET|SET ----------------------
}

    $produto = new Produto("78949000100120","Linguiça Toscana Defumada Zapelini 1kg", $marca6,1,"kg",[$pessoa],$departamento,$categoria,25.90,30.0,$origem0,$tributacao0);

    $produto->mostrarProduto();

?>