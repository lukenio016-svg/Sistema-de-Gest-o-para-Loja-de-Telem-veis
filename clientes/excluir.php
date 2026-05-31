<?php
require_once '../config/database.php';
redirectIfNotLoggedIn();

$pdo = getConnection();
$id = $_GET['id'] ?? 0;

$stmt = $pdo->prepare("DELETE FROM clientes WHERE id = ?");
$stmt->execute([$id]);

header('Location: listar.php?sucesso=Cliente excluído com sucesso!');
exit;
