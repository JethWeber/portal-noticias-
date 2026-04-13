<?php
// Este ficheiro contém as funções de segurança para proteger as páginas
require_once __DIR__ . '/config.php';

// Inicia a sessão se ainda não estiver iniciada
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function verificarLogado() {
    if (!isset($_SESSION['usuario_id'])) {
        header("Location: ../login.php");
        exit;
    }
}


function verificarGestor() {
    verificarLogado();
    if ($_SESSION['usuario_perfil'] !== 'Gestor') {
        die("Acesso negado: Esta área é exclusiva para Gestores do Colégio.");
    }
}


// NOVA FUNÇÃO: Bloqueia quem não tem o perfil necessário
function permitirApenas($perfis_permitidos = []) {
    verificarLogado();
    
    if (!in_array($_SESSION['usuario_perfil'], $perfis_permitidos)) {
        // Se for um Aluno a tentar entrar no Admin, mandamos para a Home com erro
        header("Location: ../index.php?erro=sem_permissao");
        exit;
    }
}
?>