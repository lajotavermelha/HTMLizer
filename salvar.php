<?php
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/auth.php';
exigirLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: admin.php');
    exit;
}

$id            = !empty($_POST['id']) ? (int) $_POST['id'] : null;
$titulo        = trim($_POST['titulo'] ?? '');
$slug          = strtolower(trim($_POST['slug'] ?? ''));
$conteudoHtml  = $_POST['conteudo_html'] ?? '';
$scriptPhp     = $_POST['script_php'] ?? '';

// Sanitiza o slug: só letras minúsculas, números, hífen e underline
$slug = preg_replace('/[^a-z0-9\-_]/', '', $slug);

if ($titulo === '' || $slug === '') {
    die('Título e slug são obrigatórios. <a href="admin.php">Voltar</a>');
}

if ($id) {
    $stmt = $pdo->prepare("
        UPDATE paginas
        SET titulo = :titulo, slug = :slug, conteudo_html = :conteudo, script_php = :script
        WHERE id = :id
    ");
    $stmt->execute([
        'titulo'   => $titulo,
        'slug'     => $slug,
        'conteudo' => $conteudoHtml,
        'script'   => $scriptPhp,
        'id'       => $id,
    ]);
} else {
    $stmt = $pdo->prepare("
        INSERT INTO paginas (titulo, slug, conteudo_html, script_php)
        VALUES (:titulo, :slug, :conteudo, :script)
        ON DUPLICATE KEY UPDATE
            titulo = VALUES(titulo),
            conteudo_html = VALUES(conteudo_html),
            script_php = VALUES(script_php)
    ");
    $stmt->execute([
        'titulo'   => $titulo,
        'slug'     => $slug,
        'conteudo' => $conteudoHtml,
        'script'   => $scriptPhp,
    ]);
}

header('Location: admin.php?msg=salvo');
exit;
