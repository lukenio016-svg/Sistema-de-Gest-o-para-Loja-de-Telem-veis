<div class="sidebar">
    <div class="sidebar-brand">
        <i class="bi bi-phone"></i>
        <span>BGL Solutions</span>
    </div>
    <hr class="sidebar-divider">
    <nav class="sidebar-nav">
        <a href="dashboard.php" class="sidebar-link <?= basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : '' ?>">
            <i class="bi bi-house-door"></i> Dashboard
        </a>
        <a href="clientes/listar.php" class="sidebar-link <?= str_contains($_SERVER['PHP_SELF'], 'clientes') ? 'active' : '' ?>">
            <i class="bi bi-people"></i> Clientes
        </a>
        <a href="produtos/listar.php" class="sidebar-link <?= str_contains($_SERVER['PHP_SELF'], 'produtos') ? 'active' : '' ?>">
            <i class="bi bi-phone"></i> Produtos
        </a>
        <a href="reparacoes/listar.php" class="sidebar-link <?= str_contains($_SERVER['PHP_SELF'], 'reparacoes') ? 'active' : '' ?>">
            <i class="bi bi-tools"></i> Reparações
        </a>
        <a href="vendas/nova.php" class="sidebar-link <?= str_contains($_SERVER['PHP_SELF'], 'vendas') ? 'active' : '' ?>">
            <i class="bi bi-cart"></i> Vendas
        </a>
        <a href="stock/entradas.php" class="sidebar-link <?= str_contains($_SERVER['PHP_SELF'], 'stock') ? 'active' : '' ?>">
            <i class="bi bi-box"></i> Stock
        </a>
        <a href="relatorios/index.php" class="sidebar-link <?= str_contains($_SERVER['PHP_SELF'], 'relatorios') ? 'active' : '' ?>">
            <i class="bi bi-bar-chart"></i> Relatórios
        </a>
        <a href="definicoes/index.php" class="sidebar-link <?= str_contains($_SERVER['PHP_SELF'], 'definicoes') ? 'active' : '' ?>">
            <i class="bi bi-gear"></i> Definições
        </a>
    </nav>
    <hr class="sidebar-divider">
    <div class="sidebar-footer">
        <div class="user-info">
            <i class="bi bi-person-circle"></i>
            <span><?= $_SESSION['usuario_nome'] ?></span>
        </div>
        <a href="../logout.php" class="btn btn-outline-light btn-sm w-100 mt-2">
            <i class="bi bi-box-arrow-right"></i> Sair
        </a>
    </div>
</div>
