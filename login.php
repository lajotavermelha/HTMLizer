<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/auth.php';

$erro = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $senha = $_POST['senha'] ?? '';
    if (hash_equals(ADMIN_SENHA, $senha)) {
        $_SESSION['admin_logado'] = true;
        header('Location: admin.php');
        exit;
    } else {
        $erro = 'Senha incorreta.';
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Login — Admin</title>
<style>
    body{font-family:Arial,Helvetica,sans-serif;background:#f2f2f2;display:flex;height:100vh;align-items:center;justify-content:center;margin:0;}
    .box{background:#fff;padding:30px 40px;border-radius:8px;box-shadow:0 2px 8px rgba(0,0,0,.15);width:300px;}
    h2{margin-top:0;}
    input[type=password]{width:100%;padding:8px;margin:10px 0;box-sizing:border-box;}
    button{width:100%;padding:10px;background:#333;color:#fff;border:none;border-radius:4px;cursor:pointer;}
    button:hover{background:#555;}
    .erro{color:#c0392b;font-size:14px;}
</style>
</head>
<body>
    <div class="box">
        <h2>Acesso Restrito</h2>
        <?php if ($erro): ?><p class="erro"><?= htmlspecialchars($erro) ?></p><?php endif; ?>
        <form method="post">
            <input type="password" name="senha" placeholder="Senha" required autofocus>
            <button type="submit">Entrar</button>
        </form>
    </div>
</body>
</html>
