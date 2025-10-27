<?php
 namespace Projeto\telas;
 require_once("../php/cliente.php");//Caminho para sair e entrar em outra pagina
 require_once("../php/endereco.php");
 require_once("../DAO/conexao.php");
 require_once("../DAO/cadastrar.php");
 use projeto\php\Cliente;
 use projeto\php\Endereco;
 use projeto\DAO\conexao;
 use  projeto\DAO\cadastrar;

$conexao = new conexao();
$cadastrar = new cadastrar();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    <title>Cadastrar Cliente</title>
</head>
<body>
    <form class="form control" method="POST">
     <h1>Cadastrar Cliente</h1>

        <div class="row g-3">
            <div class="col-sm-7">
                <input type="text" class="form-control" placeholder="Nome" aria-label="Nome" name="tNome">
            </div>
            <div class="col-sm">
                <input type="text" class="form-control" placeholder="CPF" aria-label="CPF" name="tCPF">
            </div>
            <div class="col-sm">
                <input type="text" class="form-control" placeholder="Telefone" aria-label="Telefone" name='tTelefone'>
            </div>
        </div>
        <br>

        <div class="row g-3">
            <div class="col-sm-7">
                <input classtype="text" class="form-control" placeholder="Rua" aria-label="Rua" name="tRua">
            </div>
            <div class="col-sm">
                <input type="text" class="form-control" placeholder="Numero" aria-label="Numero" name="tNumero">
            </div>
            <div class="col-sm">
                <input type="text" class="form-control" placeholder="Complemento" aria-label="Complemento" name='tComplemento'>
            </div>
        </div>
        <br>
        
         <div class="row g-3">
            <div class="col-sm-7">
                <input type="text" class="form-control" placeholder="CEP" aria-label="CEP" name="tCEP">
            </div>
            <div class="col-sm">
                <input type="text" class="form-control" placeholder="Bairro" aria-label="Bairro" name="tBairro">
            </div>
            <div class="col-sm">
                <input type="text" class="form-control" placeholder="Cidade" aria-label="Cidade" name='tCidade'>
            </div>
        </div>
        <br>

        <div class="row g-3">
            <div class="col-sm-7">
                <input type="text" class="form-control" placeholder="Estado" aria-label="Estado" name="tEstado">
            </div>
            <div class="col-sm">
                <input type="text" class="form-control" placeholder="Pais" aria-label="Pais" name="tPais">
            </div>
        </div>
        <br>

        <div class="row g-3">
            <div class="col-sm-7">                
                <input type="text" class="form-control" placeholder="Total de Compras" aria-label="Total de Complas" name="tCompras">
            </div>
        </div>
        <br>        
        
        <div class="col">            
            <button type="submit" class="btn btn primary">Cadastrar
                <?php
                    try {
                        $cpf = $_POST['tCPF'];
                        $nome = $_POST['tNome'];
                        $telefone = $_POST['tTelefone'];
                        $rua = $_POST['tRua'];
                        $numero = $_POST['tNumero'];
                        $complemento =$_POST['tComplemento'];
                        $cep = $_POST['tCEP'];
                        $bairro = $_POST['tBairro'];
                        $cidade = $_POST['tCidade'];
                        $estado = $_POST['tEstado'];
                        $pais = $_POST['tPais'];
                        $totalCompras =$_POST['tCompras'];

                        $cadastrar -> cadastrarEndereco($conexao,$rua, $numero, $complemento, $cep, $bairro, $cidade, $estado, $pais);
                        //Criando o Objeto Pessoa
                        $cadastrar -> cadastrarCliente($conexao,$cpf,$nome,$telefone,$totalCompras,1);
                        
                        } catch (except $erro){
                            echo "Algo deu errado <br><br>".$erro;
                        
                        
                    
                    }
                   


                ?>
            </button>
        </div>
    </form>
</body>
</html>


        