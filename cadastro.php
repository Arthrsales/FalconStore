<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Falcon Store - Criar Conta</title>
    <link href="https://fonts.googleapis.com/css2?family=Rajdhani:wght@400;500;600;700&family=Inter:wght@300;400;500&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="auth.css">
</head>
<body>

<div class="auth-wrapper">

    <div class="auth-left">
        <div class="auth-brand">
            <a href="index.php" class="brand-link">
                <img src="imagem/gaviao.png" alt="Logo" class="brand-logo">
                <span class="brand-name">Falcon Store</span>
            </a>
        </div>
        <div class="auth-tagline">
            <h1>Comece sua<br>jornada <span class="accent">agora.</span></h1>
            <p>Crie sua conta e tenha acesso aos melhores jogos com os melhores precos.</p>
        </div>
        <div class="auth-bg-overlay"></div>
    </div>

    <div class="auth-right">
        <div class="auth-box">

            <div class="auth-tabs">
                <a href="login.php" class="auth-tab">Entrar</a>
                <a href="cadastro.php" class="auth-tab active">Cadastrar</a>
            </div>

            <?php if (isset($_GET['erro'])): ?>
                <div class="alert-custom alert-error">
                    <?php
                    $erros = [
                        'email_existe' => 'Este e-mail ja esta cadastrado.',
                        'senhas' => 'As senhas nao coincidem.',
                        'vazio' => 'Preencha todos os campos.',
                        'senha_curta' => 'A senha deve ter pelo menos 6 caracteres.',
                    ];
                    echo $erros[$_GET['erro']] ?? 'Erro ao criar conta.';
                    ?>
                </div>
            <?php endif; ?>

            <form action="processar_cadastro.php" method="POST" class="auth-form">
                <div class="field-group">
                    <label for="nome">Nome completo</label>
                    <input type="text" id="nome" name="nome" placeholder="Seu nome" required>
                </div>
                <div class="field-group">
                    <label for="email">E-mail</label>
                    <input type="email" id="email" name="email" placeholder="seu@email.com" required>
                </div>
                <div class="field-group">
                    <label for="senha">Senha</label>
                    <input type="password" id="senha" name="senha" placeholder="Minimo 6 caracteres" required>
                </div>
                <div class="field-group">
                    <label for="confirmar_senha">Confirmar senha</label>
                    <input type="password" id="confirmar_senha" name="confirmar_senha" placeholder="Repita a senha" required>
                </div>
                <button type="submit" class="btn-primary-custom">Criar conta</button>
            </form>

            <p class="auth-footer-text">Ja tem uma conta? <a href="login.php">Faca o login</a></p>

        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
