<?php

namespace App\Controllers;

use App\Core\Controller;

class AdminUserController extends AdminController
{
    // Helper to get all roles
    private function getRoles($conn)
    {
        // Ensure table exists
        try {
            $conn->exec("CREATE TABLE IF NOT EXISTS admin_roles (
                id INT AUTO_INCREMENT PRIMARY KEY,
                name VARCHAR(100) NOT NULL,
                description VARCHAR(255) DEFAULT NULL,
                is_active TINYINT(1) DEFAULT 1,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
            )");
            
            // Add role_id to users if not exists
            try {
                $conn->exec("ALTER TABLE users ADD COLUMN role_id INT DEFAULT NULL");
            } catch (\Exception $e) { /* Column exists */ }
            
            // Check if roles exist, if not insert defaults
            $check = $conn->query("SELECT COUNT(*) FROM admin_roles")->fetchColumn();
            if ($check == 0) {
                $conn->exec("INSERT INTO admin_roles (name, description) VALUES
                    ('Super Administrador', 'Acesso total ao sistema'),
                    ('Administrador', 'Administrador geral do sistema'),
                    ('Gestor de Sócios', 'Gestão de sócios e quotas'),
                    ('Gestor de Conteúdo', 'Gestão de notícias e jogos'),
                    ('Gestor Financeiro', 'Gestão de pagamentos e relatórios'),
                    ('Gestor de Loja', 'Gestão de produtos e vendas'),
                    ('Atendimento', 'Suporte e atendimento a sócios'),
                    ('Secretário', 'Funções administrativas gerais'),
                    ('Diretor Técnico', 'Direção técnica desportiva'),
                    ('Presidente', 'Presidente do clube')
                ");
            }
        } catch (\Exception $e) {
            error_log("Error ensuring roles table: " . $e->getMessage());
        }
        
        $stmt = $conn->query("SELECT * FROM admin_roles WHERE is_active = 1 ORDER BY name");
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function index()
    {
        $this->checkAdminAuth();
        
        $db = new \App\Core\Database();
        $conn = $db->connect();
        
        // Ensure roles exist
        $this->getRoles($conn);

        $stmt = $conn->query("
            SELECT u.*, r.name as role_name 
            FROM users u 
            LEFT JOIN admin_roles r ON u.role_id = r.id 
            WHERE u.role = 'admin' 
            ORDER BY u.created_at DESC
        ");
        $users = $stmt->fetchAll(\PDO::FETCH_ASSOC);

        $this->view('admin/users/index', ['users' => $users]);
    }

    public function create()
    {
        $this->checkAdminAuth();
        
        $db = new \App\Core\Database();
        $conn = $db->connect();
        $roles = $this->getRoles($conn);
        
        $this->view('admin/users/form', ['roles' => $roles]);
    }

    public function store()
    {
        $this->checkAdminAuth();

        $name = $_POST['name'] ?? '';
        $email = $_POST['email'] ?? '';
        $permissions = $_POST['permissions'] ?? [];
        $role_id = $_POST['role_id'] ?? null;
        
        // Default password as requested
        $password = password_hash('123456', PASSWORD_DEFAULT);

        $db = new \App\Core\Database();
        $conn = $db->connect();

        try {
            // Check email
            $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
            $stmt->execute([$email]);
            if ($stmt->fetch()) {
                $_SESSION['error'] = 'Email já cadastrado.';
                $this->redirect('/admin/users/create');
                return;
            }

            $stmt = $conn->prepare("
                INSERT INTO users (name, email, password, role, permissions, role_id, status, created_at) 
                VALUES (?, ?, ?, 'admin', ?, ?, 'active', NOW())
            ");
            
            $jsonPermissions = json_encode($permissions);
            $roleIdValue = !empty($role_id) ? $role_id : null;
            
            if ($stmt->execute([$name, $email, $password, $jsonPermissions, $roleIdValue])) {
                $_SESSION['success'] = 'Administrador criado com sucesso. Senha padrão: 123456';
                $this->redirect('/admin/users');
            } else {
                $_SESSION['error'] = 'Erro ao criar administrador.';
                $this->redirect('/admin/users/create');
            }
        } catch (\PDOException $e) {
            error_log("Error creating admin: " . $e->getMessage());
            $_SESSION['error'] = 'Erro no banco de dados.';
            $this->redirect('/admin/users/create');
        }
    }

    public function edit($id)
    {
        $this->checkAdminAuth();
        
        $db = new \App\Core\Database();
        $conn = $db->connect();

        $stmt = $conn->prepare("SELECT * FROM users WHERE id = ? AND role = 'admin'");
        $stmt->execute([$id]);
        $user = $stmt->fetch(\PDO::FETCH_ASSOC);

        if (!$user) {
            $_SESSION['error'] = 'Usuário não encontrado.';
            $this->redirect('/admin/users');
            return;
        }

        $user['permissions'] = json_decode($user['permissions'] ?? '[]', true);
        $roles = $this->getRoles($conn);

        $this->view('admin/users/form', ['user' => $user, 'roles' => $roles]);
    }

    public function update($id)
    {
        $this->checkAdminAuth();

        $name = $_POST['name'] ?? '';
        $email = $_POST['email'] ?? '';
        $status = $_POST['status'] ?? 'active';
        $permissions = $_POST['permissions'] ?? [];
        $role_id = $_POST['role_id'] ?? null;

        $db = new \App\Core\Database();
        $conn = $db->connect();

        try {
            // Check email (exclude self)
            $stmt = $conn->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
            $stmt->execute([$email, $id]);
            if ($stmt->fetch()) {
                $_SESSION['error'] = 'Email já cadastrado.';
                $this->redirect('/admin/users/edit/' . $id);
                return;
            }

            $stmt = $conn->prepare("
                UPDATE users 
                SET name = ?, email = ?, permissions = ?, status = ?, role_id = ?
                WHERE id = ? AND role = 'admin'
            ");
            
            $jsonPermissions = json_encode($permissions);
            $roleIdValue = !empty($role_id) ? $role_id : null;
            
            if ($stmt->execute([$name, $email, $jsonPermissions, $status, $roleIdValue, $id])) {
                $_SESSION['success'] = 'Administrador atualizado com sucesso.';
                $this->redirect('/admin/users');
            } else {
                $_SESSION['error'] = 'Erro ao atualizar administrador.';
                $this->redirect('/admin/users/edit/' . $id);
            }
        } catch (\PDOException $e) {
            error_log("Error updating admin: " . $e->getMessage());
            $_SESSION['error'] = 'Erro no banco de dados.';
            $this->redirect('/admin/users/edit/' . $id);
        }
    }

    // ============== ROLES (CARGOS) CRUD ==============

    public function roles()
    {
        $this->checkAdminAuth();
        
        $db = new \App\Core\Database();
        $conn = $db->connect();
        
        // Ensure roles exist
        $this->getRoles($conn);
        
        // Get all roles including inactive
        $stmt = $conn->query("SELECT * FROM admin_roles ORDER BY name");
        $allRoles = $stmt->fetchAll(\PDO::FETCH_ASSOC);

        $this->view('admin/users/roles', ['roles' => $allRoles]);
    }

    public function createRole()
    {
        $this->checkAdminAuth();
        $this->view('admin/users/role_form');
    }

    public function storeRole()
    {
        $this->checkAdminAuth();

        $name = trim($_POST['name'] ?? '');
        $description = trim($_POST['description'] ?? '');

        if (empty($name)) {
            $_SESSION['error'] = 'O nome do cargo é obrigatório.';
            $this->redirect('/admin/users/roles/create');
            return;
        }

        $db = new \App\Core\Database();
        $conn = $db->connect();

        try {
            $stmt = $conn->prepare("INSERT INTO admin_roles (name, description) VALUES (?, ?)");
            if ($stmt->execute([$name, $description])) {
                $_SESSION['success'] = 'Cargo criado com sucesso.';
                $this->redirect('/admin/users/roles');
            } else {
                $_SESSION['error'] = 'Erro ao criar cargo.';
                $this->redirect('/admin/users/roles/create');
            }
        } catch (\PDOException $e) {
            error_log("Error creating role: " . $e->getMessage());
            $_SESSION['error'] = 'Erro no banco de dados.';
            $this->redirect('/admin/users/roles/create');
        }
    }

    public function editRole($id)
    {
        $this->checkAdminAuth();
        
        $db = new \App\Core\Database();
        $conn = $db->connect();

        $stmt = $conn->prepare("SELECT * FROM admin_roles WHERE id = ?");
        $stmt->execute([$id]);
        $role = $stmt->fetch(\PDO::FETCH_ASSOC);

        if (!$role) {
            $_SESSION['error'] = 'Cargo não encontrado.';
            $this->redirect('/admin/users/roles');
            return;
        }

        $this->view('admin/users/role_form', ['role' => $role]);
    }

    public function updateRole($id)
    {
        $this->checkAdminAuth();

        $name = trim($_POST['name'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $is_active = isset($_POST['is_active']) ? 1 : 0;

        if (empty($name)) {
            $_SESSION['error'] = 'O nome do cargo é obrigatório.';
            $this->redirect('/admin/users/roles/edit/' . $id);
            return;
        }

        $db = new \App\Core\Database();
        $conn = $db->connect();

        try {
            $stmt = $conn->prepare("UPDATE admin_roles SET name = ?, description = ?, is_active = ? WHERE id = ?");
            if ($stmt->execute([$name, $description, $is_active, $id])) {
                $_SESSION['success'] = 'Cargo atualizado com sucesso.';
                $this->redirect('/admin/users/roles');
            } else {
                $_SESSION['error'] = 'Erro ao atualizar cargo.';
                $this->redirect('/admin/users/roles/edit/' . $id);
            }
        } catch (\PDOException $e) {
            error_log("Error updating role: " . $e->getMessage());
            $_SESSION['error'] = 'Erro no banco de dados.';
            $this->redirect('/admin/users/roles/edit/' . $id);
        }
    }

    public function deleteRole($id)
    {
        $this->checkAdminAuth();

        $db = new \App\Core\Database();
        $conn = $db->connect();

        try {
            // Check if role is in use
            $stmt = $conn->prepare("SELECT COUNT(*) FROM users WHERE role_id = ?");
            $stmt->execute([$id]);
            if ($stmt->fetchColumn() > 0) {
                $_SESSION['error'] = 'Este cargo está em uso e não pode ser excluído. Desative-o em vez disso.';
                $this->redirect('/admin/users/roles');
                return;
            }

            $stmt = $conn->prepare("DELETE FROM admin_roles WHERE id = ?");
            if ($stmt->execute([$id])) {
                $_SESSION['success'] = 'Cargo excluído com sucesso.';
            } else {
                $_SESSION['error'] = 'Erro ao excluir cargo.';
            }
        } catch (\PDOException $e) {
            error_log("Error deleting role: " . $e->getMessage());
            $_SESSION['error'] = 'Erro no banco de dados.';
        }

        $this->redirect('/admin/users/roles');
    }
}
