<?php
require_once __DIR__ . "/../config/conexao.php";

class LocacoesRepository
{
    public function add($idUsuario, $idEquipamento, $quantidade, $dataInicio, $dataPrevistaDevolucao, $precoDiaContratado, $valorTotal, $localObra, $obsercacao, $status = "PENDENTE")
    {
        $pdo = Conexao::getInstancia();
        $sql = "INSERT INTO locacoes
            (id_usuario, id_equipamento, quantidade, data_inicio, data_prevista_devolucao,
	        preco_dia_contratado, valor_total, local_obra, observacao, status)
            VALUES(?,?,?,?,?,?,?,?,?,?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            $idUsuario,
            $idEquipamento,
            $quantidade,
            $dataInicio,
            $dataPrevistaDevolucao,
            $precoDiaContratado,
            $valorTotal,
            $localObra,
            $obsercacao,
            $status
        ]);
    }

    public function atualizarStatusAutomatico()
    {
        $pdo = Conexao::getInstancia();
        $sql = "UPDATE locacoes
            SET status = 'ATIVA'
            WHERE status = 'PENDENTE' AND data_inicio <= ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([date("Y-m-d")]);
        return $stmt->rowCount();
    }

    function locacoesPorMes()
    {
        $pdo = Conexao::getInstancia();
        $sql = "SELECT DATE_FORMAT(data_inicio, '%Y-%m') AS mes, COUNT(*) AS total
            FROM locacoes
            GROUP BY mes
            ORDER BY mes";
        $stmt = $pdo->query($sql);
        return $stmt->fetchAll();
    }

    function locacoesPorSituacao()
    {
        $pdo = Conexao::getInstancia();
        $sql = "SELECT status, COUNT(*) AS total
            FROM locacoes
            GROUP BY status
            ORDER BY total DESC";

        $stmt = $pdo->query($sql);
        return $stmt->fetchAll();
    }

    function locacoesPorCategoria()
    {
        $pdo = Conexao::getInstancia();
        $sql = "SELECT c.nome AS rotulo, COUNT(*) AS total
        FROM locacoes l
        JOIN equipamentos e ON e.id_equipamento = l.id_equipamento
        JOIN categorias c ON c.id_categoria = e.id_categoria
        GROUP BY c.id_categoria, c.nome";
        $stmt = $pdo->query($sql);

        return $stmt->fetchAll();
    }

    function faturamentoPorMes()
    {
        $pdo = Conexao::getInstancia();
        $sql = "SELECT DATE_FORMAT(data_inicio, '%Y-%m') AS rotulo, SUM(valor_total) AS total
        FROM locacoes
        GROUP BY rotulo ORDER BY rotulo";
        $stmt = $pdo->query($sql);
        return $stmt->fetchAll();
    }

    function situacaoLocacoesUsuario($idUsuario)
    {
        $pdo = Conexao::getInstancia();
        $sql = "SELECT status AS rotulo, COUNT(*) AS total
        FROM locacoes WHERE id_usuario = ?
        GROUP BY status";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$idUsuario]);
        return $stmt->fetchAll();
    }

    function gastoPorCategoria($idUsuario)
    {
        $pdo = Conexao::getInstancia();
        $sql = "SELECT c.nome AS rotulo, SUM(l.valor_total) AS total
        FROM locacoes l
        JOIN equipamentos e ON e.id_equipamento = l.id_equipamento
        JOIN categorias c ON c.id_categoria = e.id_categoria
        WHERE l.id_usuario = ?
        GROUP BY c.id_categoria, c.nome";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([$idUsuario]);
        return $stmt->fetchAll();
    }

    function gastosPorMes($idUsuario)
    {
        $pdo = Conexao::getInstancia();
        $sql = "SELECT DATE_FORMAT(data_inicio, '%Y-%m') AS mes, SUM(valor_total) AS total
            FROM locacoes
            WHERE id_usuario = ?
            GROUP BY mes
            ORDER BY mes";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$idUsuario]);
        return $stmt->fetchAll();
    }
    function locacoesPorMesUsuario($idUsuario)
    {
        $pdo = Conexao::getInstancia();
        $sql = "
        SELECT
            DATE_FORMAT(data_inicio, '%Y-%m') AS mes,
            COUNT(*) AS total
        FROM locacoes
        WHERE id_usuario = :idUsuario
        GROUP BY DATE_FORMAT(data_inicio, '%Y-%m')
        ORDER BY mes ASC
    ";

        $stmt = $pdo->prepare($sql);

        $stmt->bindValue(':idUsuario', $idUsuario);

        $stmt->execute();

        return $stmt->fetchAll();
    }

    public function gastosPorLocacaoUsuario($idUsuario)
    {
        $pdo = Conexao::getInstancia();
        $sql = "
        SELECT
            CONCAT('Locação #', id_locacao) AS rotulo,
            valor_total AS total
        FROM locacoes
        WHERE id_usuario = :idUsuario
        ORDER BY data_inicio DESC
        LIMIT 10
    ";

        $stmt = $pdo->prepare($sql);

        $stmt->bindValue(':idUsuario', $idUsuario);

        $stmt->execute();

        return $stmt->fetchAll();
    }

    public function listar($idUsuario = null)
    {
        $pdo = Conexao::getInstancia();
        $sql = "SELECT l.*, e.nome AS equipamento, u.nome AS cliente
            FROM locacoes l
            JOIN equipamentos e ON e.id_equipamento = l.id_equipamento
            JOIN usuarios u ON u.id_usuario = l.id_usuario";
        $parametros = [];

        if ($idUsuario !== null) {
            $sql .= " WHERE l.id_usuario = ?";
            $parametros[] = $idUsuario;
        }

        $stmt = $pdo->prepare($sql . " ORDER BY l.data_criacao DESC");
        $stmt->execute($parametros);
        return $stmt->fetchAll();
    }

    public function aprovar($idLocacao)
    {
        return $this->executar("UPDATE locacoes SET status = 'ATIVA'
            WHERE id_locacao = ? AND status = 'PENDENTE'", [$idLocacao]);
    }

    public function devolver($idLocacao)
    {
        return $this->executar("UPDATE locacoes SET status = 'DEVOLVIDA', data_devolucao = CURDATE()
            WHERE id_locacao = ? AND status = 'ATIVA'", [$idLocacao]);
    }

    public function cancelar($idLocacao)
    {
        return $this->executar("UPDATE locacoes SET status = 'CANCELADA'
            WHERE id_locacao = ? AND status = 'PENDENTE'", [$idLocacao]);
    }

    public function cancelarDoUsuario($idLocacao, $idUsuario)
    {
        return $this->executar("UPDATE locacoes SET status = 'CANCELADA'
            WHERE id_locacao = ? AND id_usuario = ? AND status = 'PENDENTE'", [$idLocacao, $idUsuario]);
    }

    private function executar($sql, $parametros)
    {
        $pdo = Conexao::getInstancia();
        $stmt = $pdo->prepare($sql);
        $stmt->execute($parametros);
        return $stmt->rowCount() > 0;
    }
}
