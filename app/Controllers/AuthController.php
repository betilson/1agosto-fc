<?php

namespace App\Controllers;

use App\Core\Controller;

class AuthController extends Controller
{
    public function login()
    {
        $this->viewWithoutLayout('auth/login');
    }

    public function authenticate()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $email = $_POST['email'];
        $password = $_POST['password'];

        $userModel = new \App\Models\User();
        $user = $userModel->findByEmail($email);

        if ($user && password_verify($password, $user['password'])) {
            
            if ($user['is_blocked']) {
                $this->viewWithoutLayout('auth/login', ['error' => 'A sua conta encontra-se bloqueada. Contacte a administração.']);
                return;
            }

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['user_role'] = $user['role'];
            $_SESSION['user_permissions'] = isset($user['permissions']) ? json_decode($user['permissions'], true) : [];

            if ($user['role'] === 'admin') {
                $this->redirect('/admin/dashboard');
            } else {
                $this->redirect('/member/dashboard');
            }
        } else {
            // Show error
            $this->viewWithoutLayout('auth/login', ['error' => 'Credenciais inválidas. Por favor verifique o seu email e palavra-passe.']);
        }
    }

    public function register()
    {
        $this->viewWithoutLayout('auth/register');
    }

    public function store()
    {
        try {
            $userModel = new \App\Models\User();
            $userModel->name = $_POST['name'] ?? '';
            $userModel->email = $_POST['email'] ?? '';
            $userModel->password = $_POST['password'] ?? '';
            $userModel->role = 'member'; // Default role

            if ($userModel->create()) {
                $memberModel = new \App\Models\Member();
                $memberModel->user_id = $userModel->id;
                $memberModel->category = $_POST['category'] ?? '';
                $memberModel->card_type = $_POST['card_type'] ?? 'Bronze';
                $memberModel->phone = $_POST['phone'] ?? '';
                $memberModel->province = $_POST['province'] ?? '';
                $memberModel->municipality = $_POST['municipality'] ?? '';
                $memberModel->address = $_POST['address'] ?? '';
                
                // New fields
                $memberModel->bi = $_POST['bi'] ?? null;
                $memberModel->nip = $_POST['nip'] ?? null;
                $memberModel->military_rank = $_POST['military_rank'] ?? null;
                $memberModel->unit = $_POST['unit'] ?? null;

                // Generate a simple card number
                $memberModel->card_number = '1AGOSTO-' . date('Y') . '-' . str_pad($userModel->id, 5, '0', STR_PAD_LEFT);

                if ($memberModel->create()) {
                    // Redireciona para login usando header direto
                    $loginUrl = defined('BASE_URL') && BASE_URL !== '' ? BASE_URL . '/login' : '/login';
                    header("Location: " . $loginUrl);
                    exit;
                } else {
                    $this->viewWithoutLayout('auth/register', ['error' => 'Erro ao criar perfil de membro. Por favor tente novamente.']);
                }
            } else {
                $this->viewWithoutLayout('auth/register', ['error' => 'Erro ao criar conta. Email pode já estar registrado.']);
            }
        } catch (\Exception $e) {
            error_log("Registration error: " . $e->getMessage());
            $this->viewWithoutLayout('auth/register', ['error' => 'Ocorreu um erro. Por favor tente novamente.']);
        }
    }

    public function logout()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        // Limpa todas as variáveis de sessão
        $_SESSION = [];
        
        // Se o cookie de sessão existe, remove-o
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params["path"], $params["domain"],
                $params["secure"], $params["httponly"]
            );
        }
        
        // Destrói a sessão
        session_destroy();
        
        // Redireciona para a página inicial usando header direto para garantir funcionamento
        $homeUrl = defined('BASE_URL') && BASE_URL !== '' ? BASE_URL : '/';
        header("Location: " . $homeUrl);
        exit;
    }
}
