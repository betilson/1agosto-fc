<?php
/**
 * Admin - Bank Invoices Management
 * Send quota invoices to banks for members with bank payroll deduction
 */

// Get session messages
$success = $_SESSION['success'] ?? '';
$error = $_SESSION['error'] ?? '';
unset($_SESSION['success'], $_SESSION['error']);
?>

<div class="page-header">
    <div>
        <h1 class="page-title">Facturas para Bancos</h1>
        <p class="page-subtitle">Envie facturas de quotas directamente para os bancos dos sócios com desconto em folha.</p>
    </div>
</div>

<!-- Success/Error Messages -->
<?php if ($success): ?>
<div class="mb-6 bg-green-50 border-l-4 border-green-500 p-4 rounded-lg animate-slide-in">
    <div class="flex items-center">
        <i class="fas fa-check-circle text-green-600 text-xl mr-3"></i>
        <p class="text-green-800 font-medium"><?= htmlspecialchars($success) ?></p>
    </div>
</div>
<?php endif; ?>

<?php if ($error): ?>
<div class="mb-6 bg-red-50 border-l-4 border-red-500 p-4 rounded-lg animate-slide-in">
    <div class="flex items-center">
        <i class="fas fa-exclamation-circle text-red-600 text-xl mr-3"></i>
        <p class="text-red-800 font-medium"><?= htmlspecialchars($error) ?></p>
    </div>
</div>
<?php endif; ?>

<!-- Stats Cards -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500">Total Pendentes</p>
                <p class="text-2xl font-bold text-gray-900"><?= count($pendingQuotas) ?></p>
            </div>
            <div class="w-12 h-12 bg-red-100 rounded-xl flex items-center justify-center">
                <i class="fas fa-file-invoice text-red-600 text-xl"></i>
            </div>
        </div>
    </div>
    
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500">Bancos Activos</p>
                <p class="text-2xl font-bold text-gray-900"><?= count($quotasByBank) ?></p>
            </div>
            <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center">
                <i class="fas fa-university text-blue-600 text-xl"></i>
            </div>
        </div>
    </div>
    
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500">Sócios Elegíveis</p>
                <p class="text-2xl font-bold text-gray-900"><?= count($membersWithBank) ?></p>
            </div>
            <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center">
                <i class="fas fa-users text-green-600 text-xl"></i>
            </div>
        </div>
    </div>
    
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500">Valor Total</p>
                <p class="text-2xl font-bold text-gray-900"><?= number_format(array_sum(array_column($pendingQuotas, 'amount')), 0, ',', '.') ?> Kz</p>
            </div>
            <div class="w-12 h-12 bg-yellow-100 rounded-xl flex items-center justify-center">
                <i class="fas fa-coins text-yellow-600 text-xl"></i>
            </div>
        </div>
    </div>
</div>

<!-- Tabs -->
<div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="border-b border-gray-100">
        <nav class="flex -mb-px">
            <button onclick="showTab('invoices')" id="tab-invoices" class="tab-btn active px-6 py-4 text-sm font-medium border-b-2 border-transparent">
                <i class="fas fa-file-invoice mr-2"></i>Facturas Pendentes
            </button>
            <button onclick="showTab('members')" id="tab-members" class="tab-btn px-6 py-4 text-sm font-medium border-b-2 border-transparent">
                <i class="fas fa-user-cog mr-2"></i>Configurar Sócios
            </button>
        </nav>
    </div>
    
    <!-- Invoices Tab -->
    <div id="content-invoices" class="tab-content">
        <?php if (empty($quotasByBank)): ?>
        <div class="p-12 text-center">
            <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-inbox text-gray-400 text-3xl"></i>
            </div>
            <h3 class="text-lg font-bold text-gray-900 mb-2">Nenhuma factura pendente</h3>
            <p class="text-gray-500 text-sm">Não há facturas pendentes para sócios com desconto bancário.</p>
        </div>
        <?php else: ?>
        
        <?php foreach ($quotasByBank as $bankId => $bankData): ?>
        <div class="border-b border-gray-100 last:border-0 mb-8">
            <!-- Bank Header -->
            <div class="bg-gray-50 px-6 py-4 flex flex-col sm:flex-row items-center justify-between gap-4">
                <div class="flex items-center gap-3 w-full sm:w-auto">
                    <div class="w-10 h-10 rounded-lg bg-gradient-to-br from-blue-500 to-blue-700 flex items-center justify-center text-white font-bold">
                        <?= strtoupper(substr($bankData['bank_abbr'] ?? 'BK', 0, 2)) ?>
                    </div>
                    <div>
                        <h3 class="font-bold text-gray-900"><?= htmlspecialchars($bankData['bank_name']) ?></h3>
                        <p class="text-xs text-gray-500">
                            <?= count($bankData['quotas']) ?> factura(s) • 
                            <?= number_format(array_sum(array_column($bankData['quotas'], 'amount')), 0, ',', '.') ?> Kz
                        </p>
                    </div>
                </div>
                
                <div class="flex gap-2 w-full sm:w-auto justify-end">
                    <!-- Bulk Approve Button (Hidden by default, shown via JS) -->
                    <button type="button" onclick="submitApproval('<?= $bankId ?>')" id="approve-btn-<?= $bankId ?>" class="btn btn-success text-sm hidden">
                        <i class="fas fa-check-double mr-2"></i> Aprovar (<span id="count-<?= $bankId ?>">0</span>)
                    </button>

                    <!-- Send All Button -->
                    <form action="<?= url('admin/bank-invoices/send-bulk') ?>" method="POST" class="inline" onsubmit="return confirmBulkSend(this, '<?= htmlspecialchars($bankData['bank_name']) ?>', <?= count($bankData['quotas']) ?>)">
                        <input type="hidden" name="bank_id" value="<?= $bankId ?>">
                        <button type="submit" class="btn btn-primary text-sm" <?= empty($bankData['bank_email']) ? 'disabled' : '' ?>>
                            <i class="fas fa-paper-plane mr-2 send-icon"></i>
                            <i class="fas fa-spinner fa-spin mr-2 loading-icon hidden"></i>
                            Enviar Todas
                        </button>
                    </form>
                </div>
            </div>
            
            <!-- Quotas Table -->
            <table class="w-full">
                <thead class="bg-gray-50/50">
                    <tr>
                        <th class="px-6 py-3 w-10">
                            <input type="checkbox" onchange="toggleAll('<?= $bankId ?>', this)" class="rounded border-gray-300 text-red-600 focus:ring-red-500">
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase">Sócio</th>
                        <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase">Conta</th>
                        <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase">Período</th>
                        <th class="px-6 py-3 text-right text-xs font-bold text-gray-500 uppercase">Valor</th>
                        <th class="px-6 py-3 text-center text-xs font-bold text-gray-500 uppercase">Status</th>
                        <th class="px-6 py-3 text-right text-xs font-bold text-gray-500 uppercase">Ação</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    <?php foreach ($bankData['quotas'] as $quota): ?>
                    <tr class="hover:bg-gray-50/50 transition">
                        <td class="px-6 py-4">
                            <?php if ($quota['status'] !== 'paid'): ?>
                                <input type="checkbox" value="<?= $quota['id'] ?>" class="quota-checkbox-<?= $bankId ?> rounded border-gray-300 text-red-600 focus:ring-red-500" onchange="updateApproveButton('<?= $bankId ?>')">
                            <?php endif; ?>
                        </td>
                        <td class="px-6 py-4">
                            <div class="font-medium text-gray-900"><?= htmlspecialchars($quota['member_name']) ?></div>
                            <div class="text-xs text-gray-500"><?= htmlspecialchars($quota['member_email']) ?></div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="text-sm text-gray-900"><?= htmlspecialchars($quota['account_number'] ?? '-') ?></div>
                            <div class="text-xs text-gray-500"><?= htmlspecialchars($quota['iban'] ?? '-') ?></div>
                        </td>
                        <td class="px-6 py-4">
                            <span class="text-sm text-gray-900"><?= htmlspecialchars($quota['month']) ?>/<?= $quota['year'] ?></span>
                            <div class="text-xs text-gray-500"><?= htmlspecialchars($quota['quota_name']) ?></div>
                        </td>
                        <td class="px-6 py-4 text-right">
                            <span class="font-bold text-gray-900"><?= number_format($quota['amount'], 0, ',', '.') ?> Kz</span>
                        </td>
                        <td class="px-6 py-4 text-center">
                            <?php if ($quota['status'] === 'paid'): ?>
                                <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800">
                                    <i class="fas fa-check-double mr-1"></i>Paga
                                </span>
                            <?php elseif (!empty($quota['invoice_sent'])): ?>
                                <div title="Enviado em <?= date('d/m/Y H:i', strtotime($quota['sent_to_bank_at'])) ?>">
                                    <span class="px-2 py-1 text-xs rounded-full bg-blue-100 text-blue-800">
                                        <i class="fas fa-paper-plane mr-1"></i>Enviada
                                    </span>
                                </div>
                            <?php else: ?>
                                <span class="px-2 py-1 text-xs rounded-full bg-yellow-100 text-yellow-800">
                                    <i class="fas fa-clock mr-1"></i>Pendente
                                </span>
                            <?php endif; ?>
                        </td>
                        <td class="px-6 py-4 text-right">
                            <?php if ($quota['status'] !== 'paid'): ?>
                                <?php if (empty($quota['invoice_sent'])): ?>
                                <form action="<?= url('admin/bank-invoices/send/' . $quota['id']) ?>" method="POST" class="inline" onsubmit="return confirmSingleSend(this, '<?= htmlspecialchars($quota['member_name']) ?>')">
                                    <button type="submit" class="text-blue-600 hover:text-blue-800 text-sm font-medium" title="Enviar Factura">
                                        <i class="fas fa-paper-plane mr-1 send-icon"></i>
                                        <i class="fas fa-spinner fa-spin mr-1 loading-icon hidden"></i>
                                        Enviar
                                    </button>
                                </form>
                                <?php else: ?>
                                <!-- Approve Button for Already Sent -->
                                <button onclick="approveSingle(<?= $quota['id'] ?>)" class="text-green-600 hover:text-green-800 text-sm font-bold" title="Confirmar Pagamento">
                                    <i class="fas fa-check"></i> Aprovar
                                </button>
                                <?php endif; ?>
                            <?php else: ?>
                                <span class="text-gray-400 text-sm"><i class="fas fa-lock"></i></span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endforeach; ?>
        
        <?php endif; ?>
    </div>
    
    <!-- Members Tab -->
    <div id="content-members" class="tab-content hidden">
        <div class="p-6">
            <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6">
                <div class="flex items-start gap-3">
                    <i class="fas fa-info-circle text-blue-600 mt-0.5"></i>
                    <div>
                        <p class="text-sm text-blue-800">
                            <strong>Configuração de Desconto Bancário</strong><br>
                            Apenas sócios com banco associado podem ter desconto em folha. 
                            Ative o toggle para que as facturas sejam enviadas ao banco.
                        </p>
                    </div>
                </div>
            </div>
            
            <?php if (empty($membersWithBank)): ?>
            <div class="text-center py-8">
                <p class="text-gray-500">Nenhum sócio com banco associado.</p>
                <a href="<?= url('admin/members') ?>" class="text-red-600 hover:underline text-sm mt-2 inline-block">
                    Ir para gestão de sócios
                </a>
            </div>
            <?php else: ?>
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-bold text-gray-500 uppercase">Sócio</th>
                            <th class="px-4 py-3 text-left text-xs font-bold text-gray-500 uppercase">Banco</th>
                            <th class="px-4 py-3 text-center text-xs font-bold text-gray-500 uppercase">Desconto Bancário</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <?php foreach ($membersWithBank as $member): ?>
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3">
                                <span class="font-medium text-gray-900"><?= htmlspecialchars($member['name']) ?></span>
                            </td>
                            <td class="px-4 py-3">
                                <span class="px-2 py-1 bg-blue-100 text-blue-800 rounded text-xs font-medium">
                                    <?= htmlspecialchars($member['bank_abbr'] ?? 'N/A') ?>
                                </span>
                            </td>
                            <td class="px-4 py-3 text-center">
                                <form action="<?= url('admin/members/update-bank-deduction/' . $member['id']) ?>" method="POST" class="inline">
                                    <label class="relative inline-flex items-center cursor-pointer">
                                        <input type="checkbox" name="bank_deduction" class="sr-only peer" 
                                            <?= !empty($member['bank_deduction']) ? 'checked' : '' ?>
                                            onchange="this.form.submit()">
                                        <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-red-600"></div>
                                    </label>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<style>
.tab-btn {
    color: #6b7280;
    border-color: transparent;
    transition: all 0.2s;
}
.tab-btn:hover {
    color: #374151;
    background: #f9fafb;
}
.tab-btn.active {
    color: #b91c1c;
    border-color: #b91c1c;
    background: #fef2f2;
}
</style>

<script>
function showTab(tabName) {
    // Hide all content
    document.querySelectorAll('.tab-content').forEach(el => el.classList.add('hidden'));
    // Remove active from all tabs
    document.querySelectorAll('.tab-btn').forEach(el => el.classList.remove('active'));
    
    // Show selected content
    document.getElementById('content-' + tabName).classList.remove('hidden');
    // Activate selected tab
    document.getElementById('tab-' + tabName).classList.add('active');
}

function confirmSingleSend(form, memberName) {
    if (confirm('Deseja enviar a factura para o banco referente ao sócio "' + memberName + '"?')) {
        // Show loading state
        const btn = form.querySelector('button');
        btn.querySelector('.send-icon').classList.add('hidden');
        btn.querySelector('.loading-icon').classList.remove('hidden');
        btn.disabled = true;
        btn.classList.add('opacity-50');
        return true;
    }

    return false;
}

// Approval Logic
function toggleAll(bankId, checkbox) {
    const checkboxes = document.querySelectorAll('.quota-checkbox-' + bankId);
    checkboxes.forEach(cb => cb.checked = checkbox.checked);
    updateApproveButton(bankId);
}

function updateApproveButton(bankId) {
    const checkboxes = document.querySelectorAll('.quota-checkbox-' + bankId + ':checked');
    const btn = document.getElementById('approve-btn-' + bankId);
    const countSpan = document.getElementById('count-' + bankId);
    
    if (checkboxes.length > 0) {
        btn.classList.remove('hidden');
        countSpan.textContent = checkboxes.length;
    } else {
        btn.classList.add('hidden');
    }
}

function submitApproval(bankId) {
    const checkboxes = document.querySelectorAll('.quota-checkbox-' + bankId + ':checked');
    if (checkboxes.length === 0) return;
    
    if (!confirm('Deseja confirmar o pagamento de ' + checkboxes.length + ' factura(s)?\nIsso marcará as quotas como pagas e notificará os sócios.')) {
        return;
    }
    
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = '<?= url('admin/bank-invoices/approve') ?>';
    
    checkboxes.forEach(cb => {
        const input = document.createElement('input');
        input.type = 'hidden';
        input.name = 'quota_ids[]';
        input.value = cb.value;
        form.appendChild(input);
    });
    
    document.body.appendChild(form);
    form.submit();
}

function approveSingle(id) {
    if (!confirm('Confirmar o pagamento desta quota?')) {
        return;
    }
    
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = '<?= url('admin/bank-invoices/approve') ?>';
    
    const input = document.createElement('input');
    input.type = 'hidden';
    input.name = 'quota_ids[]';
    input.value = id;
    form.appendChild(input);
    
    document.body.appendChild(form);
    form.submit();
}
</script>
