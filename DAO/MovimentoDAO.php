<?php

require_once 'Conexao.php';
require_once 'UtilDAO.php';

class MovimentoDAO extends Conexao
{

    public function RealizarMovimento($tipo, $data, $valor, $categoria, $empresa, $conta, $obs)
    {

        if (trim($tipo) == '' || trim($data) == '' || trim($valor) == '' || $categoria == '' || $empresa == '' || $conta == '') {

            return 0;
        }

        $conexao = parent::retornaConexao();
        $comando_sql = 'insert into tb_movimento
                                    (tipo_movimento, data_movimento, valor_movimento,
                                      obs_movimento, id_empresa, id_conta, id_categoria, id_usuario)
                                      values(?,?,?,?,?,?,?,?)';

        $sql = new PDOStatement();
        $sql = $conexao->prepare($comando_sql);

        $i = 1;
        $sql->bindValue($i++, $tipo);
        $sql->bindValue($i++, $data);
        $sql->bindValue($i++, $valor);
        $sql->bindValue($i++, $obs);
        $sql->bindValue($i++, $empresa);
        $sql->bindValue($i++, $conta);
        $sql->bindValue($i++, $categoria);
        $sql->bindValue($i++, UtilDAO::CodigoLogado());

        $conexao->beginTransaction();

        try {
            $sql->execute();

            if ($tipo == 1) {
                $comando_sql = 'update tb_conta
                                   set saldo_conta = saldo_conta + ? 
                                 where id_conta = ?';
            } else if ($tipo == 2) {
                $comando_sql = 'update tb_conta
                                   set saldo_conta = saldo_conta - ?
                                 where id_conta = ?';
            }

            $sql = $conexao->prepare($comando_sql);
            $sql->bindValue(1, $valor);
            $sql->bindValue(2, $conta);

            $sql->execute();
            $conexao->commit();
            return 1;
        } catch (Exception $ex) {
            $conexao->rollBack();
            echo $ex->getMessage();
            return -1;
        }
    }

    public function ExcluirMovimento($id_movimento, $id_conta, $valor, $tipo)
    {
        if ($id_movimento == '' || $id_conta == '' || $valor == '' || $tipo == '') {
            return 0;
        }

        $conexao = parent::retornaConexao();

        $comando_sql = 'delete from tb_movimento 
                              where id_movimento = ?';

        $sql = new PDOStatement();

        $sql = $conexao->prepare($comando_sql);

        $sql->bindValue(1, $id_movimento);

        $conexao->beginTransaction();

        try {
            $sql->execute();

            if ($tipo == 1) {
                $comando_sql = 'update tb_conta 
                                   set saldo_conta = saldo_conta - ?
                                 where id_conta = ?';
            } else if ($tipo == 2) {
                $comando_sql = 'update tb_conta 
                                   set saldo_conta = saldo_conta + ?
                                 where id_conta = ?';
            }
            
            $sql = $conexao->prepare($comando_sql);

            $sql->bindValue(1, $valor);
            $sql->bindValue(2, $id_conta);

            $sql->execute();
            $conexao->commit();

            return 1;
        } catch (Exception $ex) {
            $conexao->rollBack();
            echo $ex->getMessage();
            return -1;
        }
    }

    public function FiltrarMovimento($tipo, $data_inicial, $data_final)
    {

        if (trim($data_inicial) == '' || trim($data_final) == '') {
            return 0;
        }

        $conexao = parent::retornaConexao();
        $comando_sql = 'select tipo_movimento,
                               id_movimento,
                               tb_movimento.id_conta,
                               date_format(data_movimento, "%d/%m/%y") as data_movimento,
                               valor_movimento,
                               nome_categoria,
                               nome_empresa,
                               banco_conta,
                               numero_conta,
                               agencia_conta,
                               obs_movimento
                          from tb_movimento
                         inner join tb_categoria
                                  on tb_categoria.id_categoria = tb_movimento.id_categoria
                         inner join tb_empresa
                                  on tb_empresa.id_empresa = tb_movimento.id_empresa
                         inner join tb_conta
                                  on tb_conta.id_conta = tb_movimento.id_conta
                         where tb_movimento.id_usuario = ?
                           and tb_movimento.data_movimento between ? and ?';

        if ($tipo != 0) {
            $comando_sql = $comando_sql . ' and tipo_movimento = ?';
        }

        $sql = new PDOStatement();
        $sql = $conexao->prepare($comando_sql);

        $sql->bindValue(1, UtilDAO::CodigoLogado());
        $sql->bindValue(2, $data_inicial);
        $sql->bindValue(3, $data_final);

        if ($tipo != 0) {
            $sql->bindValue(4, $tipo);
        }

        $sql->setFetchMode(PDO::FETCH_ASSOC);
        $sql->execute();

        return $sql->fetchAll();
    }

    public function TotalEntrada()
    {
        $conexao = parent::retornaConexao();
        $comando_sql =  'select sum(valor_movimento) as total
                           from tb_movimento
                          where tipo_movimento = 1 
                            and id_usuario = ?';

        $sql = new PDOStatement();
        $sql = $conexao->prepare($comando_sql);
        $sql->bindValue(1, UtilDAO::CodigoLogado());
        $sql->setFetchMode(PDO::FETCH_ASSOC);
        $sql->execute();
        return $sql->fetchAll();
    }

    public function TotalSaida()
    {
        $conexao = parent::retornaConexao();
        $comando_sql =  'select sum(valor_movimento) as total
                           from tb_movimento
                          where tipo_movimento = 2
                            and id_usuario = ?';

        $sql = new PDOStatement();
        $sql = $conexao->prepare($comando_sql);
        $sql->bindValue(1, UtilDAO::CodigoLogado());
        $sql->setFetchMode(PDO::FETCH_ASSOC);
        $sql->execute();
        return $sql->fetchAll();
    }

    public function FiltroInicial()
    {
        $conexao = parent::retornaConexao();
    }

    public function MostrarUltimosLancamentos()
    {
        $conexao = parent::retornaConexao();
        $comando_sql = 'select tipo_movimento,
                               id_movimento,
                               tb_movimento.id_conta,
                               date_format(data_movimento, "%d/%m/%y") as data_movimento,
                               valor_movimento,
                               nome_categoria,
                               nome_empresa,
                               banco_conta,
                               numero_conta,
                               agencia_conta,
                               obs_movimento
                          from tb_movimento
                         inner join tb_categoria
                                  on tb_categoria.id_categoria = tb_movimento.id_categoria
                         inner join tb_empresa
                                  on tb_empresa.id_empresa = tb_movimento.id_empresa
                         inner join tb_conta
                                  on tb_conta.id_conta = tb_movimento.id_conta
                         where tb_movimento.id_usuario = ?
                      order by tb_movimento.id_movimento DESC limit 10';


        $sql = new PDOStatement();
        $sql = $conexao->prepare($comando_sql);

        $sql->bindValue(1, UtilDAO::CodigoLogado());
        $sql->setFetchMode(PDO::FETCH_ASSOC);
        $sql->execute();

        return $sql->fetchAll();
    }
}
