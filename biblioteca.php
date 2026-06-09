<?php
session_start();
if (!isset($_SESSION['cliente_id'])) {
    header("Location: login.php");
    exit;
}
require_once 'BibliotecaDAO.php';

$dao = new BibliotecaDAO();
$jogos = $dao->listarPorCliente($_SESSION['cliente_id']);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Rajdhani:wght@400;500;600;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <title>Minha Biblioteca - Falcon Store</title>
    <style>
        .lib-card {
            background: #16161a;
            border: 1px solid rgba(255,255,255,.06);
            border-radius: 12px;
            overflow: hidden;
            transition: transform .25s, box-shadow .25s, border-color .25s;
            height: 100%;
            display: flex;
            flex-direction: column;
        }
        .lib-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 14px 36px rgba(0,0,0,.5);
            border-color: rgba(234,179,8,.2);
        }
        .lib-card-img {
            width: 100%;
            aspect-ratio: 3/4;
            object-fit: cover;
            display: block;
        }
        .lib-card-body {
            padding: 14px 16px 16px;
            flex: 1;
            display: flex;
            flex-direction: column;
            gap: 8px;
        }
        .lib-card-title {
            font-family: 'Rajdhani', sans-serif;
            font-size: 1rem;
            font-weight: 700;
            color: #f0f0f0;
            margin: 0;
        }
        .lib-card-desc {
            font-size: .8rem;
            color: #666;
            line-height: 1.4;
            flex: 1;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        .lib-date {
            font-size: .72rem;
            color: #444;
        }
        .btn-instalar {
            background: linear-gradient(135deg, rgba(234,179,8,.15), rgba(234,179,8,.08));
            border: 1px solid rgba(234,179,8,.35);
            color: #eab308;
            border-radius: 7px;
            padding: 8px 16px;
            font-size: .82rem;
            font-weight: 600;
            cursor: pointer;
            transition: all .2s;
            width: 100%;
            font-family: 'Inter', sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            margin-top: auto;
            text-decoration: none;
        }
        .btn-instalar:hover {
            background: #eab308;
            color: #0d0d10;
        }
        .btn-instalar svg { width:14px; height:14px; flex-shrink:0; }
        .empty-lib {
            background: #16161a;
            border: 1px solid rgba(255,255,255,.07);
            border-radius: 14px;
            padding: 64px 32px;
            text-align: center;
        }
        .empty-lib h4 { font-family:'Rajdhani',sans-serif; color:#555; font-size:1.3rem; margin-bottom:8px; }
        .empty-lib p { color:#444; font-size:.875rem; }
    </style>
</head>
<body>
<?php include 'navbar.php'; ?>

<div class="container py-5">
    <div class="d-flex align-items-center gap-3 mb-4">
        <div>
            <h1 style="font-family:'Rajdhani',sans-serif;font-size:2rem;font-weight:700;color:#f0f0f0;margin:0;">Minha Biblioteca</h1>
            <p style="color:#555;font-size:.875rem;margin:4px 0 0;">
                <?= count($jogos) ?> <?= count($jogos) === 1 ? 'jogo' : 'jogos' ?> na sua coleção
            </p>
        </div>
    </div>

    <?php if (count($jogos) > 0): ?>
    <div class="row row-cols-2 row-cols-sm-3 row-cols-md-4 g-3">
        <?php foreach ($jogos as $entry):
            $p = $entry['produto'];
            $data = date('d/m/Y', strtotime($entry['comprado_em']));
        ?>
        <div class="col">
            <div class="lib-card">
                <img src="<?= htmlspecialchars($p->getImagem()) ?>" alt="<?= htmlspecialchars($p->getNome()) ?>" class="lib-card-img">
                <div class="lib-card-body">
                    <h5 class="lib-card-title"><?= htmlspecialchars($p->getNome()) ?></h5>
                    <p class="lib-card-desc"><?= htmlspecialchars($p->getDescricao() ?? '') ?></p>
                    <span class="lib-date">Comprado em <?= $data ?></span>
                    <a href="#" class="btn-instalar" onclick="simularInstall(this, event)">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                            <polyline points="7 10 12 15 17 10"/>
                            <line x1="12" y1="15" x2="12" y2="3"/>
                        </svg>
                        Instalar
                    </a>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <?php else: ?>
    <div class="empty-lib">
        <h4>Sua biblioteca esta vazia</h4>
        <p>Compre jogos na loja para vê-los aqui.</p>
        <a href="index.php" style="color:#eab308;text-decoration:none;font-size:.875rem;margin-top:16px;display:inline-block;">Ir para a loja</a>
    </div>
    <?php endif; ?>
</div>

<?php include 'footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/js/bootstrap.bundle.min.js"></script>
<script>
function simularInstall(btn, e) {
    e.preventDefault();
    btn.innerHTML = `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="14" height="14" class="spin"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg> Instalando...`;
    btn.style.pointerEvents = 'none';
    setTimeout(() => {
        btn.innerHTML = `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" width="14" height="14"><polyline points="20 6 9 17 4 12"/></svg> Instalado`;
        btn.style.background = 'rgba(74,222,128,0.12)';
        btn.style.borderColor = 'rgba(74,222,128,0.35)';
        btn.style.color = '#4ade80';
    }, 2000);
}
</script>
<style>
@keyframes spin { to { transform: rotate(360deg); } }
.spin { animation: spin 1s linear infinite; }
</style>
</body>
</html>
