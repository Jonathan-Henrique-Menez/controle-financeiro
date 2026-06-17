<?php

require_once '../DAO/UtilDAO.php';
UtilDAO::VerificarLogado();
require_once '../DAO/CategoriaDAO.php';

$objdao = new CategoriaDAO();

if (isset($_GET['cod']) && is_numeric($_GET['cod'])) {

    $idCategoria = $_GET['cod'];

    $dados = $objdao->DetalharCategoria($idCategoria);

    if (count($dados) == 0) {
        header('location:consultar_categoria.php');
        exit;
    }
} else if (isset($_POST['btnSalvar'])) {

    $nome = $_POST['nome'];
    $idCategoria = $_POST['cod'];

    $ret = $objdao->AlterarCategoria($nome, $idCategoria);

    header('location:consultar_categoria.php?ret=' . $ret);

    exit;
} else if (isset($_POST['btnExcluir'])) {

    $idCategoria = $_POST['cod'];

    $ret = $objdao->ExcluirCategoria($idCategoria);

    header('location:consultar_categoria.php?ret=' . $ret);
    exit;
} else {

    header('location:consultar_categoria.php');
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
                        <?php include_once '_msg.php'; ?>
                        <h2 style="color: darkblue;">Alterar categoria</h2>
                        <h5>Aqui você poderá alterar ou excluir suas categorias! </h5>
                    </div>
                </div>
                <!-- /. ROW  -->
                <hr />
                <form action="alterar_categoria.php" method="post">
                    <input type="hidden" name="cod" value="<?= $dados[0]['id_categoria'] ?>">
                    <div class="form-group">
                        <label>Nome da categoria</label>
                        <input class="form-control" name="nome" value="<?= $dados[0]['nome_categoria'] ?>" placeholder="Digite o nome da categoria. exemplo: conta de luz" id="nome_categoria"  maxlength="35"/>
                    </div>
                    <button type="submit" name="btnSalvar" onclick="return ValidarCategoria()" class="btn btn-success">Salvar</button>
                    <button type="button" name="btnExcluir" class="btn btn-danger" data-toggle="modal" data-target="#modalExcluir">Excluir</button>

                    <div class="modal fade" id="modalExcluir" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                                    <h4 class="modal-title" id="myModalLabel">Confirmação de exclusão</h4>
                                </div>
                                <div class="modal-body">
                                    Deseja excluir esta categoria: <?= $dados[0]['nome_categoria'] ?>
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