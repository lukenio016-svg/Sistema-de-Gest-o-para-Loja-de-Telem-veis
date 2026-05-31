<?php
require_once '../config/database.php';
redirectIfNotLoggedIn();

$pdo = getConnection();

$vendas = $pdo->query("
    SELECT v.*, c.nome as cliente_nome
    FROM vendas v
    LEFT JOIN clientes c ON v.cliente_id = c.id
    ORDER BY v.data_venda DESC
")->fetchAll();

$titulo = 'Vendas';
require_once '../includes/header.php';
require_once '../includes/sidebar.php';
?>

<button class="toggle-sidebar"><i class="bi bi-list"></i></button>

<div class="main-content">
    <div class="page-header d-flex justify-content-between align-items-center">
        <div>
            <h2><i class="bi bi-cart"></i> Vendas</h2>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="../dashboard.php">Dashboard</a></li>
                    <li class="breadcrumb-item active">Vendas</li>
                </ol>
            </nav>
        </div>
        <a href="nova.php" class="btn btn-danger"><i class="bi bi-plus-lg"></i> Nova Venda</a>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table data-table table-hover">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Cliente</th>
                            <th>Total</th>
                            <th>Data</th>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($vendas as $v): ?>
                        <tr>
                            <td><strong>#<?= $v['id'] ?></strong></td>
                            <td><?= $v['cliente_nome'] ?? 'Cliente Ocasional' ?></td>
                            <td><?= formatMoney($v['total']) ?></td>
                            <td><?= formatDateTime($v['data_venda']) ?></td>
                            <td>
                                <a href="recibo.php?venda_id=<?= $v['id'] ?>" class="btn btn-sm btn-primary"><i class="bi bi-receipt"></i></a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
