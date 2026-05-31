<?php
require_once '../config/database.php';
redirectIfNotLoggedIn();

$pdo = getConnection();
$produtos = $pdo->query("SELECT id, nome, quantidade FROM produtos WHERE quantidade > 0 ORDER BY nome ASC")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $produto_id = $_POST['produto_id'] ?? 0;
    $quantidade = $_POST['quantidade'] ?? 0;
    $motivo = $_POST['motivo'] ?? 'Saída de stock';

    if ($produto_id && $quantidade > 0) {
        $pdo->beginTransaction();
        try {
            $pdo->prepare("UPDATE produtos SET quantidade = quantidade - ? WHERE id = ? AND quantidade >= ?")
                ->execute([$quantidade, $produto_id, $quantidade]);

            if ($pdo->rowCount() === 0) {
                throw new Exception('Stock insuficiente!');
            }

            $pdo->prepare("INSERT INTO stock_movimentos (produto_id, tipo, quantidade, motivo) VALUES (?, 'Saída', ?, ?)")
                ->execute([$produto_id, $quantidade, $motivo]);

            $pdo->prepare("UPDATE produtos SET status = CASE WHEN quantidade <= 0 THEN 'Esgotado' ELSE 'Disponível' END WHERE id = ?")
                ->execute([$produto_id]);

            $pdo->commit();
            header('Location: saidas.php?sucesso=Saída registada com sucesso!');
            exit;
        } catch (Exception $e) {
            $pdo->rollBack();
            $erro = $e->getMessage();
        }
    } else {
        $erro = 'Selecione um produto e insira uma quantidade válida!';
    }
}

$movimentos = $pdo->query("
    SELECT sm.*, p.nome as produto_nome
    FROM stock_movimentos sm
    JOIN produtos p ON sm.produto_id = p.id
    WHERE sm.tipo = 'Saída'
    ORDER BY sm.data_movimento DESC LIMIT 20
")->fetchAll();

$titulo = 'Saídas de Stock';
require_once '../includes/header.php';
require_once '../includes/sidebar.php';
?>

<button class="toggle-sidebar"><i class="bi bi-list"></i></button>

<div class="main-content">
    <div class="page-header">
        <h2><i class="bi bi-box-arrow-up"></i> Saídas de Stock</h2>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="../dashboard.php">Dashboard</a></li>
                <li class="breadcrumb-item active">Saídas</li>
            </ol>
        </nav>
    </div>

    <?php if (isset($_GET['sucesso'])): ?>
        <div class="alert alert-success"><?= $_GET['sucesso'] ?></div>
    <?php endif; ?>
    <?php if (isset($erro)): ?>
        <div class="alert alert-danger"><?= $erro ?></div>
    <?php endif; ?>

    <div class="row g-4">
        <div class="col-md-4">
            <div class="card">
                <div class="card-header"><i class="bi bi-dash-circle"></i> Registar Saída</div>
                <div class="card-body">
                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label">Produto <span class="text-danger">*</span></label>
                            <select name="produto_id" class="form-select" required>
                                <option value="">Selecionar</option>
                                <?php foreach ($produtos as $p): ?>
                                <option value="<?= $p['id'] ?>"><?= $p['nome'] ?> (Stock: <?= $p['quantidade'] ?>)</option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Quantidade <span class="text-danger">*</span></label>
                            <input type="number" name="quantidade" class="form-control" min="1" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Motivo</label>
                            <input type="text" name="motivo" class="form-control" value="Saída de stock">
                        </div>
                        <button type="submit" class="btn btn-warning w-100"><i class="bi bi-check-lg"></i> Registar Saída</button>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-md-8">
            <div class="card">
                <div class="card-header"><i class="bi bi-clock-history"></i> Últimas Saídas</div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Produto</th>
                                    <th>Quantidade</th>
                                    <th>Motivo</th>
                                    <th>Data</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($movimentos as $m): ?>
                                <tr>
                                    <td><?= $m['produto_nome'] ?></td>
                                    <td><span class="badge bg-danger">-<?= $m['quantidade'] ?></span></td>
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
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
