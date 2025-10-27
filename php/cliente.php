<?php
namespace projeto\php;
require_once('pessoa.php');
use projeto\php\pessoa;

class Cliente extends Pessoa{
    protected float $totalCompras;

    public function __construct( string $cpf, string $nome,String $telefone, Endereco $endereco, float $totalCompras)

    { parent:: __construct ($cpf, $nome, $telefone,$endereco);
        $this->totalCompras = $totalCompras;
        
    }//fim do Construtor

    public function __get (string $dado):mixed
    {
        return $this ->dado;
    }


     public function __set (string $variavel,string $dado ):void
    {
        $this -> variavel = $dado;
    }

    public function imprimir():string
    {
        return parent ::imprimir().
        "<br>Total de Compras: ".$this ->totalCompras;
    }//Fim do Imprimir

}//Fim do Cliente




?>