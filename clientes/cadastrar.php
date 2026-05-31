<?php
require_once '../config/database.php';
redirectIfNotLoggedIn();

$pdo = getConnection();
$mensagem = '';
$erro = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = $_POST['nome'] ?? '';
    $telefone = $_POST['telefone'] ?? '';
    $endereco = $_POST['endereco'] ?? '';

    if (!empty($nome) && !empty($telefone)) {
        $stmt = $pdo->prepare("INSERT INTO clientes (nome, telefone, endereco) VALUES (?, ?, ?)");
        $stmt->execute([$nome, $telefone, $endereco]);
        header('Location: listar.php?sucesso=Cliente cadastrado com sucesso!');
        exit;
    } else {
        $erro = 'Preencha os campos obrigatórios!';
    }
}

$titulo = 'Novo Cliente';
require_once '../includes/header.php';
require_once '../includes/sidebar.php';
?>

<button class="toggle-sidebar"><i class="bi bi-list"></i></button>

<div class="main-content">
    <div class="page-header">
        <h2><i class="bi bi-person-plus"></i> Novo Cliente</h2>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="../dashboard.php">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="listar.php">Clientes</a></li>
                <li class="breadcrumb-item active">Novo</li>
            </ol>
        </nav>
    </div>

    <div class="card">
        <div class="card-body">
            <?php if ($erro): ?>
                <div class="alert alert-danger"><?= $erro ?></div>
            <?php endif; ?>

            <form method="POST" class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Nome <span class="text-danger">*</span></label>
                    <input type="text" name="nome" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Telefone <span class="text-danger">*</span></label>
                    <input type="text" name="telefone" class="form-control" required>
                </div>
                <div class="col-md-12">
                    <label class="form-label">Endereço</label>
                    <textarea name="endereco" class="form-control" rows="2"></textarea>
                </div>
                <div class="col-12">
                    <button type="submit" class="btn btn-danger"><i class="bi bi-save"></i> Salvar</button>
                    <a href="listar.php" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Voltar</a>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
