<?php
// Backup Page
?>

<div class="page-header">
    <div>
        <h1 class="page-title">Backup do Sistema</h1>
        <p class="page-subtitle">Gerencie backups e restauração de dados</p>
    </div>
    <button onclick="createBackup()" class="btn btn-primary">
        <i class="fas fa-plus mr-2"></i> Criar Backup
    </button>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Backup Actions -->
    <div class="lg:col-span-2 space-y-6">
        <!-- Quick Actions -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="admin-card hover:shadow-md transition cursor-pointer" onclick="createBackup()">
                <div class="admin-card-body flex items-center gap-4">
                    <div class="w-14 h-14 rounded-xl bg-green-100 flex items-center justify-center">
                        <i class="fas fa-database text-2xl text-green-600"></i>
                    </div>
                    <div>
                        <h3 class="font-bold text-gray-800">Backup do Banco de Dados</h3>
                        <p class="text-sm text-gray-500">Exportar todas as tabelas</p>
                    </div>
                </div>
            </div>
            
            <div class="admin-card hover:shadow-md transition cursor-pointer" onclick="backupFiles()">
                <div class="admin-card-body flex items-center gap-4">
                    <div class="w-14 h-14 rounded-xl bg-blue-100 flex items-center justify-center">
                        <i class="fas fa-folder text-2xl text-blue-600"></i>
                    </div>
                    <div>
                        <h3 class="font-bold text-gray-800">Backup de Arquivos</h3>
                        <p class="text-sm text-gray-500">Fotos e documentos</p>
                    </div>
                </div>
            </div>
            
            <div class="admin-card hover:shadow-md transition cursor-pointer" onclick="fullBackup()">
                <div class="admin-card-body flex items-center gap-4">
                    <div class="w-14 h-14 rounded-xl bg-purple-100 flex items-center justify-center">
                        <i class="fas fa-archive text-2xl text-purple-600"></i>
                    </div>
                    <div>
                        <h3 class="font-bold text-gray-800">Backup Completo</h3>
                        <p class="text-sm text-gray-500">BD + arquivos + configurações</p>
                    </div>
                </div>
            </div>
            
            <div class="admin-card hover:shadow-md transition cursor-pointer" onclick="document.getElementById('restore-input').click()">
                <div class="admin-card-body flex items-center gap-4">
                    <div class="w-14 h-14 rounded-xl bg-orange-100 flex items-center justify-center">
                        <i class="fas fa-upload text-2xl text-orange-600"></i>
                    </div>
                    <div>
                        <h3 class="font-bold text-gray-800">Restaurar Backup</h3>
                        <p class="text-sm text-gray-500">Importar um backup existente</p>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Restore Form (hidden) -->
        <form id="restore-form" action="<?= url('admin/backup/restore') ?>" method="POST" enctype="multipart/form-data" class="hidden">
            <input type="file" name="backup_file" id="restore-input" accept=".sql,.zip" onchange="handleRestoreFile(this)">
        </form>

        
        <!-- Backup History -->
        <div class="admin-card">
            <div class="admin-card-header">
                <h3 class="text-sm font-semibold text-gray-900">
                    <i class="fas fa-history mr-2 text-primary-600"></i>
                    Histórico de Backups
                </h3>
            </div>
            <div class="admin-card-body p-0">
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50 border-b border-gray-100">
                            <tr>
                                <th class="text-left px-4 py-3 text-xs font-semibold text-gray-600 uppercase">Arquivo</th>
                                <th class="text-left px-4 py-3 text-xs font-semibold text-gray-600 uppercase">Tipo</th>
                                <th class="text-left px-4 py-3 text-xs font-semibold text-gray-600 uppercase">Tamanho</th>
                                <th class="text-left px-4 py-3 text-xs font-semibold text-gray-600 uppercase">Data</th>
                                <th class="text-right px-4 py-3 text-xs font-semibold text-gray-600 uppercase">Ações</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50">
                            <?php if (!empty($backups)): ?>
                                <?php foreach ($backups as $backup): ?>
                                <tr class="hover:bg-gray-50 transition">
                                    <td class="px-4 py-3">
                                        <div class="flex items-center gap-2">
                                            <i class="fas fa-file-archive text-gray-400"></i>
                                            <span class="text-sm font-medium text-gray-800"><?= htmlspecialchars($backup['filename']) ?></span>
                                        </div>
                                    </td>
                                    <td class="px-4 py-3">
                                        <span class="px-2 py-1 text-xs rounded-full <?= $backup['type'] === 'full' ? 'bg-purple-100 text-purple-800' : ($backup['type'] === 'database' ? 'bg-green-100 text-green-800' : 'bg-blue-100 text-blue-800') ?>">
                                            <?= ucfirst($backup['type']) ?>
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 text-sm text-gray-600"><?= $backup['size'] ?></td>
                                    <td class="px-4 py-3 text-sm text-gray-600"><?= $backup['date'] ?></td>
                                    <td class="px-4 py-3 text-right">
                                        <button onclick="downloadBackup('<?= $backup['id'] ?>')" class="action-btn action-btn-view" title="Download">
                                            <i class="fas fa-download"></i>
                                        </button>
                                        <button onclick="deleteBackup('<?= $backup['id'] ?>')" class="action-btn action-btn-delete" title="Excluir">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="5" class="px-4 py-12 text-center text-gray-500">
                                        <i class="fas fa-archive text-4xl mb-3 text-gray-300"></i>
                                        <p>Nenhum backup encontrado</p>
                                        <p class="text-sm">Crie seu primeiro backup clicando no botão acima</p>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Sidebar -->
    <div class="space-y-6">
        <!-- Backup Status -->
        <div class="admin-card">
            <div class="admin-card-header">
                <h3 class="text-sm font-semibold text-gray-900">
                    <i class="fas fa-info-circle mr-2 text-blue-600"></i>
                    Status do Sistema
                </h3>
            </div>
            <div class="admin-card-body space-y-4">
                <div class="flex justify-between items-center">
                    <span class="text-gray-600 text-sm">Último backup</span>
                    <span class="font-medium text-gray-800"><?= $lastBackup ?? 'Nunca' ?></span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-gray-600 text-sm">Tamanho do BD</span>
                    <span class="font-medium text-gray-800"><?= $dbSize ?? 'N/A' ?></span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-gray-600 text-sm">Espaço em disco</span>
                    <span class="font-medium text-green-600"><?= $diskSpace ?? 'N/A' ?></span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-gray-600 text-sm">Total de backups</span>
                    <span class="font-medium text-gray-800"><?= count($backups ?? []) ?></span>
                </div>
            </div>
        </div>
        
        <!-- Auto Backup -->
        <div class="admin-card">
            <div class="admin-card-header">
                <h3 class="text-sm font-semibold text-gray-900">
                    <i class="fas fa-clock mr-2 text-yellow-600"></i>
                    Backup Automático
                </h3>
            </div>
            <div class="admin-card-body space-y-4">
                <div class="flex items-center justify-between">
                    <span class="text-gray-700 font-medium">Ativar</span>
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" name="auto_backup" class="sr-only peer" <?= ($autoBackup ?? false) ? 'checked' : '' ?>>
                        <div class="w-11 h-6 bg-gray-200 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-red-600"></div>
                    </label>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Frequência</label>
                    <select class="form-select" name="backup_frequency">
                        <option value="daily">Diário</option>
                        <option value="weekly">Semanal</option>
                        <option value="monthly">Mensal</option>
                    </select>
                </div>
                
                <button class="btn btn-secondary w-full">
                    <i class="fas fa-save mr-2"></i> Salvar Configuração
                </button>
            </div>
        </div>
        
        <!-- Help -->
        <div class="admin-card bg-gradient-to-br from-gray-50 to-gray-100 border-dashed">
            <div class="admin-card-body text-center py-6">
                <i class="fas fa-question-circle text-3xl text-gray-400 mb-3"></i>
                <h4 class="font-bold text-gray-700 mb-2">Precisa de ajuda?</h4>
                <p class="text-sm text-gray-500 mb-4">Consulte a documentação para entender como funciona o sistema de backup.</p>
                <a href="#" class="text-sm text-red-600 hover:text-red-700 font-medium">
                    <i class="fas fa-book-open mr-1"></i> Ver Documentação
                </a>
            </div>
        </div>
    </div>
</div>

<script>
function createBackup() {
    if (confirm('Deseja criar um backup do banco de dados?')) {
        window.location.href = '<?= url("admin/backup/create") ?>?type=database';
    }
}

function backupFiles() {
    if (confirm('Deseja criar um backup dos arquivos?')) {
        window.location.href = '<?= url("admin/backup/create") ?>?type=files';
    }
}

function fullBackup() {
    if (confirm('Deseja criar um backup completo (BD + arquivos)? Isso pode demorar alguns minutos.')) {
        window.location.href = '<?= url("admin/backup/create") ?>?type=full';
    }
}

function downloadBackup(id) {
    window.location.href = '<?= url("admin/backup/download") ?>?file=' + encodeURIComponent(id);
}

function deleteBackup(id) {
    if (confirm('Tem certeza que deseja excluir este backup?')) {
        window.location.href = '<?= url("admin/backup/delete") ?>?file=' + encodeURIComponent(id);
    }
}

function handleRestoreFile(input) {
    if (input.files && input.files[0]) {
        const file = input.files[0];
        const extension = file.name.split('.').pop().toLowerCase();
        
        if (extension !== 'sql' && extension !== 'zip') {
            alert('Formato de arquivo não suportado. Use .sql ou .zip');
            input.value = '';
            return;
        }
        
        if (confirm('Deseja restaurar o backup do arquivo: ' + file.name + '?\n\nATENÇÃO: Esta ação irá sobrescrever os dados atuais!')) {
            document.getElementById('restore-form').submit();
        } else {
            input.value = '';
        }
    }
}
</script>

<?php if (isset($_SESSION['success'])): ?>
<script>
    alert('<?= addslashes($_SESSION['success']) ?>');
</script>
<?php unset($_SESSION['success']); endif; ?>

<?php if (isset($_SESSION['error'])): ?>
<script>
    alert('Erro: <?= addslashes($_SESSION['error']) ?>');
</script>
<?php unset($_SESSION['error']); endif; ?>
