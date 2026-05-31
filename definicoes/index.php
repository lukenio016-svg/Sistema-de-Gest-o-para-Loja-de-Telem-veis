<?php
require_once '../config/database.php';
redirectIfNotLoggedIn();

$pdo = getConnection();
$mensagem = '';

// Alterar senha
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['acao'])) {
    if ($_POST['acao'] === 'senha') {
        $senha_atual = $_POST['senha_atual'] ?? '';
        $nova_senha = $_POST['nova_senha'] ?? '';
        $confirmar_senha = $_POST['confirmar_senha'] ?? '';

        $usuario = $pdo->prepare("SELECT * FROM usuarios WHERE id = ?");
        $usuario->execute([$_SESSION['usuario_id']]);
        $user = $usuario->fetch();

        if (password_verify($senha_atual, $user['senha'])) {
            if ($nova_senha === $confirmar_senha && strlen($nova_senha) >= 6) {
                $pdo->prepare("UPDATE usuarios SET senha = ? WHERE id = ?")
                    ->execute([password_hash($nova_senha, PASSWORD_DEFAULT), $_SESSION['usuario_id']]);
                $mensagem = 'Senha alterada com sucesso!';
            } else {
                $mensagem = 'Nova senha e confirmação não coincidem ou são muito curtas!';
            }
        } else {
            $mensagem = 'Senha atual incorreta!';
        }
    }
}

$titulo = 'Definições';
require_once '../includes/header.php';
require_once '../includes/sidebar.php';
?>

<button class="toggle-sidebar"><i class="bi bi-list"></i></button>

<div class="main-content">
    <div class="page-header">
        <h2><i class="bi bi-gear"></i> Definições</h2>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="../dashboard.php">Dashboard</a></li>
                <li class="breadcrumb-item active">Definições</li>
            </ol>
        </nav>
    </div>

    <?php if ($mensagem): ?>
        <div class="alert alert-<?= str_contains($mensagem, 'sucesso') ? 'success' : 'danger' ?>"><?= $mensagem ?></div>
    <?php endif; ?>

    <div class="row g-4">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header"><i class="bi bi-lock"></i> Alterar Senha</div>
                <div class="card-body">
                    <form method="POST">
                        <input type="hidden" name="acao" value="senha">
                        <div class="mb-3">
                            <label class="form-label">Senha Atual</label>
                            <input type="password" name="senha_atual" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Nova Senha</label>
                            <input type="password" name="nova_senha" class="form-control" minlength="6" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Confirmar Nova Senha</label>
                            <input type="password" name="confirmar_senha" class="form-control" minlength="6" required>
                        </div>
                        <button type="submit" class="btn btn-danger"><i class="bi bi-save"></i> Alterar Senha</button>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card">
                <div class="card-header"><i class="bi bi-info-circle"></i> Informações do Sistema</div>
                <div class="card-body">
                    <table class="table">
                        <tr>
                            <td><strong>Sistema:</strong></td>
                            <td>BGL Solutions - Gestão para Loja de Telemóveis</td>
                        </tr>
                        <tr>
                            <td><strong>Versão:</strong></td>
                            <td>1.0.0</td>
                        </tr>
                        <tr>
                            <td><strong>Utilizador:</strong></td>
                            <td><?= $_SESSION['usuario_nome'] ?></td>
                        </tr>
                        <tr>
                            <td><strong>PHP:</strong></td>
                            <td><?= PHP_VERSION ?></td>
                        </tr>
                        <tr>
                            <td><strong>Base de Dados:</strong></td>
                            <td>MySQL</td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
