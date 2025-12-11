<?php
/**
 * Admin User Form (Create/Edit)
 */
$isEdit = isset($user);
$title = $isEdit ? 'Editar Administrador' : 'Novo Administrador';
$action = $isEdit ? url('admin/users/update/' . $user['id']) : url('admin/users/store');

$permissions = [
    'dashboard_view' => 'Ver Painel Principal',
    'members_view' => 'Ver Sócios (Leitura)',
    'members_manage' => 'Gerir Sócios (Criar/Editar/Excluir)',
    'financial_manage' => 'Gestão Financeira (Quotas/Pagamentos)',
    'shop_manage' => 'Gestão da Loja',
    'content_manage' => 'Gerir Notícias e Jogos',
    'settings_manage' => 'Configurações do Sistema',
    'settings_general' => 'Configurações Gerais',
    'system_backup' => 'Backup do Sistema',
    'system_info' => 'Informações do Sistema',
    'users_manage' => 'Gerir Administradores (Super Admin)'
];

$userPerms = $user['permissions'] ?? [];
?>

<div class="page-header">
    <div>
        <h1 class="page-title"><?= $title ?></h1>
        <a href="<?= url('admin/users') ?>" class="text-gray-500 hover:text-gray-700">
            <i class="fas fa-arrow-left mr-1"></i> Voltar
        </a>
    </div>
</div>

<div class="max-w-4xl mx-auto">
    <div class="admin-card">
        <form action="<?= $action ?>" method="POST" class="admin-card-body space-y-6">
            
            <!-- Basic Info -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="form-group">
                    <label class="form-label">Nome Completo</label>
                    <input type="text" name="name" class="form-input" value="<?= htmlspecialchars($user['name'] ?? '') ?>" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-input" value="<?= htmlspecialchars($user['email'] ?? '') ?>" required>
                </div>
            </div>

            <?php if ($isEdit): ?>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="form-group">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-input">
                        <option value="active" <?= ($user['status'] ?? '') === 'active' ? 'selected' : '' ?>>Ativo</option>
                        <option value="blocked" <?= ($user['status'] ?? '') === 'blocked' ? 'selected' : '' ?>>Bloqueado</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Cargo</label>
                    <select name="role_id" class="form-input">
                        <option value="">-- Selecione um cargo --</option>
                        <?php foreach ($roles ?? [] as $role): ?>
                            <option value="<?= $role['id'] ?>" <?= ($user['role_id'] ?? '') == $role['id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($role['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <?php else: ?>
                <div class="form-group">
                    <label class="form-label">Cargo</label>
                    <select name="role_id" class="form-input">
                        <option value="">-- Selecione um cargo --</option>
                        <?php foreach ($roles ?? [] as $role): ?>
                            <option value="<?= $role['id'] ?>"><?= htmlspecialchars($role['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="bg-blue-50 text-blue-800 p-4 rounded-lg text-sm">
                    <i class="fas fa-info-circle mr-2"></i>
                    A senha padrão para novos usuários é <strong>123456</strong>. O usuário poderá alterá-la no primeiro acesso.
                </div>
            <?php endif; ?>

            <div class="border-t border-gray-100 pt-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Permissões de Acesso</h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <?php foreach ($permissions as $slug => $label): ?>
                    <label class="flex items-center space-x-3 p-3 border rounded-lg hover:bg-gray-50 cursor-pointer transition">
                        <input type="checkbox" name="permissions[]" value="<?= $slug ?>" 
                               class="h-5 w-5 text-red-600 focus:ring-red-500 border-gray-300 rounded"
                               <?= in_array($slug, $userPerms) ? 'checked' : '' ?>>
                        <span class="text-gray-700 font-medium"><?= $label ?></span>
                    </label>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="flex justify-end pt-6">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save mr-2"></i> Salvar
                </button>
            </div>
        </form>
    </div>
</div>
