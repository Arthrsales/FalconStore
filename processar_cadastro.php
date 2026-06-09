<?php
session_start();
require_once 'ClienteDAO.php';
require_once 'Cliente.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $senha = $_POST['senha'] ?? '';
    $confirmar = $_POST['confirmar_senha'] ?? '';

    if (empty($nome) || empty($email) || empty($senha) || empty($confirmar)) {
        header("Location: cadastro.php?erro=vazio");
        exit;
    }

    if (strlen($senha) < 6) {
        header("Location: cadastro.php?erro=senha_curta");
        exit;
    }

    if ($senha !== $confirmar) {
        header("Location: cadastro.php?erro=senhas");
        exit;
    }

    $dao = new ClienteDAO();

    if ($dao->emailExiste($email)) {
        header("Location: cadastro.php?erro=email_existe");
        exit;
    }

    $cliente = new Cliente();
    $cliente->setNome($nome);
    $cliente->setEmail($email);
    $cliente->setSenha($senha);

    if ($dao->cadastrar($cliente)) {
        header("Location: login.php?cadastrado=1");
        exit;
    } else {
        header("Location: cadastro.php?erro=geral");
        exit;
    }
}

header("Location: cadastro.php");
exit;
?>
