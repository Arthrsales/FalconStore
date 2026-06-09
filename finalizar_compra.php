<?php
session_start();
if (!isset($_SESSION['cliente_id'])) { header("Location: login.php"); exit; }

require_once 'CarrinhoDAO.php';
require_once 'ClienteDAO.php';
require_once 'BibliotecaDAO.php';

$clienteId   = $_SESSION['cliente_id'];
$carrinhoDao = new CarrinhoDAO();
$clienteDao  = new ClienteDAO();
$bibDao      = new BibliotecaDAO();

$cliente = $clienteDao->buscarPorId($clienteId);
$itens   = $carrinhoDao->listarPorCliente($clienteId);

$total = 0;
foreach ($itens as $i) {
    $total += $i->getPreco() * $i->getQuantidade();
    $bibDao->adicionar($clienteId, $i->getProdutoId());
}

$carrinhoDao->limparCarrinho($clienteId);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Rajdhani:wght@400;500;600;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="finalizacao.css">
    <title>Compra Confirmada - Falcon Store</title>
    <style>
        .confirm-wrap { max-width:600px; margin:60px auto; padding:0 16px 80px; }
        .confirm-card { background:#16161a; border:1px solid rgba(255,255,255,.07); border-radius:16px; padding:40px 36px; text-align:center; }
        .confirm-anim { width:80px; height:80px; background:rgba(74,222,128,.1); border:2px solid rgba(74,222,128,.3); border-radius:50%; display:flex; align-items:center; justify-content:center; margin:0 auto 24px; animation:pop .5s cubic-bezier(.34,1.56,.64,1); }
        @keyframes pop { from { transform:scale(0); opacity:0; } to { transform:scale(1); opacity:1; } }
        .confirm-anim svg { width:36px; height:36px; }
        .confirm-title { font-family:'Rajdhani',sans-serif; font-size:2rem; font-weight:700; color:#4ade80; margin-bottom:6px; }
        .confirm-sub { color:#666; font-size:.95rem; margin-bottom:28px; }
        .pedido-id { display:inline-block; background:rgba(255,255,255,.05); border:1px solid rgba(255,255,255,.08); border-radius:6px; padding:6px 14px; font-size:.78rem; color:#555; letter-spacing:.5px; margin-bottom:28px; font-family:'Rajdhani',sans-serif; }
        .item-lista { list-style:none; padding:0; margin:0 0 24px; text-align:left; }
        .item-lista li { display:flex; justify-content:space-between; align-items:center; padding:10px 14px; background:#1e1e24; border:1px solid rgba(255,255,255,.06); border-radius:8px; margin-bottom:8px; font-size:.875rem; color:#bbb; }
        .item-preco { background:rgba(234,179,8,.12); color:#eab308; border-radius:4px; padding:2px 10px; font-weight:600; font-size:.82rem; }
        .total-line { display:flex; justify-content:space-between; padding:14px 0; border-top:1px solid rgba(255,255,255,.07); margin-bottom:28px; }
        .total-line span:first-child { color:#888; font-size:.875rem; }
        .total-line span:last-child { font-family:'Rajdhani',sans-serif; font-size:1.4rem; font-weight:700; color:#eab308; }
        .actions { display:flex; gap:12px; justify-content:center; flex-wrap:wrap; }
        .btn-lib { background:#eab308; border:none; color:#0d0d10; border-radius:8px; padding:11px 24px; font-family:'Rajdhani',sans-serif; font-size:.95rem; font-weight:700; text-transform:uppercase; letter-spacing:.5px; text-decoration:none; transition:background .2s; }
        .btn-lib:hover { background:#ca8a04; color:#0d0d10; }
        .btn-loja { background:transparent; border:1px solid rgba(255,255,255,.15); color:#ccc; border-radius:8px; padding:11px 24px; font-family:'Rajdhani',sans-serif; font-size:.95rem; font-weight:700; text-transform:uppercase; letter-spacing:.5px; text-decoration:none; transition:all .2s; }
        .btn-loja:hover { border-color:rgba(255,255,255,.3); color:#fff; }
    </style>
</head>
<body>
<?php include 'navbar.php'; ?>

<div class="confirm-wrap">
    <div class="confirm-card">
        <div class="confirm-anim">
            <svg viewBox="0 0 24 24" fill="none" stroke="#4ade80" stroke-width="2.5">
                <polyline points="20 6 9 17 4 12"/>
            </svg>
        </div>

        <h1 class="confirm-title">Compra Confirmada!</h1>
        <p class="confirm-sub">
            Obrigado, <strong style="color:#f0f0f0;"><?= htmlspecialchars($cliente->getNome()) ?></strong>!
            Seu pedido foi processado com sucesso.
        </p>

        <div class="pedido-id">PEDIDO #<?= strtoupper(substr(md5($clienteId . time()), 0, 8)) ?></div>

        <p style="font-size:.72rem;text-transform:uppercase;letter-spacing:.5px;color:#444;margin-bottom:10px;font-weight:600;text-align:left;">Itens adquiridos</p>

        <ul class="item-lista">
            <?php foreach ($itens as $item): ?>
            <li>
                <span><?= htmlspecialchars($item->getNome()) ?></span>
                <span class="item-preco">R$ <?= number_format($item->getPreco(), 2, ',', '.') ?></span>
            </li>
            <?php endforeach; ?>
        </ul>

        <div class="total-line">
            <span>Total pago</span>
            <span>R$ <?= number_format($total, 2, ',', '.') ?></span>
        </div>

        <div class="actions">
            <a href="biblioteca.php" class="btn-lib">Ver Minha Biblioteca</a>
            <a href="index.php" class="btn-loja">Continuar Comprando</a>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
