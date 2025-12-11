<?php
/**
 * Admin - Gestão de Pagamentos
 */
?>
<div class="page-header">
    <div>
        <h1 class="page-title">Pagamentos</h1>
        <p class="page-subtitle">Gerencie todos os pagamentos do sistema.</p>
    </div>
</div>

<!-- Stats Cards -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
    <div class="admin-card">
        <div class="admin-card-body">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Receita Mensal</p>
                    <p class="text-2xl font-bold text-green-600"><?= number_format($monthlyTotal ?? 0, 0, ',', '.') ?> Kz</p>
                </div>
                <div class="w-12 h-12 rounded-xl bg-green-100 flex items-center justify-center">
                    <i class="fas fa-chart-line text-green-600 text-xl"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="admin-card">
        <div class="admin-card-body">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Pendentes</p>
                    <p class="text-2xl font-bold text-yellow-600"><?= number_format($pendingTotal ?? 0, 0, ',', '.') ?> Kz</p>
                </div>
                <div class="w-12 h-12 rounded-xl bg-yellow-100 flex items-center justify-center">
                    <i class="fas fa-clock text-yellow-600 text-xl"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="admin-card">
        <div class="admin-card-body">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Total Pagamentos</p>
                    <p class="text-2xl font-bold text-blue-600"><?= number_format($paidTotal ?? 0, 0, ',', '.') ?> Kz</p>
                </div>
                <div class="w-12 h-12 rounded-xl bg-blue-100 flex items-center justify-center">
                    <i class="fas fa-receipt text-blue-600 text-xl"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="admin-card">
    <div class="admin-card-header">
        <h3 class="text-sm font-semibold text-gray-900">
            <i class="fas fa-list mr-2 text-primary-600"></i>
            Lista de Pagamentos
        </h3>
    </div>
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-100">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Sócio</th>
                    <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Tipo</th>
                    <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Valor</th>
                    <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Método</th>
                    <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Status</th>
                    <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Data</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-100">
                <?php if (empty($payments)): ?>
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center text-gray-500">
                            <i class="fas fa-inbox text-4xl mb-3 text-gray-300"></i>
                            <p>Nenhum pagamento encontrado.</p>
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($payments as $payment): ?>
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div>
                                <div class="text-sm font-bold text-gray-900"><?= htmlspecialchars($payment['member_name'] ?? 'N/A') ?></div>
                                <div class="text-xs text-gray-500"><?= htmlspecialchars($payment['card_number'] ?? '') ?></div>
                                <?php 
                                $category = $payment['member_category'] ?? '';
                                $categoryClass = stripos($category, 'militar') !== false ? 'bg-green-100 text-green-700' : 'bg-blue-100 text-blue-700';
                                if ($category): ?>
                                <span class="inline-block mt-1 px-2 py-0.5 text-[10px] font-medium rounded <?= $categoryClass ?>"><?= htmlspecialchars($category) ?></span>
                                <?php endif; ?>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                            <?= htmlspecialchars($payment['quota_name'] ?? 'Quota') ?> - <?= $payment['month'] ?? '' ?>/<?= $payment['year'] ?? '' ?>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="text-sm font-bold text-gray-900"><?= number_format($payment['amount'], 0, ',', '.') ?> Kz</span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                            <?php 
                            $method = $payment['payment_method'] ?? '';
                            if ($payment['bank_deduction'] ?? false) {
                                echo '<span class="flex items-center"><i class="fas fa-university mr-1 text-blue-500"></i> Desconto Bancário</span>';
                                if (!empty($payment['bank_name'])) {
                                    echo '<br><span class="text-xs text-gray-400">' . htmlspecialchars($payment['bank_name']) . '</span>';
                                }
                            } else {
                                $methods = [
                                    'bank_transfer' => 'Transferência',
                                    'bank_deduction' => 'Desconto Bancário',
                                    'Desconto Bancário' => 'Desconto Bancário',
                                    'Pagamento Direto' => 'Pagamento Direto',
                                    'cash' => 'Dinheiro',
                                    'reference' => 'Referência'
                                ];
                                echo $methods[$method] ?? ucfirst($method ?: 'Pagamento');
                            }
                            ?>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <?php 
                            $statusClasses = [
                                'completed' => 'bg-green-100 text-green-800',
                                'paid' => 'bg-green-100 text-green-800',
                                'pending' => 'bg-yellow-100 text-yellow-800',
                                'failed' => 'bg-red-100 text-red-800',
                                'cancelled' => 'bg-gray-100 text-gray-800'
                            ];
                            $statusLabels = [
                                'completed' => 'Pago',
                                'paid' => 'Pago',
                                'pending' => 'Pendente',
                                'failed' => 'Falhou',
                                'cancelled' => 'Cancelado'
                            ];
                            $status = $payment['status'] ?? 'pending';
                            ?>
                            <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full <?= $statusClasses[$status] ?? 'bg-gray-100 text-gray-800' ?>">
                                <i class="fas fa-check-circle mr-1"></i>
                                <?= $statusLabels[$status] ?? ucfirst($status) ?>
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            <?= date('d/m/Y', strtotime($payment['payment_date'] ?? $payment['due_date'] ?? 'now')) ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
