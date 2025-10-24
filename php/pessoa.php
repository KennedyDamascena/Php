<?php
    namespace Projeto\php;
    require_once('endereco.php');// Chamando o arquivo que vou utilizar
    use Projeto\php\Endereco;//Apontando para classe 

    class Pessoa{
        //Definindo as variaveis
        protected string $cpf;
        protected string $nome;
        protected string $telefone;
        protected Endereco $endereco;

        //Criando Contrutor
        public function __construct(
            string $cpf,
            string $nome,
            string $telefone,
            Endereco $endereco)

            {
                $this->cpf =$cpf;
                $this->nome =$nome;
                $this->telefone =$telefone;
                $this->endereco =$endereco;
            }// Fim do construtor

            public function __get(string $dado):mixed
            {
                return $this->dado;
            }//Fim do get

            public function __set(string $variavel,string $dado):void
            {
                $this->variavel = $dado;
            }//Fim do Set

            public function imprimir():string
            {
                return "<br>CPF: ".$this->cpf.
                "<br>Nome: ".$this->nome.
                "<br>Telefone: ".$this->telefone.
                "<br>Endereco: ".$this->endereco->imprimir();
                
            }//Fim do string
        

    }//Fim da classe






?>