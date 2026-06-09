<?php
require_once 'Conexao.php';
require_once 'Produto.php';

class ProdutoDAO {
    private $conn;

    public function __construct() {
        $this->conn = Conexao::getConexao();
    }

    public function listarAtivos() {
        $sql = "SELECT * FROM produto WHERE ativo = 1 ORDER BY id ASC";
        $stmt = $this->conn->query($sql);
        $produtos = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $produtos[] = $this->mapear($row);
        }
        return $produtos;
    }

    public function buscarPorId($id) {
        $sql = "SELECT * FROM produto WHERE id = :id AND ativo = 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ? $this->mapear($row) : null;
    }

    private function mapear($row) {
        $p = new Produto();
        $p->setId($row['id']);
        $p->setNome($row['nome']);
        $p->setDescricao($row['descricao']);
        $p->setPreco($row['preco']);
        $p->setPrecoOriginal($row['preco_original']);
        $p->setEstoque($row['estoque']);
        $p->setImagem($row['imagem']);
        $p->setAtivo($row['ativo']);
        return $p;
    }
}
?>
