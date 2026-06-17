<?php

require_once '../DAO/UsuarioDAO.php';

if (isset($_POST['btnFinalizar'])) {

    $nome = $_POST['nome'];
    $email = $_POST['email'];
    $senha = $_POST['senha'];
    $confirmar_senha = $_POST['confirmar'];

    $objdao = new UsuarioDAO();
    $ret = $objdao->CriarCadastro($nome, $email, $senha, $confirmar_senha);
}
?>

<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
<link rel="stylesheet" href="assets/css/styles.css">
<?php
include_once '_head.php';
?>

<body>
    <div class="container">
        <div class="row text-center  ">
            <div class="col-md-12">
                <br /><br />
                <?php include_once '_msg.php'; ?>
                <h2>Controle financeiro : Cadastro</h2>

                <h5>(Faça seu cadastro)</h5>
                <br />
            </div>
        </div>
        <div class="row">

            <div class="col-md-4 col-md-offset-4 col-sm-6 col-sm-offset-3 col-xs-10 col-xs-offset-1">
                <div class="panel panel-default">
                    <div class="panel-heading">
                        <strong>Prencher todos os campos</strong>
                    </div>
                    <div class="panel-body">
                        <form action="cadastro.php" method="post">
                            <br />
                            <div class="form-group input-group">
                                <span class="input-group-addon"><i class="fa fa-user"></i></span>
                                <input type="text" name="nome" id="nome" class="form-control" placeholder="Seu nome" maxlength="50" />
                            </div>

                            <div class="form-group input-group">
                                <span class="input-group-addon">@</span>
                                <input type="email" name="email" id="email" class="form-control" placeholder="Seu e-mail" maxlength="60" />
                            </div>
                            <div class="form-group input-group">
                                <span class="input-group-addon"><i class="fa fa-lock"></i></span>
                                <input type="password" name="senha" id="senha" class="form-control" placeholder="Crie uma senha (mínimo 6 caracteres)"  maxlength="12" />
                            </div>
                            <div class="form-group input-group">
                                <span class="input-group-addon"><i class="fa fa-lock"></i></span>
                                <input type="password" name="confirmar" id="confirmar" class="form-control" placeholder="Confirme sua senha" maxlength="12" />
                            </div>

                            <button type="submit" onclick="return ValidarCadastro()" name="btnFinalizar" class="btn btn-success ">Finalizar cadastro</button>
                            <hr />
                            Já possui cadastro? <a href="login.php">Clique aqui!</a>
                        </form>
                    </div>

                </div>
            </div>


        </div>
    </div>



</body>
<style>
    body {
        background-color: darkslategrey;
    }

    h5 {
        color: yellow;
    }

    h2 {
        color: lavenderblush;
    }
</style>

</html>