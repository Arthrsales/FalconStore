<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Falcon Store - Entrar</title>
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
            <h1>Sua biblioteca<br>de jogos <span class="accent">definitiva.</span></h1>
            <p>Acesse sua conta para continuar comprando os melhores títulos.</p>
        </div>
        <div class="auth-bg-overlay"></div>
    </div>

    <div class="auth-right">
        <div class="auth-box">

            <div class="auth-tabs">
                <a href="login.php" class="auth-tab active">Entrar</a>
                <a href="cadastro.php" class="auth-tab">Cadastrar</a>
            </div>

            <?php if (isset($_GET['erro'])): ?>
                <div class="alert-custom alert-error">
                    <?php
                    $erros = [
                        'senha' => 'E-mail ou senha incorretos.',
                        'vazio' => 'Preencha todos os campos.',
                    ];
                    echo $erros[$_GET['erro']] ?? 'Erro ao fazer login.';
                    ?>
                </div>
            <?php endif; ?>

            <?php if (isset($_GET['cadastrado'])): ?>
                <div class="alert-custom alert-success">
                    Conta criada com sucesso! Faca o login.
                </div>
            <?php endif; ?>

            <form action="processar_login.php" method="POST" class="auth-form">
                <div class="field-group">
                    <label for="email">E-mail</label>
                    <input type="email" id="email" name="email" placeholder="seu@email.com" required>
                </div>
                <div class="field-group">
                    <label for="senha">Senha</label>
                    <input type="password" id="senha" name="senha" placeholder="••••••••" required>
                </div>
                <button type="submit" class="btn-primary-custom">Entrar na conta</button>
            </form>

            <p class="auth-footer-text">Nao tem uma conta? <a href="cadastro.php">Cadastre-se gratuitamente</a></p>

        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
