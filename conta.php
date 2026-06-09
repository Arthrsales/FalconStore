<?php
session_start();
if (!isset($_SESSION['cliente_id'])) { header("Location: login.php"); exit; }
require_once 'ClienteDAO.php';

$dao     = new ClienteDAO();
$cliente = $dao->buscarPorId($_SESSION['cliente_id']);

$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['acao'])) {
    if ($_POST['acao'] === 'nome') {
        $novoNome = trim($_POST['nome'] ?? '');
        if (strlen($novoNome) >= 2) {
            // Aqui faria UPDATE no banco — estrutura preparada
            $_SESSION['cliente_nome'] = $novoNome;
            $msg = 'Nome atualizado com sucesso.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Rajdhani:wght@400;500;600;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <title>Minha Conta - Falcon Store</title>
    <style>
        .account-wrap { max-width: 680px; margin: 0 auto; padding: 40px 16px 80px; }
        .account-card { background: #16161a; border: 1px solid rgba(255,255,255,.07); border-radius: 14px; padding: 28px; margin-bottom: 20px; }
        .account-card-title { font-family:'Rajdhani',sans-serif; font-size:1rem; font-weight:700; color:#f0f0f0; text-transform:uppercase; letter-spacing:.5px; margin-bottom:20px; padding-bottom:14px; border-bottom:1px solid rgba(255,255,255,.07); display:flex; align-items:center; gap:8px; }
        .account-card-title svg { width:16px; height:16px; color:#eab308; }
        .field-group { margin-bottom:16px; }
        .field-group label { display:block; font-size:.75rem; color:#888; font-weight:600; text-transform:uppercase; letter-spacing:.3px; margin-bottom:6px; }
        .field-group input { width:100%; background:#1a1a1f; border:1px solid rgba(255,255,255,.1); border-radius:7px; color:#f0f0f0; font-size:.9rem; padding:10px 14px; outline:none; font-family:'Inter',sans-serif; transition:border-color .2s; }
        .field-group input:focus { border-color:rgba(234,179,8,.4); }
        .field-group input[readonly] { color:#555; cursor:not-allowed; }
        .btn-save { background:#eab308; border:none; color:#0d0d10; border-radius:7px; padding:9px 20px; font-family:'Rajdhani',sans-serif; font-size:.9rem; font-weight:700; text-transform:uppercase; letter-spacing:.5px; cursor:pointer; transition:background .2s; }
        .btn-save:hover { background:#ca8a04; }
        .avatar-circle { width:72px; height:72px; background:linear-gradient(135deg,#eab308,#ca8a04); border-radius:50%; display:flex; align-items:center; justify-content:center; font-family:'Rajdhani',sans-serif; font-size:2rem; font-weight:700; color:#0d0d10; margin-bottom:16px; }
        .alert-ok { background:rgba(74,222,128,.1); border:1px solid rgba(74,222,128,.3); color:#4ade80; border-radius:7px; padding:10px 14px; font-size:.875rem; margin-bottom:16px; }
        .danger-zone { border-color: rgba(239,68,68,.2) !important; }
        .danger-zone .account-card-title { color:#f87171; }
        .btn-danger { background:transparent; border:1px solid rgba(239,68,68,.3); color:#f87171; border-radius:7px; padding:9px 20px; font-family:'Rajdhani',sans-serif; font-size:.9rem; font-weight:700; text-transform:uppercase; letter-spacing:.5px; cursor:pointer; transition:all .2s; }
        .btn-danger:hover { background:rgba(239,68,68,.1); border-color:rgba(239,68,68,.5); }
    </style>
</head>
<body>
<?php include 'navbar.php'; ?>

<div class="account-wrap">
    <div class="mb-4">
        <h1 style="font-family:'Rajdhani',sans-serif;font-size:2rem;font-weight:700;color:#f0f0f0;margin:0;">Minha Conta</h1>
        <p style="color:#555;font-size:.875rem;margin:4px 0 0;">Gerencie suas informacoes pessoais</p>
    </div>

    <?php if ($msg): ?>
        <div class="alert-ok"><?= htmlspecialchars($msg) ?></div>
    <?php endif; ?>

    <!-- Avatar + info -->
    <div class="account-card">
        <div class="account-card-title">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
            Perfil
        </div>
        <div class="avatar-circle"><?= strtoupper(substr($cliente->getNome(), 0, 1)) ?></div>

        <form method="POST">
            <input type="hidden" name="acao" value="nome">
            <div class="field-group">
                <label>Nome</label>
                <input type="text" name="nome" value="<?= htmlspecialchars($cliente->getNome()) ?>" required>
            </div>
            <div class="field-group">
                <label>E-mail</label>
                <input type="email" value="<?= htmlspecialchars($_SESSION['cliente_email'] ?? '') ?>" readonly>
            </div>
            <button type="submit" class="btn-save">Salvar alteracoes</button>
        </form>
    </div>

    <!-- Segurança -->
    <div class="account-card">
        <div class="account-card-title">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
            Seguranca
        </div>
        <div class="field-group">
            <label>Nova senha</label>
            <input type="password" placeholder="Minimo 6 caracteres">
        </div>
        <div class="field-group">
            <label>Confirmar nova senha</label>
            <input type="password" placeholder="Repita a senha">
        </div>
        <button class="btn-save">Alterar senha</button>
    </div>

    <!-- Zona de perigo -->
    <div class="account-card danger-zone">
        <div class="account-card-title">
            <svg viewBox="0 0 24 24" fill="none" stroke="#f87171" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
            Zona de Perigo
        </div>
        <p style="color:#666;font-size:.875rem;margin-bottom:16px;">
            Ao excluir sua conta, todos os dados serao removidos permanentemente e nao poderao ser recuperados.
        </p>
        <button class="btn-danger" onclick="confirm('Tem certeza? Esta acao e irreversivel.') && alert('Funcionalidade em desenvolvimento.')">
            Excluir minha conta
        </button>
    </div>
</div>

<?php include 'footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
