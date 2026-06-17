<?php

require_once '../DAO/UtilDAO.php';
UtilDAO::VerificarLogado();
require_once '../DAO/MovimentoDAO.php';
require_once '../DAO/CategoriaDAO.php';
require_once '../DAO/EmpresaDAO.php';
require_once '../DAO/ContaDAO.php';

$objdao_cat = new CategoriaDAO();
$objdao_emp = new EmpresaDAO();
$objdao_con = new ContaDAO();

if (isset($_POST['btnFinalizar'])) {

    $tipo = $_POST['tipo'];
    $data = $_POST['data'];
    $valor = $_POST['valor'];
    $categoria = $_POST['categoria'];
    $empresa = $_POST['empresa'];
    $conta = $_POST['conta'];
    $obs = $_POST['obs'];

    $objdao = new MovimentoDAO();

    $ret = $objdao->RealizarMovimento($tipo, $data, $valor, $categoria, $empresa, $conta, $obs);
}

$categorias = $objdao_cat->ConsultarCategoria();
$empresas = $objdao_emp->ConsultarEmpresa();
$contas = $objdao_con->ConsultarConta();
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
                        <h2 style="color: darkblue;">Realizar movimento</h2>
                        <h5>Aqui você poderá realizar seus movimentos de entrada ou saida </h5>

                    </div>
                </div>
                <!-- /. ROW  -->
                <hr />
                <form action="realizar_movimento.php" method="post">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Tipo de movimento*</label>
                            <select name="tipo" id="tipo" class="form-control">
                                <option value="">Selecione</option>
                                <option value="1">Entrada</option>
                                <option value="2">Saída</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Data*</label>
                            <input type="date" name="data" id="data" class="form-control" placeholder="Coloque a data do movimento" maxlength="08"/>
                        </div>
                        <div class="form-group">
                            <label>Valor*</label>
                            <input class="form-control" name="valor" id="valor" placeholder="Digite o valor do movimento"  maxlength="20"/>
                        </div>
                    </div>
                    <div class="col-md-6">

                        <div class="form-group">
                            <label>Categoria*</label>
                            <select name="categoria" id="categoria" class="form-control">
                                <option value="">Selecione</option>
                                <?php foreach($categorias as $item){ ?>
                                    <option value="<?= $item['id_categoria'] ?>">
                                        <?= $item['nome_categoria'] ?>
                                    </option>
                                <?php } ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Empresa*</label>
                            <select name="empresa" id="empresa" class="form-control">
                                <option value="">Selecione</option>
                                <?php foreach($empresas as $item){ ?>
                                    <option value="<?= $item['id_empresa'] ?>">
                                        <?= $item['nome_empresa'] ?>
                                    </option>
                                <?php } ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Conta*</label>
                            <select name="conta" id="conta" class="form-control">
                                <option value="">Selecione</option>
                                <?php foreach($contas as $item) { ?>
                                    <option value="<?= $item['id_conta'] ?>">
                                        <?='Banco: ' . $item['banco_conta'] . ', Agência: ' . $item['agencia_conta'] . ' / número: ' . $item['numero_conta'] . ' Saldo: R$ ' . $item['saldo_conta']?>
                                    </option>
                                <?php } ?>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="form-group">
                            <label>Observação (opcional)</label>
                            <textarea name="obs" class="form-control" rows="3"></textarea>
                        </div>
                        <button type="submit" onclick="return ValidarMovimento()" name="btnFinalizar" class="btn btn-success">Finalizar movimento</button>
                    </div>
                </form>
            </div>

        </div>
        <!-- /. PAGE INNER  -->
    </div>
    <!-- /. PAGE WRAPPER  -->
    </div>


</body>

</html>