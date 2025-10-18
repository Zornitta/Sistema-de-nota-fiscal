<?php
require_once("grupoPessoa.php");
require_once("tipoPessoa.php");
require_once("cidade.php");
require_once("bairro.php");

    class Pessoa{

        private static int $contador = 0;
        private int $codigo;
        private string $cnpj; //tanto cpf quanto cnpj;
        private string $nome;
        private TipoPessoa $tiposPessoa;
        private GrupoPessoa $grupoPessoa;

        private ?string $fantasia = null;
        private int $cep;
        private string $endereco;
        private Cidade $cidade;
        private Bairro $bairro;

        private string $telefone;
        private string $email;

        public function __construct(string $cnpj, string $nome, TipoPessoa $tipoPessoa, GrupoPessoa $grupoPessoa, string $fantasia, int $cep, string $endereco, Cidade $cidade, Bairro $bairro, string $telefone = null, string $email = null){

            self::$contador++;
            $this->codigo = self::$contador;

            $this->setCNPJ($cnpj);
            $this->setNome($nome);
            $this->setTiposPessoa($tipoPessoa);
            $this->setGrupoPessoa($grupoPessoa);

            $this->setFantasia($fantasia);
            $this->setCEP($cep);
            $this->setEndereco($endereco);
            $this->setCidade($cidade);
            $this->setBairro($bairro);

            $this->setTelefone($telefone);
            $this->setEmail($email);
        }

        public function mostrarPessoa(){
            echo "Código: ".$this->getCodigo().
            "<br> CNPJ/CPF: ".$this->getCNPJ().
            "<br> Nome: ".$this->getNome().
            "<br> Tipo Pessoa: ".$this->getTiposPessoa()->getDescricao().
            "<br> Grupo Pessoa: ".$this->getGrupoPessoa()->getDescricao().
            "<br> Fantasia: ".$this->getFantasia().
            "<br> CEP: ".$this->getCep().
            "<br> Endereço: ".$this->getEndereco().
            "<br> Cidade: ".$this->getCidade()->getDescricao().
            "<br> Bairro: ".$this->getBairro()->getDescricao().
            "<br> Telefone: ".$this->getTelefone().
            "<br> E-mail: ".$this->getEmail()."<br>";
        }

        //------- GET|SET ----------------
        public function getCodigo(){
            return $this->codigo;
        }
        public function getCNPJ(){
            return $this->cnpj;
        }
        public function setCNPJ(string $cnpj){
            if(strlen((string)$cnpj) == 14){
                $this->cnpj = $cnpj;
            } else {
                throw new InvalidArgumentException("CNPJ/CPF deve conter 14 dígitos.");
            }
        }
        public function getNome(){
            return $this->nome;
        }
        public function setNome(string $nome){
            $this->nome = $nome;
        }
        public function getTiposPessoa(){
            return $this->tiposPessoa;
        }
        public function setTiposPessoa(TipoPessoa $tiposPessoa){
            $this->tiposPessoa = $tiposPessoa;
        }
        public function getGrupoPessoa(){
            return $this->grupoPessoa;
        }
        public function setGrupoPessoa(GrupoPessoa $grupoPessoa){
            $this->grupoPessoa = $grupoPessoa;
        }
        //--
        public function getFantasia(){
            return $this->fantasia;
        }
        public function setFantasia(string $fantasia){
            $this->fantasia = $fantasia;
        }
        public function getCep(){
            return $this->cep;
        }
        public function setCep(int $cep){
            if(strlen((int)$cep) == 8){                
            } else {
                throw InvalidArgumentException("CEP deve conter 8 digítos.");
            }
            $this->cep = $cep;
        }
        public function getEndereco(){
            return $this->endereco;
        }
        public function setEndereco(string $endereco){
            $this->endereco = $endereco;
        }
        public function getCidade(){
            return $this->cidade;
        }
        public function setCidade(Cidade $cidade){
            $this->cidade = $cidade;
        }
        public function getBairro(){
            return $this->bairro;
        }
        public function setBairro(Bairro $bairro){
            $this->bairro = $bairro;
        }
        //--
        public function getTelefone(){
            return $this->telefone;
        }
        public function setTelefone(string $telefone){
            if(strlen((string)$telefone) == 9 || strlen((string)$telefone) == 10){
                $this->telefone = $telefone;
            } else{
                throw new InvalidArgumentException("Telefone deve conter 9 ou 10 digítos.");
            }
        }
        public function getEmail(){
            return $this->email;
        }
        public function setEmail(string $email){
            if (strpos($email, '@') !== false && strpos($email, '.com') !== false) {
             $this->email = $email;
            } else {
            throw new InvalidArgumentException("O e-mail deve conter '@' e '.com'.");
            }
        }
    }

    $pessoa = new Pessoa("10016498000134","Fabrica de Embutidos Zapelini Ltda ME", $tipo_pessoa, $grupo_pessoa4, "Embutidos Zapelini",89580000,"Linha Alto Veloso",$cidade2,$bairro4,"4932467182","embutidoszapelini@hotmail.com");

?>