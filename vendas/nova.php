<?php
require_once '../config/database.php';
redirectIfNotLoggedIn();

$pdo = getConnection();
$clientes = $pdo->query("SELECT id, nome, telefone FROM clientes ORDER BY nome ASC")->fetchAll();
$produtos = $pdo->query("SELECT id, nome, preco_venda, quantidade FROM produtos WHERE quantidade > 0 ORDER BY nome ASC")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $cliente_id = $_POST['cliente_id'] ?? null;
    $produtos_ids = $_POST['produto_id'] ?? [];
    $quantidades = $_POST['quantidade'] ?? [];
    $total = 0;

    $pdo->beginTransaction();
    try {
        // Calcular total
        $itens = [];
        foreach ($produtos_ids as $i => $produto_id) {
            if (!empty($produto_id) && ($quantidades[$i] ?? 0) > 0) {
                $prod = $pdo->prepare("SELECT * FROM produtos WHERE id = ?");
                $prod->execute([$produto_id]);
                $p = $prod->fetch();

                if ($p && $p['quantidade'] >= $quantidades[$i]) {
                    $subtotal = $p['preco_venda'] * $quantidades[$i];
                    $total += $subtotal;
                    $itens[] = [
                        'produto_id' => $p['id'],
                        'quantidade' => $quantidades[$i],
                        'preco_unitario' => $p['preco_venda'],
                        'subtotal' => $subtotal
                    ];
                }
            }
        }

        if (empty($itens)) {
            throw new Exception('Nenhum item válido selecionado!');
        }

        // Criar venda
        $stmt = $pdo->prepare("INSERT INTO vendas (cliente_id, total) VALUES (?, ?)");
        $stmt->execute([$cliente_id ?: null, $total]);
        $venda_id = $pdo->lastInsertId();

        // Inserir itens e atualizar stock
        foreach ($itens as $item) {
            $stmt = $pdo->prepare("INSERT INTO venda_itens (venda_id, produto_id, quantidade, preco_unitario, subtotal) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$venda_id, $item['produto_id'], $item['quantidade'], $item['preco_unitario'], $item['subtotal']]);

            // Atualizar quantidade do produto
            $pdo->prepare("UPDATE produtos SET quantidade = quantidade - ? WHERE id = ?")->execute([$item['quantidade'], $item['produto_id']]);

            // Registar movimento de stock
            $pdo->prepare("INSERT INTO stock_movimentos (produto_id, tipo, quantidade, motivo) VALUES (?, 'Saída', ?, 'Venda #$venda_id')")
                ->execute([$item['produto_id'], $item['quantidade']]);

            // Atualizar status do produto
            $pdo->prepare("UPDATE produtos SET status = CASE WHEN quantidade <= 0 THEN 'Esgotado' ELSE 'Disponível' END WHERE id = ?")
                ->execute([$item['produto_id']]);
        }

        $pdo->commit();

        header("Location: recibo.php?venda_id=$venda_id");
        exit;

    } catch (Exception $e) {
        $pdo->rollBack();
        $erro = $e->getMessage();
    }
}

$titulo = 'Nova Venda';
require_once '../includes/header.php';
require_once '../includes/sidebar.php';
?>

<button class="toggle-sidebar"><i class="bi bi-list"></i></button>

<div class="main-content">
    <div class="page-header">
        <h2><i class="bi bi-cart-plus"></i> Nova Venda</h2>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="../dashboard.php">Dashboard</a></li>
                <li class="breadcrumb-item active">Nova Venda</li>
            </ol>
        </nav>
    </div>

    <?php if (isset($erro)): ?>
        <div class="alert alert-danger"><?= $erro ?></div>
    <?php endif; ?>

    <form method="POST" id="form-venda">
        <div class="card mb-4">
            <div class="card-header">
                <i class="bi bi-person"></i> Selecionar Cliente
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <select name="cliente_id" class="form-select">
                            <option value="">Cliente Ocasional</option>
                            <?php foreach ($clientes as $c): ?>
                            <option value="<?= $c['id'] ?>"><?= $c['nome'] ?> - <?= $c['telefone'] ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-box"></i> Produtos</span>
                <button type="button" class="btn btn-danger btn-sm" id="adicionar-item">
                    <i class="bi bi-plus-lg"></i> Adicionar Produto
                </button>
            </div>
            <div class="card-body">
                <div id="itens-venda">
                    <div class="item-venda row g-2 mb-2 align-items-end">
                        <div class="col-md-5">
                            <select name="produto_id[]" class="form-select produto-select" required>
                                <option value="">Selecionar Produto</option>
                                <?php foreach ($produtos as $p): ?>
                                <option value="<?= $p['id'] ?>" data-preco="<?= $p['preco_venda'] ?>">
                                    <?= $p['nome'] ?> (Stock: <?= $p['quantidade'] ?>)
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <input type="number" name="quantidade[]" class="form-control quantidade-input" min="1" value="1" required>
                        </div>
                        <div class="col-md-3">
                            <input type="text" class="form-control preco-exibido" readonly placeholder="Preço">
                        </div>
                        <div class="col-md-2">
                            <button type="button" class="btn btn-danger remover-item"><i class="bi bi-trash"></i></button>
                        </div>
                    </div>
                </div>

                <div class="row mt-3">
                    <div class="col-md-6 offset-md-6">
                        <div class="d-flex justify-content-between align-items-center p-3 bg-light rounded">
                            <strong>Total:</strong>
                            <h4 class="text-danger mb-0" id="total-venda-exibir">MZN 0,00</h4>
                            <input type="hidden" name="total" id="total-venda">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="text-end">
            <button type="submit" class="btn btn-danger btn-lg">
                <i class="bi bi-receipt"></i> Finalizar Venda & Gerar Recibo
            </button>
            <a href="../dashboard.php" class="btn btn-secondary btn-lg">
                <i class="bi bi-x-circle"></i> Cancelar
            </a>
        </div>
    </form>
</div>

<select id="produtos-options" class="d-none">
    <?php foreach ($produtos as $p): ?>
    <option value="<?= $p['id'] ?>" data-preco="<?= $p['preco_venda'] ?>">
        <?= $p['nome'] ?> (Stock: <?= $p['quantidade'] ?>)
    </option>
    <?php endforeach; ?>
</select>

<?php require_once '../includes/footer.php'; ?>
