<?php

require_once '../DAO/UtilDAO.php';
UtilDAO::VerificarLogado();
require_once '../DAO/ContaDAO.php';

if (isset($_POST['btnGravar'])) {
    
    $nome_banco = $_POST['nome_banco'];
    $agencia = $_POST['agencia'];
    $numero_conta = $_POST['numero_conta'];
    $saldo = $_POST['saldo'];

    $objdao = new ContaDAO();

    $ret = $objdao->CadastrarConta($nome_banco, $agencia, $numero_conta, $saldo);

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
                        <?php include_once '_msg.php'; ?>
                        <h2 style="color: darkblue;">Nova conta</h2>
                        <h5>Aqui você poderá cadastrar todas as suas contas! </h5>

                    </div>
                </div>
                <!-- /. ROW  -->
                <hr />
                <form action="nova_conta.php" method="post">
                    <div class="form-group">
                        <label>Nome do banco*</label>
                        <input class="form-control" name="nome_banco" placeholder="Digite o nome do banco" id="nome_banco" maxlength="35"/>
                    </div>
                    <div class="form-group">
                        <label>Agência*</label>
                        <input class="form-control" name="agencia" placeholder="Digite a agência" id="agencia" maxlength="20"/>
                    </div>
                    <div class="form-group">
                        <label>Número da conta*</label>
                        <input class="form-control" name="numero_conta" placeholder="Digite o número da conta" id="numero_conta" maxlength="20"/>
                    </div>
                    <div class="form-group">
                        <label>Saldo*</label>
                        <input class="form-control" name="saldo" placeholder="Digite o saldo" id="saldo" maxlength="25"/>
                    </div>
                    <button type="submit" onclick="return ValidarConta()" name="btnGravar" class="btn btn-success">Gravar</button>
                </form>
            </div>
            <!-- /. PAGE INNER  -->
        </div>
        <!-- /. PAGE WRAPPER  -->
    </div>


</body>

</html>