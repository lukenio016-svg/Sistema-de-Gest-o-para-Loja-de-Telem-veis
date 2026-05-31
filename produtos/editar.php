<?php
require_once '../config/database.php';
redirectIfNotLoggedIn();

$pdo = getConnection();
$id = $_GET['id'] ?? 0;

$produto = $pdo->prepare("SELECT * FROM produtos WHERE id = ?");
$produto->execute([$id]);
$produto = $produto->fetch();

if (!$produto) {
    header('Location: listar.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = $_POST['nome'] ?? '';
    $categoria = $_POST['categoria'] ?? '';
    $preco_compra = $_POST['preco_compra'] ?? 0;
    $preco_venda = $_POST['preco_venda'] ?? 0;
    $quantidade = $_POST['quantidade'] ?? 0;

    if (!empty($nome) && !empty($categoria)) {
        $status = $quantidade > 0 ? 'Disponível' : 'Esgotado';
        $stmt = $pdo->prepare("UPDATE produtos SET nome=?, categoria=?, preco_compra=?, preco_venda=?, quantidade=?, status=? WHERE id=?");
        $stmt->execute([$nome, $categoria, $preco_compra, $preco_venda, $quantidade, $status, $id]);
        header('Location: listar.php?sucesso=Produto actualizado com sucesso!');
        exit;
    }
}

$titulo = 'Editar Produto';
require_once '../includes/header.php';
require_once '../includes/sidebar.php';
?>

<button class="toggle-sidebar"><i class="bi bi-list"></i></button>

<div class="main-content">
    <div class="page-header">
        <h2><i class="bi bi-box"></i> Editar Produto</h2>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="../dashboard.php">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="listar.php">Produtos</a></li>
                <li class="breadcrumb-item active">Editar</li>
            </ol>
        </nav>
    </div>

    <div class="card">
        <div class="card-body">
            <form method="POST" class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Nome <span class="text-danger">*</span></label>
                    <input type="text" name="nome" class="form-control" value="<?= $produto['nome'] ?>" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Categoria <span class="text-danger">*</span></label>
                    <select name="categoria" class="form-select" required>
                        <?php
                        $cats = ['iPhone','Samsung','Capas','Carregadores','Películas','AirPods','Outros'];
                        foreach ($cats as $cat):
                        ?>
                        <option value="<?= $cat ?>" <?= $produto['categoria'] == $cat ? 'selected' : '' ?>><?= $cat ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Preço de Compra</label>
                    <input type="number" step="0.01" name="preco_compra" class="form-control" value="<?= $produto['preco_compra'] ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Preço de Venda</label>
                    <input type="number" step="0.01" name="preco_venda" class="form-control" value="<?= $produto['preco_venda'] ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Quantidade em Stock</label>
                    <input type="number" name="quantidade" class="form-control" value="<?= $produto['quantidade'] ?>" min="0">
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
