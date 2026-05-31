<?php
require_once 'config/database.php';
redirectIfNotLoggedIn();

$pdo = getConnection();

// Totais do dia
$hoje = date('Y-m-d');

$vendasHoje = $pdo->prepare("SELECT COALESCE(SUM(total), 0) as total FROM vendas WHERE DATE(data_venda) = ?");
$vendasHoje->execute([$hoje]);
$totalVendasHoje = $vendasHoje->fetch()['total'];

$reparacoesPendentes = $pdo->query("SELECT COUNT(*) as total FROM reparacoes WHERE status NOT IN ('Entregue')")->fetch()['total'];

$produtosStockBaixo = $pdo->prepare("SELECT COUNT(*) as total FROM produtos WHERE quantidade <= 3 AND status = 'Disponível'");
$produtosStockBaixo->execute();
$totalStockBaixo = $produtosStockBaixo->fetch()['total'];

$lucroMes = $pdo->query("
    SELECT COALESCE(SUM(vi.subtotal - (vi.quantidade * p.preco_compra)), 0) as lucro
    FROM venda_itens vi
    JOIN produtos p ON vi.produto_id = p.id
    JOIN vendas v ON vi.venda_id = v.id
    WHERE MONTH(v.data_venda) = MONTH(CURRENT_DATE)
    AND YEAR(v.data_venda) = YEAR(CURRENT_DATE)
")->fetch()['lucro'];

$ultimasVendas = $pdo->query("
    SELECT v.id, c.nome as cliente, v.total, v.data_venda
    FROM vendas v
    LEFT JOIN clientes c ON v.cliente_id = c.id
    ORDER BY v.data_venda DESC LIMIT 5
")->fetchAll();

$reparacoesRecentes = $pdo->query("
    SELECT r.*, c.nome as cliente
    FROM reparacoes r
    JOIN clientes c ON r.cliente_id = c.id
    ORDER BY r.created_at DESC LIMIT 5
")->fetchAll();

$titulo = 'Dashboard';
require_once 'includes/header.php';
require_once 'includes/sidebar.php';
?>

<button class="toggle-sidebar"><i class="bi bi-list"></i></button>

<div class="main-content">
    <div class="page-header">
        <h2><i class="bi bi-house-door"></i> Dashboard</h2>
        <p class="text-muted">Bem-vindo, <?= $_SESSION['usuario_nome'] ?>!</p>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="stat-card" style="background: linear-gradient(135deg, #667eea, #764ba2);">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="stat-number"><?= formatMoney($totalVendasHoje) ?></div>
                        <div class="stat-label">Vendas Hoje</div>
                    </div>
                    <i class="bi bi-cart stat-icon"></i>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card" style="background: linear-gradient(135deg, #f093fb, #f5576c);">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="stat-number"><?= $reparacoesPendentes ?></div>
                        <div class="stat-label">Reparações Pendentes</div>
                    </div>
                    <i class="bi bi-tools stat-icon"></i>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card" style="background: linear-gradient(135deg, #4facfe, #00f2fe);">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="stat-number"><?= $totalStockBaixo ?></div>
                        <div class="stat-label">Stock Baixo</div>
                    </div>
                    <i class="bi bi-exclamation-triangle stat-icon"></i>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card" style="background: linear-gradient(135deg, #43e97b, #38f9d7);">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="stat-number"><?= formatMoney($lucroMes) ?></div>
                        <div class="stat-label">Lucro do Mês</div>
                    </div>
                    <i class="bi bi-graph-up-arrow stat-icon"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-md-6">
            <div class="card card-dashboard">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-clock-history"></i> Últimas Vendas</span>
                    <a href="vendas/nova.php" class="btn btn-danger btn-sm">Nova Venda</a>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Cliente</th>
                                    <th>Total</th>
                                    <th>Data</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($ultimasVendas as $v): ?>
                                <tr>
                                    <td><?= $v['id'] ?></td>
                                    <td><?= $v['cliente'] ?? 'Cliente Ocasional' ?></td>
                                    <td><?= formatMoney($v['total']) ?></td>
                                    <td><?= formatDateTime($v['data_venda']) ?></td>
                                </tr>
                                <?php endforeach; ?>
                                <?php if (empty($ultimasVendas)): ?>
                                <tr><td colspan="4" class="text-center text-muted">Nenhuma venda registada</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card card-dashboard">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-tools"></i> Reparações Recentes</span>
                    <a href="reparacoes/cadastrar.php" class="btn btn-danger btn-sm">Nova Reparação</a>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Código</th>
                                    <th>Cliente</th>
                                    <th>Status</th>
                                    <th>Valor</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($reparacoesRecentes as $r): ?>
                                <tr>
                                    <td><strong><?= $r['codigo'] ?></strong></td>
                                    <td><?= $r['cliente'] ?></td>
                                    <td>
                                        <span class="badge badge-status bg-<?php
                                            echo match($r['status']) {
                                                'Recebido' => 'warning',
                                                'Em Reparação' => 'info',
                                                'Concluído' => 'success',
                                                'Entregue' => 'secondary',
                                                default => 'primary'
                                            };
                                        ?>"><?= $r['status'] ?></span>
                                    </td>
                                    <td><?= formatMoney($r['valor']) ?></td>
                                </tr>
                                <?php endforeach; ?>
                                <?php if (empty($reparacoesRecentes)): ?>
                                <tr><td colspan="4" class="text-center text-muted">Nenhuma reparação registada</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-4">
        <div class="col-md-12">
            <div class="card card-dashboard">
                <div class="card-header">
                    <i class="bi bi-exclamation-triangle text-warning"></i> Produtos com Stock Baixo
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Produto</th>
                                    <th>Categoria</th>
                                    <th>Quantidade</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $stockBaixo = $pdo->query("SELECT * FROM produtos WHERE quantidade <= 3 ORDER BY quantidade ASC LIMIT 10")->fetchAll();
                                foreach ($stockBaixo as $p):
                                ?>
                                <tr class="<?= $p['quantidade'] == 0 ? 'stock-out' : 'stock-low' ?>">
                                    <td><?= $p['nome'] ?></td>
                                    <td><?= $p['categoria'] ?></td>
                                    <td><strong><?= $p['quantidade'] ?></strong></td>
                                    <td>
                                        <span class="badge bg-<?= $p['quantidade'] == 0 ? 'danger' : 'warning' ?>">
                                            <?= $p['quantidade'] == 0 ? 'Esgotado' : 'Stock Baixo' ?>
                                        </span>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                                <?php if (empty($stockBaixo)): ?>
                                <tr><td colspan="4" class="text-center text-muted">Nenhum produto com stock baixo</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
