<?php
require_once '../config/database.php';
redirectIfNotLoggedIn();

$pdo = getConnection();
$clientes = $pdo->query("SELECT id, nome, telefone FROM clientes ORDER BY nome ASC")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $cliente_id = $_POST['cliente_id'] ?? 0;
    $modelo = $_POST['modelo_telefone'] ?? '';
    $problema = $_POST['problema_relatado'] ?? '';
    $valor = $_POST['valor'] ?? 0;
    $data_entrada = $_POST['data_entrada'] ?? date('Y-m-d');

    if ($cliente_id && !empty($modelo) && !empty($problema)) {
        $codigo = 'REP-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -4));

        $stmt = $pdo->prepare("INSERT INTO reparacoes (codigo, cliente_id, modelo_telefone, problema_relatado, valor, data_entrada) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$codigo, $cliente_id, $modelo, $problema, $valor, $data_entrada]);
        header('Location: listar.php?sucesso=Reparação registada com sucesso! Código: ' . $codigo);
        exit;
    }
}

$titulo = 'Nova Reparação';
require_once '../includes/header.php';
require_once '../includes/sidebar.php';
?>

<button class="toggle-sidebar"><i class="bi bi-list"></i></button>

<div class="main-content">
    <div class="page-header">
        <h2><i class="bi bi-tools"></i> Nova Reparação</h2>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="../dashboard.php">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="listar.php">Reparações</a></li>
                <li class="breadcrumb-item active">Nova</li>
            </ol>
        </nav>
    </div>

    <div class="card">
        <div class="card-body">
            <form method="POST" class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Cliente <span class="text-danger">*</span></label>
                    <select name="cliente_id" class="form-select" required>
                        <option value="">Selecionar Cliente</option>
                        <?php foreach ($clientes as $c): ?>
                        <option value="<?= $c['id'] ?>"><?= $c['nome'] ?> - <?= $c['telefone'] ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Modelo do Telefone <span class="text-danger">*</span></label>
                    <input type="text" name="modelo_telefone" class="form-control" placeholder="Ex: iPhone 14 Pro Max" required>
                </div>
                <div class="col-md-12">
                    <label class="form-label">Problema Relatado <span class="text-danger">*</span></label>
                    <textarea name="problema_relatado" class="form-control" rows="3" placeholder="Descreva o problema..." required></textarea>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Valor da Reparação</label>
                    <input type="number" step="0.01" name="valor" class="form-control" value="0">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Data de Entrada</label>
                    <input type="date" name="data_entrada" class="form-control" value="<?= date('Y-m-d') ?>">
                </div>
                <div class="col-12">
                    <button type="submit" class="btn btn-danger"><i class="bi bi-save"></i> Registar Reparação</button>
                    <a href="listar.php" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Voltar</a>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
