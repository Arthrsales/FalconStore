<?php
session_start();
require_once 'CarrinhoDAO.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'] ?? null;
    if ($id) {
        $dao = new CarrinhoDAO();
        $dao->remover($id);
    }
}
header("Location: ListarCarrinho.php");
exit;
?>
