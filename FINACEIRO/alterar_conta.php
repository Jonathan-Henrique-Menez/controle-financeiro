<?php

require_once '../DAO/UtilDAO.php';
UtilDAO::VerificarLogado();
require_once '../DAO/ContaDAO.php';

$objdao = new ContaDAO();

if (isset($_GET['cod']) && is_numeric($_GET['cod'])) {
    $id_conta = $_GET['cod'];
    $dados = $objdao->DetalharConta($id_conta);

    if (count($dados) == 0) {
        header('location:consultar_conta.php');
        exit;
    }
} else if (isset($_POST['btnSalvar'])) {

    $id_conta = $_POST['cod'];
    $banco = $_POST['nome_banco'];
    $agencia = $_POST['agencia'];
    $numero = $_POST['numero_conta'];
    $saldo = $_POST['saldo'];

    $ret = $objdao->AlterarConta($banco, $agencia, $numero, $saldo, $id_conta);
    header('location:consultar_conta.php?ret=' . $ret);
    exit;
} else if (isset($_POST['btnExcluir'])) {

    $id_conta = $_POST['cod'];
    $ret = $objdao->ExcluirConta($id_conta);
    header('location:consultar_conta.php?ret=' . $ret);
    exit;
} else {
    header('location:consultar_conta.php');
    exit;
}
?>

<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">

<?php
include_once '_head.php';
?>

<body>
    <div id="wrapper">
        <?php
        include_once '_topo.php';
        include_once '_menu.php';
        ?>
        <div id="page-wrapper">
            <div id="page-inner">
                <div class="row">
                    <div class="col-md-12">
                        <?php
                        include_once '_msg.php';
                        ?>
                        <h2 style="color: darkblue;">Alterar conta</h2>
                        <h5>Aqui você poderá alterar suas contas! </h5>
                    </div>
                </div>
                <!-- /. ROW  -->
                <hr />
                <form action="alterar_conta.php" method="post">
                    <input type="hidden" name="cod" value="<?= $dados[0]['id_conta'] ?>">
                    <div class="form-group">
                        <label>Nome do banco*</label>
                        <input class="form-control" name="nome_banco" value="<?= $dados[0]['banco_conta'] ?>" placeholder="Digite o nome do banco" id="nome_banco" maxlength="35"/>
                    </div>
                    <div class="form-group">
                        <label>Agência*</label>
                        <input class="form-control" name="agencia" value="<?= $dados[0]['agencia_conta'] ?>" placeholder="Digite a agencia" id="agencia"maxlength="35" />
                    </div>
                    <div class="form-group">
                        <label>Número da conta*</label>
                        <input class="form-control" name="numero_conta" value="<?= $dados[0]['numero_conta']  ?> " placeholder="Digite o numero da conta" id="numero_conta" maxlength="35"/>
                    </div>
                    <div class="form-group">
                        <label>Saldo*</label>
                        <input class="form-control" name="saldo" value="<?= $dados[0]['saldo_conta'] ?>" placeholder="Digite o saldo" id="saldo" maxlength="35"/>
                    </div>
                    <button type="submit" onclick="return ValidarConta()" name="btnSalvar" class="btn btn-success">Salvar</button>
                    <button type="button" name="btnExcluir" class="btn btn-danger" data-toggle="modal" data-target="#modalExcluir">Excluir</button>

                    <div class="modal fade" id="modalExcluir" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                                    <h4 class="modal-title" id="myModalLabel">Confirmação de exclusão</h4>
                                </div>
                                <div class="modal-body">
                                    <p> Deseja excluir esta conta: </p>
                                    <span> <b> Banco: <?= $dados[0]['banco_conta'] ?> - ag/conta: <?= $dados[0]['agencia_conta'] ?> / <?= $dados[0]['numero_conta'] ?> saldo: <?= $dados[0]['saldo_conta'] ?>?</b></span>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
                                    <button type="submit" name="btnExcluir" class="btn btn-primary">Excluir</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>

            </div>
            <!-- /. PAGE INNER  -->
        </div>
        <!-- /. PAGE WRAPPER  -->
    </div>


</body>

</html>