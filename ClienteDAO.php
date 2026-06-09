<?php
require_once 'Conexao.php';
require_once 'Cliente.php';

class ClienteDAO {
    private $conn;

    public function __construct() {
        $conexao = new Conexao();
        $this->conn = $conexao->conectar();
    }

    public function cadastrar(Cliente $cliente) {
        $sql = "INSERT INTO cliente (nome, email, senha) VALUES (:nome, :email, :senha)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(':nome', $cliente->getNome());
        $stmt->bindValue(':email', $cliente->getEmail());
        $stmt->bindValue(':senha', password_hash($cliente->getSenha(), PASSWORD_DEFAULT));
        return $stmt->execute();
    }

    public function buscarPorEmail($email) {
        $sql = "SELECT * FROM cliente WHERE email = :email";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':email', $email);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function buscarPorId($id) {
        $sql = "SELECT * FROM cliente WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        $dados = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($dados) {
            $cliente = new Cliente();
            $cliente->setId($dados['id']);
            $cliente->setNome($dados['nome']);
            $cliente->setEmail($dados['email']);
            return $cliente;
        }
        return null;
    }

    public function emailExiste($email) {
        $sql = "SELECT COUNT(*) FROM cliente WHERE email = :email";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':email', $email);
        $stmt->execute();
        return $stmt->fetchColumn() > 0;
    }
}
?>
