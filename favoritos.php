<?php
session_start();
if (!isset($_SESSION['cliente_id'])) { header("Location: login.php"); exit; }
require_once 'FavoritoDAO.php';

$dao   = new FavoritoDAO();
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
    <title>Favoritos - Falcon Store</title>
    <style>
        .fav-grid-card {
            background: #16161a;
            border: 1px solid rgba(255,255,255,.06);
            border-radius: 12px;
            overflow: hidden;
            transition: transform .25s, box-shadow .25s, border-color .25s;
            height: 100%;
            display: flex;
            flex-direction: column;
        }
        .fav-grid-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 14px 36px rgba(0,0,0,.5);
            border-color: rgba(248,113,113,.25);
        }
        .fav-grid-card img {
            width: 100%;
            aspect-ratio: 3/4;
            object-fit: cover;
            display: block;
            transition: transform .4s;
        }
        .fav-grid-card:hover img { transform: scale(1.04); }
        .fav-card-body {
            padding: 12px 14px 14px;
            flex: 1;
            display: flex;
            flex-direction: column;
            gap: 8px;
        }
        .fav-card-title { font-family:'Rajdhani',sans-serif; font-size:.95rem; font-weight:700; color:#f0f0f0; margin:0; }
        .fav-card-price { font-size:.85rem; color:#eab308; font-weight:600; margin:0; }
        .btn-rem-fav {
            background: rgba(248,113,113,.08);
            border: 1px solid rgba(248,113,113,.25);
            color: #f87171;
            border-radius: 7px;
            padding: 7px 14px;
            font-size: .8rem;
            font-weight: 600;
            cursor: pointer;
            transition: all .2s;
            width: 100%;
            font-family: 'Inter', sans-serif;
            margin-top: auto;
            display: flex; align-items: center; justify-content: center; gap: 6px;
        }
        .btn-rem-fav:hover { background: rgba(248,113,113,.16); border-color: rgba(248,113,113,.4); }
        .btn-rem-fav svg { width:13px; height:13px; flex-shrink:0; }
        .empty-favs {
            background: #16161a;
            border: 1px solid rgba(255,255,255,.07);
            border-radius: 14px;
            padding: 64px 32px;
            text-align: center;
        }
        .empty-favs h4 { font-family:'Rajdhani',sans-serif; color:#555; font-size:1.3rem; margin-bottom:8px; }
        .empty-favs p { color:#444; font-size:.875rem; }
    </style>
</head>
<body>
<?php include 'navbar.php'; ?>

<div class="container py-5">
    <div class="mb-4">
        <h1 style="font-family:'Rajdhani',sans-serif;font-size:2rem;font-weight:700;color:#f0f0f0;margin:0;">Lista de Favoritos</h1>
        <p style="color:#555;font-size:.875rem;margin:4px 0 0;">
            <?= count($jogos) ?> <?= count($jogos) === 1 ? 'jogo salvo' : 'jogos salvos' ?>
        </p>
    </div>

    <?php if (count($jogos) > 0): ?>
    <div class="row row-cols-2 row-cols-sm-3 row-cols-md-4 g-3">
        <?php foreach ($jogos as $p): ?>
        <div class="col" id="fav-col-<?= $p->getId() ?>">
            <div class="fav-grid-card">
                <div style="overflow:hidden;">
                    <img src="<?= htmlspecialchars($p->getImagem()) ?>" alt="<?= htmlspecialchars($p->getNome()) ?>">
                </div>
                <div class="fav-card-body">
                    <h5 class="fav-card-title"><?= htmlspecialchars($p->getNome()) ?></h5>
                    <p class="fav-card-price">R$ <?= number_format($p->getPreco(), 2, ',', '.') ?></p>
                    <button class="btn-rem-fav" onclick="removerFav(this, <?= $p->getId() ?>)">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <polyline points="3 6 5 6 21 6"/>
                            <path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/>
                            <path d="M10 11v6M14 11v6"/>
                        </svg>
                        Remover
                    </button>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <?php else: ?>
    <div class="empty-favs">
        <h4>Nenhum favorito ainda</h4>
        <p>Clique no icone de coração nos jogos para salvar aqui.</p>
        <a href="index.php" style="color:#eab308;text-decoration:none;font-size:.875rem;margin-top:16px;display:inline-block;">Explorar jogos</a>
    </div>
    <?php endif; ?>
</div>

<?php include 'footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/js/bootstrap.bundle.min.js"></script>
<script>
function removerFav(btn, id) {
    const fd = new FormData();
    fd.append('produto_id', id);
    fetch('toggle_favorito.php', { method:'POST', body:fd })
        .then(r => r.json())
        .then(data => {
            if (data.status === 'ok') {
                const col = document.getElementById('fav-col-' + id);
                col.style.transition = 'opacity .3s, transform .3s';
                col.style.opacity = '0';
                col.style.transform = 'scale(.92)';
                setTimeout(() => col.remove(), 300);
            }
        });
}
</script>
</body>
</html>
