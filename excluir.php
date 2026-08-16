<?php
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/auth.php';
exigirLogin();

$id = (int) ($_GET['id'] ?? 0);

if ($id > 0) {
    $stmt = $pdo->prepare("DELETE FROM paginas WHERE id = :id");
    $stmt->execute(['id' => $id]);
}

header('Location: admin.php?msg=excluido');
exit;
