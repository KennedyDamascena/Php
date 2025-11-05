<?php
    namespace Projeto\DAO;
    require_once ('conexao.php');
    use projeto\DAO\conexao;

    class Excluir{
        function ExcluirCliente(conexao $conexao, string $cpf)
        {
            try{
                $conn = $conexao->conectar();
                $sql ="delete from cliente where cpf='$cpf'";
                $result = mysqli_query($conn,$sql);

                mysqli_close($conn);
                if($result){
                    return "Excluido com sucesso!";
                }
            }catch(Exception $erro){
                echo "<br><br>Algo deu Errado!<br><br> $erro";
            }
        }//Fim do excluir Cliente
    }//fim da Classe



?>
