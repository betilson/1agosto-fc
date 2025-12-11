<?php

namespace App\Core;

class Controller
{
    public function view($view, $params = [])
    {
        foreach ($params as $key => $value) {
            $$key = $value;
        }

        ob_start();
        $viewFile = __DIR__ . "/../Views/$view.php";
        if (!file_exists($viewFile)) {
            error_log("View file not found: $viewFile");
            http_response_code(500);
            echo "Erro: View não encontrada.";
            return;
        }
        include_once $viewFile;
        $content = ob_get_clean();

        $layoutFile = __DIR__ . "/../Views/layout.php";
        if (!file_exists($layoutFile)) {
            echo $content; // Just output content if layout doesn't exist
            return;
        }
        include_once $layoutFile;
    }

    public function redirect($url)
    {
        // Remove leading slash to avoid double slashes if url() helper handles it, 
        // but url() helper expects relative path. 
        // If $url starts with /, url() helper might append it to BASE_URL.
        // Let's check url_helper.php again.
        // url() does ltrim($path, '/').

        if (!function_exists('url')) {
            error_log("url() helper function not found");
            http_response_code(500);
            echo "Erro interno do servidor.";
            exit;
        }
        header("Location: " . url($url));
        exit;
    }

    public function viewWithoutLayout($view, $params = [])
    {
        foreach ($params as $key => $value) {
            $$key = $value;
        }

        $viewFile = __DIR__ . "/../Views/$view.php";
        if (!file_exists($viewFile)) {
            error_log("View file not found: $viewFile");
            http_response_code(500);
            echo "Erro: View não encontrada.";
            return;
        }
        include_once $viewFile;
    }
}
