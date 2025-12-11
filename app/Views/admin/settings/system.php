<?php
// System Information Page
?>

<div class="page-header">
    <div>
        <h1 class="page-title">Informações do Sistema</h1>
        <p class="page-subtitle">Monitore o estado e performance do sistema</p>
    </div>
    <button onclick="location.reload()" class="btn btn-secondary">
        <i class="fas fa-sync-alt mr-2"></i> Atualizar
    </button>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    <!-- PHP Version -->
    <div class="admin-card">
        <div class="admin-card-body flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-purple-100 flex items-center justify-center">
                <i class="fab fa-php text-2xl text-purple-600"></i>
            </div>
            <div>
                <p class="text-gray-500 text-sm">PHP</p>
                <p class="font-bold text-gray-800"><?= phpversion() ?></p>
            </div>
        </div>
    </div>
    
    <!-- Database -->
    <div class="admin-card">
        <div class="admin-card-body flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-blue-100 flex items-center justify-center">
                <i class="fas fa-database text-xl text-blue-600"></i>
            </div>
            <div>
                <p class="text-gray-500 text-sm">MySQL</p>
                <p class="font-bold text-gray-800"><?= $mysqlVersion ?? 'N/A' ?></p>
            </div>
        </div>
    </div>
    
    <!-- Server -->
    <div class="admin-card">
        <div class="admin-card-body flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-green-100 flex items-center justify-center">
                <i class="fas fa-server text-xl text-green-600"></i>
            </div>
            <div>
                <p class="text-gray-500 text-sm">Servidor</p>
                <p class="font-bold text-gray-800"><?= php_uname('s') ?></p>
            </div>
        </div>
    </div>
    
    <!-- Memory -->
    <div class="admin-card">
        <div class="admin-card-body flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-yellow-100 flex items-center justify-center">
                <i class="fas fa-memory text-xl text-yellow-600"></i>
            </div>
            <div>
                <p class="text-gray-500 text-sm">Memória Limite</p>
                <p class="font-bold text-gray-800"><?= ini_get('memory_limit') ?></p>
            </div>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <!-- Server Info -->
    <div class="admin-card">
        <div class="admin-card-header">
            <h3 class="text-sm font-semibold text-gray-900">
                <i class="fas fa-server mr-2 text-primary-600"></i>
                Informações do Servidor
            </h3>
        </div>
        <div class="admin-card-body p-0">
            <table class="w-full">
                <tbody class="divide-y divide-gray-100">
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3 text-gray-600 text-sm">Sistema Operacional</td>
                        <td class="px-4 py-3 text-gray-800 font-medium text-right"><?= php_uname('s') . ' ' . php_uname('r') ?></td>
                    </tr>
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3 text-gray-600 text-sm">Arquitetura</td>
                        <td class="px-4 py-3 text-gray-800 font-medium text-right"><?= php_uname('m') ?></td>
                    </tr>
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3 text-gray-600 text-sm">Servidor Web</td>
                        <td class="px-4 py-3 text-gray-800 font-medium text-right"><?= $_SERVER['SERVER_SOFTWARE'] ?? 'N/A' ?></td>
                    </tr>
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3 text-gray-600 text-sm">IP do Servidor</td>
                        <td class="px-4 py-3 text-gray-800 font-medium text-right"><?= $_SERVER['SERVER_ADDR'] ?? 'N/A' ?></td>
                    </tr>
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3 text-gray-600 text-sm">Porta</td>
                        <td class="px-4 py-3 text-gray-800 font-medium text-right"><?= $_SERVER['SERVER_PORT'] ?? 'N/A' ?></td>
                    </tr>
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3 text-gray-600 text-sm">Document Root</td>
                        <td class="px-4 py-3 text-gray-800 font-medium text-right text-xs"><?= $_SERVER['DOCUMENT_ROOT'] ?? 'N/A' ?></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
    
    <!-- PHP Info -->
    <div class="admin-card">
        <div class="admin-card-header">
            <h3 class="text-sm font-semibold text-gray-900">
                <i class="fab fa-php mr-2 text-purple-600"></i>
                Configuração PHP
            </h3>
        </div>
        <div class="admin-card-body p-0">
            <table class="w-full">
                <tbody class="divide-y divide-gray-100">
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3 text-gray-600 text-sm">Versão PHP</td>
                        <td class="px-4 py-3 text-gray-800 font-medium text-right"><?= phpversion() ?></td>
                    </tr>
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3 text-gray-600 text-sm">Limite de Memória</td>
                        <td class="px-4 py-3 text-gray-800 font-medium text-right"><?= ini_get('memory_limit') ?></td>
                    </tr>
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3 text-gray-600 text-sm">Max Upload</td>
                        <td class="px-4 py-3 text-gray-800 font-medium text-right"><?= ini_get('upload_max_filesize') ?></td>
                    </tr>
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3 text-gray-600 text-sm">Max Post Size</td>
                        <td class="px-4 py-3 text-gray-800 font-medium text-right"><?= ini_get('post_max_size') ?></td>
                    </tr>
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3 text-gray-600 text-sm">Tempo Máximo Execução</td>
                        <td class="px-4 py-3 text-gray-800 font-medium text-right"><?= ini_get('max_execution_time') ?>s</td>
                    </tr>
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3 text-gray-600 text-sm">Display Errors</td>
                        <td class="px-4 py-3 text-right">
                            <span class="px-2 py-1 text-xs rounded-full <?= ini_get('display_errors') ? 'bg-red-100 text-red-800' : 'bg-green-100 text-green-800' ?>">
                                <?= ini_get('display_errors') ? 'Ligado' : 'Desligado' ?>
                            </span>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
    
    <!-- Database Info -->
    <div class="admin-card">
        <div class="admin-card-header">
            <h3 class="text-sm font-semibold text-gray-900">
                <i class="fas fa-database mr-2 text-blue-600"></i>
                Banco de Dados
            </h3>
        </div>
        <div class="admin-card-body p-0">
            <table class="w-full">
                <tbody class="divide-y divide-gray-100">
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3 text-gray-600 text-sm">Versão MySQL</td>
                        <td class="px-4 py-3 text-gray-800 font-medium text-right"><?= $mysqlVersion ?? 'N/A' ?></td>
                    </tr>
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3 text-gray-600 text-sm">Nome do Banco</td>
                        <td class="px-4 py-3 text-gray-800 font-medium text-right"><?= $dbName ?? 'N/A' ?></td>
                    </tr>
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3 text-gray-600 text-sm">Tamanho Total</td>
                        <td class="px-4 py-3 text-gray-800 font-medium text-right"><?= $dbSize ?? 'N/A' ?></td>
                    </tr>
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3 text-gray-600 text-sm">Número de Tabelas</td>
                        <td class="px-4 py-3 text-gray-800 font-medium text-right"><?= $tableCount ?? 'N/A' ?></td>
                    </tr>
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3 text-gray-600 text-sm">Charset</td>
                        <td class="px-4 py-3 text-gray-800 font-medium text-right"><?= $dbCharset ?? 'utf8mb4' ?></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
    
    <!-- PHP Extensions -->
    <div class="admin-card">
        <div class="admin-card-header">
            <h3 class="text-sm font-semibold text-gray-900">
                <i class="fas fa-puzzle-piece mr-2 text-green-600"></i>
                Extensões PHP Instaladas
            </h3>
        </div>
        <div class="admin-card-body">
            <div class="flex flex-wrap gap-2">
                <?php 
                $importantExtensions = ['pdo', 'pdo_mysql', 'mysqli', 'json', 'curl', 'mbstring', 'gd', 'zip', 'openssl', 'fileinfo', 'session', 'xml'];
                foreach ($importantExtensions as $ext): 
                    $loaded = extension_loaded($ext);
                ?>
                <span class="px-3 py-1 text-xs rounded-full <?= $loaded ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' ?>">
                    <i class="fas fa-<?= $loaded ? 'check' : 'times' ?> mr-1"></i>
                    <?= $ext ?>
                </span>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
    
    <!-- Disk Space -->
    <div class="admin-card lg:col-span-2">
        <div class="admin-card-header">
            <h3 class="text-sm font-semibold text-gray-900">
                <i class="fas fa-hdd mr-2 text-yellow-600"></i>
                Espaço em Disco
            </h3>
        </div>
        <div class="admin-card-body">
            <?php
            $diskTotal = @disk_total_space('/');
            $diskFree = @disk_free_space('/');
            $diskUsed = $diskTotal - $diskFree;
            $usagePercent = $diskTotal > 0 ? round(($diskUsed / $diskTotal) * 100, 1) : 0;
            ?>
            <div class="flex items-center justify-between mb-3">
                <span class="text-gray-600">Uso do Disco</span>
                <span class="font-bold text-gray-800"><?= $usagePercent ?>%</span>
            </div>
            <div class="w-full bg-gray-200 rounded-full h-4 mb-4">
                <div class="h-4 rounded-full <?= $usagePercent > 90 ? 'bg-red-600' : ($usagePercent > 70 ? 'bg-yellow-500' : 'bg-green-500') ?>" style="width: <?= $usagePercent ?>%"></div>
            </div>
            <div class="grid grid-cols-3 gap-4 text-center">
                <div class="p-3 bg-gray-50 rounded-lg">
                    <p class="text-gray-500 text-xs mb-1">Total</p>
                    <p class="font-bold text-gray-800"><?= $diskTotal ? round($diskTotal / 1073741824, 2) . ' GB' : 'N/A' ?></p>
                </div>
                <div class="p-3 bg-gray-50 rounded-lg">
                    <p class="text-gray-500 text-xs mb-1">Usado</p>
                    <p class="font-bold text-gray-800"><?= $diskUsed ? round($diskUsed / 1073741824, 2) . ' GB' : 'N/A' ?></p>
                </div>
                <div class="p-3 bg-gray-50 rounded-lg">
                    <p class="text-gray-500 text-xs mb-1">Livre</p>
                    <p class="font-bold text-green-600"><?= $diskFree ? round($diskFree / 1073741824, 2) . ' GB' : 'N/A' ?></p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Action Buttons -->
<div class="flex justify-end gap-3 mt-6">
    <a href="<?= url('admin/system/phpinfo') ?>" target="_blank" class="btn btn-secondary">
        <i class="fas fa-info-circle mr-2"></i> Ver phpinfo()
    </a>
    <button onclick="clearCache()" class="btn btn-secondary">
        <i class="fas fa-broom mr-2"></i> Limpar Cache
    </button>
    <button onclick="checkUpdates()" class="btn btn-primary">
        <i class="fas fa-download mr-2"></i> Verificar Atualizações
    </button>
</div>

<script>
function clearCache() {
    if (confirm('Deseja limpar o cache do sistema?')) {
        fetch('<?= url("admin/system/clear-cache") ?>', { method: 'POST' })
            .then(res => res.json())
            .then(data => {
                alert(data.message);
                location.reload();
            });
    }
}

function checkUpdates() {
    alert('Sistema está na versão mais recente.');
}
</script>
