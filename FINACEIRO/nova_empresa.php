<?php

require_once '../DAO/UtilDAO.php';
UtilDAO::VerificarLogado();
require_once '../DAO/EmpresaDAO.php';

if (isset($_POST['btnGravar'])) {

    $nome = $_POST['nome'];
    $tel = $_POST['tel'];
    $end = $_POST['endereco'];

    $objdao = new EmpresaDAO();

    $ret = $objdao->CadastrarEmpresa($nome, $tel, $end);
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
                        <h2 style="color: darkblue;">Nova empresa</h2>
                        <h5>Aqui você poderá cadastrar todas as suas empresas!</h5>

                    </div>
                </div>
                <!-- /. ROW  -->
                <hr />
                <form action="nova_empresa.php" method="post">
                    <div class="form-group">
                        <label>Nome da empresa*</label>
                        <input class="form-control" name="nome" placeholder="Digite o nome da empresa" id="nome_empresa" maxlength="35"/>
                    </div>
                    <div class="form-group">
                        <label>Telefone</label>
                        <input class="form-control" name="tel" placeholder="Digite o telefone da empresa(opcional)" maxlength="15"/>
                    </div>
                    <div class="form-group">
                        <label>Endereço</label>
                        <input class="form-control" name="endereco" placeholder="Digite o endereço da empresa(opcional)" maxlength="30"/>
                    </div>
                    <button type="submit" onclick="return ValidarEmpresa()" class="btn btn-success" name="btnGravar">Gravar</button>
                </form>
            </div>
            <!-- /. PAGE INNER  -->
        </div>
        <!-- /. PAGE WRAPPER  -->
    </div>


</body>

</html>