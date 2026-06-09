<?php
session_start();
require_once 'ProdutoDAO.php';
require_once 'Carrinho.php';
require_once 'CarrinhoDAO.php';

header('Content-Type: application/json');

$clienteId = $_SESSION['cliente_id'] ?? null;

if (!$clienteId) {
    echo json_encode(['status' => 'redirect', 'url' => 'login.php']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['status' => 'error', 'msg' => 'Metodo invalido']);
    exit;
}

$produtoId = (int)($_POST['produto_id'] ?? 0);
if (!$produtoId) {
    echo json_encode(['status' => 'error', 'msg' => 'Produto invalido']);
    exit;
}

$dao = new ProdutoDAO();
$produto = $dao->buscarPorId($produtoId);

if (!$produto) {
    echo json_encode(['status' => 'error', 'msg' => 'Produto nao encontrado']);
    exit;
}

if ($produto->getEstoque() <= 0) {
    echo json_encode(['status' => 'error', 'msg' => 'Produto sem estoque']);
    exit;
}

$item = new Carrinho();
$item->setProdutoId($produto->getId());
$item->setNome($produto->getNome());
$item->setPreco($produto->getPreco());
$item->setQuantidade(1);
$item->setImagem($produto->getImagem());

$carrinhoDao = new CarrinhoDAO();
$carrinhoDao->adicionarComCliente($item, $clienteId);

echo json_encode(['status' => 'ok', 'nome' => $produto->getNome()]);
?>