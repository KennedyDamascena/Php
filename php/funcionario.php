<?php
    namespace Projeto\php;
    require_once('pessoa.php');
    use projeto\php\pessoa;

    class Funcionario extends Pessoa{
        protected float $salario;

        public function __construct (stringstring $cpf, string $nome,String $telefone, Endereco $endereco, float $salario)
        
        {
            parent::__construct($cpf, $nome, $telefone,$endereco);
            $this->salario =$salario;

        }//

        public function __get (string $dado):mixed
        {
        return $this ->dado;
        }//Fim do Get


        public function __set (string $variavel,string $dado ):void
        {
        $this -> variavel = $dado;
        }//Fim do Set

        public function imprimir():string
        {
        return parent ::imprimir().
        "<br>Salario: ".$this ->salario;
        }//Fim do Imprimir




    }

?>