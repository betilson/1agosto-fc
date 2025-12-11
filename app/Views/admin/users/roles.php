<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<div class="page-header mb-8">
    <div>
        <h1 class="page-title">Gestão de Cargos</h1>
        <p class="text-gray-500 mt-1">Configure os cargos disponíveis para administradores</p>
    </div>
    <a href="<?= url('admin/users/roles/create') ?>" class="btn btn-primary">
        <i class="fas fa-plus mr-2"></i> Novo Cargo
    </a>
</div>

<?php if (isset($_SESSION['success'])): ?>
    <div class="bg-green-50 border-l-4 border-green-500 text-green-700 p-4 rounded-lg mb-6">
        <div class="flex items-center">
            <i class="fas fa-check-circle mr-3"></i>
            <span><?= htmlspecialchars($_SESSION['success']) ?></span>
        </div>
    </div>
    <?php unset($_SESSION['success']); ?>
<?php endif; ?>

<?php if (isset($_SESSION['error'])): ?>
    <div class="bg-red-50 border-l-4 border-red-500 text-red-700 p-4 rounded-lg mb-6">
        <div class="flex items-center">
            <i class="fas fa-exclamation-circle mr-3"></i>
            <span><?= htmlspecialchars($_SESSION['error']) ?></span>
        </div>
    </div>
    <?php unset($_SESSION['error']); ?>
<?php endif; ?>

<div class="admin-card">
    <div class="admin-card-body p-0">
        <?php if (empty($roles)): ?>
            <div class="empty-state py-12">
                <div class="empty-state-icon">
                    <i class="fas fa-id-badge"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-800 mb-2">Nenhum cargo cadastrado</h3>
                <p class="text-gray-500 mb-4">Comece criando o primeiro cargo.</p>
                <a href="<?= url('admin/users/roles/create') ?>" class="btn btn-primary">
                    <i class="fas fa-plus mr-2"></i> Criar Cargo
                </a>
            </div>
        <?php else: ?>
            <div class="overflow-x-auto">
                <table class="admin-table w-full">
                    <thead>
                        <tr>
                            <th>Nome</th>
                            <th>Descrição</th>
                            <th class="text-center">Estado</th>
                            <th class="text-center">Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($roles as $role): ?>
                            <tr>
                                <td>
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-primary-500 to-primary-700 flex items-center justify-center text-white font-bold">
                                            <i class="fas fa-id-badge"></i>
                                        </div>
                                        <div>
                                            <p class="font-semibold text-gray-800"><?= htmlspecialchars($role['name']) ?></p>
                                            <p class="text-xs text-gray-500">ID: <?= $role['id'] ?></p>
                                        </div>
                                    </div>
                                </td>
                                <td class="text-gray-600"><?= htmlspecialchars($role['description'] ?? '-') ?></td>
                                <td class="text-center">
                                    <?php if ($role['is_active']): ?>
                                        <span class="badge badge-success">Ativo</span>
                                    <?php else: ?>
                                        <span class="badge badge-gray">Inativo</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center">
                                    <div class="flex items-center justify-center gap-2">
                                        <a href="<?= url('admin/users/roles/edit/' . $role['id']) ?>" class="action-btn action-btn-edit" title="Editar">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <a href="<?= url('admin/users/roles/delete/' . $role['id']) ?>" class="action-btn action-btn-delete" title="Excluir" onclick="return confirm('Tem certeza que deseja excluir este cargo?')">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>
