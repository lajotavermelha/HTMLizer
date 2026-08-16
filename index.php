<?php
require_once __DIR__ . '/db.php';

// ---------- Menu: lista todas as páginas cadastradas ----------
$menu = $pdo->query("SELECT slug, titulo FROM paginas ORDER BY titulo ASC")->fetchAll();

// ---------- Descobre qual página exibir ----------
$slug = $_GET['p'] ?? 'home';
$slug = preg_replace('/[^a-z0-9\-_]/i', '', $slug); // sanitiza

$stmt = $pdo->prepare("SELECT * FROM paginas WHERE slug = :slug LIMIT 1");
$stmt->execute(['slug' => $slug]);
$pagina = $stmt->fetch();

// ---------- Executa o script_php (se houver) e captura variáveis ----------
function executarScriptDaPagina(string $codigo, PDO $pdo): array {
    if (trim($codigo) === '') {
        return [];
    }
    try {
        eval($codigo);
    } catch (\Throwable $e) {
        echo '<p style="color:#c0392b">Erro ao executar script da página: '
            . htmlspecialchars($e->getMessage()) . '</p>';
    }
    $vars = get_defined_vars();
    unset($vars['codigo'], $vars['pdo']);
    return $vars;
}

$conteudoFinal = '<h1>Página não encontrada</h1><p>Verifique o endereço ou volte para o início.</p>';
$tituloPagina  = 'Não encontrada';

if ($pagina) {
    $tituloPagina = $pagina['titulo'];
    $variaveis    = executarScriptDaPagina($pagina['script_php'] ?? '', $pdo);

    $conteudoFinal = $pagina['conteudo_html'] ?? '';

    // Template simples: substitui {{variavel}} pelos valores definidos no script_php
    // Variáveis cujo nome começa com "html_" são inseridas como HTML puro (sem escapar) —
    // use isso só para HTML que o próprio script_php monta (ex: listas geradas em loop).
    // Todas as outras variáveis são sempre escapadas (texto seguro).
    foreach ($variaveis as $chave => $valor) {
        if (is_scalar($valor)) {
            if (str_starts_with($chave, 'html_')) {
                $conteudoFinal = str_replace('{{' . $chave . '}}', (string) $valor, $conteudoFinal);
            } else {
                $conteudoFinal = str_replace('{{' . $chave . '}}', htmlspecialchars((string) $valor), $conteudoFinal);
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= htmlspecialchars($tituloPagina) ?></title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@500;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
<style>
    :root {
        --bg: #0a0710;
        --surface: rgba(255,255,255,0.035);
        --surface-border: rgba(255,255,255,0.09);
        --text: #f5f3f7;
        --text-muted: #9c94ab;
        --accent: #a855f7;
        --accent-soft: #7c3aed;
    }
    * { box-sizing: border-box; }
    body {
        margin: 0;
        min-height: 100vh;
        font-family: 'Inter', -apple-system, Arial, sans-serif;
        background: var(--bg);
        color: var(--text);
        line-height: 1.6;
        position: relative;
        overflow-x: hidden;
    }
    /* Glow ambiente — assinatura visual da página */
    body::before {
        content: "";
        position: fixed;
        top: -10%;
        right: -15%;
        width: 70vw;
        height: 70vw;
        max-width: 900px;
        max-height: 900px;
        background: radial-gradient(circle, rgba(168,85,247,0.28) 0%, rgba(124,58,237,0.12) 40%, transparent 70%);
        filter: blur(10px);
        pointer-events: none;
        z-index: 0;
    }
    body::after {
        content: "";
        position: fixed;
        bottom: -20%;
        left: -10%;
        width: 55vw;
        height: 55vw;
        max-width: 700px;
        max-height: 700px;
        background: radial-gradient(circle, rgba(124,58,237,0.16) 0%, transparent 65%);
        pointer-events: none;
        z-index: 0;
    }

    header {
        position: relative;
        z-index: 1;
        padding: 20px 28px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        border-bottom: 1px solid var(--surface-border);
        backdrop-filter: blur(6px);
    }
    .brand-logo {
        font-family: 'Space Grotesk', sans-serif;
        font-size: 20px;
        font-weight: 700;
        color: var(--text);
        text-decoration: none;
        letter-spacing: 0.03em;
        display: flex;
        align-items: center;
    }
    .brand-logo span {
        color: var(--accent);
    }
    header h1 {
        font-family: 'Space Grotesk', sans-serif;
        font-size: 19px;
        font-weight: 700;
        margin: 0;
        letter-spacing: 0.02em;
    }
    nav { display: flex; align-items: center; gap: 4px; flex-wrap: wrap; }
    nav a {
        font-family: 'Space Grotesk', sans-serif;
        color: var(--text-muted);
        text-decoration: none;
        margin-left: 6px;
        padding: 7px 14px;
        font-size: 13px;
        font-weight: 500;
        letter-spacing: 0.02em;
        border-radius: 999px;
        transition: color .18s ease, background .18s ease;
    }
    nav a:hover {
        color: var(--text);
        background: var(--surface);
    }
    nav a.admin-link {
        border: 1px solid var(--surface-border);
        color: var(--text);
    }

    main {
        position: relative;
        z-index: 1;
        max-width: 860px;
        margin: 40px auto;
        padding: 0 20px;
    }
    main .page-card {
        background: var(--surface);
        border: 1px solid var(--surface-border);
        border-radius: 16px;
        padding: 36px;
        backdrop-filter: blur(4px);
    }
    main h1, main h2, main h3 {
        font-family: 'Space Grotesk', sans-serif;
        letter-spacing: 0.01em;
    }
    main a { color: var(--accent); }
    main code {
        background: rgba(255,255,255,0.06);
        color: #d8b4fe;
    }

    footer {
        position: relative;
        z-index: 1;
        text-align: center;
        font-size: 12px;
        color: var(--text-muted);
        padding: 28px 20px;
    }

    @media (prefers-reduced-motion: no-preference) {
        nav a { transition: color .18s ease, background .18s ease, transform .18s ease; }
    }
</style>
</head>
<body>

<header>
    <a href="?p=home" class="brand-logo">HTML<span>izer</span></a>
    <nav>
        <?php foreach ($menu as $item): ?>
            <a href="?p=<?= urlencode($item['slug']) ?>"<?= ($slug === $item['slug']) ? ' style="color:var(--text);background:var(--surface)"' : '' ?>><?= htmlspecialchars($item['titulo']) ?></a>
        <?php endforeach; ?>
        <a href="admin.php" class="admin-link">Admin</a>
    </nav>
</header>

<main>
    <div class="page-card">
        <?= $conteudoFinal ?>
    </div>
</main>

<footer>
    &copy; <?= date('Y') ?> — Todas as páginas seguem o mesmo layout definido aqui.
</footer>

</body>
</html>