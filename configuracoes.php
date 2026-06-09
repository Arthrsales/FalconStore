<?php
session_start();
if (!isset($_SESSION['cliente_id'])) { header("Location: login.php"); exit; }
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Rajdhani:wght@400;500;600;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <title>Configuracoes - Falcon Store</title>
    <style>
        .cfg-wrap { max-width: 680px; margin: 0 auto; padding: 40px 16px 80px; }
        .cfg-card { background: #16161a; border: 1px solid rgba(255,255,255,.07); border-radius: 14px; padding: 28px; margin-bottom: 20px; }
        .cfg-card-title { font-family:'Rajdhani',sans-serif; font-size:1rem; font-weight:700; color:#f0f0f0; text-transform:uppercase; letter-spacing:.5px; margin-bottom:20px; padding-bottom:14px; border-bottom:1px solid rgba(255,255,255,.07); display:flex; align-items:center; gap:8px; }
        .cfg-card-title svg { width:16px; height:16px; color:#eab308; }
        .toggle-row { display:flex; justify-content:space-between; align-items:center; padding:12px 0; border-bottom:1px solid rgba(255,255,255,.05); }
        .toggle-row:last-child { border:none; padding-bottom:0; }
        .toggle-info h6 { font-size:.9rem; font-weight:500; color:#ddd; margin:0 0 2px; }
        .toggle-info p  { font-size:.78rem; color:#555; margin:0; }
        .toggle-switch { position:relative; width:42px; height:24px; flex-shrink:0; }
        .toggle-switch input { opacity:0; width:0; height:0; }
        .toggle-track { position:absolute; inset:0; background:#2a2a30; border-radius:12px; cursor:pointer; transition:background .25s; border:1px solid rgba(255,255,255,.08); }
        .toggle-track::before { content:''; position:absolute; height:16px; width:16px; left:3px; bottom:3px; background:#888; border-radius:50%; transition:all .25s; }
        input:checked + .toggle-track { background:rgba(234,179,8,.25); border-color:rgba(234,179,8,.4); }
        input:checked + .toggle-track::before { transform:translateX(18px); background:#eab308; }
        .select-field { background:#1a1a1f; border:1px solid rgba(255,255,255,.1); border-radius:7px; color:#ddd; font-size:.875rem; padding:8px 12px; outline:none; font-family:'Inter',sans-serif; cursor:pointer; }
        .select-field:focus { border-color:rgba(234,179,8,.4); }
        .select-field option { background:#1a1a1f; }
        .btn-save { background:#eab308; border:none; color:#0d0d10; border-radius:7px; padding:9px 20px; font-family:'Rajdhani',sans-serif; font-size:.9rem; font-weight:700; text-transform:uppercase; letter-spacing:.5px; cursor:pointer; transition:background .2s; margin-top:8px; }
        .btn-save:hover { background:#ca8a04; }
    </style>
</head>
<body>
<?php include 'navbar.php'; ?>

<div class="cfg-wrap">
    <div class="mb-4">
        <h1 style="font-family:'Rajdhani',sans-serif;font-size:2rem;font-weight:700;color:#f0f0f0;margin:0;">Configuracoes</h1>
        <p style="color:#555;font-size:.875rem;margin:4px 0 0;">Personalize sua experiencia na Falcon Store</p>
    </div>

    <!-- Notificações -->
    <div class="cfg-card">
        <div class="cfg-card-title">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
            Notificacoes
        </div>
        <div class="toggle-row">
            <div class="toggle-info">
                <h6>Ofertas e promocoes</h6>
                <p>Receba alertas quando jogos na sua wishlist entrarem em oferta</p>
            </div>
            <label class="toggle-switch"><input type="checkbox" checked><span class="toggle-track"></span></label>
        </div>
        <div class="toggle-row">
            <div class="toggle-info">
                <h6>Novos lancamentos</h6>
                <p>Seja notificado sobre jogos novos e pre-vendas</p>
            </div>
            <label class="toggle-switch"><input type="checkbox" checked><span class="toggle-track"></span></label>
        </div>
        <div class="toggle-row">
            <div class="toggle-info">
                <h6>E-mails de marketing</h6>
                <p>Newsletters e comunicados gerais da Falcon Store</p>
            </div>
            <label class="toggle-switch"><input type="checkbox"><span class="toggle-track"></span></label>
        </div>
        <div class="toggle-row">
            <div class="toggle-info">
                <h6>Atualizacoes de jogos</h6>
                <p>Notificacoes quando jogos da sua biblioteca receberem updates</p>
            </div>
            <label class="toggle-switch"><input type="checkbox" checked><span class="toggle-track"></span></label>
        </div>
    </div>

    <!-- Privacidade -->
    <div class="cfg-card">
        <div class="cfg-card-title">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
            Privacidade
        </div>
        <div class="toggle-row">
            <div class="toggle-info">
                <h6>Perfil publico</h6>
                <p>Outros usuarios podem ver sua biblioteca e atividade</p>
            </div>
            <label class="toggle-switch"><input type="checkbox"><span class="toggle-track"></span></label>
        </div>
        <div class="toggle-row">
            <div class="toggle-info">
                <h6>Historico de atividade</h6>
                <p>Salvar historico de jogos visitados e buscas realizadas</p>
            </div>
            <label class="toggle-switch"><input type="checkbox" checked><span class="toggle-track"></span></label>
        </div>
        <div class="toggle-row">
            <div class="toggle-info">
                <h6>Cookies de desempenho</h6>
                <p>Permitir coleta de dados anonimos para melhorar a plataforma</p>
            </div>
            <label class="toggle-switch"><input type="checkbox" checked><span class="toggle-track"></span></label>
        </div>
    </div>

    <!-- Preferências -->
    <div class="cfg-card">
        <div class="cfg-card-title">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83-2.83l.06-.06A1.65 1.65 0 0 0 4.68 15a1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 2.83-2.83l.06.06A1.65 1.65 0 0 0 9 4.68a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 2.83l-.06.06A1.65 1.65 0 0 0 19.4 9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg>
            Preferencias
        </div>
        <div class="toggle-row">
            <div class="toggle-info">
                <h6>Idioma</h6>
                <p>Idioma de exibicao da plataforma</p>
            </div>
            <select class="select-field">
                <option selected>Portugues (BR)</option>
                <option>English (US)</option>
                <option>Espanol</option>
            </select>
        </div>
        <div class="toggle-row">
            <div class="toggle-info">
                <h6>Moeda</h6>
                <p>Moeda usada para exibir precos</p>
            </div>
            <select class="select-field">
                <option selected>BRL - Real</option>
                <option>USD - Dolar</option>
                <option>EUR - Euro</option>
            </select>
        </div>
        <div class="toggle-row">
            <div class="toggle-info">
                <h6>Autoplay de trailers</h6>
                <p>Reproduzir trailers automaticamente ao passar o cursor</p>
            </div>
            <label class="toggle-switch"><input type="checkbox" checked><span class="toggle-track"></span></label>
        </div>
        <button class="btn-save" onclick="alert('Preferencias salvas!')">Salvar preferencias</button>
    </div>

    <!-- Sessões -->
    <div class="cfg-card">
        <div class="cfg-card-title">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="3" width="20" height="14" rx="2"/><path d="M8 21h8M12 17v4"/></svg>
            Sessoes Ativas
        </div>
        <div style="display:flex;justify-content:space-between;align-items:center;padding:10px 0;">
            <div>
                <p style="color:#ddd;font-size:.875rem;font-weight:500;margin:0 0 2px;">Este dispositivo</p>
                <p style="color:#555;font-size:.78rem;margin:0;">Sessao atual &mdash; Ativo agora</p>
            </div>
            <span style="background:rgba(74,222,128,.12);color:#4ade80;border:1px solid rgba(74,222,128,.3);border-radius:5px;padding:2px 10px;font-size:.72rem;font-weight:600;">Atual</span>
        </div>
        <button class="btn-save" style="background:transparent;border:1px solid rgba(239,68,68,.3);color:#f87171;margin-top:4px;"
                onclick="if(confirm('Encerrar todas as outras sessoes?')) alert('Sessoes encerradas.')">
            Encerrar outras sessoes
        </button>
    </div>
</div>

<?php include 'footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
