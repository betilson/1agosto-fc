<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel do Sócio - 1º de Agosto</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
    <style>
        body { font-family: 'Inter', sans-serif; }
        .perspective-1000 { perspective: 1000px; }
        .transform-style-3d { transform-style: preserve-3d; }
        .backface-hidden { backface-visibility: hidden; }
        .rotate-y-180 { transform: rotateY(180deg); }
        .bg-card-pattern {
            background-image: repeating-linear-gradient(45deg, rgba(0, 0, 0, 0.05) 0px, rgba(0, 0, 0, 0.05) 10px, transparent 10px, transparent 20px);
        }
        .bg-gold-gradient { background: linear-gradient(135deg, #FFD700 0%, #FDB931 50%, #FFD700 100%); }
        .bg-silver-gradient { background: linear-gradient(135deg, #E0E0E0 0%, #BDBDBD 50%, #E0E0E0 100%); }
        .bg-bronze-gradient { background: linear-gradient(135deg, #CD7F32 0%, #A0522D 50%, #CD7F32 100%); }
        .bg-red-gradient { background: linear-gradient(135deg, #EF4444 0%, #B91C1C 100%); }
    </style>
</head>
<body class="bg-gray-50">
    <?php
    // Fetch unread counts
    $db = new \App\Core\Database();
    $conn = $db->connect();
    $stmt = $conn->prepare("SELECT COUNT(*) as count FROM notifications WHERE user_id = :user_id AND is_read = 0");
    $stmt->bindParam(':user_id', $_SESSION['user_id']);
    $stmt->execute();
    $notifCount = $stmt->fetch(PDO::FETCH_ASSOC)['count'];
    
    $stmt = $conn->prepare("SELECT COUNT(*) as count FROM messages WHERE receiver_id = :user_id AND is_read = 0");
    $stmt->bindParam(':user_id', $_SESSION['user_id']);
    $stmt->execute();
    $msgCount = $stmt->fetch(PDO::FETCH_ASSOC)['count'];
    ?>
    
    <!-- Navbar -->
    <nav class="bg-white shadow-sm border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex">
                    <div class="flex-shrink-0 flex items-center">
                        <img class="h-10 w-auto" src="<?= img('logo.png') ?>" alt="1º de Agosto">
                        <span class="ml-3 font-bold text-xl text-red-700 hidden sm:block">Painel do Sócio</span>
                    </div>
                </div>
                <div class="flex items-center space-x-4">
                    <a href="<?= url('member/notifications') ?>" class="relative text-gray-500 hover:text-red-600 transition">
                        <i class="fas fa-bell text-lg"></i>
                        <?php if ($notifCount > 0): ?>
                            <span class="absolute -top-1 -right-1 bg-red-600 text-white text-xs font-bold rounded-full h-5 w-5 flex items-center justify-center"><?= $notifCount ?></span>
                        <?php endif; ?>
                    </a>
                    <a href="<?= url('member/messages') ?>" class="relative text-gray-500 hover:text-red-600 transition">
                        <i class="fas fa-envelope text-lg"></i>
                        <?php if ($msgCount > 0): ?>
                            <span class="absolute -top-1 -right-1 bg-red-600 text-white text-xs font-bold rounded-full h-5 w-5 flex items-center justify-center"><?= $msgCount ?></span>
                        <?php endif; ?>
                    </a>
                    <span class="text-sm text-gray-500">Olá, <span class="font-bold text-gray-900"><?= $member['name'] ?></span></span>
                    <a href="<?= url('logout') ?>" class="text-gray-500 hover:text-red-600 transition">
                        <i class="fas fa-sign-out-alt text-lg"></i>
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <div class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Left Column: Digital Card & Actions -->
            <div class="lg:col-span-1 space-y-6">
                <!-- Digital Card Component -->
                <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
                    <div class="p-6 border-b border-gray-100 flex justify-between items-center">
                        <h3 class="text-lg font-bold text-gray-900">Cartão Digital</h3>
                        <button onclick="downloadPDF()" class="text-red-600 hover:text-red-700 text-sm font-medium flex items-center">
                            <i class="fas fa-download mr-1"></i> PDF
                        </button>
                    </div>
                    <div class="p-6 flex justify-center bg-gray-50" id="card-container">
                        <div class="relative w-full aspect-[1.586] perspective-1000 group cursor-pointer" onclick="this.querySelector('.card-inner').classList.toggle('rotate-y-180')">
                            <div class="card-inner relative w-full h-full transition-transform duration-700 transform-style-3d shadow-2xl rounded-xl">
                                <!-- Front Side -->
                                <div class="absolute w-full h-full backface-hidden rounded-xl overflow-hidden bg-card-pattern border border-opacity-20 border-white <?php 
                                    if ($cardStyle == 'gold') echo 'bg-gold-gradient';
                                    elseif ($cardStyle == 'silver') echo 'bg-silver-gradient';
                                    elseif ($cardStyle == 'bronze') echo 'bg-bronze-gradient';
                                    else echo 'bg-red-gradient';
                                ?>">
                                    <div class="absolute inset-0 opacity-10 flex items-center justify-center pointer-events-none">
                                        <img src="<?= img('logo.png') ?>" class="w-3/4 h-3/4 object-contain grayscale" alt="Watermark">
                                    </div>
                                    <div class="relative z-10 h-full flex flex-col justify-between p-4 text-white">
                                        <div class="flex justify-between items-start">
                                            <img src="<?= img('logo.png') ?>" alt="Logo" class="h-10 w-auto drop-shadow-md">
                                            <div class="text-right">
                                                <p class="text-[10px] font-bold uppercase tracking-widest opacity-90">Cartão de Sócio</p>
                                                <div class="flex items-center justify-end gap-1 mt-1">
                                                    <?php if ($cardStyle == 'gold'): ?>
                                                        <i class="fas fa-star text-yellow-200 text-xs"></i><i class="fas fa-star text-yellow-200 text-xs"></i><i class="fas fa-star text-yellow-200 text-xs"></i>
                                                    <?php elseif ($cardStyle == 'silver'): ?>
                                                        <i class="fas fa-star text-gray-200 text-xs"></i><i class="fas fa-star text-gray-200 text-xs"></i>
                                                    <?php elseif ($cardStyle == 'bronze'): ?>
                                                        <i class="fas fa-star text-orange-200 text-xs"></i>
                                                    <?php endif; ?>
                                                </div>
                                                <p class="text-xs font-black tracking-wider uppercase mt-0.5 drop-shadow-sm"><?= $member['category'] ?></p>
                                            </div>
                                        </div>
                                        <div class="flex items-end gap-3 mt-2">
                                            <div class="w-16 h-16 bg-white/20 backdrop-blur-sm rounded-lg border border-white/30 overflow-hidden flex-shrink-0">
                                                <?php if (!empty($member['profile_photo'])): ?>
                                                    <img src="<?= url($member['profile_photo']) ?>" alt="Foto" class="w-full h-full object-cover">
                                                <?php else: ?>
                                                    <i class="fas fa-user text-3xl text-white/50 w-full h-full flex items-center justify-center"></i>
                                                <?php endif; ?>
                                            </div>
                                            <div class="flex-1 min-w-0 pb-1">
                                                <p class="text-sm font-bold truncate drop-shadow-md leading-tight"><?= $member['name'] ?></p>
                                                <p class="text-[10px] opacity-90 font-mono mt-0.5">ID: <?= $member['card_number'] ?></p>
                                            </div>
                                        </div>
                                        <div class="flex justify-between items-end border-t border-white/20 pt-2 mt-1">
                                            <div>
                                                <p class="text-[8px] uppercase opacity-70 mb-0.5">Validade</p>
                                                <p class="text-xs font-mono font-bold">12/2025</p>
                                            </div>
                                            <div class="text-right">
                                                <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/e/e4/Signature_sample.svg/1200px-Signature_sample.svg.png" class="h-6 opacity-80 filter invert" alt="Signature">
                                                <p class="text-[6px] uppercase opacity-60 mt-0.5">O Presidente</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- Back Side -->
                                <div class="absolute w-full h-full backface-hidden rotate-y-180 rounded-xl overflow-hidden bg-white border border-gray-200 p-4 flex flex-col justify-between">
                                    <div class="text-center">
                                        <p class="text-xs font-bold text-gray-800 uppercase tracking-wide mb-2">Clube Desportivo 1º de Agosto</p>
                                        <p class="text-[10px] text-gray-500 leading-tight">Este cartão é pessoal e intransmissível. O uso deste cartão implica a aceitação dos estatutos e regulamentos do clube.</p>
                                    </div>
                                    <div class="flex justify-center my-2">
                                        <img src="https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=<?= $member['card_number'] ?>" alt="QR Code" class="w-20 h-20">
                                    </div>
                                    <div class="text-center border-t border-gray-100 pt-2">
                                        <p class="text-[10px] text-gray-600 font-bold">Contatos</p>
                                        <p class="text-[10px] text-gray-500">+244 923 456 789</p>
                                        <p class="text-[10px] text-gray-500">geral@1agosto.com</p>
                                        <p class="text-[10px] text-red-600 font-bold mt-1">www.1agosto.com</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                <?php if (!empty($pendingPayments)): ?>
                <div class="bg-white rounded-2xl shadow-sm overflow-hidden border border-red-100">
                    <div class="p-6 border-b border-gray-100 bg-red-50 flex justify-between items-center">
                        <h3 class="text-lg font-bold text-red-800 flex items-center">
                            <i class="fas fa-exclamation-circle mr-2"></i> Pagamentos Pendentes
                        </h3>
                        <span class="bg-red-200 text-red-800 text-xs font-bold px-2 py-1 rounded-full"><?= count($pendingPayments) ?> Faturas</span>
                    </div>
                    <div class="divide-y divide-gray-100">
                        <?php foreach ($pendingPayments as $payment): ?>
                        <div class="p-4 flex items-center justify-between hover:bg-gray-50 transition">
                            <div class="flex items-center">
                                <div class="w-10 h-10 rounded-full bg-red-100 flex items-center justify-center mr-4 text-red-600">
                                    <i class="fas fa-calendar-times"></i>
                                </div>
                                <div>
                                    <p class="text-sm font-bold text-gray-900"><?= $payment['month'] ?></p>
                                    <p class="text-xs text-red-600 font-medium">Vencido</p>
                                </div>
                            </div>
                            <div class="flex items-center gap-4">
                                <span class="text-sm font-bold text-gray-900"><?= number_format($payment['amount'], 2, ',', '.') ?> Kz</span>
                                <button onclick="paySpecific('<?= $payment['month'] ?>', '<?= $payment['amount'] ?>')" class="px-3 py-1.5 bg-red-600 text-white text-xs font-bold rounded-lg hover:bg-red-700 transition shadow-sm">
                                    Pagar Agora
                                </button>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>

                <!-- Payment History -->
                <div class="bg-white rounded-2xl shadow-sm overflow-hidden">
                    <div class="p-6 border-b border-gray-100">
                        <h3 class="text-lg font-bold text-gray-900">Histórico de Pagamentos</h3>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Mês Referência</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Data Pagamento</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Valor</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Comprovativo</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                <?php if (empty($payments)): ?>
                                    <tr>
                                        <td colspan="5" class="px-6 py-10 text-center text-gray-500 text-sm">
                                            Nenhum pagamento registrado ainda.
                                        </td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($payments as $payment): ?>
                                    <tr class="hover:bg-gray-50 transition">
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                            <?= $payment['month_paid'] ?>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            <?= date('d/m/Y', strtotime($payment['payment_date'])) ?>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-gray-900">
                                            <?= number_format($payment['amount'], 2, ',', '.') ?> Kz
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                                Confirmado
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                            <a href="#" class="text-red-600 hover:text-red-900">
                                                <i class="fas fa-file-invoice"></i>
                                            </a>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Payment Modal -->
    <div id="paymentModal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true" onclick="closePaymentModal()"></div>
            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
            <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                <form action="<?= url('member/pay') ?>" method="POST">
                    <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                        <div class="sm:flex sm:items-start">
                            <div class="mx-auto flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-green-100 sm:mx-0 sm:h-10 sm:w-10">
                                <i class="fas fa-money-bill-wave text-green-600"></i>
                            </div>
                            <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left w-full">
                                <h3 class="text-lg leading-6 font-medium text-gray-900" id="modal-title">Pagar Cotas</h3>
                                <div class="mt-4 space-y-4">
                                    <div>
                                        <label for="month" class="block text-sm font-medium text-gray-700">Mês de Referência</label>
                                        <select id="month" name="month" class="mt-1 block w-full py-2 px-3 border border-gray-300 bg-white rounded-md shadow-sm focus:outline-none focus:ring-red-500 focus:border-red-500 sm:text-sm">
                                            <option value="Abril 2025">Abril 2025</option>
                                            <option value="Maio 2025">Maio 2025</option>
                                            <option value="Junho 2025">Junho 2025</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label for="amount" class="block text-sm font-medium text-gray-700">Valor (Kz)</label>
                                        <input type="number" name="amount" id="amount" value="5000" readonly class="mt-1 block w-full py-2 px-3 border border-gray-300 bg-gray-100 rounded-md shadow-sm sm:text-sm text-gray-500">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                        <button type="submit" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-green-600 text-base font-medium text-white hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 sm:ml-3 sm:w-auto sm:text-sm">
                            Confirmar Pagamento
                        </button>
                        <button type="button" onclick="closePaymentModal()" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">
                image: { type: 'jpeg', quality: 0.98 },
                html2canvas: { scale: 2 },
                jsPDF: { unit: 'mm', format: 'a4', orientation: 'portrait' }
            };
            html2pdf().set(opt).from(element).save();
        }

        function openPaymentModal() {
            document.getElementById('paymentModal').classList.remove('hidden');
        }

        function closePaymentModal() {
            document.getElementById('paymentModal').classList.add('hidden');
        }

        function paySpecific(month, amount) {
            document.getElementById('month').value = month;
            document.getElementById('amount').value = amount;
            openPaymentModal();
        }
    </script>
</body>
</html>