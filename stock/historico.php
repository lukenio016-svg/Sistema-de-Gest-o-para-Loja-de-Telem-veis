<?php
require_once '../config/database.php';
redirectIfNotLoggedIn();

$pdo = getConnection();

$movimentos = $pdo->query("
    SELECT sm.*, p.nome as produto_nome
    FROM stock_movimentos sm
    JOIN produtos p ON sm.produto_id = p.id
    ORDER BY sm.data_movimento DESC
")->fetchAll();

$titulo = 'Histórico de Stock';
require_once '../includes/header.php';
require_once '../includes/sidebar.php';
?>

<button class="toggle-sidebar"><i class="bi bi-list"></i></button>

<div class="main-content">
    <div class="page-header">
        <h2><i class="bi bi-clock-history"></i> Histórico de Stock</h2>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="../dashboard.php">Dashboard</a></li>
                <li class="breadcrumb-item active">Histórico</li>
            </ol>
        </nav>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table data-table table-hover">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Produto</th>
                            <th>Tipo</th>
                            <th>Quantidade</th>
                            <th>Motivo</th>
                            <th>Data</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($movimentos as $m): ?>
                        <tr>
                            <td><?= $m['id'] ?></td>
                            <td><?= $m['produto_nome'] ?></td>
                            <td>
                                <span class="badge bg-<?= $m['tipo'] == 'Entrada' ? 'success' : 'danger' ?>">
                                    <?= $m['tipo'] ?>
                                </span>
                            </td>
                            <td>
                                <span class="badge bg-<?= $m['tipo'] == 'Entrada' ? 'success' : 'danger' ?>">
                                    <?= $m['tipo'] == 'Entrada' ? '+' : '-' ?><?= $m['quantidade'] ?>
                                </span>
                            </td>
                            <td><?= $m['motivo'] ?></td>
                            <td><?= formatDateTime($m['data_movimento']) ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
