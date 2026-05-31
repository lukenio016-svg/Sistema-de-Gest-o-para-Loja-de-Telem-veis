<?php
require_once '../config/database.php';
redirectIfNotLoggedIn();

$pdo = getConnection();
$id = $_GET['id'] ?? 0;

$reparacao = $pdo->prepare("SELECT * FROM reparacoes WHERE id = ?");
$reparacao->execute([$id]);
$reparacao = $reparacao->fetch();

if (!$reparacao) {
    header('Location: listar.php');
    exit;
}

$clientes = $pdo->query("SELECT id, nome, telefone FROM clientes ORDER BY nome ASC")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $cliente_id = $_POST['cliente_id'] ?? 0;
    $modelo = $_POST['modelo_telefone'] ?? '';
    $problema = $_POST['problema_relatado'] ?? '';
    $valor = $_POST['valor'] ?? 0;
    $status = $_POST['status'] ?? 'Recebido';
    $data_entrada = $_POST['data_entrada'] ?? date('Y-m-d');
    $data_saida = $_POST['data_saida'] ?? null;

    if ($cliente_id && !empty($modelo)) {
        $stmt = $pdo->prepare("UPDATE reparacoes SET cliente_id=?, modelo_telefone=?, problema_relatado=?, valor=?, status=?, data_entrada=?, data_saida=? WHERE id=?");
        $stmt->execute([$cliente_id, $modelo, $problema, $valor, $status, $data_entrada, $data_saida, $id]);
        header('Location: listar.php?sucesso=Reparação actualizada com sucesso!');
        exit;
    }
}

$titulo = 'Editar Reparação';
require_once '../includes/header.php';
require_once '../includes/sidebar.php';
?>

<button class="toggle-sidebar"><i class="bi bi-list"></i></button>

<div class="main-content">
    <div class="page-header">
        <h2><i class="bi bi-tools"></i> Editar Reparação - <?= $reparacao['codigo'] ?></h2>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="../dashboard.php">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="listar.php">Reparações</a></li>
                <li class="breadcrumb-item active">Editar</li>
            </ol>
        </nav>
    </div>

    <div class="card">
        <div class="card-body">
            <form method="POST" class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">Cliente <span class="text-danger">*</span></label>
                    <select name="cliente_id" class="form-select" required>
                        <?php foreach ($clientes as $c): ?>
                        <option value="<?= $c['id'] ?>" <?= $reparacao['cliente_id'] == $c['id'] ? 'selected' : '' ?>><?= $c['nome'] ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Modelo <span class="text-danger">*</span></label>
                    <input type="text" name="modelo_telefone" class="form-control" value="<?= $reparacao['modelo_telefone'] ?>" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        <option value="Recebido" <?= $reparacao['status'] == 'Recebido' ? 'selected' : '' ?>>Recebido</option>
                        <option value="Em Reparação" <?= $reparacao['status'] == 'Em Reparação' ? 'selected' : '' ?>>Em Reparação</option>
                        <option value="Concluído" <?= $reparacao['status'] == 'Concluído' ? 'selected' : '' ?>>Concluído</option>
                        <option value="Entregue" <?= $reparacao['status'] == 'Entregue' ? 'selected' : '' ?>>Entregue</option>
                    </select>
                </div>
                <div class="col-md-12">
                    <label class="form-label">Problema Relatado</label>
                    <textarea name="problema_relatado" class="form-control" rows="3" required><?= $reparacao['problema_relatado'] ?></textarea>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Valor</label>
                    <input type="number" step="0.01" name="valor" class="form-control" value="<?= $reparacao['valor'] ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Data de Entrada</label>
                    <input type="date" name="data_entrada" class="form-control" value="<?= $reparacao['data_entrada'] ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Data de Saída</label>
                    <input type="date" name="data_saida" class="form-control" value="<?= $reparacao['data_saida'] ?>">
                </div>
                <div class="col-12">
                    <button type="submit" class="btn btn-danger"><i class="bi bi-save"></i> Actualizar</button>
                    <a href="listar.php" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Voltar</a>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
