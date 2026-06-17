<?php

if (isset($_GET['ret'])) {
    $ret = $_GET['ret'];
}

if (isset($ret)) {

    switch ($ret) {
        case 0:
            echo '<div class="alert alert-warning" style="background-color: transparent; border: none; font-size: 30px; color: lavenderblush;">
                    Preencher o(s) campo(s) obrigatorio(s)
                 </div>';
            break;
        case 1:
            echo '<div class="alert alert-success" style="background-color: transparent; border: none; font-size: 30px; color: green;">
                    Ação realizada com sucesso
                  </div>';
            break;
        case -1:
            echo '<div class="alert alert-danger" style="background-color: transparent; border: none; font-size: 30px; color: red;">
                    Ocorreu um erro na opreração, tente mais tarde!
                  </div>';
            break;
        case -2:
            echo '<div class="alert alert-danger" style="background-color: transparent; border: none; font-size: 30px; color: red;">
                    A senha deverá ter no minímo 6 caracteres!
                  </div>';
            break;
        case -3:
            echo '<div class="alert alert-danger" style="background-color: transparent; border: none; font-size: 30px; color: red;">
                    A senha e o confirmar senha não conferem!
                  </div>';
            break;
        case -4:
            echo '<div class="alert alert-danger" style="background-color: transparent; border: none; font-size: 30px; color: red;">
                    O registro nao poderá ser excluido, pois está em uso!
                  </div>';
            break;
        case -5:
            echo '<div class="alert alert-danger" style="background-color: transparent; border: none; font-size: 30px; color: red;">
                    E-mail já cadastrado. coloque outro e-mail!
                  </div>';
            break;
        case -6:
            echo '<div class="alert alert-danger" style="background-color: transparent; border: none; font-size: 30px; color: red;">
                    Usuario não encontrado!
                  </div>';
            break;
        case -7:
            echo '<div class="alert alert-info text-center" style="background-color: transparent; border: none; font-size: 30px; color: blue;">
                    nenhum resultado encontrado!
                  </div>';
            break;
        default:
            echo '<div class="alert alert-info" style="background-color: transparent; border: none; font-size: 30px; color: red;">
                    Ocorreu um erro desconhecido!
                  </div>';
            break;
    }
}
