<?php

require_once 'Conexao.php';
require_once 'UtilDAO.php';

class ContaDAO extends Conexao
{

    public function CadastrarConta($nome_banco, $agencia, $numero_conta, $saldo)
    {

        if (trim($nome_banco) == '' || trim($agencia) == '' || trim($numero_conta) == '' || trim($saldo) == '') {

            return 0;
        }

        $conexao = parent::retornaConexao();

        $comando_sql = 'insert into tb_conta 
                        (banco_conta, agencia_conta, numero_conta, saldo_conta, id_usuario)
                        values
                        (?, ?, ?, ?, ?);';

        $sql = new PDOStatement();
        $sql = $conexao->prepare($comando_sql);

        $i = 1;

        $sql->bindvalue($i++, $nome_banco);
        $sql->bindValue($i++, $agencia);
        $sql->bindValue($i++, $numero_conta);
        $sql->bindValue($i++, $saldo);
        $sql->bindValue($i++, UtilDAO::CodigoLogado());

        try {

            $sql->execute();

            return 1;
        } catch (Exception $ex) {

            echo $ex->getMessage();

            return -1;
        }
    }

    public function ConsultarConta()
    {

        $conexao = parent::retornaConexao();

        $comando_sql = 'select id_conta,
                               banco_conta,
                               agencia_conta,
                               numero_conta,
                               saldo_conta
                          from tb_conta
                         where id_usuario = ?';

        $sql = new PDOStatement();
        $sql = $conexao->prepare($comando_sql);

        $sql->bindValue(1, UtilDAO::CodigoLogado());

        $sql->setFetchMode(PDO::FETCH_ASSOC);

        $sql->execute();

        return $sql->fetchAll();
    }

    public function DetalharConta($id_conta)
    {
        $conexao = parent::retornaConexao();

        $comando_sql = 'select id_conta,
                            banco_conta,
                            agencia_conta,
                            numero_conta,
                            saldo_conta
                       from tb_conta
                      where id_conta = ?
                        and id_usuario = ?';


        $sql = new PDOStatement();
        $sql = $conexao->prepare($comando_sql);

        $sql->bindValue(1, $id_conta);
        $sql->bindValue(2, UtilDAO::CodigoLogado());

        $sql->setFetchMode(PDO::FETCH_ASSOC);
        $sql->execute();

        return $sql->fetchAll();
    }

    public function AlterarConta($nome_banco, $agencia, $numero_conta, $saldo, $id_conta)
    {

        if (trim($nome_banco) == '' || trim($agencia) == '' || trim($numero_conta) == '' || trim($saldo) == '' || trim($id_conta) == '') {

            return 0;
        }

        $conexao = parent::retornaConexao();

        $comando_sql = 'update tb_conta
                           set banco_conta = ?,
                               agencia_conta = ?,
                               numero_conta = ?,
                               saldo_conta = ?
                         where id_conta = ?
                           and id_usuario = ?';


        $sql = new PDOStatement();
        $sql = $conexao->prepare($comando_sql);

        $i = 1;
        $sql->bindValue($i++, $nome_banco);
        $sql->bindValue($i++, $agencia);
        $sql->bindValue($i++, $numero_conta);
        $sql->bindValue($i++, $saldo);
        $sql->bindValue($i++, $id_conta);
        $sql->bindValue($i++, UtilDAO::CodigoLogado());

        try {
            $sql->execute();
            return 1;
        } catch (Exception $ex) {
            echo $ex->getMessage();
            return -1;
        }
    }

    public function ExcluirConta($id_conta)
    {

        if (trim($id_conta) == '') {
            return 0;
        }

        $conexao = parent::retornaConexao();

        $comando_sql = 'delete from tb_conta
                                 where id_conta = ?
                                   and id_usuario = ?';

        $sql = new PDOStatement();
        $sql = $conexao->prepare($comando_sql);

        $sql->bindValue(1, $id_conta);
        $sql->bindValue(2, UtilDAO::CodigoLogado());

        try {
            $sql->execute();
            return 1;
        } catch (Exception $ex) {
            echo $ex->getMessage();
            return -4;
        }
    }
}
