<?php
require_once '../config/database.php';
redirectIfNotLoggedIn();

$pdo = getConnection();

// Filtrar por período
$data_inicio = $_GET['data_inicio'] ?? date('Y-m-01');
$data_fim = $_GET['data_fim'] ?? date('Y-m-t');

// Vendas por dia
$vendasPorDia = $pdo->prepare("
    SELECT DATE(data_venda) as dia, COUNT(*) as total_vendas, COALESCE(SUM(total), 0) as total_valor
    FROM vendas
    WHERE DATE(data_venda) BETWEEN ? AND ?
    GROUP BY DATE(data_venda)
    ORDER BY dia ASC
");
$vendasPorDia->execute([$data_inicio, $data_fim]);
$vendasPorDia = $vendasPorDia->fetchAll();

// Totais do período
$totalVendasPeriodo = array_sum(array_column($vendasPorDia, 'total_valor'));
$totalReparacoesPeriodo = $pdo->prepare("
    SELECT COUNT(*) as total, COALESCE(SUM(valor), 0) as total_valor
    FROM reparacoes
    WHERE DATE(data_entrada) BETWEEN ? AND ?
");
$totalReparacoesPeriodo->execute([$data_inicio, $data_fim]);
$totalReparacoesPeriodo = $totalReparacoesPeriodo->fetch();

// Produtos mais vendidos
$produtosMaisVendidos = $pdo->prepare("
    SELECT p.nome, p.categoria, SUM(vi.quantidade) as total_vendido, SUM(vi.subtotal) as total_faturado
    FROM venda_itens vi
    JOIN produtos p ON vi.produto_id = p.id
    JOIN vendas v ON vi.venda_id = v.id
    WHERE DATE(v.data_venda) BETWEEN ? AND ?
    GROUP BY vi.produto_id
    ORDER BY total_vendido DESC LIMIT 10
");
$produtosMaisVendidos->execute([$data_inicio, $data_fim]);
$produtosMaisVendidos = $produtosMaisVendidos->fetchAll();

// Reparações no período
$reparacoesPeriodo = $pdo->prepare("
    SELECT r.*, c.nome as cliente_nome
    FROM reparacoes r
    JOIN clientes c ON r.cliente_id = c.id
    WHERE DATE(r.data_entrada) BETWEEN ? AND ?
    ORDER BY r.data_entrada DESC
");
$reparacoesPeriodo->execute([$data_inicio, $data_fim]);
$reparacoesPeriodo = $reparacoesPeriodo->fetchAll();

$titulo = 'Relatórios';
require_once '../includes/header.php';
require_once '../includes/sidebar.php';
?>

<button class="toggle-sidebar"><i class="bi bi-list"></i></button>

<div class="main-content">
    <div class="page-header">
        <h2><i class="bi bi-bar-chart"></i> Relatórios</h2>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="../dashboard.php">Dashboard</a></li>
                <li class="breadcrumb-item active">Relatórios</li>
            </ol>
        </nav>
    </div>

    <!-- Filtro de período -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label class="form-label">Data Início</label>
                    <input type="date" name="data_inicio" class="form-control" value="<?= $data_inicio ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Data Fim</label>
                    <input type="date" name="data_fim" class="form-control" value="<?= $data_fim ?>">
                </div>
                <div class="col-md-4">
                    <button type="submit" class="btn btn-danger w-100"><i class="bi bi-search"></i> Filtrar</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Cards de resumo -->
    <div class="row g-4 mb-4">
        <div class="col-md-4">
            <div class="stat-card" style="background: linear-gradient(135deg, #667eea, #764ba2);">
                <div class="d-flex justify-content-between">
                    <div>
                        <div class="stat-number"><?= formatMoney($totalVendasPeriodo) ?></div>
                        <div class="stat-label">Total de Vendas</div>
                    </div>
                    <i class="bi bi-cart stat-icon"></i>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card" style="background: linear-gradient(135deg, #f093fb, #f5576c);">
                <div class="d-flex justify-content-between">
                    <div>
                        <div class="stat-number"><?= $totalReparacoesPeriodo['total'] ?></div>
                        <div class="stat-label">Reparações Realizadas</div>
                    </div>
                    <i class="bi bi-tools stat-icon"></i>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card" style="background: linear-gradient(135deg, #4facfe, #00f2fe);">
                <div class="d-flex justify-content-between">
                    <div>
                        <div class="stat-number"><?= formatMoney($totalReparacoesPeriodo['total_valor']) ?></div>
                        <div class="stat-label">Valor em Reparações</div>
                    </div>
                    <i class="bi bi-cash-stack stat-icon"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <!-- Vendas por Dia -->
        <div class="col-md-6">
            <div class="card card-dashboard">
                <div class="card-header"><i class="bi bi-calendar-day"></i> Vendas por Dia</div>
                <div class="card-body">
                    <div class="table-responsive" style="max-height: 300px;">
                        <table class="table table-sm table-hover">
                            <thead>
                                <tr>
                                    <th>Data</th>
                                    <th>Qtd. Vendas</th>
                                    <th>Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($vendasPorDia as $v): ?>
                                <tr>
                                    <td><?= formatDate($v['dia']) ?></td>
                                    <td><?= $v['total_vendas'] ?></td>
                                    <td><?= formatMoney($v['total_valor']) ?></td>
                                </tr>
                                <?php endforeach; ?>
                                <?php if (empty($vendasPorDia)): ?>
                                <tr><td colspan="3" class="text-center text-muted">Nenhuma venda no período</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Produtos Mais Vendidos -->
        <div class="col-md-6">
            <div class="card card-dashboard">
                <div class="card-header"><i class="bi bi-trophy"></i> Produtos Mais Vendidos</div>
                <div class="card-body">
                    <div class="table-responsive" style="max-height: 300px;">
                        <table class="table table-sm table-hover">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Produto</th>
                                    <th>Categoria</th>
                                    <th>Qtd</th>
                                    <th>Faturado</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $i = 1; ?>
                                <?php foreach ($produtosMaisVendidos as $p): ?>
                                <tr>
                                    <td><strong><?= $i++ ?></strong></td>
                                    <td><?= $p['nome'] ?></td>
                                    <td><?= $p['categoria'] ?></td>
                                    <td><?= $p['total_vendido'] ?></td>
                                    <td><?= formatMoney($p['total_faturado']) ?></td>
                                </tr>
                                <?php endforeach; ?>
                                <?php if (empty($produtosMaisVendidos)): ?>
                                <tr><td colspan="5" class="text-center text-muted">Nenhum produto vendido no período</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Reparações no Período -->
    <div class="row mt-4">
        <div class="col-md-12">
            <div class="card card-dashboard">
                <div class="card-header"><i class="bi bi-tools"></i> Reparações Realizadas no Período</div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Código</th>
                                    <th>Cliente</th>
                                    <th>Modelo</th>
                                    <th>Valor</th>
                                    <th>Entrada</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($reparacoesPeriodo as $r): ?>
                                <tr>
                                    <td><strong><?= $r['codigo'] ?></strong></td>
                                    <td><?= $r['cliente_nome'] ?></td>
                                    <td><?= $r['modelo_telefone'] ?></td>
                                    <td><?= formatMoney($r['valor']) ?></td>
                                    <td><?= formatDate($r['data_entrada']) ?></td>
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
                                </tr>
                                <?php endforeach; ?>
                                <?php if (empty($reparacoesPeriodo)): ?>
                                <tr><td colspan="6" class="text-center text-muted">Nenhuma reparação no período</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
