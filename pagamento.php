<?php
session_start();
if (!isset($_SESSION['cliente_id'])) { header("Location: login.php"); exit; }

require_once 'CarrinhoDAO.php';
require_once 'ClienteDAO.php';

$carrinhoDao = new CarrinhoDAO();
$clienteDao  = new ClienteDAO();

$itens   = $carrinhoDao->listarPorCliente($_SESSION['cliente_id']);
$cliente = $clienteDao->buscarPorId($_SESSION['cliente_id']);

if (count($itens) === 0) { header("Location: ListarCarrinho.php"); exit; }

$total = 0;
foreach ($itens as $i) $total += $i->getPreco() * $i->getQuantidade();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Rajdhani:wght@400;500;600;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <title>Pagamento - Falcon Store</title>
    <style>
        .pay-wrapper { max-width: 900px; margin: 0 auto; padding: 40px 16px 80px; }
        .pay-steps { display: flex; gap: 0; margin-bottom: 40px; }
        .pay-step { flex: 1; text-align: center; position: relative; }
        .pay-step::after { content:''; position:absolute; top:14px; left:50%; width:100%; height:2px; background:rgba(255,255,255,.08); }
        .pay-step:last-child::after { display:none; }
        .step-dot { width:28px; height:28px; border-radius:50%; border:2px solid rgba(255,255,255,.15); background:#0d0d10; display:flex; align-items:center; justify-content:center; margin:0 auto 6px; font-size:.75rem; font-weight:600; color:#555; position:relative; z-index:1; }
        .pay-step.active .step-dot { border-color:#eab308; color:#eab308; background:#0d0d10; }
        .pay-step.done .step-dot { border-color:#4ade80; background:rgba(74,222,128,.15); color:#4ade80; }
        .step-label { font-size:.72rem; color:#555; text-transform:uppercase; letter-spacing:.4px; }
        .pay-step.active .step-label { color:#eab308; }
        .pay-step.done .step-label { color:#4ade80; }

        .pay-card { background:#16161a; border:1px solid rgba(255,255,255,.07); border-radius:14px; padding:28px; margin-bottom:20px; }
        .pay-card-title { font-family:'Rajdhani',sans-serif; font-size:1.05rem; font-weight:700; color:#f0f0f0; text-transform:uppercase; letter-spacing:.5px; margin-bottom:20px; padding-bottom:14px; border-bottom:1px solid rgba(255,255,255,.07); }

        .method-option { display:flex; align-items:center; gap:12px; background:#1e1e24; border:1px solid rgba(255,255,255,.07); border-radius:8px; padding:14px 16px; margin-bottom:10px; cursor:pointer; transition:all .2s; }
        .method-option:hover { border-color:rgba(234,179,8,.3); }
        .method-option input[type=radio] { accent-color:#eab308; width:16px; height:16px; flex-shrink:0; }
        .method-option.selected { border-color:rgba(234,179,8,.5); background:rgba(234,179,8,.05); }
        .method-label { font-size:.9rem; color:#ddd; font-weight:500; flex:1; }
        .method-desc { font-size:.75rem; color:#555; }
        .method-icon { width:36px; height:36px; border-radius:8px; display:flex; align-items:center; justify-content:center; flex-shrink:0; }
        .method-icon svg { width:18px; height:18px; }

        .form-field { margin-bottom:14px; }
        .form-field label { display:block; font-size:.75rem; color:#888; font-weight:600; text-transform:uppercase; letter-spacing:.3px; margin-bottom:6px; }
        .form-field input, .form-field select {
            width:100%; background:#1a1a1f; border:1px solid rgba(255,255,255,.1); border-radius:7px;
            color:#f0f0f0; font-size:.9rem; padding:10px 14px; outline:none; font-family:'Inter',sans-serif;
            transition:border-color .2s;
        }
        .form-field input:focus, .form-field select:focus { border-color:rgba(234,179,8,.4); }
        .form-field input::placeholder { color:#444; }
        .form-field select option { background:#1a1a1f; }

        .order-item { display:flex; justify-content:space-between; align-items:center; padding:8px 0; border-bottom:1px solid rgba(255,255,255,.05); font-size:.875rem; color:#bbb; }
        .order-item:last-child { border:none; }
        .order-total { display:flex; justify-content:space-between; padding:14px 0 0; font-weight:600; }
        .order-total span:first-child { color:#888; font-size:.875rem; }
        .order-total span:last-child { color:#eab308; font-family:'Rajdhani',sans-serif; font-size:1.3rem; font-weight:700; }

        .btn-pagar { width:100%; background:#eab308; border:none; color:#0d0d10; border-radius:8px; padding:14px; font-family:'Rajdhani',sans-serif; font-size:1.05rem; font-weight:700; text-transform:uppercase; letter-spacing:.5px; cursor:pointer; transition:all .2s; margin-top:20px; }
        .btn-pagar:hover:not(:disabled) { background:#ca8a04; transform:translateY(-1px); }
        .btn-pagar:disabled { opacity:.5; cursor:not-allowed; transform:none; }

        /* Processing overlay */
        .pay-overlay { display:none; position:fixed; inset:0; background:rgba(0,0,0,.85); z-index:9999; flex-direction:column; align-items:center; justify-content:center; gap:24px; }
        .pay-overlay.show { display:flex; }
        .pay-spinner { width:64px; height:64px; border:3px solid rgba(234,179,8,.2); border-top-color:#eab308; border-radius:50%; animation:spin 1s linear infinite; }
        .pay-overlay-title { font-family:'Rajdhani',sans-serif; font-size:1.4rem; font-weight:700; color:#f0f0f0; }
        .pay-overlay-sub { font-size:.875rem; color:#666; }
        .pay-steps-list { display:flex; flex-direction:column; gap:8px; min-width:260px; }
        .pay-step-item { display:flex; align-items:center; gap:10px; font-size:.85rem; color:#666; transition:color .4s; }
        .pay-step-item.active { color:#f0f0f0; }
        .pay-step-item.done { color:#4ade80; }
        .pay-step-dot { width:8px; height:8px; border-radius:50%; background:rgba(255,255,255,.15); flex-shrink:0; transition:background .4s; }
        .pay-step-item.active .pay-step-dot { background:#eab308; }
        .pay-step-item.done .pay-step-dot { background:#4ade80; }
        @keyframes spin { to { transform:rotate(360deg); } }
    </style>
</head>
<body>
<?php include 'navbar.php'; ?>

<div class="pay-wrapper">

    <!-- Breadcrumb steps -->
    <div class="pay-steps mb-4">
        <div class="pay-step done">
            <div class="step-dot"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" width="14" height="14"><polyline points="20 6 9 17 4 12"/></svg></div>
            <div class="step-label">Carrinho</div>
        </div>
        <div class="pay-step active">
            <div class="step-dot">2</div>
            <div class="step-label">Pagamento</div>
        </div>
        <div class="pay-step">
            <div class="step-dot">3</div>
            <div class="step-label">Confirmacao</div>
        </div>
    </div>

    <div class="row g-4">
        <!-- Formulario -->
        <div class="col-lg-7">

            <!-- Metodo de pagamento -->
            <div class="pay-card">
                <div class="pay-card-title">Metodo de Pagamento</div>

                <label class="method-option selected" id="opt-card" onclick="selectMethod('card')">
                    <input type="radio" name="metodo" value="card" checked>
                    <div class="method-icon" style="background:rgba(234,179,8,.1);">
                        <svg viewBox="0 0 24 24" fill="none" stroke="#eab308" stroke-width="2">
                            <rect x="1" y="4" width="22" height="16" rx="2" ry="2"/>
                            <line x1="1" y1="10" x2="23" y2="10"/>
                        </svg>
                    </div>
                    <div>
                        <div class="method-label">Cartao de Credito / Debito</div>
                        <div class="method-desc">Visa, Mastercard, Elo e outros</div>
                    </div>
                </label>

                <label class="method-option" id="opt-pix" onclick="selectMethod('pix')">
                    <input type="radio" name="metodo" value="pix">
                    <div class="method-icon" style="background:rgba(74,222,128,.1);">
                        <svg viewBox="0 0 24 24" fill="none" stroke="#4ade80" stroke-width="2">
                            <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/>
                        </svg>
                    </div>
                    <div>
                        <div class="method-label">Pix</div>
                        <div class="method-desc">Aprovacao instantanea</div>
                    </div>
                </label>

                <label class="method-option" id="opt-boleto" onclick="selectMethod('boleto')">
                    <input type="radio" name="metodo" value="boleto">
                    <div class="method-icon" style="background:rgba(139,92,246,.1);">
                        <svg viewBox="0 0 24 24" fill="none" stroke="#a78bfa" stroke-width="2">
                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                            <polyline points="14 2 14 8 20 8"/>
                        </svg>
                    </div>
                    <div>
                        <div class="method-label">Boleto Bancario</div>
                        <div class="method-desc">Compensacao em 1-3 dias uteis</div>
                    </div>
                </label>
            </div>

            <!-- Dados do cartao -->
            <div class="pay-card" id="card-form">
                <div class="pay-card-title">Dados do Cartao</div>
                <div class="form-field">
                    <label>Numero do cartao</label>
                    <input type="text" placeholder="0000 0000 0000 0000" maxlength="19" oninput="maskCard(this)">
                </div>
                <div class="form-field">
                    <label>Nome no cartao</label>
                    <input type="text" placeholder="Como aparece no cartao" style="text-transform:uppercase;" oninput="this.value=this.value.toUpperCase()">
                </div>
                <div class="row g-3">
                    <div class="col-6">
                        <div class="form-field">
                            <label>Validade</label>
                            <input type="text" placeholder="MM/AA" maxlength="5" oninput="maskDate(this)">
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="form-field">
                            <label>CVV</label>
                            <input type="text" placeholder="000" maxlength="4">
                        </div>
                    </div>
                </div>
                <div class="form-field">
                    <label>Parcelamento</label>
                    <select>
                        <option>1x de R$ <?= number_format($total, 2, ',', '.') ?> (sem juros)</option>
                        <option>2x de R$ <?= number_format($total/2, 2, ',', '.') ?> (sem juros)</option>
                        <option>3x de R$ <?= number_format($total/3, 2, ',', '.') ?> (sem juros)</option>
                        <option>6x de R$ <?= number_format($total/6, 2, ',', '.') ?></option>
                        <option>12x de R$ <?= number_format($total/12, 2, ',', '.') ?></option>
                    </select>
                </div>
            </div>

        </div>

        <!-- Resumo do pedido -->
        <div class="col-lg-5">
            <div class="pay-card" style="position:sticky;top:90px;">
                <div class="pay-card-title">Resumo do Pedido</div>

                <?php foreach ($itens as $item): ?>
                <div class="order-item">
                    <span><?= htmlspecialchars($item->getNome()) ?></span>
                    <span style="color:#eab308;font-weight:600;">R$ <?= number_format($item->getPreco(), 2, ',', '.') ?></span>
                </div>
                <?php endforeach; ?>

                <div class="order-total">
                    <span>Total</span>
                    <span>R$ <?= number_format($total, 2, ',', '.') ?></span>
                </div>

                <button class="btn-pagar" onclick="processarPagamento()">
                    Pagar agora &mdash; R$ <?= number_format($total, 2, ',', '.') ?>
                </button>

                <p style="text-align:center;font-size:.72rem;color:#3a3a40;margin-top:12px;display:flex;align-items:center;justify-content:center;gap:5px;">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="12" height="12">
                        <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                        <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                    </svg>
                    Pagamento 100% seguro e criptografado
                </p>
            </div>
        </div>
    </div>
</div>

<!-- Processing overlay -->
<div class="pay-overlay" id="payOverlay">
    <div class="pay-spinner"></div>
    <div>
        <div class="pay-overlay-title" id="overlayTitle">Processando pagamento...</div>
        <div class="pay-overlay-sub" id="overlaySub">Aguarde, nao feche esta janela</div>
    </div>
    <div class="pay-steps-list">
        <div class="pay-step-item active" id="ps1"><div class="pay-step-dot"></div> Verificando dados</div>
        <div class="pay-step-item" id="ps2"><div class="pay-step-dot"></div> Conectando com o banco</div>
        <div class="pay-step-item" id="ps3"><div class="pay-step-dot"></div> Autorizando pagamento</div>
        <div class="pay-step-item" id="ps4"><div class="pay-step-dot"></div> Confirmando pedido</div>
    </div>
</div>

<?php include 'footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/js/bootstrap.bundle.min.js"></script>
<script>
function selectMethod(m) {
    ['card','pix','boleto'].forEach(x => document.getElementById('opt-'+x)?.classList.remove('selected'));
    document.getElementById('opt-'+m)?.classList.add('selected');
    document.getElementById('card-form').style.display = m === 'card' ? 'block' : 'none';
}

function maskCard(el) {
    let v = el.value.replace(/\D/g,'').substring(0,16);
    el.value = v.replace(/(.{4})/g,'$1 ').trim();
}
function maskDate(el) {
    let v = el.value.replace(/\D/g,'').substring(0,4);
    if (v.length >= 3) v = v.substring(0,2)+'/'+v.substring(2);
    el.value = v;
}

function processarPagamento() {
    const overlay = document.getElementById('payOverlay');
    overlay.classList.add('show');

    const steps = ['ps1','ps2','ps3','ps4'];
    const times = [1200, 2800, 5000, 6200];

    steps.forEach((id, i) => {
        setTimeout(() => {
            if (i > 0) { document.getElementById(steps[i-1]).classList.remove('active'); document.getElementById(steps[i-1]).classList.add('done'); }
            document.getElementById(id).classList.add('active');
        }, times[i]);
    });

    // Finalizar apos 6s
    setTimeout(() => {
        document.getElementById('ps4').classList.remove('active');
        document.getElementById('ps4').classList.add('done');
        document.getElementById('overlayTitle').textContent = 'Pagamento Aprovado!';
        document.getElementById('overlaySub').textContent = 'Redirecionando...';
        document.querySelector('.pay-spinner').style.borderTopColor = '#4ade80';
        setTimeout(() => { window.location.href = 'finalizar_compra.php'; }, 1200);
    }, 6800);
}
</script>
</body>
</html>
