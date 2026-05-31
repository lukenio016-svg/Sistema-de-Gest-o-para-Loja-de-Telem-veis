<?php
require_once '../config/database.php';
redirectIfNotLoggedIn();

$pdo = getConnection();
$venda_id = $_GET['venda_id'] ?? 0;

$venda = $pdo->prepare("
    SELECT v.*, c.nome as cliente_nome, c.telefone as cliente_telefone
    FROM vendas v
    LEFT JOIN clientes c ON v.cliente_id = c.id
    WHERE v.id = ?
");
$venda->execute([$venda_id]);
$venda = $venda->fetch();

if (!$venda) {
    header('Location: ../dashboard.php');
    exit;
}

$itens = $pdo->prepare("
    SELECT vi.*, p.nome as produto_nome
    FROM venda_itens vi
    JOIN produtos p ON vi.produto_id = p.id
    WHERE vi.venda_id = ?
");
$itens->execute([$venda_id]);
$itens = $itens->fetchAll();

$titulo = 'Recibo';
require_once '../includes/header.php';
require_once '../includes/sidebar.php';
?>

<button class="toggle-sidebar"><i class="bi bi-list"></i></button>

<div class="main-content">
    <div class="page-header d-flex justify-content-between align-items-center">
        <div>
            <h2><i class="bi bi-receipt"></i> Recibo #<?= $venda_id ?></h2>
        </div>
        <div>
            <button onclick="imprimirRecibo()" class="btn btn-danger"><i class="bi bi-printer"></i> Imprimir</button>
            <a href="nova.php" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Nova Venda</a>
            <a href="../dashboard.php" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Voltar</a>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <div class="card-body" id="recibo-content">
                    <div class="receipt">
                        <div class="receipt-header" style="text-align:center;border-bottom:1px dashed #333;padding-bottom:10px;margin-bottom:10px;">
                            <h4 class="fw-bold">BGL Solutions</h4>
                            <p class="mb-1">Sistema de Gestão para Loja de Telemóveis</p>
                            <p class="mb-0"><strong>Recibo #<?= $venda_id ?></strong></p>
                            <small><?= formatDateTime($venda['data_venda']) ?></small>
                        </div>

                        <div style="margin-bottom:10px;">
                            <p class="mb-1"><strong>Cliente:</strong> <?= $venda['cliente_nome'] ?? 'Cliente Ocasional' ?></p>
                            <?php if ($venda['cliente_telefone']): ?>
                            <p class="mb-1"><strong>Telefone:</strong> <?= $venda['cliente_telefone'] ?></p>
                            <?php endif; ?>
                        </div>

                        <table style="width:100%;border-collapse:collapse;margin-bottom:10px;">
                            <thead>
                                <tr style="border-bottom:1px solid #333;">
                                    <th style="text-align:left;">Produto</th>
                                    <th style="text-align:center;">Qtd</th>
                                    <th style="text-align:right;">Preço</th>
                                    <th style="text-align:right;">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($itens as $item): ?>
                                <tr>
                                    <td><?= $item['produto_nome'] ?></td>
                                    <td style="text-align:center;"><?= $item['quantidade'] ?></td>
                                    <td style="text-align:right;"><?= number_format($item['preco_unitario'], 2, ',', '.') ?> MT</td>
                                    <td style="text-align:right;"><?= number_format($item['subtotal'], 2, ',', '.') ?> MT</td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>

                        <div style="border-top:1px dashed #333;padding-top:10px;text-align:right;">
                            <h4>Total: <?= number_format($venda['total'], 2, ',', '.') ?> MT</h4>
                        </div>

                        <div style="text-align:center;margin-top:20px;padding-top:10px;border-top:1px dashed #333;">
                            <p class="mb-0">Obrigado pela preferência!</p>
                            <small>BGL Solutions - Sua Loja de Telemóveis</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
