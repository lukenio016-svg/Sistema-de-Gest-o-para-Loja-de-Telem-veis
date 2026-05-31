<?php
require_once '../config/database.php';
redirectIfNotLoggedIn();

$pdo = getConnection();
$clientes = $pdo->query("SELECT * FROM clientes ORDER BY created_at DESC")->fetchAll();

$titulo = 'Clientes';
require_once '../includes/header.php';
require_once '../includes/sidebar.php';
?>

<button class="toggle-sidebar"><i class="bi bi-list"></i></button>

<div class="main-content">
    <div class="page-header d-flex justify-content-between align-items-center">
        <div>
            <h2><i class="bi bi-people"></i> Clientes</h2>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="../dashboard.php">Dashboard</a></li>
                    <li class="breadcrumb-item active">Clientes</li>
                </ol>
            </nav>
        </div>
        <a href="cadastrar.php" class="btn btn-danger"><i class="bi bi-plus-lg"></i> Novo Cliente</a>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table data-table table-hover">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Nome</th>
                            <th>Telefone</th>
                            <th>Endereço</th>
                            <th>Data de Registo</th>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($clientes as $c): ?>
                        <tr>
                            <td><?= $c['id'] ?></td>
                            <td><strong><?= $c['nome'] ?></strong></td>
                            <td><?= $c['telefone'] ?></td>
                            <td><?= $c['endereco'] ?? '-' ?></td>
                            <td><?= formatDate($c['created_at']) ?></td>
                            <td>
                                <a href="editar.php?id=<?= $c['id'] ?>" class="btn btn-sm btn-primary"><i class="bi bi-pencil"></i></a>
                                <a href="excluir.php?id=<?= $c['id'] ?>" class="btn btn-sm btn-danger btn-excluir" data-mensagem="Excluir cliente <?= $c['nome'] ?>?"><i class="bi bi-trash"></i></a>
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
