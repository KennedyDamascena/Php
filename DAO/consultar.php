<?php
    namespace projeto\DAO;
    require_once ('conexao.php');
    use Projeto\DAO\Conexao;

    class Consultar{
        function consultarEndereco(conexao $conexao )
        {
            try{
                $conn = $conexao->conectar();
                $sql  = "select max(codigo) from endereco";
                $result =mysqli_query($conn,$sql);

                while($dado = mysqli_fetch_Array($result)){
                    return $dado['max(codigo)'];//retornar o Ultimo codigo de endereco cadastrado
                }
            }catch(Exception $erro){
                echo"<br><br> Algo deu Errado!<br><br> $erro";
            }//fim do try... catch
        }//fim do metodo consultar endereco

        function ConsultarCliente(conexao $conexao, string $cpf){
            try{
                $conn = $conexao->conectar();
                $sql = "Select * from cliente c inner join endereco E on c.codigoEndereco = e.codigo and cpf ='$cpf'";
                $flag = false;
                $result = mysqli_query($conn, $sql);

                while($dado = mysqli_fetch_Array($result)){
                    if($dado ['cpf']== $cpf){
                        $flag = true;
                        return
                        "<br>CPF: ".$dado['cpf'].
                        "<br>Nome: ".$dado['nome'].
                        "<br>Telefone: ".$dado['telefone'].
                        "<br>total de compras: ".$dado['totalCompras'].
                        "<br>Logradouro: ".$dado['logradouro'].
                        "<br>Número: ".$dado['numero'].
                        "<br>Complemento: ".$dado['complemento'].
                        "<br>Bairro: ".$dado['bairro'].
                        "<br>Cidade: ".$dado['cidade'].
                        "<br>Estado: ".$dado['estado'].
                        "<br>Pais: ".$dado['pais'].
                        "<br>CEP: ".$dado['cep'];
                        
                    }//Fim do if
                }//Fim do while
                return $flag;
            }catch(Exception $erro){
                echo "algo deu errado".$erro;
            }//fim do catch
        }//Fim do ConsultarCliente

    }//Fim do metodo






?>