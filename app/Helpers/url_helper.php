<?php

/**
 * URL Helper Functions
 * Funções para gerar URLs corretas em qualquer ambiente
 */

/**
 * Gera URL completa baseada no caminho relativo
 * @param string $path Caminho relativo (ex: '/games' ou 'games')
 * @return string URL completa
 */
function url($path = '')
{
    $path = ltrim($path, '/');
    $baseUrl = defined('BASE_URL') ? BASE_URL : '';
    
    // Se path está vazio, retorna a raiz
    if ($path === '') {
        return $baseUrl === '' ? '/' : $baseUrl;
    }
    
    return $baseUrl . '/' . $path;
}

/**
 * Gera URL para assets
 * @param string $path Caminho relativo dentro de assets (ex: 'css/style.css')
 * @return string URL completa para o asset
 */
function asset($path = '')
{
    $path = ltrim($path, '/');
    $assetsUrl = defined('ASSETS_URL') ? ASSETS_URL : (defined('BASE_URL') ? BASE_URL . '/assets' : '/assets');
    return $assetsUrl . ($path ? '/' . $path : '');
}

/**
 * Gera URL para imagens
 * @param string $filename Nome do arquivo de imagem (ex: 'logo.png')
 * @return string URL completa para a imagem
 */
function img($filename = '')
{
    $filename = ltrim($filename, '/');
    $imgUrl = defined('IMG_URL') ? IMG_URL : (defined('ASSETS_URL') ? ASSETS_URL . '/img' : '/assets/img');
    return $imgUrl . ($filename ? '/' . $filename : '');
}

/**
 * Redireciona para uma URL
 * @param string $path Caminho para redirecionar
 */
function redirect($path = '')
{
    header('Location: ' . url($path));
    exit;
}

/**
 * Verifica se a URL atual corresponde ao caminho fornecido
 * @param string $path Caminho para verificar
 * @return bool
 */
function is_active($path)
{
    $currentPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
    $baseUrl = defined('BASE_URL') ? BASE_URL : '';
    $basePath = $baseUrl . '/' . ltrim($path, '/');
    return $currentPath === $basePath || $currentPath === $basePath . '/';
}
