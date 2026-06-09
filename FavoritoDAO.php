<?php
require_once 'Conexao.php';
require_once 'Produto.php';

class FavoritoDAO {
    private $conn;

    public function __construct() {
        $this->conn = Conexao::getConexao();
    }

    public function adicionar($clienteId, $produtoId) {
        $sql = "INSERT IGNORE INTO favorito (cliente_id, produto_id) VALUES (:c, :p)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':c', $clienteId);
        $stmt->bindParam(':p', $produtoId);
        $stmt->execute();
    }

    public function remover($clienteId, $produtoId) {
        $sql = "DELETE FROM favorito WHERE cliente_id = :c AND produto_id = :p";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':c', $clienteId);
        $stmt->bindParam(':p', $produtoId);
        $stmt->execute();
    }

    public function isFavorito($clienteId, $produtoId) {
        $sql = "SELECT COUNT(*) FROM favorito WHERE cliente_id = :c AND produto_id = :p";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':c', $clienteId);
        $stmt->bindParam(':p', $produtoId);
        $stmt->execute();
        return $stmt->fetchColumn() > 0;
    }

    public function listarPorCliente($clienteId) {
        $sql = "SELECT p.* FROM produto p 
                INNER JOIN favorito f ON f.produto_id = p.id 
                WHERE f.cliente_id = :c AND p.ativo = 1
                ORDER BY f.criado_em DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':c', $clienteId);
        $stmt->execute();
        $result = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $p = new Produto();
            $p->setId($row['id']);
            $p->setNome($row['nome']);
            $p->setDescricao($row['descricao']);
            $p->setPreco($row['preco']);
            $p->setPrecoOriginal($row['preco_original']);
            $p->setImagem($row['imagem']);
            $result[] = $p;
        }
        return $result;
    }

    public function contarPorCliente($clienteId) {
        $sql = "SELECT COUNT(*) FROM favorito WHERE cliente_id = :c";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':c', $clienteId);
        $stmt->execute();
        return (int)$stmt->fetchColumn();
    }
}
?>
