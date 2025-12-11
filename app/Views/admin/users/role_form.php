<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$isEdit = isset($role);
$pageTitle = $isEdit ? 'Editar Cargo' : 'Novo Cargo';
?>

<div class="page-header mb-8">
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h1 class="page-title"><?= $pageTitle ?></h1>
            <p class="text-gray-500 mt-1"><?= $isEdit ? 'Atualize as informações do cargo' : 'Preencha os dados do novo cargo' ?></p>
        </div>
        <a href="<?= url('admin/users/roles') ?>" class="btn btn-secondary">
            <i class="fas fa-arrow-left mr-2"></i> Voltar
        </a>
    </div>
</div>

<?php if (isset($_SESSION['error'])): ?>
    <div class="bg-red-50 border-l-4 border-red-500 text-red-700 p-4 rounded-lg mb-6">
        <div class="flex items-center">
            <i class="fas fa-exclamation-circle mr-3"></i>
            <span><?= htmlspecialchars($_SESSION['error']) ?></span>
        </div>
    </div>
    <?php unset($_SESSION['error']); ?>
<?php endif; ?>

<div class="admin-card max-w-2xl">
    <div class="admin-card-header">
        <h3 class="font-semibold text-gray-800">
            <i class="fas fa-id-badge text-primary-500 mr-2"></i>
            Informações do Cargo
        </h3>
    </div>
    <div class="admin-card-body">
        <form action="<?= url($isEdit ? 'admin/users/roles/update/' . $role['id'] : 'admin/users/roles/store') ?>" method="POST">
            <div class="space-y-6">
                <div class="form-group">
                    <label class="form-label">Nome do Cargo <span class="text-red-500">*</span></label>
                    <input type="text" name="name" class="form-input" 
                           value="<?= htmlspecialchars($role['name'] ?? '') ?>" 
                           placeholder="Ex: Gestor de Sócios" required>
                </div>

                <div class="form-group">
                    <label class="form-label">Descrição</label>
                    <textarea name="description" class="form-textarea" rows="3" 
                              placeholder="Descreva as responsabilidades deste cargo..."><?= htmlspecialchars($role['description'] ?? '') ?></textarea>
                </div>

                <?php if ($isEdit): ?>
                <div class="form-group">
                    <label class="flex items-center gap-3 cursor-pointer">
                        <input type="checkbox" name="is_active" class="form-checkbox" 
                               <?= ($role['is_active'] ?? 1) ? 'checked' : '' ?>>
                        <span class="text-gray-700">Cargo ativo</span>
                    </label>
                    <p class="form-helper mt-1">Cargos inativos não aparecem nas opções de seleção</p>
                </div>
                <?php endif; ?>
            </div>

            <div class="flex items-center gap-4 mt-8 pt-6 border-t border-gray-100">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save mr-2"></i> <?= $isEdit ? 'Atualizar Cargo' : 'Criar Cargo' ?>
                </button>
                <a href="<?= url('admin/users/roles') ?>" class="btn btn-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</div>
