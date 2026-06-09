<?php
session_start();
require_once 'FavoritoDAO.php';

header('Content-Type: application/json');

$clienteId = $_SESSION['cliente_id'] ?? null;
if (!$clienteId) {
    echo json_encode(['status' => 'redirect']);
    exit;
}

$produtoId = (int)($_POST['produto_id'] ?? 0);
if (!$produtoId) {
    echo json_encode(['status' => 'error']);
    exit;
}

$dao = new FavoritoDAO();
if ($dao->isFavorito($clienteId, $produtoId)) {
    $dao->remover($clienteId, $produtoId);
    echo json_encode(['status' => 'ok', 'acao' => 'removido']);
} else {
    $dao->adicionar($clienteId, $produtoId);
    echo json_encode(['status' => 'ok', 'acao' => 'adicionado']);
}
