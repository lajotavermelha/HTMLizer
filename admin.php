<?php
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/auth.php';
exigirLogin();

// Se veio ?editar=ID, carrega os dados dessa página no formulário
$paginaEditando = null;
if (!empty($_GET['editar'])) {
    $stmt = $pdo->prepare("SELECT * FROM paginas WHERE id = :id LIMIT 1");
    $stmt->execute(['id' => (int) $_GET['editar']]);
    $paginaEditando = $stmt->fetch();
}

$paginas = $pdo->query("SELECT id, slug, titulo FROM paginas ORDER BY titulo ASC")->fetchAll();

$msg = $_GET['msg'] ?? '';
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Admin — Páginas</title>
<style>
    body{font-family:Arial,Helvetica,sans-serif;background:#f2f2f2;margin:0;padding:24px;}
    .wrap{max-width:900px;margin:0 auto;}
    .card{background:#fff;padding:24px;border-radius:8px;box-shadow:0 1px 4px rgba(0,0,0,.1);margin-bottom:24px;}
    h1{margin-top:0;}
    label{display:block;margin-top:14px;font-weight:bold;font-size:14px;}
    input[type=text]{width:100%;padding:8px;font-size:14px;box-sizing:border-box;}
    textarea{width:100%;padding:8px;font-family:monospace;font-size:13px;box-sizing:border-box;}
    .btn{margin-top:18px;padding:10px 20px;background:#1e1e2f;color:#fff;border:none;border-radius:4px;cursor:pointer;font-size:14px;}
    .btn:hover{background:#333;}
    table{width:100%;border-collapse:collapse;}
    th,td{text-align:left;padding:8px;border-bottom:1px solid #eee;font-size:14px;}
    a{color:#1e1e2f;}
    .top{display:flex;justify-content:space-between;align-items:center;}
    .aviso{background:#fff3cd;border:1px solid #ffe08a;padding:10px 14px;border-radius:6px;font-size:13px;margin-bottom:20px;}
    .ok{background:#d4edda;border:1px solid #a3d9a5;padding:10px 14px;border-radius:6px;font-size:13px;margin-bottom:20px;}

    .mode-toggle{display:flex;gap:6px;margin-top:14px;margin-bottom:6px;}
    .mode-btn{
        border:1px solid #ccc;background:#f4f4f4;color:#555;
        padding:6px 14px;border-radius:6px;font-size:13px;font-weight:600;
        cursor:pointer;
    }
    .mode-btn.active{background:#1e1e2f;color:#fff;border-color:#1e1e2f;}
    .file-input-wrap{display:none;padding:10px;border:1px dashed #ccc;border-radius:6px;background:#fafafa;}
    .file-input-wrap input[type=file]{font-size:13px;}
    .file-info{font-size:12px;color:#16a34a;margin-top:6px;font-weight:600;}
</style>
</head>
<body>
<div class="wrap">

    <div class="top">
        <h1>Painel de Páginas</h1>
        <div>
            <a href="index.php" style="margin-right:14px;">← Início</a>
            <a href="logout.php">Sair</a>
        </div>
    </div>

    <?php if ($msg === 'salvo'): ?>
        <div class="ok">Página salva com sucesso.</div>
    <?php elseif ($msg === 'excluido'): ?>
        <div class="ok">Página excluída.</div>
    <?php endif; ?>

    <div class="aviso">
        ⚠️ O campo "Script PHP" é executado com <code>eval()</code> diretamente no servidor.
        Qualquer código colado ali roda com acesso total ao banco de dados e ao servidor.
        Só cole scripts em que você confia 100%.
    </div>

    <div class="card">
        <h2><?= $paginaEditando ? 'Editar página' : 'Nova página' ?></h2>
        <form method="post" action="salvar.php">
            <input type="hidden" name="id" value="<?= htmlspecialchars($paginaEditando['id'] ?? '') ?>">

            <label>Título</label>
            <input type="text" name="titulo" required
                   value="<?= htmlspecialchars($paginaEditando['titulo'] ?? '') ?>">

            <label>Slug (endereço da URL, ex: sobre-nos)</label>
            <input type="text" name="slug" required pattern="[a-z0-9\-_]+"
                   value="<?= htmlspecialchars($paginaEditando['slug'] ?? '') ?>">

            <label>Conteúdo HTML (use {{variavel}} para exibir dados vindos do script PHP)</label>
            <div class="mode-toggle" data-target="conteudo_html">
                <button type="button" class="mode-btn active" data-mode="paste">✏️ Colar texto</button>
                <button type="button" class="mode-btn" data-mode="file">📁 Enviar arquivo</button>
            </div>
            <textarea name="conteudo_html" id="conteudo_html" rows="10"><?= htmlspecialchars($paginaEditando['conteudo_html'] ?? '') ?></textarea>
            <div class="file-input-wrap" id="conteudo_html-file-wrap">
                <input type="file" id="conteudo_html-file-input" accept=".html,.htm,.txt">
                <div class="file-info" id="conteudo_html-file-info"></div>
            </div>

            <label>Script PHP (opcional — roda antes do HTML acima; use $pdo para consultas)</label>
            <div class="mode-toggle" data-target="script_php">
                <button type="button" class="mode-btn active" data-mode="paste">✏️ Colar texto</button>
                <button type="button" class="mode-btn" data-mode="file">📁 Enviar arquivo</button>
            </div>
            <textarea name="script_php" id="script_php" rows="8" placeholder="Ex: $stmt = $pdo->query('SELECT COUNT(*) as total FROM paginas'); $total = $stmt->fetch()['total'];"><?= htmlspecialchars($paginaEditando['script_php'] ?? '') ?></textarea>
            <div class="file-input-wrap" id="script_php-file-wrap">
                <input type="file" id="script_php-file-input" accept=".php,.txt">
                <div class="file-info" id="script_php-file-info"></div>
            </div>

            <button class="btn" type="submit">Salvar</button>
        </form>
    </div>

    <div class="card">
        <h2>Páginas cadastradas</h2>
        <table>
            <tr><th>Título</th><th>Slug</th><th></th></tr>
            <?php foreach ($paginas as $p): ?>
            <tr>
                <td><?= htmlspecialchars($p['titulo']) ?></td>
                <td>/?p=<?= htmlspecialchars($p['slug']) ?></td>
                <td>
                    <a href="admin.php?editar=<?= $p['id'] ?>">Editar</a> |
                    <a href="excluir.php?id=<?= $p['id'] ?>" onclick="return confirm('Excluir esta página?');">Excluir</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
    </div>

</div>

<script>
    function configurarToggle(fieldId) {
        const toggle = document.querySelector('[data-target="' + fieldId + '"]');
        const textarea = document.getElementById(fieldId);
        const fileWrap = document.getElementById(fieldId + '-file-wrap');
        const fileInput = document.getElementById(fieldId + '-file-input');
        const fileInfo = document.getElementById(fieldId + '-file-info');

        toggle.querySelectorAll('.mode-btn').forEach(function (btn) {
            btn.addEventListener('click', function () {
                toggle.querySelectorAll('.mode-btn').forEach(function (b) { b.classList.remove('active'); });
                btn.classList.add('active');

                if (btn.dataset.mode === 'file') {
                    textarea.style.display = 'none';
                    fileWrap.style.display = 'block';
                } else {
                    textarea.style.display = 'block';
                    fileWrap.style.display = 'none';
                }
            });
        });

        fileInput.addEventListener('change', function () {
            const file = fileInput.files[0];
            if (!file) return;

            const reader = new FileReader();
            reader.onload = function (e) {
                textarea.value = e.target.result;
                fileInfo.textContent = '✓ ' + file.name + ' carregado (' + e.target.result.length + ' caracteres)';
            };
            reader.onerror = function () {
                fileInfo.textContent = '✗ Erro ao ler o arquivo.';
            };
            reader.readAsText(file, 'UTF-8');
        });
    }

    configurarToggle('conteudo_html');
    configurarToggle('script_php');
</script>
</body>
</html>