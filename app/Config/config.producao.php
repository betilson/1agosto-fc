<?php

// Base URL Configuration
// Para produção (servidor online) no subdomínio
$protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http';
$host = $_SERVER['HTTP_HOST'];
$scriptName = $_SERVER['SCRIPT_NAME'];
$baseDir = str_replace('\\', '/', dirname($scriptName));

// Remove index.php se existir
$baseDir = str_replace('/index.php', '', $baseDir);

// Se estiver na raiz, baseDir será '/'
if ($baseDir === '/') {
    $baseDir = '';
}

define('BASE_URL', $baseDir);
define('FULL_URL', $protocol . '://' . $host . $baseDir);
define('ASSETS_URL', BASE_URL . '/assets');
define('IMG_URL', ASSETS_URL . '/img');

// ============================================
// CONFIGURAÇÃO DO BANCO DE DADOS - PRODUÇÃO
// ============================================
define('DB_HOST', 'localhost');
define('DB_NAME', 'mrxexpre_1agosto');
define('DB_USER', 'mrxexpre_erp');
define('DB_PASS', 'Virenty927100#');
