<a href="<?= url('admin/members') ?>" class="btn btn-outline btn-sm inline-flex items-center gap-2 mb-4">
    <i class="fas fa-arrow-left"></i>
    Voltar para Sócios
</a>

<div class="page-header">
    <div class="flex items-center gap-4">
        <?php if (!empty($member['profile_photo'])): ?>
            <img class="h-16 w-16 rounded-full object-cover border-4 border-white shadow-lg" src="<?= BASE_URL . '/public/' . $member['profile_photo'] ?>" alt="Foto de <?= htmlspecialchars($member['name']) ?>">
        <?php else: ?>
            <div class="h-16 w-16 rounded-full bg-gray-200 flex items-center justify-center text-gray-600 font-bold text-xl border-4 border-white shadow-lg">
                <?= strtoupper(substr($member['name'], 0, 1)) ?>
            </div>
        <?php endif; ?>
        <div>
            <h1 class="page-title mb-1"><?= htmlspecialchars($member['name']) ?></h1>
            <p class="page-subtitle flex items-center gap-2">
                <span><?= htmlspecialchars($member['category']) ?></span>
                <span class="badge badge-warning"><?= htmlspecialchars($member['card_type']) ?></span>
            </p>
        </div>
    </div>
    <button onclick="openAssignModal()" class="btn btn-primary">
        <i class="fas fa-plus"></i>
        Atribuir Cota
    </button>
</div>

<!-- Quotas List -->
<div class="admin-card">
    <div class="admin-card-header">
        <h3 class="font-semibold text-gray-900">Cotas Atribuídas</h3>
    </div>
    
    <?php if (!empty($memberQuotas)): ?>
    <div class="admin-card-body p-0">
        <div class="overflow-x-auto">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Mês/Ano</th>
                        <th>Cota</th>
                        <th>Valor</th>
                        <th>Vencimento</th>
                        <th>Status</th>
                        <th class="text-center">Acções</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($memberQuotas as $mq): ?>
                    <tr>
                        <td class="whitespace-nowrap">
                            <span class="font-semibold text-gray-900"><?= htmlspecialchars($mq['month']) ?> <?= $mq['year'] ?></span>
                        </td>
                        <td class="whitespace-nowrap text-gray-600">
                            <?= htmlspecialchars($mq['quota_name']) ?>
                        </td>
                        <td class="whitespace-nowrap font-semibold text-gray-900">
                            <?= number_format($mq['amount'], 0, ',', '.') ?> Kz
                        </td>
                        <td class="whitespace-nowrap text-sm text-gray-500">
                            <?= date('d/m/Y', strtotime($mq['due_date'])) ?>
                        </td>
                        <td class="whitespace-nowrap">
                            <?php if ($mq['status'] === 'paid'): ?>
                                <span class="badge badge-success"><i class="fas fa-check mr-1"></i> Pago</span>
                            <?php else: ?>
                                <span class="badge badge-warning"><i class="fas fa-clock mr-1"></i> Pendente</span>
                            <?php endif; ?>
                        </td>
                        <td class="whitespace-nowrap text-center">
                            <div class="flex justify-center gap-1.5">
                                <!-- Gerar Factura -->
                                <a href="<?= url('admin/quota/' . $mq['id'] . '/invoice') ?>" target="_blank"
                                   class="action-btn action-btn-view" title="Gerar Factura">
                                    <i class="fas fa-file-invoice text-sm"></i>
                                </a>
                                <?php if ($mq['status'] === 'pending' && !empty($member['phone'])): ?>
                                <?php 
                                $phone = preg_replace('/[^0-9]/', '', $member['phone']);
                                if (strlen($phone) === 9 && !str_starts_with($phone, '244')) {
                                    $phone = '244' . $phone;
                                }
                                $reminderMsg = urlencode("Prezado(a) {$member['name']},\n\nLembramos que a sua cota mensal do 1º de Agosto está pendente:\n\n📋 Cota: {$mq['quota_name']}\n💰 Valor: " . number_format($mq['amount'], 0, ',', '.') . " Kz\n⏰ Vencimento: " . date('d/m/Y', strtotime($mq['due_date'])) . "\n\nPor favor, regularize para continuar a usufruir dos benefícios.\n\n1º de Agosto");
                                ?>
                                <!-- WhatsApp -->
                                <a href="https://wa.me/<?= $phone ?>?text=<?= $reminderMsg ?>" target="_blank" 
                                   class="action-btn bg-green-500 hover:bg-green-600 text-white" title="WhatsApp">
                                    <i class="fab fa-whatsapp text-sm"></i>
                                </a>
                                <!-- SMS -->
                                <button type="button" onclick="sendReminder(<?= $mq['id'] ?>)" 
                                   class="action-btn action-btn-edit" title="Enviar SMS">
                                    <i class="fas fa-sms text-sm"></i>
                                </button>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    <?php else: ?>
    <div class="admin-card-body">
        <div class="empty-state">
            <div class="empty-state-icon">
                <i class="fas fa-file-invoice"></i>
            </div>
            <h3 class="text-gray-900 font-semibold mb-2">Nenhuma cota atribuída</h3>
            <p class="text-gray-500 text-sm">Clique em “Atribuir Cota” para adicionar uma cota mensal.</p>
        </div>
    </div>
    <?php endif; ?>
</div>

<!-- Assign Quota Modal -->
<div id="assignModal" class="fixed inset-0 bg-black/50 z-50 hidden items-center justify-center p-4">
    <div class="admin-card w-full max-w-md transform scale-95 opacity-0 transition-all duration-200" id="modalContent">
        <div class="admin-card-header">
            <h3 class="font-semibold text-gray-900">Atribuir Cota</h3>
            <button onclick="closeAssignModal()" class="action-btn action-btn-delete" title="Fechar">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <div class="admin-card-body">
            <form id="assignForm" class="space-y-5">
                <input type="hidden" name="member_id" value="<?= $member['id'] ?>">

                <div class="form-group">
                    <label class="form-label">Tipo de Cota</label>
                    <select name="quota_id" required class="form-select">
                        <option value="">Selecione a cota</option>
                        <?php foreach ($quotas as $q): ?>
                        <option value="<?= $q['id'] ?>"><?= htmlspecialchars($q['name']) ?> - <?= number_format($q['amount'], 0, ',', '.') ?> Kz</option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="form-group">
                        <label class="form-label">Mês</label>
                        <select name="month" required class="form-select">
                            <option value="Janeiro">Janeiro</option>
                            <option value="Fevereiro">Fevereiro</option>
                            <option value="Março">Março</option>
                            <option value="Abril">Abril</option>
                            <option value="Maio">Maio</option>
                            <option value="Junho">Junho</option>
                            <option value="Julho">Julho</option>
                            <option value="Agosto">Agosto</option>
                            <option value="Setembro">Setembro</option>
                            <option value="Outubro">Outubro</option>
                            <option value="Novembro">Novembro</option>
                            <option value="Dezembro" selected>Dezembro</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Ano</label>
                        <select name="year" required class="form-select">
                            <option value="2024">2024</option>
                            <option value="2025" selected>2025</option>
                            <option value="2026">2026</option>
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Enviar notificação</label>
                    <div class="flex items-center gap-3 bg-gray-50 p-3 rounded-xl border border-gray-100">
                        <input type="checkbox" name="send_sms" id="send_sms" value="1" checked class="form-checkbox">
                        <label for="send_sms" class="text-sm text-gray-700 font-medium">Enviar notificação por SMS ao sócio</label>
                    </div>
                </div>

                <div class="flex gap-3 pt-4">
                    <button type="button" onclick="closeAssignModal()" class="btn btn-secondary flex-1 justify-center">
                        Cancelar
                    </button>
                    <button type="submit" class="btn btn-primary flex-1 justify-center">
                        <i class="fas fa-save"></i>
                        Atribuir
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
async function sendReminder(quotaId) {
    if (!confirm('Tem certeza que deseja enviar um lembrete por SMS?')) return;

    // Find button to show loading state
    const btn = document.querySelector(`button[onclick="sendReminder(${quotaId})"]`);
    const originalContent = btn.innerHTML;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
    btn.disabled = true;

    try {
        const formData = new FormData();
        formData.append('quota_id', quotaId);

        const response = await fetch('<?= url('admin/quotas/remind') ?>', {
            method: 'POST',
            body: formData
        });

        const result = await response.json();

        if (result.success) {
            alert('SMS enviado com sucesso!');
            btn.classList.remove('bg-blue-500', 'hover:bg-blue-600');
            btn.classList.add('bg-green-500', 'hover:bg-green-600');
            btn.innerHTML = '<i class="fas fa-check"></i>';
        } else {
            alert('Erro ao enviar SMS: ' + result.message);
            btn.innerHTML = originalContent; // Revert on error
            btn.disabled = false;
        }
    } catch (error) {
        console.error(error);
        alert('Erro de conexão ao enviar SMS.');
        btn.innerHTML = originalContent;
        btn.disabled = false;
    }
}

function openAssignModal() {
    const modal = document.getElementById('assignModal');
    const content = document.getElementById('modalContent');
    modal.classList.remove('hidden');
    modal.classList.add('flex');
    setTimeout(() => {
        content.classList.remove('scale-95', 'opacity-0');
        content.classList.add('scale-100', 'opacity-100');
    }, 10);
}
// ... rest of existing script

function closeAssignModal() {
    const modal = document.getElementById('assignModal');
    const content = document.getElementById('modalContent');
    content.classList.remove('scale-100', 'opacity-100');
    content.classList.add('scale-95', 'opacity-0');
    setTimeout(() => {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }, 200);
}

document.getElementById('assignForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    
    try {
        const response = await fetch('<?= url('admin/quotas/assign') ?>', {
            method: 'POST',
            body: formData
        });
        
        const text = await response.text();
        console.log('Resposta do servidor:', text);
        
        let result;
        try {
            result = JSON.parse(text);
        } catch (parseError) {
            alert('Erro do servidor: ' + text);
            return;
        }
        
        if (result.success) {
            alert('✅ ' + result.message);
            location.reload();
        } else {
            alert('❌ ' + result.message);
        }
    } catch (error) {
        console.error('Erro:', error);
        alert('Erro ao atribuir cota: ' + error.message);
    }
});
</script>
