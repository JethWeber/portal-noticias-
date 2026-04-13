<?php
// Exibir erros no navegador para facilitar o desenvolvimento
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);


// Configuração de Fuso Horário (Angola)
date_default_timezone_set('Africa/Luanda');

// Constantes Globais do Sistema
define('BASE_URL', 'http://localhost:8080'); // O endereço que você configurou no docker-compose
define('SITE_NAME', 'Portal de Notícias - Colégio Ngalaxe e Filhos');

// Caminho absoluto para a pasta de imagens (para upload de fotos das notícias)
define('UPLOAD_PATH', __DIR__ . '/../images/');

// Inicia a sessão globalmente para todo o site (necessário para login)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

?>