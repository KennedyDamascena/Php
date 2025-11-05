<?php
    namespace Projeto\telas;
    require_once("../DAO/Conexao.php");
    require_once("../DAO/Atualizar.php");
    use Projeto\DAO\Conexao;
    use Projeto\DAO\Atualizar;
    //Instanciar as variáveis
    $conexao   = new Conexao();
    $atualizar = new Atualizar();
    $resultado = "";

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    <title>Atualizar</title>
</head>
<body>
    <h1>Atualizar</h1>
    <form method="POST" class="form-control form-control-sm">
        <div>
            <label class="form-label">CPF: </label>
            <input type="text" class="form-control" id="cpf" name="cpf"/>
        </div>
        <select name="campos" class="form-select" arial-label= "default select example">
            <option selected>Escolha um Campo para atualizar</option>
            <option value="nome">nome</option>
            <option value="telefone">telefone</option>
            <option value="logradouro">logradouro</option>
            <option value="numero">Numero</option>
            <option value="complemento">Complemento</option>
            <option value="bairro">Bairro</option>
            <option value="cidade">Cidade</option>
            <option value="estado">Estado</option>
            <option value="pais">Pais</option>
            <option value="cep">CEP</option>
        </select>
        <div class="mb-3">
            <label class ="form-label">Novo Dado: </label>
            <input type="text" class="from-control" id="novoDado" name="novoDado"/>
        </div>
        <button type="submit" class="btn btn-primary">Atualizar
            <?php 
            if(isset($_POST['cpf']) != ""){
                $resultado = $atualizar->AtualizarCliente($conexao, $_POST['campos'],$_POST['novoDado'],$_POST['cpf']);
            }
            ?>
        </button>
    </form>
    <div class="mb-3">
        <?php
            echo $resultado;
        ?>
    </div>
    
    <button class="btn btn-primary">
        <a href ="index.php" style="color:#fff;text-decoration:none;">Voltar</a>
    </button>
</body>
</html>