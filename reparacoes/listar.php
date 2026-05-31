<?php
require_once '../config/database.php';
redirectIfNotLoggedIn();

$pdo = getConnection();

$reparacoes = $pdo->query("
    SELECT r.*, c.nome as cliente_nome
    FROM reparacoes r
    JOIN clientes c ON r.cliente_id = c.id
    ORDER BY r.created_at DESC
")->fetchAll();

$titulo = 'Reparações';
require_once '../includes/header.php';
require_once '../includes/sidebar.php';
?>

<button class="toggle-sidebar"><i class="bi bi-list"></i></button>

<div class="main-content">
    <div class="page-header d-flex justify-content-between align-items-center">
        <div>
            <h2><i class="bi bi-tools"></i> Reparações</h2>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="../dashboard.php">Dashboard</a></li>
                    <li class="breadcrumb-item active">Reparações</li>
                </ol>
            </nav>
        </div>
        <a href="cadastrar.php" class="btn btn-danger"><i class="bi bi-plus-lg"></i> Nova Reparação</a>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table data-table table-hover">
                    <thead>
                        <tr>
                            <th>Código</th>
                            <th>Cliente</th>
                            <th>Modelo</th>
                            <th>Problema</th>
                            <th>Valor</th>
                            <th>Entrada</th>
                            <th>Status</th>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($reparacoes as $r): ?>
                        <tr>
                            <td><strong><?= $r['codigo'] ?></strong></td>
                            <td><?= $r['cliente_nome'] ?></td>
                            <td><?= $r['modelo_telefone'] ?></td>
                            <td><?= mb_strimwidth($r['problema_relatado'], 0, 40, '...') ?></td>
                            <td><?= formatMoney($r['valor']) ?></td>
                            <td><?= formatDate($r['data_entrada']) ?></td>
                            <td>
                                <span class="badge badge-status bg-<?php
                                    echo match($r['status']) {
                                        'Recebido' => 'warning',
                                        'Em Reparação' => 'info',
                                        'Concluído' => 'success',
                                        'Entregue' => 'secondary',
                                        default => 'primary'
                                    };
                                ?>"><?= $r['status'] ?></span>
                            </td>
                            <td>
                                <a href="editar.php?id=<?= $r['id'] ?>" class="btn btn-sm btn-primary"><i class="bi bi-pencil"></i></a>
                                <a href="excluir.php?id=<?= $r['id'] ?>" class="btn btn-sm btn-danger btn-excluir" data-mensagem="Excluir reparação <?= $r['codigo'] ?>?"><i class="bi bi-trash"></i></a>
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
