<?php
/**
 * Member Quota History Page
 * Shows all paid and pending quotas for the member
 */
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Minhas Cotas - 1º de Agosto</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-gray-50 min-h-screen">
    <!-- Header -->
    <header class="bg-gradient-to-r from-red-700 to-red-800 shadow-lg sticky top-0 z-50">
        <div class="max-w-6xl mx-auto px-4 py-4 flex items-center justify-between">
            <a href="<?= url('member/dashboard') ?>" class="flex items-center gap-3 text-white hover:text-red-200 transition">
                <i class="fas fa-arrow-left"></i>
                <span class="font-medium">Voltar ao Dashboard</span>
            </a>
            <h1 class="text-lg font-bold text-white flex items-center gap-2">
                <i class="fas fa-file-invoice"></i>
                Minhas Cotas
            </h1>
        </div>
    </header>

    <main class="max-w-6xl mx-auto px-4 py-8">
        <?php 
        // Check if member is military (not Civil)
        $isMilitary = ($member['category'] ?? '') !== 'Civil';
        
        // Get session messages
        $quotaSuccess = $_SESSION['quota_success'] ?? '';
        $quotaError = $_SESSION['quota_error'] ?? '';
        unset($_SESSION['quota_success'], $_SESSION['quota_error']);
        ?>

        <!-- Success/Error Messages -->
        <?php if ($quotaSuccess): ?>
        <div class="mb-6 bg-green-50 border-l-4 border-green-500 p-4 rounded-lg">
            <div class="flex items-center">
                <i class="fas fa-check-circle text-green-600 text-xl mr-3"></i>
                <p class="text-green-800 font-medium"><?= htmlspecialchars($quotaSuccess) ?></p>
            </div>
        </div>
        <?php endif; ?>

        <?php if ($quotaError): ?>
        <div class="mb-6 bg-red-50 border-l-4 border-red-500 p-4 rounded-lg">
            <div class="flex items-center">
                <i class="fas fa-exclamation-circle text-red-600 text-xl mr-3"></i>
                <p class="text-red-800 font-medium"><?= htmlspecialchars($quotaError) ?></p>
            </div>
        </div>
        <?php endif; ?>

        <!-- Payment Method Info -->
        <div class="bg-white rounded-2xl shadow-xl overflow-hidden mb-8">
            <div class="p-6 border-b border-gray-100">
                <h2 class="text-lg font-bold text-gray-900 flex items-center gap-2">
                    <i class="fas fa-university text-blue-600"></i>
                    Método de Pagamento
                </h2>
            </div>
            <div class="p-6">
                <?php if ($isMilitary && $bank): ?>
                <!-- Military member with bank - show toggle option -->
                <div class="flex flex-col md:flex-row items-start gap-6">
                    <div class="flex-1">
                        <?php if (!empty($member['bank_deduction'])): ?>
                        <div class="flex items-start gap-4 p-4 bg-blue-50 border border-blue-200 rounded-xl">
                            <div class="w-12 h-12 bg-blue-600 rounded-xl flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-building-columns text-white text-xl"></i>
                            </div>
                            <div>
                                <p class="font-bold text-blue-800 text-lg">Desconto Bancário Activo</p>
                                <p class="text-blue-700 text-sm mt-1">
                                    As suas cotas são descontadas automaticamente através do <?= htmlspecialchars($bank['abbreviation'] ?? $bank['name']) ?>.
                                </p>
                                <?php if (!empty($member['account_number'])): ?>
                                <p class="text-blue-600 text-sm mt-2">
                                    <i class="fas fa-credit-card mr-1"></i>
                                    Conta: <?= htmlspecialchars($member['account_number']) ?>
                                </p>
                                <?php endif; ?>
                            </div>
                        </div>
                        <?php else: ?>
                        <div class="flex items-start gap-4 p-4 bg-yellow-50 border border-yellow-200 rounded-xl">
                            <div class="w-12 h-12 bg-yellow-500 rounded-xl flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-credit-card text-white text-xl"></i>
                            </div>
                            <div>
                                <p class="font-bold text-yellow-800 text-lg">Pagamento Manual</p>
                                <p class="text-yellow-700 text-sm mt-1">
                                    Banco associado: <?= htmlspecialchars($bank['abbreviation'] ?? $bank['name']) ?>. 
                                    Ative o desconto bancário para pagamento automático.
                                </p>
                            </div>
                        </div>
                        <?php endif; ?>
                    </div>
                    
                    <!-- Toggle Switch -->
                    <div class="bg-gray-50 border border-gray-200 rounded-xl p-5 min-w-[220px]">
                        <p class="text-sm font-bold text-gray-700 mb-3">Desconto Bancário</p>
                        <form action="<?= url('member/toggle-bank-deduction') ?>" method="POST">
                            <label class="relative inline-flex items-center cursor-pointer">
                                <input type="checkbox" name="bank_deduction" value="1" class="sr-only peer" 
                                    <?= !empty($member['bank_deduction']) ? 'checked' : '' ?>
                                    onchange="this.form.submit()">
                                <div class="w-14 h-7 bg-gray-300 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-0.5 after:start-[4px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-6 after:w-6 after:transition-all peer-checked:bg-blue-600"></div>
                                <span class="ms-3 text-sm font-medium text-gray-700">
                                    <?= !empty($member['bank_deduction']) ? 'Activo' : 'Inactivo' ?>
                                </span>
                            </label>
                        </form>
                        <p class="text-xs text-gray-500 mt-2">
                            <i class="fas fa-info-circle mr-1"></i>
                            Ative para desconto directo na folha de pagamento.
                        </p>
                    </div>
                </div>
                
                <?php elseif ($isMilitary && !$bank): ?>
                <!-- Military member without bank -->
                <div class="flex items-start gap-4 p-4 bg-orange-50 border border-orange-200 rounded-xl">
                    <div class="w-12 h-12 bg-orange-500 rounded-xl flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-exclamation-triangle text-white text-xl"></i>
                    </div>
                    <div>
                        <p class="font-bold text-orange-800 text-lg">Banco Não Associado</p>
                        <p class="text-orange-700 text-sm mt-1">
                            Para ativar o desconto bancário, atualize o seu perfil e adicione os dados do seu banco.
                        </p>
                        <a href="<?= url('member/dashboard') ?>" class="inline-flex items-center gap-2 mt-3 px-4 py-2 bg-orange-600 text-white text-sm font-bold rounded-lg hover:bg-orange-700 transition">
                            <i class="fas fa-user-edit"></i>
                            Atualizar Perfil
                        </a>
                    </div>
                </div>
                
                <?php else: ?>
                <!-- Civil member - no bank deduction option -->
                <div class="flex items-start gap-4 p-4 bg-gray-50 border border-gray-200 rounded-xl">
                    <div class="w-12 h-12 bg-gray-500 rounded-xl flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-wallet text-white text-xl"></i>
                    </div>
                    <div>
                        <p class="font-bold text-gray-800 text-lg">Pagamento Manual</p>
                        <p class="text-gray-600 text-sm mt-1">
                            As suas cotas devem ser pagas manualmente através do dashboard.
                        </p>
                        <a href="<?= url('member/dashboard') ?>" class="inline-flex items-center gap-2 mt-3 px-4 py-2 bg-red-600 text-white text-sm font-bold rounded-lg hover:bg-red-700 transition">
                            <i class="fas fa-credit-card"></i>
                            Ir para Pagamentos
                        </a>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-8">
            <div class="bg-white rounded-2xl shadow-xl p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm font-medium">Total de Cotas</p>
                        <p class="text-3xl font-bold text-gray-900"><?= count($pendingQuotas) + count($paidQuotas) ?></p>
                    </div>
                    <div class="w-14 h-14 bg-blue-100 rounded-xl flex items-center justify-center">
                        <i class="fas fa-file-invoice text-2xl text-blue-600"></i>
                    </div>
                </div>
            </div>
            
            <div class="bg-white rounded-2xl shadow-xl p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm font-medium">Pendentes</p>
                        <p class="text-3xl font-bold text-red-600"><?= number_format($totalPending, 0, ',', '.') ?> Kz</p>
                        <p class="text-xs text-gray-400"><?= count($pendingQuotas) ?> cota(s)</p>
                    </div>
                    <div class="w-14 h-14 bg-red-100 rounded-xl flex items-center justify-center">
                        <i class="fas fa-exclamation-circle text-2xl text-red-600"></i>
                    </div>
                </div>
            </div>
            
            <div class="bg-white rounded-2xl shadow-xl p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm font-medium">Total Pago</p>
                        <p class="text-3xl font-bold text-green-600"><?= number_format($totalPaid, 0, ',', '.') ?> Kz</p>
                        <p class="text-xs text-gray-400"><?= count($paidQuotas) ?> cota(s)</p>
                    </div>
                    <div class="w-14 h-14 bg-green-100 rounded-xl flex items-center justify-center">
                        <i class="fas fa-check-circle text-2xl text-green-600"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Pending Quotas -->
        <?php if (!empty($pendingQuotas)): ?>
        <div class="bg-white rounded-2xl shadow-xl overflow-hidden mb-8 border-l-4 border-red-500">
            <div class="p-6 border-b border-gray-100 bg-gradient-to-r from-red-50 to-white">
                <h2 class="text-lg font-bold text-red-800 flex items-center gap-2">
                    <i class="fas fa-exclamation-circle animate-pulse"></i>
                    Cotas Pendentes
                    <span class="ml-2 bg-red-600 text-white text-xs font-bold px-2 py-1 rounded-full"><?= count($pendingQuotas) ?></span>
                </h2>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-600 uppercase">Período</th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-600 uppercase">Tipo de Cota</th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-600 uppercase">Vencimento</th>
                            <th class="px-6 py-4 text-right text-xs font-bold text-gray-600 uppercase">Valor</th>
                            <th class="px-6 py-4 text-center text-xs font-bold text-gray-600 uppercase">Ação</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <?php foreach ($pendingQuotas as $quota): ?>
                        <tr class="hover:bg-red-50 transition">
                            <td class="px-6 py-4">
                                <span class="font-bold text-gray-900"><?= htmlspecialchars($quota['month']) ?> <?= $quota['year'] ?></span>
                            </td>
                            <td class="px-6 py-4 text-gray-600"><?= htmlspecialchars($quota['quota_name'] ?? 'Cota Mensal') ?></td>
                            <td class="px-6 py-4 text-gray-500 text-sm">
                                <?= $quota['due_date'] && $quota['due_date'] !== '1970-01-01' ? date('d/m/Y', strtotime($quota['due_date'])) : '-' ?>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <span class="font-bold text-red-600"><?= number_format($quota['amount'], 0, ',', '.') ?> Kz</span>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <?php if (empty($member['bank_deduction'])): ?>
                                <a href="<?= url('member/dashboard') ?>" class="inline-flex items-center gap-2 px-4 py-2 bg-gradient-to-r from-red-600 to-red-700 text-white text-sm font-bold rounded-lg hover:from-red-700 hover:to-red-800 transition shadow-lg transform hover:scale-105">
                                    <i class="fas fa-credit-card"></i>
                                    Pagar
                                </a>
                                <?php else: ?>
                                <span class="text-blue-600 text-sm font-medium">
                                    <i class="fas fa-building-columns mr-1"></i>
                                    Via Banco
                                </span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <?php endif; ?>

        <!-- Paid Quotas -->
        <div class="bg-white rounded-2xl shadow-xl overflow-hidden border-l-4 border-green-500">
            <div class="p-6 border-b border-gray-100 bg-gradient-to-r from-green-50 to-white">
                <h2 class="text-lg font-bold text-green-800 flex items-center gap-2">
                    <i class="fas fa-check-circle"></i>
                    Cotas Pagas
                    <span class="ml-2 bg-green-600 text-white text-xs font-bold px-2 py-1 rounded-full"><?= count($paidQuotas) ?></span>
                </h2>
            </div>
            <?php if (!empty($paidQuotas)): ?>
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-600 uppercase">Período</th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-600 uppercase">Tipo de Cota</th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-600 uppercase">Data Pagamento</th>
                            <th class="px-6 py-4 text-right text-xs font-bold text-gray-600 uppercase">Valor</th>
                            <th class="px-6 py-4 text-center text-xs font-bold text-gray-600 uppercase">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <?php foreach ($paidQuotas as $quota): ?>
                        <tr class="hover:bg-green-50 transition">
                            <td class="px-6 py-4">
                                <span class="font-bold text-gray-900"><?= htmlspecialchars($quota['month']) ?> <?= $quota['year'] ?></span>
                            </td>
                            <td class="px-6 py-4 text-gray-600"><?= htmlspecialchars($quota['quota_name'] ?? 'Cota Mensal') ?></td>
                            <td class="px-6 py-4 text-gray-500 text-sm">
                                <?= $quota['paid_date'] ? date('d/m/Y', strtotime($quota['paid_date'])) : '-' ?>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <span class="font-bold text-green-600"><?= number_format($quota['amount'], 0, ',', '.') ?> Kz</span>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <span class="inline-flex items-center gap-1 px-3 py-1 bg-green-100 text-green-800 text-xs font-bold rounded-full">
                                    <i class="fas fa-check"></i>
                                    Pago
                                </span>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php else: ?>
            <div class="p-12 text-center text-gray-500">
                <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-inbox text-3xl text-gray-400"></i>
                </div>
                <p class="font-medium">Nenhuma cota paga ainda</p>
                <p class="text-sm">Os pagamentos aparecerão aqui depois de confirmados.</p>
            </div>
            <?php endif; ?>
        </div>
    </main>

    <!-- Footer -->
    <footer class="mt-12 py-6 text-center text-gray-500 text-sm">
        <p>&copy; <?= date('Y') ?> Club Desportivo 1º de Agosto. Todos os direitos reservados.</p>
    </footer>
</body>
</html>
