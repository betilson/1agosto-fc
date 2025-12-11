<div class="page-header">
    <div>
        <h1 class="page-title">Gestão de Quotas</h1>
        <p class="page-subtitle">Configure os tipos de quotas. Qualquer sócio pode receber qualquer quota.</p>
    </div>
    <button onclick="openQuotaModal()" class="btn btn-primary">
        <i class="fas fa-plus"></i>
        Nova Quota
    </button>
</div>

<!-- Quotas Grid -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-5 gap-4">
    <?php foreach ($quotas as $quota): ?>
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-md transition group">
        <div class="p-5">
            <div class="flex items-center justify-between mb-3">
                <span class="px-3 py-1 text-xs font-bold rounded-full 
                    <?php 
                    switch($quota['card_type']) {
                        case 'Ouro': echo 'bg-yellow-100 text-yellow-800'; break;
                        case 'Prata': echo 'bg-gray-200 text-gray-800'; break;
                        case 'Bronze': echo 'bg-orange-100 text-orange-800'; break;
                        case 'VIP': echo 'bg-purple-100 text-purple-800'; break;
                        default: echo 'bg-red-100 text-red-800';
                    }
                    ?>">
                    <?= htmlspecialchars($quota['card_type']) ?>
                </span>
                <div class="flex gap-1">
                    <button type="button"
                        onclick='openQuotaModal(<?= json_encode([
                            "id" => $quota['id'],
                            "name" => $quota['name'],
                            "card_type" => $quota['card_type'],
                            "amount" => $quota['amount'],
                            "description" => $quota['description']
                        ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>)'
                        class="text-gray-400 hover:text-blue-600 p-1 transition" title="Editar">
                        <i class="fas fa-edit text-sm"></i>
                    </button>
                    <a href="<?= url('admin/quotas/delete/' . $quota['id']) ?>" 
                       onclick="return confirm('Tem certeza que deseja eliminar esta cota?')"
                       class="text-gray-400 hover:text-red-600 p-1 transition" title="Eliminar">
                        <i class="fas fa-trash text-sm"></i>
                    </a>
                </div>
            </div>
            
            <h3 class="font-bold text-gray-900"><?= htmlspecialchars($quota['name']) ?></h3>
            
            <div class="flex items-baseline gap-1 mt-2">
                <span class="text-2xl font-black text-gray-900"><?= number_format($quota['amount'], 0, ',', '.') ?></span>
                <span class="text-gray-500 text-sm">Kz</span>
            </div>
            
            <?php if (!empty($quota['description'])): ?>
            <p class="text-gray-500 text-xs mt-2 line-clamp-2"><?= htmlspecialchars($quota['description']) ?></p>
            <?php endif; ?>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<?php if (empty($quotas)): ?>
<div class="admin-card">
    <div class="empty-state">
        <div class="empty-state-icon">
            <i class="fas fa-file-invoice-dollar"></i>
        </div>
        <h3 class="text-gray-900 font-bold mb-2">Nenhuma quota configurada</h3>
        <p class="text-gray-500 text-sm mb-4">Comece criando a primeira quota.</p>
        <button onclick="openQuotaModal()" class="btn btn-primary">
            <i class="fas fa-plus"></i>
            Criar Quota
        </button>
    </div>
</div>
<?php endif; ?>

<!-- New Quota Modal -->
<div id="quotaModal" class="fixed inset-0 z-50 hidden">
    <div class="absolute inset-0 bg-black/60 backdrop-blur-sm opacity-0 transition-opacity" id="quotaModalBackdrop" onclick="closeQuotaModal()"></div>
    <div class="absolute inset-0 flex items-center justify-center p-4 sm:p-6">
        <div class="admin-card w-full max-w-xl transform scale-95 opacity-0 transition-all duration-200" id="quotaModalContent">
            <div class="admin-card-header">
                <h3 id="quotaModalTitle" class="text-sm font-semibold text-gray-900">
                    <i class="fas fa-plus-circle mr-2 text-primary-600"></i>
                    Nova Quota
                </h3>
                <button onclick="closeQuotaModal()" class="action-btn action-btn-delete" title="Fechar">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <form id="quotaForm" action="<?= url('admin/quotas/store') ?>" method="POST" class="admin-card-body space-y-5">
                <div class="form-group">
                    <label class="form-label">Nome da Quota</label>
                    <input type="text" name="name" required class="form-input" placeholder="Ex: Quota Ouro">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="form-group">
                        <label class="form-label">Tipo de Cartão</label>
                        <select name="card_type" required class="form-select">
                            <option value="">Selecione...</option>
                            <option value="Ouro">Ouro</option>
                            <option value="Prata">Prata</option>
                            <option value="Bronze">Bronze</option>
                            <option value="Vermelho">Vermelho</option>
                            <option value="VIP">VIP</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Valor Mensal (Kz)</label>
                        <input type="number" name="amount" required min="0" step="0.01" class="form-input" placeholder="Ex: 10000">
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Descrição (opcional)</label>
                    <textarea name="description" rows="3" class="form-textarea" placeholder="Detalhes sobre benefícios ou requisitos..."></textarea>
                </div>

                <div class="flex justify-end gap-3 pt-4 border-t border-gray-100">
                    <button type="button" onclick="closeQuotaModal()" class="btn btn-secondary">
                        Cancelar
                    </button>
                    <button type="submit" id="quotaSubmitButton" class="btn btn-primary">
                        <i class="fas fa-save"></i>
                        Criar Quota
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
const quotaModal = document.getElementById('quotaModal');
const quotaBackdrop = document.getElementById('quotaModalBackdrop');
const quotaContent = document.getElementById('quotaModalContent');
const quotaForm = document.getElementById('quotaForm');
const quotaModalTitle = document.getElementById('quotaModalTitle');
const quotaSubmitButton = document.getElementById('quotaSubmitButton');
const defaultQuotaAction = quotaForm.getAttribute('action');
const defaultQuotaTitle = quotaModalTitle.innerHTML;
const defaultQuotaSubmit = quotaSubmitButton.innerHTML;
const updateQuotaBaseUrl = '<?= url('admin/quotas/update') ?>';

function openQuotaModal(quotaData = null) {
    resetQuotaForm();

    const isEdit = !!quotaData;

    if (isEdit) {
        quotaModalTitle.innerHTML = '<i class="fas fa-edit mr-2 text-primary-600"></i>Editar Quota';
        quotaSubmitButton.innerHTML = '<i class="fas fa-save"></i> Salvar Alterações';
        quotaForm.setAttribute('action', `${updateQuotaBaseUrl}/${quotaData.id}`);

        quotaForm.querySelector('[name="name"]').value = quotaData.name ?? '';
        quotaForm.querySelector('[name="card_type"]').value = quotaData.card_type ?? '';
        quotaForm.querySelector('[name="amount"]').value = quotaData.amount ?? '';
        quotaForm.querySelector('[name="description"]').value = quotaData.description ?? '';
    }

    quotaModal.classList.remove('hidden');
    void quotaModal.offsetWidth;
    quotaBackdrop.classList.remove('opacity-0');
    quotaBackdrop.classList.add('opacity-100');
    quotaContent.classList.remove('scale-95', 'opacity-0');
    quotaContent.classList.add('scale-100', 'opacity-100');
    document.body.style.overflow = 'hidden';
}

function closeQuotaModal() {
    quotaBackdrop.classList.remove('opacity-100');
    quotaBackdrop.classList.add('opacity-0');
    quotaContent.classList.remove('scale-100', 'opacity-100');
    quotaContent.classList.add('scale-95', 'opacity-0');

    setTimeout(() => {
        quotaModal.classList.add('hidden');
        document.body.style.overflow = '';
        resetQuotaForm();
    }, 200);
}

function resetQuotaForm() {
    quotaForm.reset();
    quotaForm.setAttribute('action', defaultQuotaAction);
    quotaModalTitle.innerHTML = defaultQuotaTitle;
    quotaSubmitButton.innerHTML = defaultQuotaSubmit;
}

document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeQuotaModal();
    }
});
</script>
