<?php
// Settings - General Configuration Page
$success = $_SESSION['settings_success'] ?? '';
$error = $_SESSION['settings_error'] ?? '';
unset($_SESSION['settings_success'], $_SESSION['settings_error']);
?>

<div class="page-header">
    <div>
        <h1 class="page-title">Configurações Gerais</h1>
        <p class="page-subtitle">Gerencie as configurações do sistema</p>
    </div>
</div>

<?php if ($success): ?>
<div class="mb-6 bg-green-50 border-l-4 border-green-500 p-4 rounded-lg">
    <div class="flex items-center">
        <i class="fas fa-check-circle text-green-600 text-xl mr-3"></i>
        <p class="text-green-800 font-medium"><?= htmlspecialchars($success) ?></p>
    </div>
</div>
<?php endif; ?>

<?php if ($error): ?>
<div class="mb-6 bg-red-50 border-l-4 border-red-500 p-4 rounded-lg">
    <div class="flex items-center">
        <i class="fas fa-exclamation-circle text-red-600 text-xl mr-3"></i>
        <p class="text-red-800 font-medium"><?= htmlspecialchars($error) ?></p>
    </div>
</div>
<?php endif; ?>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <!-- Site Settings -->
    <div class="admin-card">
        <div class="admin-card-header">
            <h3 class="text-sm font-semibold text-gray-900">
                <i class="fas fa-globe mr-2 text-primary-600"></i>
                Configurações do Site
            </h3>
        </div>
        <form action="<?= url('admin/settings/update') ?>" method="POST" class="admin-card-body space-y-4">
            <div class="form-group">
                <label class="form-label">Nome do Site</label>
                <input type="text" name="site_name" class="form-input" value="<?= $settings['site_name'] ?? '1º de Agosto' ?>" placeholder="Ex: 1º de Agosto">
            </div>
            
            <div class="form-group">
                <label class="form-label">Descrição</label>
                <textarea name="site_description" rows="3" class="form-textarea" placeholder="Descrição do site"><?= $settings['site_description'] ?? 'Clube Desportivo 1º de Agosto' ?></textarea>
            </div>
            
            <div class="grid grid-cols-2 gap-4">
                <div class="form-group">
                    <label class="form-label">Email de Contato</label>
                    <input type="email" name="contact_email" class="form-input" value="<?= $settings['contact_email'] ?? '' ?>" placeholder="email@exemplo.com">
                </div>
                <div class="form-group">
                    <label class="form-label">Telefone</label>
                    <input type="text" name="contact_phone" class="form-input" value="<?= $settings['contact_phone'] ?? '' ?>" placeholder="+244 912 345 678">
                </div>
            </div>
            
            <div class="form-group">
                <label class="form-label">Endereço</label>
                <input type="text" name="address" class="form-input" value="<?= $settings['address'] ?? '' ?>" placeholder="Endereço completo">
            </div>
            
            <div class="flex justify-end pt-4">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save mr-2"></i> Salvar Alterações
                </button>
            </div>
        </form>
    </div>
    
    <!-- Social Media -->
    <div class="admin-card">
        <div class="admin-card-header">
            <h3 class="text-sm font-semibold text-gray-900">
                <i class="fab fa-facebook mr-2 text-blue-600"></i>
                Redes Sociais
            </h3>
        </div>
        <form action="<?= url('admin/settings/update-social') ?>" method="POST" class="admin-card-body space-y-4">
            <div class="form-group">
                <label class="form-label"><i class="fab fa-facebook text-blue-600 mr-2"></i>Facebook</label>
                <input type="url" name="facebook_url" class="form-input" value="<?= $settings['facebook_url'] ?? '' ?>" placeholder="https://facebook.com/seu-perfil">
            </div>
            
            <div class="form-group">
                <label class="form-label"><i class="fab fa-instagram text-pink-600 mr-2"></i>Instagram</label>
                <input type="url" name="instagram_url" class="form-input" value="<?= $settings['instagram_url'] ?? '' ?>" placeholder="https://instagram.com/seu-perfil">
            </div>
            
            <div class="form-group">
                <label class="form-label"><i class="fab fa-twitter text-sky-500 mr-2"></i>Twitter/X</label>
                <input type="url" name="twitter_url" class="form-input" value="<?= $settings['twitter_url'] ?? '' ?>" placeholder="https://twitter.com/seu-perfil">
            </div>
            
            <div class="form-group">
                <label class="form-label"><i class="fab fa-youtube text-red-600 mr-2"></i>YouTube</label>
                <input type="url" name="youtube_url" class="form-input" value="<?= $settings['youtube_url'] ?? '' ?>" placeholder="https://youtube.com/seu-canal">
            </div>
            
            <div class="flex justify-end pt-4">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save mr-2"></i> Salvar Redes Sociais
                </button>
            </div>
        </form>
    </div>
    
    <!-- Payment Settings -->
    <div class="admin-card">
        <div class="admin-card-header">
            <h3 class="text-sm font-semibold text-gray-900">
                <i class="fas fa-credit-card mr-2 text-green-600"></i>
                Configurações de Pagamento
            </h3>
        </div>
        <form action="<?= url('admin/settings/update-payment') ?>" method="POST" class="admin-card-body space-y-4">
            <div class="form-group">
                <label class="form-label">IBAN</label>
                <input type="text" name="iban" class="form-input" value="<?= $settings['iban'] ?? '' ?>" placeholder="AO06 0000 0000 0000 0000 0000 0">
            </div>
            
            <div class="form-group">
                <label class="form-label">Referência Multicaixa Express</label>
                <input type="text" name="multicaixa_ref" class="form-input" value="<?= $settings['multicaixa_ref'] ?? '' ?>" placeholder="012345678">
            </div>
            
            <div class="form-group">
                <label class="form-label">Telefone para Pagamento (TPA)</label>
                <input type="text" name="payment_phone" class="form-input" value="<?= $settings['payment_phone'] ?? '' ?>" placeholder="+244 923 456 789">
            </div>
            
            <div class="flex justify-end pt-4">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save mr-2"></i> Salvar Pagamentos
                </button>
            </div>
        </form>
    </div>
    <!-- Notification Settings -->
    <div class="admin-card">
        <div class="admin-card-header">
            <h3 class="text-sm font-semibold text-gray-900">
                <i class="fas fa-bell mr-2 text-yellow-600"></i>
                Notificações
            </h3>
        </div>
        <form action="<?= url('admin/settings/update-notifications') ?>" method="POST" class="admin-card-body space-y-4">
            <div class="flex items-center justify-between py-3 border-b border-gray-100">
                <div>
                    <p class="font-medium text-gray-800">Notificações por Email</p>
                    <p class="text-sm text-gray-500">Receber emails sobre novas inscrições</p>
                </div>
                <label class="relative inline-flex items-center cursor-pointer">
                    <input type="checkbox" name="email_notifications" value="1" class="sr-only peer" <?= ($settings['email_notifications'] ?? true) ? 'checked' : '' ?>>
                    <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-red-600"></div>
                </label>
            </div>
            
            <div class="flex items-center justify-between py-3 border-b border-gray-100">
                <div>
                    <p class="font-medium text-gray-800">Notificações SMS</p>
                    <p class="text-sm text-gray-500">Enviar SMS para pagamentos pendentes</p>
                </div>
                <label class="relative inline-flex items-center cursor-pointer">
                    <input type="checkbox" name="sms_notifications" value="1" class="sr-only peer" <?= ($settings['sms_notifications'] ?? false) ? 'checked' : '' ?>>
                    <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-red-600"></div>
                </label>
            </div>
            
            <div class="flex items-center justify-between py-3">
                <div>
                    <p class="font-medium text-gray-800">Lembretes de Quota</p>
                    <p class="text-sm text-gray-500">Enviar lembretes automáticos</p>
                </div>
                <label class="relative inline-flex items-center cursor-pointer">
                    <input type="checkbox" name="quota_reminders" value="1" class="sr-only peer" <?= ($settings['quota_reminders'] ?? true) ? 'checked' : '' ?>>
                    <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-red-600"></div>
                </label>
            </div>
            
            <div class="flex justify-end pt-4">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save mr-2"></i> Salvar Notificações
                </button>
            </div>
        </form>
    </div>
    
    <!-- Email Server Settings -->
    <div class="admin-card lg:col-span-2">
        <div class="admin-card-header">
            <h3 class="text-sm font-semibold text-gray-900">
                <i class="fas fa-server mr-2 text-purple-600"></i>
                Servidor de Email (SMTP)
            </h3>
            <button type="button" onclick="testEmailConnection()" class="btn btn-secondary btn-sm">
                <i class="fas fa-plug mr-1"></i> Testar Conexão
            </button>
        </div>
        <form action="<?= url('admin/settings/update-email') ?>" method="POST" class="admin-card-body">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 mb-4">
                <div class="form-group">
                    <label class="form-label">Servidor SMTP <span class="text-red-500">*</span></label>
                    <input type="text" name="smtp_host" id="smtp_host" class="form-input" 
                           value="<?= $settings['smtp_host'] ?? '' ?>" 
                           placeholder="Ex: smtp.gmail.com">
                </div>
                
                <div class="form-group">
                    <label class="form-label">Porta <span class="text-red-500">*</span></label>
                    <input type="number" name="smtp_port" id="smtp_port" class="form-input" 
                           value="<?= $settings['smtp_port'] ?? '587' ?>" 
                           placeholder="587">
                </div>
                
                <div class="form-group">
                    <label class="form-label">Criptografia</label>
                    <select name="smtp_encryption" id="smtp_encryption" class="form-select">
                        <option value="" <?= empty($settings['smtp_encryption']) ? 'selected' : '' ?>>Nenhuma</option>
                        <option value="tls" <?= ($settings['smtp_encryption'] ?? '') === 'tls' ? 'selected' : '' ?>>TLS</option>
                        <option value="ssl" <?= ($settings['smtp_encryption'] ?? '') === 'ssl' ? 'selected' : '' ?>>SSL</option>
                    </select>
                </div>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                <div class="form-group">
                    <label class="form-label">Email/Usuário <span class="text-red-500">*</span></label>
                    <input type="email" name="smtp_username" id="smtp_username" class="form-input" 
                           value="<?= $settings['smtp_username'] ?? '' ?>" 
                           placeholder="seu-email@gmail.com">
                </div>
                
                <div class="form-group">
                    <label class="form-label">Senha <span class="text-red-500">*</span></label>
                    <div class="relative">
                        <input type="password" name="smtp_password" id="smtp_password" class="form-input pr-10" 
                               value="<?= $settings['smtp_password'] ?? '' ?>" 
                               placeholder="••••••••">
                        <button type="button" onclick="togglePasswordVisibility()" class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600">
                            <i id="password-icon" class="fas fa-eye"></i>
                        </button>
                    </div>
                    <p class="text-xs text-gray-500 mt-1">Para Gmail, use uma "Senha de App"</p>
                </div>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                <div class="form-group">
                    <label class="form-label">Nome do Remetente</label>
                    <input type="text" name="smtp_from_name" class="form-input" 
                           value="<?= $settings['smtp_from_name'] ?? '1º de Agosto' ?>" 
                           placeholder="1º de Agosto">
                </div>
                
                <div class="form-group">
                    <label class="form-label">Email do Remetente</label>
                    <input type="email" name="smtp_from_email" class="form-input" 
                           value="<?= $settings['smtp_from_email'] ?? '' ?>" 
                           placeholder="noreply@1deagosto.ao">
                </div>
            </div>
            
            <!-- Test Email Section -->
            <div class="bg-gray-50 rounded-xl p-4 mb-4">
                <label class="form-label">Enviar Email de Teste</label>
                <div class="flex gap-2">
                    <input type="email" id="test_email" class="form-input flex-1" placeholder="Digite um email para teste">
                    <button type="button" onclick="sendTestEmail()" class="btn btn-secondary">
                        <i class="fas fa-paper-plane mr-1"></i> Enviar Teste
                    </button>
                </div>
                <div id="test-result" class="mt-2 hidden"></div>
            </div>
            
            <div class="flex justify-end pt-4 border-t border-gray-100">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save mr-2"></i> Salvar Configurações de Email
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function togglePasswordVisibility() {
    const passwordInput = document.getElementById('smtp_password');
    const icon = document.getElementById('password-icon');
    
    if (passwordInput.type === 'password') {
        passwordInput.type = 'text';
        icon.classList.remove('fa-eye');
        icon.classList.add('fa-eye-slash');
    } else {
        passwordInput.type = 'password';
        icon.classList.remove('fa-eye-slash');
        icon.classList.add('fa-eye');
    }
}

function testEmailConnection() {
    const host = document.getElementById('smtp_host').value;
    const port = document.getElementById('smtp_port').value;
    const username = document.getElementById('smtp_username').value;
    const password = document.getElementById('smtp_password').value;
    
    if (!host || !port || !username || !password) {
        alert('Preencha todos os campos obrigatórios antes de testar.');
        return;
    }
    
    alert('Testando conexão com ' + host + ':' + port + '...\n\nFuncionalidade em implementação.');
}

function sendTestEmail() {
    const testEmail = document.getElementById('test_email').value;
    const resultDiv = document.getElementById('test-result');
    
    if (!testEmail) {
        alert('Digite um email para enviar o teste.');
        return;
    }
    
    resultDiv.classList.remove('hidden');
    resultDiv.innerHTML = '<div class="flex items-center text-gray-600"><i class="fas fa-spinner fa-spin mr-2"></i>Enviando email de teste...</div>';
    
    fetch('<?= url("admin/settings/test-email") ?>', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({
            email: testEmail,
            smtp_host: document.getElementById('smtp_host').value,
            smtp_port: document.getElementById('smtp_port').value,
            smtp_encryption: document.getElementById('smtp_encryption').value,
            smtp_username: document.getElementById('smtp_username').value,
            smtp_password: document.getElementById('smtp_password').value
        })
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            resultDiv.innerHTML = '<div class="flex items-center text-green-600"><i class="fas fa-check-circle mr-2"></i>' + data.message + '</div>';
        } else {
            resultDiv.innerHTML = '<div class="flex items-center text-red-600"><i class="fas fa-times-circle mr-2"></i>' + data.message + '</div>';
        }
    })
    .catch(err => {
        resultDiv.innerHTML = '<div class="flex items-center text-red-600"><i class="fas fa-times-circle mr-2"></i>Erro ao enviar email de teste</div>';
    });
}
</script>

