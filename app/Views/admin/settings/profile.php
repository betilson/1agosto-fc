<?php
// Admin Profile Page
$admin = $admin ?? $_SESSION;
?>

<div class="page-header">
    <div>
        <h1 class="page-title">Meu Perfil</h1>
        <p class="page-subtitle">Gerencie suas informações pessoais</p>
    </div>
</div>

<!-- Success/Error Messages -->
<?php if (isset($_SESSION['success'])): ?>
    <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded-r-lg shadow-sm flex items-center" role="alert">
        <i class="fas fa-check-circle text-xl mr-3"></i>
        <div><p><?= $_SESSION['success'] ?></p></div>
        <?php unset($_SESSION['success']); ?>
    </div>
<?php endif; ?>

<?php if (isset($_SESSION['error'])): ?>
    <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded-r-lg shadow-sm flex items-center" role="alert">
        <i class="fas fa-exclamation-circle text-xl mr-3"></i>
        <div><p><?= $_SESSION['error'] ?></p></div>
        <?php unset($_SESSION['error']); ?>
    </div>
<?php endif; ?>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Profile Card -->
    <div class="lg:col-span-1">
        <div class="admin-card">
            <div class="admin-card-body text-center py-8">
                <form id="photo-form" action="<?= url('admin/profile/photo') ?>" method="POST" enctype="multipart/form-data">
                    <div class="relative inline-block mb-4">
                        <?php if (!empty($admin['profile_photo']) && file_exists($admin['profile_photo'])): ?>
                            <img src="<?= url($admin['profile_photo']) ?>" alt="Profile" class="w-24 h-24 rounded-full object-cover mx-auto shadow-lg border-4 border-white">
                        <?php else: ?>
                            <div class="w-24 h-24 rounded-full bg-gradient-to-br from-red-500 to-red-700 flex items-center justify-center text-white text-3xl font-bold mx-auto shadow-lg">
                                <?= strtoupper(substr($admin['name'] ?? 'A', 0, 1)) ?>
                            </div>
                        <?php endif; ?>
                        <button type="button" onclick="document.getElementById('profile-photo-input').click()" class="absolute bottom-0 right-0 w-8 h-8 bg-white rounded-full shadow-lg flex items-center justify-center text-gray-600 hover:text-red-600 transition">
                            <i class="fas fa-camera text-sm"></i>
                        </button>
                        <input type="file" id="profile-photo-input" name="profile_photo" class="hidden" accept="image/*" onchange="document.getElementById('photo-form').submit()">
                    </div>
                </form>
                <h3 class="text-xl font-bold text-gray-800"><?= htmlspecialchars($admin['name'] ?? 'Administrador') ?></h3>
                <p class="text-gray-500 text-sm"><?= htmlspecialchars($admin['email'] ?? '') ?></p>
                <span class="inline-flex items-center px-3 py-1 mt-3 rounded-full text-xs font-medium bg-red-100 text-red-800">
                    <i class="fas fa-shield-alt mr-1"></i> Administrador
                </span>
            </div>
        </div>
        
        <!-- Quick Stats -->
        <div class="admin-card mt-6">
            <div class="admin-card-header">
                <h3 class="text-sm font-semibold text-gray-900">
                    <i class="fas fa-chart-bar mr-2 text-primary-600"></i>
                    Estatísticas
                </h3>
            </div>
            <div class="admin-card-body space-y-3">
                <div class="flex justify-between items-center py-2">
                    <span class="text-gray-600 text-sm">Membro desde</span>
                    <span class="font-medium text-gray-800"><?= date('M Y', strtotime($admin['created_at'] ?? 'now')) ?></span>
                </div>
                <div class="flex justify-between items-center py-2">
                    <span class="text-gray-600 text-sm">Último acesso</span>
                    <span class="font-medium text-gray-800"><?= date('d/m/Y H:i', strtotime($admin['last_login'] ?? 'now')) ?></span>
                </div>
                <div class="flex justify-between items-center py-2">
                    <span class="text-gray-600 text-sm">Sessões ativas</span>
                    <span class="font-medium text-green-600">1</span>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Profile Form -->
    <div class="lg:col-span-2 space-y-6">
        <!-- Personal Info -->
        <div class="admin-card">
            <div class="admin-card-header">
                <h3 class="text-sm font-semibold text-gray-900">
                    <i class="fas fa-user mr-2 text-primary-600"></i>
                    Informações Pessoais
                </h3>
            </div>
            <form action="<?= url('admin/profile/update') ?>" method="POST" class="admin-card-body space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="form-group">
                        <label class="form-label">Nome Completo</label>
                        <input type="text" name="name" class="form-input" value="<?= htmlspecialchars($admin['name'] ?? '') ?>" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-input" value="<?= htmlspecialchars($admin['email'] ?? '') ?>" required>
                    </div>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="form-group">
                        <label class="form-label">Telefone</label>
                        <input type="tel" name="phone" class="form-input" value="<?= htmlspecialchars($admin['phone'] ?? '') ?>" placeholder="+244 912 345 678">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Cargo</label>
                        <select name="role_id" class="form-input">
                            <option value="">-- Selecione um cargo --</option>
                            <?php foreach ($roles ?? [] as $role): ?>
                                <option value="<?= $role['id'] ?>" <?= ($admin['role_id'] ?? '') == $role['id'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($role['name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                
                <div class="flex justify-end pt-4">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save mr-2"></i> Salvar Alterações
                    </button>
                </div>
            </form>
        </div>
        
        <!-- Change Password -->
        <div class="admin-card">
            <div class="admin-card-header">
                <h3 class="text-sm font-semibold text-gray-900">
                    <i class="fas fa-lock mr-2 text-yellow-600"></i>
                    Alterar Senha
                </h3>
            </div>
            <form action="<?= url('admin/profile/password') ?>" method="POST" class="admin-card-body space-y-4">
                <div class="form-group">
                    <label class="form-label">Senha Atual</label>
                    <input type="password" name="current_password" class="form-input" required placeholder="Digite sua senha atual">
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="form-group">
                        <label class="form-label">Nova Senha</label>
                        <input type="password" name="new_password" class="form-input" required placeholder="Mínimo 8 caracteres" minlength="8">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Confirmar Nova Senha</label>
                        <input type="password" name="confirm_password" class="form-input" required placeholder="Repita a nova senha">
                    </div>
                </div>
                
                <div class="flex justify-end pt-4">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-key mr-2"></i> Alterar Senha
                    </button>
                </div>
            </form>
        </div>
        
        <!-- Security -->
        <div class="admin-card">
            <div class="admin-card-header">
                <h3 class="text-sm font-semibold text-gray-900">
                    <i class="fas fa-shield-alt mr-2 text-green-600"></i>
                    Segurança
                </h3>
            </div>
            <div class="admin-card-body">
                <div class="flex items-center justify-between py-3 border-b border-gray-100">
                    <div>
                        <p class="font-medium text-gray-800">Autenticação em Dois Fatores</p>
                        <p class="text-sm text-gray-500">Adicione uma camada extra de segurança</p>
                    </div>
                    <button class="btn btn-secondary btn-sm">
                        <i class="fas fa-qrcode mr-2"></i> Configurar
                    </button>
                </div>
                
                <div class="flex items-center justify-between py-3">
                    <div>
                        <p class="font-medium text-gray-800">Sessões Ativas</p>
                        <p class="text-sm text-gray-500">Gerencie seus dispositivos conectados</p>
                    </div>
                    <button class="btn btn-secondary btn-sm">
                        <i class="fas fa-desktop mr-2"></i> Ver Sessões
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
