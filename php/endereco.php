<?php
    namespace Projeto\php;

    class Endereco{
        //Encapsulando
        private int $codigo;
        private string $logradouro;
        private int $numero;
        private string $complemento;
        private string $bairro;
        private string $cep;
        private string $cidade;
        private string $estado;
        private string $pais;


        //metodo construtor
        public function __construct(
            int $codigo,
            string $logradouro,
            int $numero,
            string $complemento,
            string $bairro,
            string $cep,
            string $cidade,
            string $estado,
            string $pais   
        
        
        
        ){
            $this->codigo = $codigo;
            $this->logradouro = $logradouro;
            $this->numero = $numero;
            $this->complemento = $complemento;
            $this->bairro = $bairro;
            $this->cep= $cep;
            $this->cidade= $cidade;
            $this->estado= $estado;
            $this->pais= $pais;

        }//Fim do Construtor

        public function __get(string $dado):mixed
        { 
            return $this->dado;

        }//Fim do get

        public function __set(string $variavel, string $novodado):void
        {
            $this->variavel = $novodado;
        }//Fim do set

        public function imprimir():string
        {
            return 
            "<br>Código: ".$this -> codigo.
            "<br>Logradouro: ".$this->logradouro.
            "<br>Numero: ".$this-> numero.
            "<br>Complemento: ".$this-> complemento.
            "<br>Bairro: ".$this-> bairro.
            "<br>CEP: ".$this-> cep.
            "<br>Cidade: ".$this-> cidade.
            "<br>Estado ".$this-> estado.
            "<br>Pais ".$this->pais;
        }//fim do metodo

    }//Fim do construtor



?>