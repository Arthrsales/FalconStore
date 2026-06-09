<?php
session_start();
require_once 'ClienteDAO.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $senha = $_POST['senha'] ?? '';

    if (empty($email) || empty($senha)) {
        header("Location: login.php?erro=vazio");
        exit;
    }

    $dao = new ClienteDAO();
    $cliente = $dao->buscarPorEmail($email);

    if ($cliente && password_verify($senha, $cliente['senha'])) {
        $_SESSION['cliente_id']    = $cliente['id'];
        $_SESSION['cliente_nome']  = $cliente['nome'];
        $_SESSION['cliente_email'] = $cliente['email'];
        header("Location: index.php");
        exit;
    } else {
        header("Location: login.php?erro=senha");
        exit;
    }
}

header("Location: login.php");
exit;
?>
