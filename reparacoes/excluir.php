<?php
require_once '../config/database.php';
redirectIfNotLoggedIn();

$pdo = getConnection();
$id = $_GET['id'] ?? 0;

$stmt = $pdo->prepare("DELETE FROM reparacoes WHERE id = ?");
$stmt->execute([$id]);

header('Location: listar.php?sucesso=Reparação excluída com sucesso!');
exit;
