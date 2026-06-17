<?php
require_once '../DAO/UtilDAO.php';

if(isset($_GET['close']) && $_GET['close'] == 1){
    UtilDAO::Deslogar();
}
?>

<nav class="navbar-default navbar-side" role="navigation" >
    <div class="sidebar-collapse">
        <ul class="nav" id="main-menu">

            <li class="text-center">
                <img src="assets/img/favicon2.png" class="user-image img-responsive" />
            </li>

            <li>
                <a href="meus_dados.php"><i class="fa fa-user fa-2x"></i> meus dados</a>
            </li>
            <li>
                <a href="#"><i class="fa fa-sitemap fa-3x"></i>categoria<span class="fa arrow"></span></a>
                <ul class="nav nav-second-level">
                    <li>
                        <a href="nova_categoria.php">nova categoria</a>
                    </li>
                    <li>
                        <a href="consultar_categoria.php">consultar categoria</a>
                    </li>

                </ul>
            </li>
            <li>
                <a href="#"><i class="fa fa-sitemap fa-2x"></i>empresa<span class="fa arrow"></span></a>
                <ul class="nav nav-second-level">
                    <li>
                        <a href="nova_empresa.php">nova empresa</a>
                    </li>
                    <li>
                        <a href="consultar_empresa.php">consultar empresa</a>
                    </li>

                </ul>
            </li>
            <li>
                <a href="#"><i class="fa fa-sitemap fa-3x"></i>conta<span class="fa arrow"></span></a>
                <ul class="nav nav-second-level">
                    <li>
                        <a href="nova_conta.php">nova conta</a>
                    </li>
                    <li>
                        <a href="consultar_conta.php">consultar conta</a>
                    </li>

                </ul>
            </li>
            <li>
                <a href="#"><i class="fa fa-sitemap fa-3x"></i>movimento<span class="fa arrow"></span></a>
                <ul class="nav nav-second-level">
                    <li>
                        <a href="realizar_movimento.php">realizar movimento</a>
                    </li>
                    <li>
                        <a href="consultar_movimento.php">consultar movimento</a>
                    </li>

                </ul>
            </li>
            <li>
                <a href="_menu.php?close=1"><i class="fa fa-square-o fa-3x"></i>sair</a>
            </li>

        </ul>

    </div>
    

</nav>