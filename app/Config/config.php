<?php

// Base URL Configuration
// Detecta automaticamente o ambiente
$protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http';
$host = $_SERVER['HTTP_HOST'] ?? 'localhost';

// Detecta ambiente baseado no host
$isProduction = (strpos($host, 'mrx-express.com') !== false || strpos($host, '1agosto') !== false);

// Determina o diretório base
if ($isProduction) {
    // Servidor online - aplicação está na raiz
    $baseDir = '';
} else {
    // Servidor local XAMPP - detecta subpasta automaticamente
    $scriptName = $_SERVER['SCRIPT_NAME'] ?? '';
    $requestUri = $_SERVER['REQUEST_URI'] ?? '/';
    
    // Obtém o diretório do script
    $scriptDir = str_replace('\\', '/', dirname($scriptName));
    
    // Remove /index.php se existir
    $scriptDir = str_replace('/index.php', '', $scriptDir);
    
    // Se está na raiz, não precisa de baseDir
    if ($scriptDir === '/' || $scriptDir === '') {
        $baseDir = '';
    } else {
        $baseDir = $scriptDir;
    }
}

// Se a variável de ambiente BASE_URL estiver definida, usa-a (sobrescreve a detecção automática)
$envBaseUrl = getenv('BASE_URL');
if ($envBaseUrl && strtolower($envBaseUrl) !== 'false') {
    define('BASE_URL', rtrim($envBaseUrl, '/'));
    define('FULL_URL', BASE_URL);
} else {
    define('BASE_URL', $baseDir);
    define('FULL_URL', $protocol . '://' . $host . $baseDir);
}
define('ASSETS_URL', BASE_URL . '/assets');
define('IMG_URL', ASSETS_URL . '/img');

// ============================================
// CONFIGURAÇÃO DO BANCO DE DADOS
// ============================================
if ($isProduction) {
    // PRODUÇÃO - Servidor mrx-express.com
    define('DB_HOST', 'localhost');
    define('DB_NAME', 'mrxexpre_1agosto');
    define('DB_USER', 'mrxexpre_erp');
    define('DB_PASS', 'Virenty927100#');
} else {
    // DESENVOLVIMENTO - XAMPP Local
    define('DB_HOST', getenv('DB_HOST') ?: 'localhost');
    define('DB_NAME', getenv('DB_NAME') ?: '1agosto');
    define('DB_USER', getenv('DB_USER') ?: 'root');
    define('DB_PASS', getenv('DB_PASS') ?: '');
}
