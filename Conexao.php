<?php
class Conexao {
    private $host = 'localhost';
    private $dbname = 'falconstorev3';
    private $username = 'root';
    private $password = '';
    private $conn;

    public function conectar() {
        $this->conn = null;
        try {
            $this->conn = new PDO("mysql:host={$this->host};dbname={$this->dbname}",
                                  $this->username,
                                  $this->password);
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            // Silencia o echo para não corromper respostas JSON
            error_log("Erro de conexao: " . $e->getMessage());
        }

        return $this->conn;
    }
    public static function getConexao() {
        $conexao = new Conexao();
        return $conexao->conectar();
    }
}
?>
