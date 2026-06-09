<?php
require_once 'Conexao.php';
require_once 'Carrinho.php';

class CarrinhoDAO {
    private $conn;

    public function __construct() {
        $this->conn = Conexao::getConexao();
    }

    // Criar (adicionar item ao carrinho)
    public function adicionar(Carrinho $item) {
        $sql = "INSERT INTO carrinho (produto_id, nome, preco, quantidade, imagem) 
                VALUES (:produto_id, :nome, :preco, :quantidade, :imagem)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':produto_id', $item->getProdutoId());
        $stmt->bindParam(':nome', $item->getNome());
        $stmt->bindParam(':preco', $item->getPreco());
        $stmt->bindParam(':quantidade', $item->getQuantidade());
        $stmt->bindParam(':imagem', $item->getImagem());
        $stmt->execute();
    }

    // Ler (listar todos os itens do carrinho)
    public function listar() {
        $sql = "SELECT * FROM carrinho";
        $stmt = $this->conn->query($sql);
    
        $itens = [];
    
        while ($linha = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $carrinho = new Carrinho();
            $carrinho->setId($linha['id']);
            $carrinho->setProdutoId($linha['produto_id']);
            $carrinho->setNome($linha['nome']);
            $carrinho->setPreco($linha['preco']);
            $carrinho->setQuantidade($linha['quantidade']);
            $carrinho->setImagem($linha['imagem']);
    
            $itens[] = $carrinho;
        }
    
        return $itens;
    }
    
    // Atualizar quantidade
    public function atualizarQuantidade($id, $quantidade) {
        $sql = "UPDATE carrinho SET quantidade = :quantidade WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':quantidade', $quantidade);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
    }

    // Remover item
    public function remover($id) {
        $sql = "DELETE FROM carrinho WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
    }

    // Limpar carrinho (remover todos)
    public function limpar() {
        $sql = "DELETE FROM carrinho";
        $this->conn->exec($sql);
    }

    public function adicionarComCliente(Carrinho $carrinho, $clienteId) {
        $sql = "INSERT INTO carrinho (produto_id, nome, preco, quantidade, imagem, cliente_id) 
                VALUES (:produto_id, :nome, :preco, :quantidade, :imagem, :cliente_id)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':produto_id', $carrinho->getProdutoId());
        $stmt->bindParam(':nome', $carrinho->getNome());
        $stmt->bindParam(':preco', $carrinho->getPreco());
        $stmt->bindParam(':quantidade', $carrinho->getQuantidade());
        $stmt->bindParam(':imagem', $carrinho->getImagem());
        $stmt->bindParam(':cliente_id', $clienteId);
        $stmt->execute();
    }

    public function listarPorCliente($clienteId) {
        $sql = "SELECT * FROM carrinho WHERE cliente_id = :cliente_id";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':cliente_id', $clienteId);
        $stmt->execute();
        $dados = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
        $itens = [];
        foreach ($dados as $linha) {
            $item = new Carrinho();
            $item->setId($linha['id']);
            $item->setProdutoId($linha['produto_id']);
            $item->setNome($linha['nome']);
            $item->setPreco($linha['preco']);
            $item->setQuantidade($linha['quantidade']);
            $item->setImagem($linha['imagem']);
            $item->setClienteId($linha['cliente_id']);
            $itens[] = $item;
        }
    
        return $itens;
    }

    public function buscarPorId($id) {
        $sql = "SELECT * FROM cliente WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
    
        $dados = $stmt->fetch(PDO::FETCH_ASSOC);
    
        $cliente = new Cliente();
        $cliente->setId($dados['id']);
        $cliente->setNome($dados['nome']);
    
        return $cliente;
    }
    
    public function buscarPorNome($nome) {
        $sql = "SELECT * FROM cliente WHERE nome = :nome";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':nome', $nome);
        $stmt->execute();
    
        $resultado = $stmt->fetch(PDO::FETCH_ASSOC);
    
        if ($resultado) {
            $cliente = new Cliente();
            $cliente->setId($resultado['id']);
            $cliente->setNome($resultado['nome']);
            return $cliente;
        }
    
        return null;
    }

    public function limparCarrinho($clienteId) {
        $sql = "DELETE FROM carrinho WHERE cliente_id = :cliente_id";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':cliente_id', $clienteId);
        $stmt->execute();
    }
    
}
?>
