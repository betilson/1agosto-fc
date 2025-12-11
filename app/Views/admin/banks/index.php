<?php
// Bank Management Page
?>

<div class="page-header">
    <div>
        <h1 class="page-title">Gestão de Bancos</h1>
        <p class="page-subtitle">Cadastre os bancos para integração de pagamentos</p>
    </div>
    <button onclick="openBankModal()" class="btn btn-primary">
        <i class="fas fa-plus mr-2"></i> Novo Banco
    </button>
</div>

<!-- Banks Table -->
<div class="admin-card">
    <div class="admin-card-header">
        <h3 class="text-sm font-semibold text-gray-900">
            <i class="fas fa-university mr-2 text-primary-600"></i>
            Bancos Cadastrados
        </h3>
        <span class="text-xs text-gray-500"><?= count($banks ?? []) ?> banco(s)</span>
    </div>
    <div class="admin-card-body p-0">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50 border-b border-gray-100">
                    <tr>
                        <th class="text-left px-4 py-3 text-xs font-semibold text-gray-600 uppercase">Banco</th>
                        <th class="text-left px-4 py-3 text-xs font-semibold text-gray-600 uppercase">Sigla</th>
                        <th class="text-left px-4 py-3 text-xs font-semibold text-gray-600 uppercase">Telefone</th>
                        <th class="text-left px-4 py-3 text-xs font-semibold text-gray-600 uppercase">Email</th>
                        <th class="text-center px-4 py-3 text-xs font-semibold text-gray-600 uppercase">Estado</th>
                        <th class="text-right px-4 py-3 text-xs font-semibold text-gray-600 uppercase">Ações</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    <?php if (!empty($banks)): ?>
                        <?php foreach ($banks as $bank): ?>
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-lg bg-gradient-to-br from-blue-500 to-blue-700 flex items-center justify-center text-white font-bold">
                                        <?= strtoupper(substr($bank['abbreviation'], 0, 2)) ?>
                                    </div>
                                    <span class="font-medium text-gray-800"><?= htmlspecialchars($bank['name']) ?></span>
                                </div>
                            </td>
                            <td class="px-4 py-3">
                                <span class="px-2 py-1 text-xs font-bold rounded bg-gray-100 text-gray-700"><?= htmlspecialchars($bank['abbreviation']) ?></span>
                            </td>
                            <td class="px-4 py-3 text-sm text-gray-600">
                                <?php if ($bank['phone']): ?>
                                    <a href="tel:<?= $bank['phone'] ?>" class="hover:text-red-600">
                                        <i class="fas fa-phone text-xs mr-1"></i><?= htmlspecialchars($bank['phone']) ?>
                                    </a>
                                <?php else: ?>
                                    <span class="text-gray-400">-</span>
                                <?php endif; ?>
                            </td>
                            <td class="px-4 py-3 text-sm text-gray-600">
                                <?php if ($bank['email']): ?>
                                    <a href="mailto:<?= $bank['email'] ?>" class="hover:text-red-600">
                                        <i class="fas fa-envelope text-xs mr-1"></i><?= htmlspecialchars($bank['email']) ?>
                                    </a>
                                <?php else: ?>
                                    <span class="text-gray-400">-</span>
                                <?php endif; ?>
                            </td>
                            <td class="px-4 py-3 text-center">
                                <span class="px-2 py-1 text-xs rounded-full <?= $bank['is_active'] ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' ?>">
                                    <?= $bank['is_active'] ? 'Ativo' : 'Inativo' ?>
                                </span>
                            </td>
                            <td class="px-4 py-3 text-right">
                                <button type="button" 
                                    onclick='openBankModal(<?= json_encode($bank, JSON_HEX_APOS | JSON_HEX_QUOT) ?>)'
                                    class="action-btn action-btn-edit" title="Editar">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <a href="<?= url('admin/banks/toggle/' . $bank['id']) ?>" 
                                   class="action-btn <?= $bank['is_active'] ? 'action-btn-delete' : 'action-btn-view' ?>" 
                                   title="<?= $bank['is_active'] ? 'Desativar' : 'Ativar' ?>">
                                    <i class="fas fa-<?= $bank['is_active'] ? 'ban' : 'check' ?>"></i>
                                </a>
                                <a href="<?= url('admin/banks/delete/' . $bank['id']) ?>" 
                                   onclick="return confirm('Tem certeza que deseja excluir este banco?')"
                                   class="action-btn action-btn-delete" title="Excluir">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="px-4 py-12 text-center text-gray-500">
                                <i class="fas fa-university text-4xl mb-3 text-gray-300"></i>
                                <p class="font-medium">Nenhum banco cadastrado</p>
                                <p class="text-sm">Clique no botão acima para adicionar o primeiro banco</p>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Bank Modal -->
<div id="bankModal" class="fixed inset-0 z-50 hidden">
    <div class="absolute inset-0 bg-black/60 backdrop-blur-sm opacity-0 transition-opacity" id="bankModalBackdrop" onclick="closeBankModal()"></div>
    <div class="absolute inset-0 flex items-center justify-center p-4">
        <div class="admin-card w-full max-w-lg transform scale-95 opacity-0 transition-all duration-200" id="bankModalContent">
            <div class="admin-card-header">
                <h3 id="bankModalTitle" class="text-sm font-semibold text-gray-900">
                    <i class="fas fa-plus-circle mr-2 text-primary-600"></i>
                    Novo Banco
                </h3>
                <button onclick="closeBankModal()" class="action-btn action-btn-delete" title="Fechar">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <form id="bankForm" action="<?= url('admin/banks/store') ?>" method="POST" class="admin-card-body space-y-4">
                <input type="hidden" name="id" id="bank_id">
                
                <div class="form-group">
                    <label class="form-label">Nome do Banco <span class="text-red-500">*</span></label>
                    <input type="text" name="name" id="bank_name" class="form-input" required placeholder="Ex: Banco Angolano de Investimentos">
                </div>
                
                <div class="form-group">
                    <label class="form-label">Sigla <span class="text-red-500">*</span></label>
                    <input type="text" name="abbreviation" id="bank_abbreviation" class="form-input" required placeholder="Ex: BAI" maxlength="10">
                </div>
                
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="form-group">
                        <label class="form-label">Telefone</label>
                        <input type="tel" name="phone" id="bank_phone" class="form-input" placeholder="+244 222 000 000">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" id="bank_email" class="form-input" placeholder="geral@banco.ao">
                    </div>
                </div>
                
                <div class="flex justify-end gap-3 pt-4 border-t border-gray-100">
                    <button type="button" onclick="closeBankModal()" class="btn btn-secondary">
                        Cancelar
                    </button>
                    <button type="submit" id="bankSubmitButton" class="btn btn-primary">
                        <i class="fas fa-save mr-2"></i> Salvar
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
const bankModal = document.getElementById('bankModal');
const bankBackdrop = document.getElementById('bankModalBackdrop');
const bankContent = document.getElementById('bankModalContent');
const bankForm = document.getElementById('bankForm');
const bankModalTitle = document.getElementById('bankModalTitle');
const bankSubmitButton = document.getElementById('bankSubmitButton');
const defaultBankAction = '<?= url("admin/banks/store") ?>';
const updateBankBaseUrl = '<?= url("admin/banks/update") ?>';

function openBankModal(bankData = null) {
    resetBankForm();
    
    if (bankData) {
        bankModalTitle.innerHTML = '<i class="fas fa-edit mr-2 text-primary-600"></i> Editar Banco';
        bankSubmitButton.innerHTML = '<i class="fas fa-save mr-2"></i> Atualizar';
        bankForm.action = updateBankBaseUrl + '/' + bankData.id;
        
        document.getElementById('bank_id').value = bankData.id || '';
        document.getElementById('bank_name').value = bankData.name || '';
        document.getElementById('bank_abbreviation').value = bankData.abbreviation || '';
        document.getElementById('bank_phone').value = bankData.phone || '';
        document.getElementById('bank_email').value = bankData.email || '';
    }
    
    bankModal.classList.remove('hidden');
    void bankModal.offsetWidth;
    bankBackdrop.classList.remove('opacity-0');
    bankBackdrop.classList.add('opacity-100');
    bankContent.classList.remove('scale-95', 'opacity-0');
    bankContent.classList.add('scale-100', 'opacity-100');
    document.body.style.overflow = 'hidden';
}

function closeBankModal() {
    bankBackdrop.classList.remove('opacity-100');
    bankBackdrop.classList.add('opacity-0');
    bankContent.classList.remove('scale-100', 'opacity-100');
    bankContent.classList.add('scale-95', 'opacity-0');
    
    setTimeout(() => {
        bankModal.classList.add('hidden');
        document.body.style.overflow = '';
        resetBankForm();
    }, 200);
}

function resetBankForm() {
    bankForm.reset();
    bankForm.action = defaultBankAction;
    bankModalTitle.innerHTML = '<i class="fas fa-plus-circle mr-2 text-primary-600"></i> Novo Banco';
    bankSubmitButton.innerHTML = '<i class="fas fa-save mr-2"></i> Salvar';
    document.getElementById('bank_id').value = '';
}

document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeBankModal();
    }
});
</script>
