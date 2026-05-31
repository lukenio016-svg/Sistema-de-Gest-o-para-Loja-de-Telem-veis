<?php
require_once '../config/database.php';
redirectIfNotLoggedIn();

$pdo = getConnection();
$produtos = $pdo->query("SELECT * FROM produtos ORDER BY created_at DESC")->fetchAll();

$titulo = 'Produtos';
require_once '../includes/header.php';
require_once '../includes/sidebar.php';
?>

<button class="toggle-sidebar"><i class="bi bi-list"></i></button>

<div class="main-content">
    <div class="page-header d-flex justify-content-between align-items-center">
        <div>
            <h2><i class="bi bi-phone"></i> Produtos</h2>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="../dashboard.php">Dashboard</a></li>
                    <li class="breadcrumb-item active">Produtos</li>
                </ol>
            </nav>
        </div>
        <a href="cadastrar.php" class="btn btn-danger"><i class="bi bi-plus-lg"></i> Novo Produto</a>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table data-table table-hover">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Nome</th>
                            <th>Categoria</th>
                            <th>Preço Compra</th>
                            <th>Preço Venda</th>
                            <th>Stock</th>
                            <th>Status</th>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($produtos as $p): ?>
                        <tr class="<?= $p['quantidade'] <= 3 ? ($p['quantidade'] == 0 ? 'stock-out' : 'stock-low') : '' ?>">
                            <td><?= $p['id'] ?></td>
                            <td><strong><?= $p['nome'] ?></strong></td>
                            <td><?= $p['categoria'] ?></td>
                            <td><?= formatMoney($p['preco_compra']) ?></td>
                            <td><?= formatMoney($p['preco_venda']) ?></td>
                            <td>
                                <span class="badge bg-<?= $p['quantidade'] > 10 ? 'success' : ($p['quantidade'] > 3 ? 'warning' : 'danger') ?>">
                                    <?= $p['quantidade'] ?>
                                </span>
                            </td>
                            <td>
                                <span class="badge badge-status bg-<?= $p['status'] == 'Disponível' ? 'success' : 'danger' ?>">
                                    <?= $p['status'] ?>
                                </span>
                            </td>
                            <td>
                                <a href="editar.php?id=<?= $p['id'] ?>" class="btn btn-sm btn-primary"><i class="bi bi-pencil"></i></a>
                                <a href="excluir.php?id=<?= $p['id'] ?>" class="btn btn-sm btn-danger btn-excluir" data-mensagem="Excluir <?= $p['nome'] ?>?"><i class="bi bi-trash"></i></a>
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
