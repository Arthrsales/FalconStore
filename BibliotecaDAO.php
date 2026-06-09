<?php
require_once 'Conexao.php';
require_once 'Produto.php';

class BibliotecaDAO {
    private $conn;

    public function __construct() {
        $this->conn = Conexao::getConexao();
    }

    public function adicionar($clienteId, $produtoId) {
        $sql = "INSERT IGNORE INTO biblioteca (cliente_id, produto_id) VALUES (:c, :p)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':c', $clienteId);
        $stmt->bindParam(':p', $produtoId);
        $stmt->execute();
    }

    public function listarPorCliente($clienteId) {
        $sql = "SELECT p.*, b.comprado_em FROM produto p
                INNER JOIN biblioteca b ON b.produto_id = p.id
                WHERE b.cliente_id = :c
                ORDER BY b.comprado_em DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':c', $clienteId);
        $stmt->execute();
        $result = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $row['comprado_em_fmt'] = $row['comprado_em'];
            $p = new Produto();
            $p->setId($row['id']);
            $p->setNome($row['nome']);
            $p->setDescricao($row['descricao']);
            $p->setPreco($row['preco']);
            $p->setImagem($row['imagem']);
            $result[] = ['produto' => $p, 'comprado_em' => $row['comprado_em']];
        }
        return $result;
    }
}
?>
