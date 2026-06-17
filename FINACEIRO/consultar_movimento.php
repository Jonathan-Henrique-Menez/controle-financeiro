<?php

require_once '../DAO/UtilDAO.php';
UtilDAO::VerificarLogado();
require_once '../DAO/MovimentoDAO.php';

// $data_inicial = '';
// $data_final = '';

$objdao = new MovimentoDAO();

if (isset($_POST['btnPesquizar'])) {

    $tipo = $_POST['tipo'];
    $data_inicial = $_POST['data_inicial'];
    $data_final = $_POST['data_final'];

    $movs = $objdao->FiltrarMovimento($tipo, $data_inicial, $data_final);

    if (count($movs) == 0) {
        $ret = -7;
    }
} else if (isset($_POST['btnExcluir'])) {
    $idMov = $_POST['idMov'];
    $idConta = $_POST['idConta'];
    $tipo = $_POST['tipo'];
    $valor = $_POST['valor'];

    $ret = $objdao->ExcluirMovimento($idMov, $idConta, $valor, $tipo);
    echo "ret: $ret<br>";
    echo  "Tipo: $tipo";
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
                        <h2 style="color: darkblue;">Consultar movimento<h2>
                                <h5>Consulte todos os movimentos de um determinado periodo</h5>

                    </div>
                </div>
                <hr />
                <form action="consultar_movimento.php" method="post">
                    <div class="col-md-12">
                        <div class="form-group">
                            <label>Tipo de Movimento</label>
                            <select class="form-control" name="tipo" id="tipo">
                                <option value="0" <?= (isset($tipo) && $tipo == 0) ? 'selected' : '' ?>>Todos</option>
                                <option value="1" <?= (isset($tipo) && $tipo == 1) ? 'selected' : '' ?>>Entrada</option>
                                <option value="2" <?= (isset($tipo) && $tipo == 2) ? 'selected' : '' ?>>Saída</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Data inicial*</label>
                            <input type="date" class="form-control" name="data_inicial" placeholder="Coloque a data do movimento" id="data_inicial" value="<?= $data_inicial ?>" maxlength="08"/>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Data final*</label>
                            <input type="date" class="form-control" name="data_final" placeholder="Coloque a data do movimento" id="data_final" value="<?= $data_final ?>" maxlength="08"/>
                        </div>
                    </div>
                    <div class="text-center">
                        <button name="btnPesquizar" onclick="return validarConsultarPeriodo()" class="btn btn-info">Pesquisar</button>
                    </div>
                    <hr>
                    <?php if (isset($movs) && count($movs) > 0) { ?>
                        <div class="row">
                            <div class="col-md-12">
                                <!-- Advanced Tables -->
                                <div class="panel panel-default">
                                    <div class="panel-heading">
                                        Resultado encontrado
                                    </div>
                                    <div class="panel-body">
                                        <div class="table-responsive">
                                            <table class="table table-striped table-bordered table-hover" id="dataTables-example">
                                                <thead>
                                                    <tr>
                                                        <th>Data</th>
                                                        <th>Tipo</th>
                                                        <th>Categoria</th>
                                                        <th>Empresa</th>
                                                        <th>Conta</th>
                                                        <th>Valor</th>
                                                        <th>Observação</th>
                                                        <th>Ação</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php
                                                    $total = 0;
                                                    for ($i = 0; $i < count($movs); $i++) {
                                                        if ($movs[$i]['tipo_movimento'] == 1) {
                                                            $total = $total + $movs[$i]['valor_movimento'];
                                                        } else {
                                                            $total = $total - $movs[$i]['valor_movimento'];
                                                        }
                                                    ?>
                                                        <tr class="odd gradeX">
                                                            <td><?= $movs[$i]['data_movimento'] ?></td>
                                                            <td><?= $movs[$i]['tipo_movimento'] == 1 ? 'Entrada' : 'Saida' ?></td>
                                                            <td><?= $movs[$i]['nome_categoria'] ?></td>
                                                            <td><?= $movs[$i]['nome_empresa'] ?></td>
                                                            <td>
                                                                Banco: <?= $movs[$i]['banco_conta'] ?> / Ag: <?= $movs[$i]['agencia_conta'] ?> - Núm: <?= $movs[$i]['numero_conta'] ?></td>
                                                            <td> R$ <?= number_format($movs[$i]['valor_movimento'], 2, ',', '.') ?></td>
                                                            <td><?= $movs[$i]['obs_movimento'] ?></td>
                                                            <td>
                                                                <a href="#" class="btn btn-danger btn-sm" data-toggle="modal" data-target="#modalExcluir<?= $i ?>">Excluir</a>
                                                                <form action="consultar_movimento.php" method="post">
                                                                    <input type="hidden" name="idMov" value="<?= $movs[$i]['id_movimento'] ?>">
                                                                    <input type="hidden" name="idConta" value="<?= $movs[$i]['id_conta'] ?>">
                                                                    <input type="hidden" name="tipo" value="<?= $movs[$i]['tipo_movimento'] ?>">
                                                                    <input type="hidden" name="valor" value="<?= $movs[$i]['valor_movimento'] ?>">
                                                                    <div class="modal fade" id="modalExcluir<?= $i ?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                                                                        <div class="modal-dialog">
                                                                            <div class="modal-content">
                                                                                <div class="modal-header">
                                                                                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                                                                                    <h4 class="modal-title" id="myModalLabel">Confirmação de exclusão</h4>
                                                                                </div>
                                                                                <div class="modal-body">
                                                                                    <p class="text-center" style="font-weight:bold;"> Deseja excluir o movimento:</p>
                                                                                    <span>Data do movimento: <?= $movs[$i]['data_movimento'] ?> </span><br>
                                                                                    <span>Tipo do movinto: <?= $movs[$i]['tipo_movimento'] == 1 ? 'Entrada' : 'Saida' ?></span><br>
                                                                                    <span>Categoria: <?= $movs[$i]['nome_categoria'] ?></span><br>
                                                                                    <span>Empresa: <?= $movs[$i]['nome_empresa'] ?></span><br>
                                                                                    <span>Conta: Banco: <?= $movs[$i]['banco_conta'] ?> / Ag: <?= $movs[$i]['agencia_conta'] ?> - Núm: <?= $movs[$i]['numero_conta'] ?></span><br>
                                                                                    <span>Valor: R$ <?= number_format($movs[$i]['valor_movimento'], 2, ',', '.') ?></span>
                                                                                </div>
                                                                                <div class="modal-footer">
                                                                                    <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
                                                                                    <button type="submit" name="btnExcluir" class="btn btn-primary">Excluir</button>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </form>
                                                            </td>
                                                        </tr>
                                                    <?php } ?>
                                                </tbody>
                                            </table>
                                            <div class="text-center">
                                                <label for="" style="color: <?= $total < 0 ? 'red' : 'green' ?> ;">Total: R$ <?= number_format($total, 2, ',', '.');  ?></label>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                                <!--End Advanced Tables -->
                            </div>
                        </div>
                    <?php } ?>
                </form>
            </div>
            <!-- /. PAGE INNER  -->
        </div>
        <!-- /. PAGE WRAPPER  -->
    </div>

</body>

</html>