<?php
    namespace Projeto\DAO;
    require_once ("../DAO/Conexao.php");
    require_once ("../DAO/Atualizar.php");

    use projeto\DAO\Conexao;
    use projeto\DAO\Atualizar;

    class Atualizar{
        function AtualizarCliente(conexao $conexao, string $campo, string $novoDado, string $cpf)
        {
            try{
                $conn = $conexao->conectar();
                $sql = "update cliente set $campo = '$novoDado' where cpf='$cpf'";
                $result = mysqli_query($conn, $sql);
                mysqli_close($conn);

                if($result){
                    return "Atualizado com Sucesso!";
                }//Fim do If

            }catch(Exception $erro){
                echo "Algo deu errado! $erro";
            }

        }//Fim do Atualizar Cliente

    }//Fim da Classe







?>