<?php
    namespace projeto\DAO;

    class Conexao{
        function conectar(){
            try{
                $conn = mysqli_connect('localhost','root','','lojaAllan');
                if($conn){
                echo "<br>Conectado com Sucesso!";
                return $conn;
                }
                echo "Algo deu Errado";
            }catch (except $erro){
                echo "Algo de errado!<br><br>.$erro";
            }//Fim fo try
        }
    }



?>