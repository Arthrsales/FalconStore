<?php
session_start();
require_once 'Carrinho.php';
require_once 'CarrinhoDAO.php';

$clienteId = $_SESSION['cliente_id'] ?? null;
$dao = new CarrinhoDAO();
$itens = $dao->listarPorCliente($clienteId);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Rajdhani:wght@400;500;600;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="listarcarrinho.css">
    <title>Carrinho - Falcon Store</title>
</head>
<body>
<?php include 'navbar.php'; ?>

<div class="container py-5">
    <h1 style="font-family:'Rajdhani',sans-serif;font-size:1.8rem;font-weight:700;color:#f0f0f0;margin-bottom:6px;">Carrinho de Compras</h1>
    <p style="color:#555;font-size:.875rem;margin-bottom:32px;">
        <?= count($itens) ?> <?= count($itens) === 1 ? 'item' : 'itens' ?> no carrinho
    </p>

    <div class="row g-4">
        <div class="col-lg-8">
            <?php if (count($itens) > 0): ?>
            <table class="cart-table">
                <thead>
                    <tr>
                        <th></th>
                        <th>Produto</th>
                        <th>Preco</th>
                        <th>Qtd</th>
                        <th>Total</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $totalGeral = 0;
                    foreach ($itens as $item):
                        $subtotal = $item->getPreco() * $item->getQuantidade();
                        $totalGeral += $subtotal;
                    ?>
                    <tr>
                        <td data-label="Imagem">
                            <img src="<?= htmlspecialchars($item->getImagem()) ?>" alt="<?= htmlspecialchars($item->getNome()) ?>">
                        </td>
                        <td data-label="Produto" style="font-weight:500;color:#e0e0e0;"><?= htmlspecialchars($item->getNome()) ?></td>
                        <td data-label="Preco" class="price-text">R$ <?= number_format($item->getPreco(), 2, ',', '.') ?></td>
                        <td data-label="Quantidade" style="color:#888;"><?= $item->getQuantidade() ?></td>
                        <td data-label="Total" class="price-text">R$ <?= number_format($subtotal, 2, ',', '.') ?></td>
                        <td data-label="Remover">
                            <form action="Remover.php" method="POST">
                                <input type="hidden" name="id" value="<?= $item->getId() ?>">
                                <button class="btn-remove" type="submit">Remover</button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <?php else: ?>
            <div class="empty-cart">
                <h4>Seu carrinho esta vazio</h4>
                <p>Adicione jogos para continuar comprando.</p>
                <a href="index.php" style="color:#eab308;text-decoration:none;font-size:.875rem;margin-top:12px;display:inline-block;">Ver jogos disponíveis</a>
            </div>
            <?php endif; ?>
            <a href="index.php" class="btn-back">Continuar comprando</a>
        </div>

        <div class="col-lg-4">
            <div class="summary-card">
                <div class="summary-title">Resumo do Pedido</div>
                <div class="summary-row">
                    <span>Subtotal</span>
                    <span>R$ <?= number_format($totalGeral ?? 0, 2, ',', '.') ?></span>
                </div>
                <div class="summary-row">
                    <span>Desconto</span>
                    <span style="color:#4ade80;">R$ 0,00</span>
                </div>
                <div class="summary-row total">
                    <span>Total</span>
                    <span>R$ <?= number_format($totalGeral ?? 0, 2, ',', '.') ?></span>
                </div>
                <?php if (count($itens) > 0): ?>
                    <a href="pagamento.php" class="btn-checkout">Finalizar Compra</a>
                <?php else: ?>
                    <button class="btn-checkout" disabled style="opacity:.4;cursor:not-allowed;">Finalizar Compra</button>
                <?php endif; ?>
                <p style="text-align:center;font-size:.72rem;color:#3a3a40;margin-top:12px;display:flex;align-items:center;justify-content:center;gap:5px;">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="11" height="11"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                    Compra segura e protegida
                </p>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
