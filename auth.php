<?php
// Autenticação mínima (uma senha só, sem cadastro de usuários).
// Chamar exigirLogin() no topo de qualquer página protegida.

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function exigirLogin() {
    if (empty($_SESSION['admin_logado'])) {
        header('Location: login.php');
        exit;
    }
}
