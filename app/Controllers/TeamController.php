<?php

namespace App\Controllers;

use App\Core\Controller;

class TeamController extends Controller
{
    public function view($view, $params = [])
    {
        foreach ($params as $key => $value) {
            $$key = $value;
        }

        ob_start();
        include_once __DIR__ . "/../Views/$view.php";
        $content = ob_get_clean();

        include_once __DIR__ . "/../Views/admin/layout.php";
    }

    public function index()
    {
        $teamModel = new \App\Models\Team();
        $players = $teamModel->readAll();

        $this->view('admin/team/index', ['players' => $players]);
    }

    public function create()
    {
        $this->view('admin/team/create');
    }

    public function store()
    {
        // DEBUG LOGGING (only if writable to avoid 500 errors)
        $logFile = __DIR__ . '/../../debug_upload.txt';
        $log = "--- STORE CALLED ---\n";
        $log .= "POST: " . print_r($_POST, true) . "\n";
        $log .= "FILES: " . print_r($_FILES, true) . "\n";
        if (is_writable(dirname($logFile)) || (file_exists($logFile) && is_writable($logFile))) {
            @file_put_contents($logFile, $log, FILE_APPEND);
        }

        $player = new \App\Models\Team();
        $player->name = $_POST['name'];
        $player->position = $_POST['position'];
        $player->number = $_POST['number'];
        $player->nationality = $_POST['nationality'];
        $player->birth_date = $_POST['birth_date'];
        $player->height = $_POST['height'];
        $player->weight = $_POST['weight'];

        // Handle Image Upload
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $uploadDir = __DIR__ . '/../../assets/img/players/';
            
            // Ensure directory exists
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }

            $extension = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
            $filename = 'player_' . time() . '.' . $extension;
            
            if (move_uploaded_file($_FILES['image']['tmp_name'], $uploadDir . $filename)) {
                $player->image = 'players/' . $filename;
                if (is_writable(dirname($logFile)) || (file_exists($logFile) && is_writable($logFile))) {
                    @file_put_contents($logFile, "Upload Success: $filename\n", FILE_APPEND);
                }
            } else {
                // Failed to move file
                $player->image = 'default_player.png';
                if (is_writable(dirname($logFile)) || (file_exists($logFile) && is_writable($logFile))) {
                    @file_put_contents($logFile, "Move Failed\n", FILE_APPEND);
                }
            }
        } else {
            // No file or upload error
            $player->image = 'default_player.png';
            if (is_writable(dirname($logFile)) || (file_exists($logFile) && is_writable($logFile))) {
                @file_put_contents($logFile, "No File or Error: " . ($_FILES['image']['error'] ?? 'Not Set') . "\n", FILE_APPEND);
            }
        }

        if ($player->create()) {
            $this->redirect('/admin/team');
        } else {
            echo "Erro ao criar jogador.";
        }
    }

    public function update($id)
    {
        // DEBUG LOGGING (only if writable to avoid 500 errors)
        $logFile = __DIR__ . '/../../debug_upload.txt';
        $log = "--- UPDATE CALLED ($id) ---\n";
        $log .= "POST: " . print_r($_POST, true) . "\n";
        $log .= "FILES: " . print_r($_FILES, true) . "\n";
        if (is_writable(dirname($logFile)) || (file_exists($logFile) && is_writable($logFile))) {
            @file_put_contents($logFile, $log, FILE_APPEND);
        }

        $player = new \App\Models\Team();
        $player->id = $id;
        $player->name = $_POST['name'];
        $player->position = $_POST['position'];
        $player->number = $_POST['number'];
        $player->nationality = $_POST['nationality'];
        $player->birth_date = $_POST['birth_date'];
        $player->height = $_POST['height'];
        $player->weight = $_POST['weight'];

        // Get existing player data to preserve image if needed
        $existing = $player->find($id);
        
        // Handle Image Upload
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $uploadDir = __DIR__ . '/../../assets/img/players/';
            
            // Ensure directory exists
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }

            $extension = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
            $filename = 'player_' . time() . '.' . $extension;
            
            if (move_uploaded_file($_FILES['image']['tmp_name'], $uploadDir . $filename)) {
                $player->image = 'players/' . $filename;
                if (is_writable(dirname($logFile)) || (file_exists($logFile) && is_writable($logFile))) {
                    @file_put_contents($logFile, "Upload Success: $filename\n", FILE_APPEND);
                }
            } else {
                // If upload fails, keep existing
                $player->image = $existing['image'];
                if (is_writable(dirname($logFile)) || (file_exists($logFile) && is_writable($logFile))) {
                    @file_put_contents($logFile, "Move Failed\n", FILE_APPEND);
                }
            }
        } else {
            // No new file uploaded, keep existing
            $player->image = $existing['image'];
            if (is_writable(dirname($logFile)) || (file_exists($logFile) && is_writable($logFile))) {
                @file_put_contents($logFile, "No File or Error: " . ($_FILES['image']['error'] ?? 'Not Set') . "\n", FILE_APPEND);
            }
        }

        if ($player->update()) {
            $this->redirect('/admin/team');
        } else {
            echo "Erro ao atualizar jogador.";
        }
    }

    public function delete($id)
    {
        $player = new \App\Models\Team();
        $player->id = $id;

        if ($player->delete()) {
            $this->redirect('/admin/team');
        } else {
            echo "Erro ao eliminar jogador.";
        }
    }
}
