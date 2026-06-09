<?php
if (session_status() === PHP_SESSION_NONE) session_start();
?>
<nav class="navbar navbar-expand-lg fixed-top">
    <div class="container-fluid px-3 px-lg-4">

        <!-- LOGO + SEARCH -->
        <div class="d-flex align-items-center gap-3">
            <a class="navbar-brand" href="index.php">
                <img src="imagem/gaviao.png" alt="Logo" class="brand-logo">
                Falcon Store
            </a>
            <form class="search-form d-none d-md-flex" action="index.php" method="GET">
                <input type="text" name="q" placeholder="Pesquisar jogos..."
                       value="<?= htmlspecialchars($_GET['q'] ?? '') ?>">
                <button type="submit">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="14" height="14">
                        <circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/>
                    </svg>
                </button>
            </form>
        </div>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav"
                style="border-color:rgba(255,255,255,0.2);padding:4px 8px;margin-left:auto;">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNav">
            <div class="d-flex align-items-lg-center gap-2 ms-auto mt-2 mt-lg-0">

                <?php if (isset($_SESSION['cliente_id'])): ?>

                    <!-- Favoritos -->
                    <a href="favoritos.php" class="nav-icon-btn" title="Favoritos">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="18" height="18">
                            <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/>
                        </svg>
                    </a>

                    <!-- Carrinho -->
                    <a href="ListarCarrinho.php" class="nav-icon-btn nav-icon-cart" title="Carrinho">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="18" height="18">
                            <circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/>
                            <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/>
                        </svg>
                    </a>

                    <!-- User Dropdown (esquerda do nome) -->
                    <div class="dropdown user-dropdown">
                        <button class="btn dropdown-toggle user-btn" type="button" data-bs-toggle="dropdown">
                            <span class="user-avatar"><?= strtoupper(substr($_SESSION['cliente_nome'], 0, 1)) ?></span>
                            <span class="user-name-text"><?= htmlspecialchars(explode(' ', $_SESSION['cliente_nome'])[0]) ?></span>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li class="dropdown-header-item">
                                <span><?= htmlspecialchars($_SESSION['cliente_nome']) ?></span>
                                <small><?= htmlspecialchars($_SESSION['cliente_email'] ?? '') ?></small>
                            </li>
                            <li><hr class="dropdown-divider" style="border-color:rgba(255,255,255,0.08)"></li>
                            <li>
                                <a class="dropdown-item" href="biblioteca.php">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="15" height="15"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
                                    Biblioteca de Jogos
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="conta.php">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="15" height="15"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                                    Conta
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="configuracoes.php">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="15" height="15"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83-2.83l.06-.06A1.65 1.65 0 0 0 4.68 15a1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 2.83-2.83l.06.06A1.65 1.65 0 0 0 9 4.68a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 2.83l-.06.06A1.65 1.65 0 0 0 19.4 9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg>
                                    Configuracoes
                                </a>
                            </li>
                            <li><hr class="dropdown-divider" style="border-color:rgba(255,255,255,0.08)"></li>
                            <li>
                                <a class="dropdown-item dropdown-item-danger" href="logout.php">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="15" height="15"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                                    Sair da conta
                                </a>
                            </li>
                        </ul>
                    </div>

                <?php else: ?>
                    <a href="login.php" class="btn-nav-outline">Entrar</a>
                    <a href="cadastro.php" class="btn-nav-solid">Criar conta</a>
                <?php endif; ?>

            </div>
        </div>
    </div>
</nav>
