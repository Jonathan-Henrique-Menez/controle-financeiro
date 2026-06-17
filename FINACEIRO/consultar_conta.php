<?php

require_once '../DAO/UtilDAO.php';
UtilDAO::VerificarLogado();
require_once '../DAO/ContaDAO.php';

$objdao = new ContaDAO();

$cat = $objdao->ConsultarConta();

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
                        <?php include_once '_msg.php' ?>
                        <h2 style="color: darkblue;">consultar contas<h2>
                                <h5>consulte suas contas</h5>

                    </div>
                </div>
                <!-- /. ROW  -->
                <hr />
                <form action="consultar_conta.php" method="post">
                    <div class="row">
                        <div class="col-md-12">
                            <!-- Advanced Tables -->
                            <div class="panel panel-default">
                                <div class="panel-heading">
                                    Contas cadastradas, caso deseje alterar clique no botão!
                                </div>
                                <div class="panel-body">
                                    <div class="table-responsive">
                                        <table class="table table-striped table-bordered table-hover" id="dataTables-example">
                                            <thead>
                                                <tr>
                                                    <th>Banco</th>
                                                    <th>Agência</th>
                                                    <th>Número da conta</th>
                                                    <th>Saldo</th>
                                                    <th>Ação</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php for ($i = 0; $i < count($cat); $i++) { ?>
                                                    <tr class="odd gradeX">
                                                        <td><?= $cat[$i]['banco_conta'] ?></td>
                                                        <td><?= $cat[$i]['agencia_conta'] ?></td>
                                                        <td><?= $cat[$i]['numero_conta'] ?></td>
                                                        <td><?= $cat[$i]['saldo_conta'] ?></td>
                                                        <td><a href="alterar_conta.php?cod=<?= $cat[$i]['id_conta'] ?>" class="btn btn-warning btn-sm">Alterar</a>
                                                        </td>

                                                    </tr>
                                                <?php } ?>
                                            </tbody>
                                        </table>
                                    </div>

                                </div>
                            </div>
                            <!--End Advanced Tables -->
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