<?php
session_start();
require_once 'ProdutoDAO.php';

$produtoDAO = new ProdutoDAO();
$produtos = $produtoDAO->listarAtivos();

// IDs de favoritos do cliente logado
$favIds = [];
if (isset($_SESSION['cliente_id'])) {
    require_once 'FavoritoDAO.php';
    $favDAO = new FavoritoDAO();
    foreach ($produtos as $p) {
        if ($favDAO->isFavorito($_SESSION['cliente_id'], $p->getId())) {
            $favIds[] = $p->getId();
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
    <title>Falcon Store</title>
</head>
<body>

<?php include 'navbar.php'; ?>

<!-- CAROUSEL -->
<div class="container-fluid px-0 mt-0" style="padding-top:0;">
    <div class="text-center py-3">
        <h2 class="section-title" style="font-size:clamp(1.2rem,2.5vw,1.7rem);display:inline-block;">Top Jogos da Semana</h2>
    </div>

    <div id="demo" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#demo" data-bs-slide-to="0" class="active"></button>
            <button type="button" data-bs-target="#demo" data-bs-slide-to="1"></button>
            <button type="button" data-bs-target="#demo" data-bs-slide-to="2"></button>
        </div>
        <div class="carousel-inner">
            <div class="carousel-item active">
                <img src="imagem/gta-6.jpg" alt="GTA VI" class="d-block w-100">
                <div class="carousel-caption"><h3>Grand Theft Auto VI</h3><p>Roube carros, quebre regras e conquiste a cidade do seu jeito.</p></div>
            </div>
            <div class="carousel-item">
                <img src="imagem/cyberpunkhd.png" alt="Cyberpunk 2077" class="d-block w-100">
                <div class="carousel-caption"><h3>Cyberpunk 2077</h3><p>Num futuro onde tudo e conectado, sua unica chance de liberdade e hackear o sistema.</p></div>
            </div>
            <div class="carousel-item">
                <img src="imagem/f1.png" alt="F1" class="d-block w-100">
                <div class="carousel-caption"><h3>Formula 1</h3><p>A linha de chegada e so o comeco. Sinta a velocidade onde cada segundo vale tudo.</p></div>
            </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#demo" data-bs-slide="prev"><span class="carousel-control-prev-icon"></span></button>
        <button class="carousel-control-next" type="button" data-bs-target="#demo" data-bs-slide="next"><span class="carousel-control-next-icon"></span></button>
    </div>
</div>

<!-- PRODUTOS -->
<div class="container mt-5">
    <h2 class="section-title mb-4">Jogos em Destaque</h2>
    <div class="row row-cols-2 row-cols-sm-3 row-cols-md-4 g-3">
        <?php foreach ($produtos as $p):
            $isFav = in_array($p->getId(), $favIds);
        ?>
        <div class="col">
            <div class="game-card">
                <div class="game-card-img-wrap">
                    <img src="<?= htmlspecialchars($p->getImagem()) ?>" alt="<?= htmlspecialchars($p->getNome()) ?>">
                    <!-- Fav button -->
                    <button class="fav-btn <?= $isFav ? 'active' : '' ?>"
                            data-id="<?= $p->getId() ?>"
                            onclick="toggleFav(this)"
                            title="<?= $isFav ? 'Remover dos favoritos' : 'Adicionar aos favoritos' ?>">
                        <svg viewBox="0 0 24 24" fill="<?= $isFav ? '#f87171' : 'none' ?>" stroke="currentColor" stroke-width="2">
                            <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/>
                        </svg>
                    </button>
                </div>
                <div class="game-card-body">
                    <h5 class="game-card-title"><?= htmlspecialchars($p->getNome()) ?></h5>
                    <?php if ($p->getDescricao()): ?>
                        <p class="game-card-desc"><?= htmlspecialchars($p->getDescricao()) ?></p>
                    <?php endif; ?>
                    <p class="game-card-price">
                        <?php if ($p->getPrecoOriginal()): ?>
                            De: <s>R$ <?= number_format($p->getPrecoOriginal(), 2, ',', '.') ?></s><br>
                        <?php endif; ?>
                        Por: <strong>R$ <?= number_format($p->getPreco(), 2, ',', '.') ?></strong>
                    </p>
                    <button class="game-card-btn"
                            data-id="<?= $p->getId() ?>"
                            onclick="addCarrinho(this)">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/>
                            <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/>
                        </svg>
                        Adicionar ao Carrinho
                    </button>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<!-- PRE-VENDA -->
<div class="container mt-5">
    <h2 class="section-title mb-4">Pre-Venda</h2>
    <div class="row g-4">
        <div class="col-md-6">
            <div class="featured-card">
                <div style="overflow:hidden;"><img src="imagem/barbie2.jpeg" alt="Barbie"></div>
                <div class="featured-card-body">
                    <div><span class="featured-badge">Pre-Venda</span></div>
                    <h5>Barbie Dreamhouse Adventures</h5>
                    <p class="featured-desc">Entre num mundo cheio de estilo, moda, festas e diversao com a Barbie e sua turma!</p>
                    <div class="featured-price">R$ 199,90</div>
                    <a href="#" class="btn-reserve">Reservar agora</a>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="featured-card">
                <div style="overflow:hidden;"><img src="imagem/assassins.jpg" alt="Assassins Creed"></div>
                <div class="featured-card-body">
                    <div><span class="featured-badge">Pre-Venda</span></div>
                    <h5>Assassin's Creed Mirage</h5>
                    <p class="featured-desc">As origens da irmandade com parkour agil, furtividade tensa e uma Bagda viva e vibrante.</p>
                    <div class="featured-price">R$ 359,90</div>
                    <a href="#" class="btn-reserve">Reservar agora</a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- PROMO CARDS -->
<div class="container mt-5 mb-5">
    <h2 class="section-title mb-4">Explore Mais</h2>
    <div class="row g-4">
        <div class="col-md-4">
            <div class="promo-card">
                <div class="promo-icon" style="background:rgba(234,179,8,.12);border:1px solid rgba(234,179,8,.25);">
                    <svg viewBox="0 0 24 24" fill="none" stroke="#eab308" stroke-width="2">
                        <polyline points="23 6 13.5 15.5 8.5 10.5 1 18"/>
                        <polyline points="17 6 23 6 23 12"/>
                    </svg>
                </div>
                <h4>Ofertas e Promocoes</h4>
                <p>Jogos com desconto de ate 90%. Aproveite as melhores promocoes por tempo limitado antes que acabem.</p>
                <a href="#" class="btn-navegar">Navegar</a>
            </div>
        </div>
        <div class="col-md-4">
            <div class="promo-card">
                <div class="promo-icon" style="background:rgba(74,222,128,.1);border:1px solid rgba(74,222,128,.25);">
                    <svg viewBox="0 0 24 24" fill="none" stroke="#4ade80" stroke-width="2">
                        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                    </svg>
                </div>
                <h4>Jogos Gratis</h4>
                <p>Uma selecao curada de jogos gratuitos de alta qualidade. Sem compromisso, baixe e jogue agora.</p>
                <a href="#" class="btn-navegar">Navegar</a>
            </div>
        </div>
        <div class="col-md-4">
            <div class="promo-card">
                <div class="promo-icon" style="background:rgba(139,92,246,.12);border:1px solid rgba(139,92,246,.25);">
                    <svg viewBox="0 0 24 24" fill="none" stroke="#a78bfa" stroke-width="2">
                        <rect x="5" y="2" width="14" height="20" rx="2" ry="2"/>
                        <line x1="12" y1="18" x2="12.01" y2="18"/>
                    </svg>
                </div>
                <h4>Aplicativos</h4>
                <p>Ferramentas, utilitarios e aplicativos para complementar sua experiencia de jogo no PC e mobile.</p>
                <a href="#" class="btn-navegar">Navegar</a>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>

<!-- TOAST -->
<div class="falcon-toast" id="cartToast">
    <div class="falcon-toast-icon" id="toastIcon"></div>
    <div id="toastMsg">Adicionado ao carrinho</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/js/bootstrap.bundle.min.js"></script>
<script>
const toast = document.getElementById('cartToast');
const toastMsg = document.getElementById('toastMsg');
const toastIcon = document.getElementById('toastIcon');
let toastTimer;

function showToast(msg, type) {
    toastMsg.textContent = msg;
    if (type === 'loading') {
        toastIcon.style.background = 'rgba(234,179,8,.12)';
        toastIcon.style.border = '1px solid rgba(234,179,8,.3)';
        toastIcon.innerHTML = `<svg viewBox="0 0 24 24" fill="none" stroke="#eab308" stroke-width="2" style="animation:btn-spin .7s linear infinite"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg>`;
    } else if (type === 'ok') {
        toastIcon.style.background = 'rgba(74,222,128,.1)';
        toastIcon.style.border = '1px solid rgba(74,222,128,.3)';
        toastIcon.innerHTML = `<svg viewBox="0 0 24 24" fill="none" stroke="#4ade80" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>`;
    } else {
        toastIcon.style.background = 'rgba(239,68,68,.1)';
        toastIcon.style.border = '1px solid rgba(239,68,68,.3)';
        toastIcon.innerHTML = `<svg viewBox="0 0 24 24" fill="none" stroke="#f87171" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>`;
    }
    toast.classList.add('show');
    clearTimeout(toastTimer);
}

function hideToast() {
    toast.classList.remove('show');
}

function addCarrinho(btn) {
    const id = btn.dataset.id;

    // Estado: carregando
    const original = btn.innerHTML;
    btn.disabled = true;
    btn.classList.add('loading');
    btn.innerHTML = `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="btn-spin"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg> Adicionando...`;
    showToast('Adicionando ao carrinho...', 'loading');

    const fd = new FormData();
    fd.append('produto_id', id);

    setTimeout(() => {
        fetch('adicionar_ao_carrinho.php', { method: 'POST', body: fd })
            .then(r => r.text())
            .then(text => {
                let data;
                try {
                    // Extrai o JSON mesmo se houver texto extra antes/depois
                    const match = text.match(/\{.*\}/s);
                    data = match ? JSON.parse(match[0]) : null;
                } catch(e) {
                    data = null;
                }

                if (!data) {
                    btn.disabled = false;
                    btn.classList.remove('loading');
                    btn.innerHTML = original;
                    showToast('Erro ao processar resposta', 'error');
                    toastTimer = setTimeout(hideToast, 3500);
                    return;
                }

                if (data.status === 'redirect') {
                    window.location.href = data.url;
                    return;
                }
                if (data.status === 'ok') {
                    btn.classList.remove('loading');
                    btn.classList.add('done');
                    btn.innerHTML = `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg> Adicionado!`;
                    showToast(data.nome + ' adicionado ao carrinho', 'ok');
                    toastTimer = setTimeout(hideToast, 3500);
                    setTimeout(() => {
                        btn.disabled = false;
                        btn.classList.remove('done');
                        btn.innerHTML = original;
                    }, 3000);
                } else {
                    btn.disabled = false;
                    btn.classList.remove('loading');
                    btn.innerHTML = original;
                    showToast(data.msg || 'Erro ao adicionar', 'error');
                    toastTimer = setTimeout(hideToast, 3500);
                }
            })
            .catch(() => {
                btn.disabled = false;
                btn.classList.remove('loading');
                btn.innerHTML = original;
                showToast('Erro de conexao', 'error');
                toastTimer = setTimeout(hideToast, 3500);
            });
    }, 2000); // 2s de delay para feedback visual
}

function toggleFav(btn) {
    const id = btn.dataset.id;
    const fd = new FormData();
    fd.append('produto_id', id);

    fetch('toggle_favorito.php', { method: 'POST', body: fd })
        .then(r => r.json())
        .then(data => {
            if (data.status === 'redirect') { window.location.href = 'login.php'; return; }
            if (data.status === 'ok') {
                const svg = btn.querySelector('svg');
                if (data.acao === 'adicionado') {
                    btn.classList.add('active');
                    svg.setAttribute('fill', '#f87171');
                } else {
                    btn.classList.remove('active');
                    svg.setAttribute('fill', 'none');
                }
            }
        });
}
</script>
<style>
@keyframes btn-spin { to { transform: rotate(360deg); } }
.btn-spin { animation: btn-spin .7s linear infinite; }
</style>
</body>
</html>
