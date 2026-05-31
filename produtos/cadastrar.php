<?php
require_once '../config/database.php';
redirectIfNotLoggedIn();

$pdo = getConnection();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = $_POST['nome'] ?? '';
    $categoria = $_POST['categoria'] ?? '';
    $preco_compra = $_POST['preco_compra'] ?? 0;
    $preco_venda = $_POST['preco_venda'] ?? 0;
    $quantidade = $_POST['quantidade'] ?? 0;

    if (!empty($nome) && !empty($categoria)) {
        $status = $quantidade > 0 ? 'Disponível' : 'Esgotado';
        $stmt = $pdo->prepare("INSERT INTO produtos (nome, categoria, preco_compra, preco_venda, quantidade, status) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$nome, $categoria, $preco_compra, $preco_venda, $quantidade, $status]);
        header('Location: listar.php?sucesso=Produto cadastrado com sucesso!');
        exit;
    }
}

$titulo = 'Novo Produto';
require_once '../includes/header.php';
require_once '../includes/sidebar.php';
?>

<button class="toggle-sidebar"><i class="bi bi-list"></i></button>

<div class="main-content">
    <div class="page-header">
        <h2><i class="bi bi-box"></i> Novo Produto</h2>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="../dashboard.php">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="listar.php">Produtos</a></li>
                <li class="breadcrumb-item active">Novo</li>
            </ol>
        </nav>
    </div>

    <div class="card">
        <div class="card-body">
            <form method="POST" class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Nome <span class="text-danger">*</span></label>
                    <input type="text" name="nome" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Categoria <span class="text-danger">*</span></label>
                    <select name="categoria" class="form-select" required>
                        <option value="">Selecionar</option>
                        <option value="iPhone">iPhone</option>
                        <option value="Samsung">Samsung</option>
                        <option value="Capas">Capas</option>
                        <option value="Carregadores">Carregadores</option>
                        <option value="Películas">Películas</option>
                        <option value="AirPods">AirPods</option>
                        <option value="Outros">Outros</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Preço de Compra</label>
                    <input type="number" step="0.01" name="preco_compra" class="form-control" value="0">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Preço de Venda</label>
                    <input type="number" step="0.01" name="preco_venda" class="form-control" value="0">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Quantidade em Stock</label>
                    <input type="number" name="quantidade" class="form-control" value="0" min="0">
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
