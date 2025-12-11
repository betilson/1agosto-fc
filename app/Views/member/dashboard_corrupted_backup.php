<?php
// Ensure session is started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: ' . url('login'));
    exit;
}

// Data is passed from MemberController:
// $member, $payments, $pendingPayments, $messages, $notifications, $cardStyle, $msgCount, $notifCount
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel do Sócio - 1º de Agosto</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Outfit:wght@300;400;700;900&family=Great+Vibes&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
    <script src="<?= BASE_URL . '/public/js/cart.js' ?>"></script>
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
        .sidebar-link { transition: all 0.3s ease; }
        .sidebar-link:hover { background: rgba(239, 68, 68, 0.1); transform: translateX(4px); }
        .sidebar-link.active { background: linear-gradient(90deg, #EF4444 0%, #DC2626 100%); color: white; }
        @keyframes slideIn {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-slide-in { animation: slideIn 0.3s ease-out; }
        /* Scrollbar customizada */
        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: #f1f1f1; }
        ::-webkit-scrollbar-thumb { background: #888; border-radius: 4px; }
        ::-webkit-scrollbar-thumb:hover { background: #555; }
        .font-signature { font-family: 'Great Vibes', cursive; }
        .bg-jersey {
            background: 
                linear-gradient(to right, rgba(0,0,0,0.8), rgba(0,0,0,0.2), rgba(0,0,0,0.8)),
                repeating-linear-gradient(
                    90deg,
                    #8B0000,
                    #8B0000 30px,
                    #0f0f0f 30px,
                    #0f0f0f 60px
                );
        }
        .text-gold-metallic {
            color: #FFD700;
            text-shadow: 0 2px 4px rgba(0,0,0,0.5);
            background: linear-gradient(to bottom, #FFD700, #FDB931);
            background-clip: text;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
    </style>
</head>
<body class="bg-gray-100 font-sans antialiased">
    
    <!-- Mobile Header -->
    <div class="md:hidden fixed top-0 w-full bg-gray-900 text-white z-40 flex items-center justify-between px-4 py-3 shadow-md">
        <div class="flex items-center space-x-3">
            <img src="<?= img('logo.png') ?>" alt="Logo" class="h-8 w-8 rounded-lg">
            <span class="font-bold text-sm">1º de Agosto</span>
        </div>
        <button onclick="toggleSidebar()" class="text-white focus:outline-none">
            <i class="fas fa-bars text-2xl"></i>
        </button>
    </div>

    <div class="flex h-screen overflow-hidden">
        <!-- Sidebar Backdrop -->
        <div id="sidebarBackdrop" onclick="toggleSidebar()" class="fixed inset-0 bg-black bg-opacity-50 z-30 hidden md:hidden transition-opacity duration-300"></div>

        <!-- Sidebar -->
        <aside id="sidebar" class="fixed inset-y-0 left-0 w-64 bg-gray-900 text-white flex flex-col shadow-2xl z-40 transform -translate-x-full md:relative md:translate-x-0 transition duration-300 ease-in-out">
            <div class="p-6 border-b border-gray-700 hidden md:block">
                <div class="flex items-center space-x-3">
                    <img src="<?= img('logo.png') ?>" alt="Logo" class="h-10 w-10 rounded-lg">
                    <div>
                        <h1 class="text-lg font-bold">1º de Agosto</h1>
                        <p class="text-xs text-gray-400">Painel do Sócio</p>
                    </div>
                </div>
            </div>

            <!-- Mobile User Info in Sidebar -->
            <div class="p-6 border-b border-gray-700 md:hidden mt-12">
                 <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 rounded-full bg-gradient-to-br from-red-500 to-red-700 flex items-center justify-center overflow-hidden border-2 border-red-500">
                        <?php if (!empty($member['profile_photo'])): ?>
                            <img src="<?= BASE_URL . '/public/' . $member['profile_photo'] ?>" alt="Foto" class="w-full h-full object-cover">
                        <?php else: ?>
                            <i class="fas fa-user text-white text-sm"></i>
                        <?php endif; ?>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-semibold truncate"><?= $member['name'] ?></p>
                        <p class="text-xs text-gray-400 truncate"><?= $member['category'] ?></p>
                    </div>
                </div>
            </div>

            <div class="p-6 border-b border-gray-700 hidden md:block">
                <div class="flex items-center space-x-3">
                    <div class="w-12 h-12 rounded-full bg-gradient-to-br from-red-500 to-red-700 flex items-center justify-center overflow-hidden border-2 border-red-500">
                        <?php if (!empty($member['profile_photo'])): ?>
                            <img src="<?= BASE_URL . '/public/' . $member['profile_photo'] ?>" alt="Foto" class="w-full h-full object-cover">
                        <?php else: ?>
                            <i class="fas fa-user text-white text-lg"></i>
                        <?php endif; ?>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-semibold truncate"><?= $member['name'] ?></p>
                        <p class="text-xs text-gray-400 truncate"><?= $member['category'] ?></p>
                    </div>
                </div>
            </div>

            <nav class="flex-1 p-4 space-y-2 overflow-y-auto">
                <a href="<?= url('member/dashboard') ?>" class="sidebar-link active flex items-center space-x-3 px-4 py-3 rounded-lg">
                    <i class="fas fa-home w-5"></i>
                    <span class="font-medium">Dashboard</span>
                </a>
                
                <button onclick="openEditProfileModal(); toggleSidebarIfMobile()" class="sidebar-link w-full text-left flex items-center space-x-3 px-4 py-3 rounded-lg text-gray-300 hover:text-white">
                    <i class="fas fa-user-edit w-5"></i>
                    <span class="font-medium">Editar Perfil</span>
                </button>

                <button onclick="openMessagesModal(); toggleSidebarIfMobile()" class="sidebar-link w-full text-left flex items-center space-x-3 px-4 py-3 rounded-lg text-gray-300 hover:text-white relative">
                    <i class="fas fa-envelope w-5"></i>
                    <span class="font-medium">Mensagens</span>
                    <?php if ($msgCount > 0): ?>
                        <span class="absolute right-4 bg-red-600 text-white text-xs font-bold px-2 py-0.5 rounded-full"><?= $msgCount ?></span>
                    <?php endif; ?>
                </button>

                <button onclick="openNotificationsModal(); toggleSidebarIfMobile()" class="sidebar-link w-full text-left flex items-center space-x-3 px-4 py-3 rounded-lg text-gray-300 hover:text-white relative">
                    <i class="fas fa-bell w-5"></i>
                    <span class="font-medium">Notificações</span>
                    <?php if ($notifCount > 0): ?>
                        <span class="absolute right-4 bg-red-600 text-white text-xs font-bold px-2 py-0.5 rounded-full"><?= $notifCount ?></span>
                    <?php endif; ?>
                </button>

                <button onclick="openPaymentModal(); toggleSidebarIfMobile()" class="sidebar-link w-full text-left flex items-center space-x-3 px-4 py-3 rounded-lg text-gray-300 hover:text-white">
                    <i class="fas fa-credit-card w-5"></i>
                    <span class="font-medium">Pagar Cotas</span>
                </button>

                <div class="pt-4 mt-4 border-t border-gray-700">
                    <a href="<?= url('logout') ?>" class="sidebar-link flex items-center space-x-3 px-4 py-3 rounded-lg text-gray-300 hover:text-white hover:bg-red-900">
                        <i class="fas fa-sign-out-alt w-5"></i>
                        <span class="font-medium">Sair</span>
                    </a>
                </div>
            </nav>

            <div class="p-4 border-t border-gray-700">
                <p class="text-xs text-gray-500 text-center">© 2025 1º de Agosto</p>
            </div>
        </aside>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col overflow-hidden pt-14 md:pt-0 bg-gray-50">
            
            <!-- Desktop Header -->
            <header class="hidden md:flex items-center justify-between px-8 py-5 bg-white border-b border-gray-200 shadow-sm z-10">
                <div>
                    <h2 class="text-2xl font-bold text-gray-800">Dashboard</h2>
                    <p class="text-sm text-gray-500">Bem-vindo de volta, <?= explode(' ', $member['name'])[0] ?></p>
                </div>
                <div class="flex items-center space-x-6">
                    <button onclick="openNotificationsModal()" class="relative p-2 text-gray-400 hover:text-gray-600 transition">
                        <i class="fas fa-bell text-xl"></i>
                        <?php if ($notifCount > 0): ?>
                            <span class="absolute top-0 right-0 h-4 w-4 bg-red-500 rounded-full border-2 border-white"></span>
                        <?php endif; ?>
                    </button>
                    <div class="h-8 w-px bg-gray-200"></div>
                    <div class="flex items-center space-x-3">
                        <div class="text-right hidden lg:block">
                            <p class="text-sm font-bold text-gray-700"><?= $member['name'] ?></p>
                            <p class="text-xs text-gray-500">Sócio <?= $member['category'] ?></p>
                        </div>
                        <div class="h-10 w-10 rounded-full bg-gray-200 overflow-hidden border border-gray-200">
                            <?php if (!empty($member['profile_photo'])): ?>
                                <img src="<?= BASE_URL . '/public/' . $member['profile_photo'] ?>" alt="Foto" class="w-full h-full object-cover">
                            <?php else: ?>
                                <i class="fas fa-user text-gray-400 text-lg w-full h-full flex items-center justify-center"></i>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </header>

            <main class="flex-1 overflow-y-auto p-4 md:p-8">
                <div class="max-w-[1600px] mx-auto space-y-8">
                    <!-- Stats Cards -->
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 md:gap-8 animate-slide-in">
                        <div onclick="openMessagesModal()" class="cursor-pointer bg-white rounded-2xl shadow-sm border border-gray-100 p-6 hover:shadow-md hover:-translate-y-1 transition-all duration-300 group">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-gray-500 text-sm font-medium">Mensagens</p>
                                    <p class="text-3xl font-bold text-gray-800 mt-2"><?= $msgCount ?></p>
                                    <p class="text-blue-500 text-xs mt-1 font-medium">Não lidas</p>
                                </div>
                                <div class="bg-blue-50 rounded-xl p-4 group-hover:bg-blue-100 transition-colors">
                                    <i class="fas fa-envelope text-2xl text-blue-600"></i>
                                </div>
                            </div>
                        </div>

                        <div onclick="openNotificationsModal()" class="cursor-pointer bg-white rounded-2xl shadow-sm border border-gray-100 p-6 hover:shadow-md hover:-translate-y-1 transition-all duration-300 group">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-gray-500 text-sm font-medium">Notificações</p>
                                    <p class="text-3xl font-bold text-gray-800 mt-2"><?= $notifCount ?></p>
                                    <p class="text-purple-500 text-xs mt-1 font-medium">Novas</p>
                                </div>
                                <div class="bg-purple-50 rounded-xl p-4 group-hover:bg-purple-100 transition-colors">
                                    <i class="fas fa-bell text-2xl text-purple-600"></i>
                                </div>
                            </div>
                        </div>

                        <div onclick="openPaymentModal()" class="cursor-pointer bg-white rounded-2xl shadow-sm border border-gray-100 p-6 hover:shadow-md hover:-translate-y-1 transition-all duration-300 group">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-gray-500 text-sm font-medium">Pagamentos</p>
                                    <p class="text-3xl font-bold text-gray-800 mt-2"><?= count($pendingPayments) ?></p>
                                    <p class="text-red-500 text-xs mt-1 font-medium">Pendentes</p>
                                </div>
                                <div class="bg-red-50 rounded-xl p-4 group-hover:bg-red-100 transition-colors">
                                    <i class="fas fa-exclamation-circle text-2xl text-red-600"></i>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                        <!-- Digital Card -->
                        <div class="lg:col-span-1">
                            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-md transition-shadow duration-300">
                                <div class="p-6 border-b border-gray-100 flex justify-between items-center bg-gradient-to-r from-red-50 to-white">
                                    <h3 class="text-lg font-bold text-gray-900 flex items-center">
                                        <i class="fas fa-id-card text-red-600 mr-2"></i>
                                        Cartão Digital
                                    </h3>
                                    <button onclick="downloadPDF()" class="text-red-600 hover:text-red-700 text-sm font-medium flex items-center bg-red-50 px-3 py-2 rounded-lg hover:bg-red-100 transition">
                                        <i class="fas fa-download mr-1"></i> PDF
                                    </button>
                                </div>
                                <div class="p-4 md:p-6 flex justify-center bg-gradient-to-br from-gray-50 to-gray-100" id="card-container">
                                    <div class="relative w-full aspect-[1.586/1] perspective-1000 group cursor-pointer" onclick="this.querySelector('.card-inner').classList.toggle('rotate-y-180')">
                                        <div class="card-inner relative w-full h-full transition-transform duration-700 transform-style-3d shadow-2xl rounded-xl">
                                            
                                            <!-- Front Side -->
                                            <div class="absolute w-full h-full backface-hidden rounded-xl overflow-hidden bg-jersey border border-white/10 shadow-inner">
                                                <div class="absolute inset-0 bg-gradient-to-tr from-white/5 to-transparent pointer-events-none"></div>
                                                
                                                <div class="relative h-full p-4 md:p-6 flex flex-col z-10 font-['Outfit']">
                                                    <!-- Header -->
                                                    <div class="text-center mb-2 md:mb-4">
                                                        <h2 class="text-white/80 text-[8px] md:text-[10px] font-bold tracking-[0.2em] uppercase">Clube Desportivo</h2>
                                                        <h1 class="text-white text-xl md:text-2xl font-black tracking-tighter uppercase leading-none drop-shadow-lg">1º de Agosto</h1>
                                                    </div>

                                                    <!-- Main Content -->
                                                    <div class="flex flex-1 items-end justify-between">
                                                        <!-- Left: Photo & Info -->
                                                        <div class="flex flex-col gap-2 md:gap-3 w-1/2">
                                                            <div class="w-16 h-20 md:w-20 md:h-24 bg-white p-1 shadow-lg rounded-sm transform -rotate-1">
                                                                <?php if (!empty($member['profile_photo'])): ?>
                                                                    <img src="<?= BASE_URL . '/public/' . $member['profile_photo'] ?>" class="w-full h-full object-cover" alt="Foto">
                                                                <?php else: ?>
                                                                    <div class="w-full h-full bg-gray-200 flex items-center justify-center text-gray-400">
                                                                        <i class="fas fa-user text-2xl"></i>
                                                                    </div>
                                                                <?php endif; ?>
                                                            </div>
                                                            <div class="text-white space-y-0.5 drop-shadow-md">
                                                                <div class="font-bold text-xs md:text-sm leading-tight truncate"><?= $member['name'] ?></div>
                                                                <div class="text-[10px] md:text-xs opacity-90">N.º <span class="font-mono text-xs md:text-sm"><?= str_pad($member['id'], 5, '0', STR_PAD_LEFT) ?></span></div>
                                                                <div class="text-[8px] md:text-[10px] opacity-80 uppercase tracking-wide">Validade: 05/02/25</div>
                                                            </div>
                                                        </div>

                                                        <!-- Right: Logo & Signature -->
                                                        <div class="flex flex-col items-end justify-between h-full w-1/2 text-right">
                                                            <div class="flex flex-col items-end">
                                                                <img src="<?= img('logo.png') ?>" alt="Logo" class="w-10 h-10 md:w-14 md:h-14 object-contain drop-shadow-2xl mb-1 md:mb-2">
                                                                <div class="text-white text-[8px] md:text-[10px] uppercase tracking-wider opacity-90">Cartão de Sócio</div>
                                                                <?php
                                                                $categoryLabel = strtoupper($member['category']);
                                                                $textClass = 'text-white';
                                                                if (stripos($categoryLabel, 'OURO') !== false || stripos($categoryLabel, 'VIP') !== false) {
                                                                    $textClass = 'text-gold-metallic';
                                                                } elseif (stripos($categoryLabel, 'PRATA') !== false) {
                                                                    $textClass = 'text-gray-300';
                                                                } elseif (stripos($categoryLabel, 'BRONZE') !== false) {
                                                                    $textClass = 'text-orange-400';
                                                                }
                                                                ?>
                                                                <div class="text-base md:text-xl font-black <?= $textClass ?> tracking-wide"><?= $categoryLabel ?></div>
                                                            </div>

                                                            <div class="mt-auto pt-2">
                                                                <div class="text-[6px] md:text-[8px] text-white/70 uppercase tracking-widest mb-0.5">O Presidente de Direcção</div>
                                                                <div class="relative">
                                                                    <span class="font-signature text-white text-lg md:text-2xl opacity-90 -rotate-6 block pr-2">Carlos Hendrick</span>
                                                                    <div class="w-full h-px bg-gradient-to-r from-transparent via-white/50 to-transparent mt-1"></div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Back Side -->
                                            <div class="absolute w-full h-full backface-hidden rotate-y-180 rounded-xl overflow-hidden bg-white border border-gray-200 shadow-xl font-['Outfit']">
                                                <div class="relative h-full p-4 flex flex-col items-center justify-center text-center bg-[url('<?= img('logo.png') ?>')] bg-no-repeat bg-center bg-contain bg-opacity-5">
                                                    <div class="absolute top-4 w-full px-6">
                                                         <h3 class="text-[10px] font-bold text-gray-800 uppercase tracking-widest border-b-2 border-red-600 pb-1 inline-block">Termos de Uso</h3>
                                                    </div>

                                                    <div class="flex items-center justify-between w-full mt-6 px-2">
                                                        <div class="text-left w-2/3 pr-2 space-y-1">
                                                            <p class="text-[8px] text-gray-500 leading-relaxed">Pessoal e intransmissível.</p>
                                                            <p class="text-[8px] text-gray-500 leading-relaxed">Uso fraudulento é infração grave.</p>
                                                            <div class="mt-1">
                                                                <p class="text-[8px] font-bold text-gray-700">Extravio:</p>
                                                                <p class="text-[10px] font-bold text-red-600">928 000 000</p>
                                                            </div>
                                                        </div>
                                                        <div class="w-16 h-16 md:w-20 md:h-20 bg-white p-1 shadow-inner border border-gray-100 rounded-lg">
                                                            <img src="https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=MEMBER-<?= $member['id'] ?>" alt="QR Code" class="w-full h-full object-contain opacity-90">
                                                        </div>
                                                    </div>

                                                    <div class="absolute bottom-0 left-0 w-full h-8 bg-[#8B0000] flex items-center justify-center">
                                                        <p class="text-white/90 font-serif italic text-[10px] tracking-wider">1º De Agosto - Um Clube, Uma Nação</p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="px-6 pb-6 text-center">
                                    <p class="text-xs text-gray-500 italic flex items-center justify-center">
                                        <i class="fas fa-hand-pointer text-red-600 mr-2"></i>
                                        Clique no cartão para ver o verso
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Right Column -->
                        <div class="lg:col-span-2 space-y-6">
                            <?php if (!empty($pendingPayments)): ?>
                            <div class="bg-white rounded-2xl shadow-xl overflow-hidden border-l-4 border-red-500">
                                <div class="p-6 border-b border-gray-100 bg-gradient-to-r from-red-50 to-white flex justify-between items-center">
                                    <h3 class="text-lg font-bold text-red-800 flex items-center">
                                        <i class="fas fa-exclamation-circle mr-2 animate-pulse"></i> Pagamentos Pendentes
                                    </h3>
                                    <span class="bg-red-600 text-white text-xs font-bold px-3 py-1.5 rounded-full shadow-lg"><?= count($pendingPayments) ?> Faturas</span>
                                </div>
                                <div class="divide-y divide-gray-100">
                                    <?php foreach ($pendingPayments as $payment): ?>
                                    <div class="p-4 flex flex-col sm:flex-row items-center justify-between hover:bg-red-50 transition gap-4">
                                        <div class="flex items-center w-full sm:w-auto">
                                            <div class="w-12 h-12 rounded-full bg-red-100 flex items-center justify-center mr-4 text-red-600 flex-shrink-0">
                                                <i class="fas fa-calendar-times text-xl"></i>
                                            </div>
                                            <div>
                                                <p class="text-sm font-bold text-gray-900"><?= $payment['month'] ?></p>
                                                <p class="text-xs text-red-600 font-medium">Vencido</p>
                                            </div>
                                        </div>
                                        <div class="flex items-center justify-between w-full sm:w-auto gap-4">
                                            <span class="text-lg font-bold text-gray-900"><?= number_format($payment['amount'], 2, ',', '.') ?> Kz</span>
                                            <button onclick="paySpecific('<?= $payment['month'] ?>', '<?= $payment['amount'] ?>')" class="flex-1 sm:flex-none px-4 py-2 bg-gradient-to-r from-red-600 to-red-700 text-white text-sm font-bold rounded-lg hover:from-red-700 hover:to-red-800 transition shadow-lg transform hover:scale-105">
                                                <i class="fas fa-credit-card mr-1"></i> Pagar
                                            </button>
                                        </div>
                                    </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                            <?php endif; ?>

                            <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
                                <div class="p-6 border-b border-gray-100 bg-gradient-to-r from-gray-50 to-white">
                                    <h3 class="text-lg font-bold text-gray-900 flex items-center">
                                        <i class="fas fa-history text-gray-600 mr-2"></i>
                                        Histórico de Pagamentos
                                    </h3>
                                </div>
                                <div class="overflow-x-auto">
                                    <table class="min-w-full divide-y divide-gray-200">
                                        <thead class="bg-gray-50">
                                            <tr>
                                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">Mês</th>
                                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">Data</th>
                                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">Valor</th>
                                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">Status</th>
                                            </tr>
                                        </thead>
                                        <tbody class="bg-white divide-y divide-gray-200">
                                            <?php if (empty($payments)): ?>
                                                <tr>
                                                    <td colspan="4" class="px-6 py-12 text-center text-gray-500 text-sm">
                                                        <i class="fas fa-inbox text-4xl text-gray-300 mb-3"></i>
                                                        <p>Nenhum pagamento registrado ainda.</p>
                                                    </td>
                                                </tr>
                                            <?php else: ?>
                                                <?php foreach ($payments as $payment): ?>
                                                <tr class="hover:bg-gray-50 transition">
                                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900"><?= $payment['month_paid'] ?></td>
                                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?= date('d/m/Y', strtotime($payment['payment_date'])) ?></td>
                                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-gray-900"><?= number_format($payment['amount'], 2, ',', '.') ?> Kz</td>
                                                    <td class="px-6 py-4 whitespace-nowrap">
                                                        <span class="px-3 py-1 inline-flex text-xs leading-5 font-bold rounded-full bg-green-100 text-green-800">Confirmado</span>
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
            </main>
    </div>

    <!-- Edit Profile Modal -->
    <div id="editProfileModal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
            <div class="fixed inset-0 bg-gray-900 bg-opacity-75 transition-opacity backdrop-blur-sm" aria-hidden="true" onclick="closeEditProfileModal()"></div>
            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
            <div class="inline-block align-bottom bg-white rounded-2xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-2xl sm:w-full">
                <div class="bg-gradient-to-r from-red-600 to-red-800 px-6 py-4 flex justify-between items-center">
                    <h3 class="text-xl font-bold text-white flex items-center">
                        <i class="fas fa-user-edit mr-3"></i> Editar Perfil
                    </h3>
                    <button onclick="closeEditProfileModal()" class="text-white hover:text-gray-200 transition">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>
                <form action="<?= url('member/profile/update') ?>" method="POST" enctype="multipart/form-data" class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="col-span-1 md:col-span-2 flex justify-center">
                            <div class="relative group">
                                <div class="w-32 h-32 rounded-full overflow-hidden border-4 border-red-100 shadow-lg">
                                    <?php if (!empty($member['profile_photo'])): ?>
                                        <img id="preview-photo" src="<?= BASE_URL . '/public/' . $member['profile_photo'] ?>" class="w-full h-full object-cover">
                                    <?php else: ?>
                                        <img id="preview-photo" src="https://via.placeholder.com/150" class="w-full h-full object-cover">
                                    <?php endif; ?>
                                </div>
                                <label for="profile_photo" class="absolute bottom-0 right-0 bg-red-600 text-white p-2 rounded-full cursor-pointer hover:bg-red-700 shadow-lg transition transform hover:scale-110">
                                    <i class="fas fa-camera"></i>
                                </label>
                                <input type="file" id="profile_photo" name="profile_photo" class="hidden" accept="image/*" onchange="previewImage(this)">
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Nome Completo</label>
                            <input type="text" name="name" value="<?= $member['name'] ?>" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500 transition">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                            <input type="email" name="email" value="<?= $member['email'] ?>" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500 transition">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Telefone</label>
                            <input type="text" name="phone" value="<?= $member['phone'] ?? '' ?>" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500 transition">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Endereço</label>
                            <input type="text" name="address" value="<?= $member['address'] ?>" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500 transition">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Província</label>
                            <select name="province" id="province" onchange="updateMunicipalities()" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500 transition">
                                <option value="">Selecione...</option>
                                <option value="Luanda" <?= ($member['province'] ?? '') == 'Luanda' ? 'selected' : '' ?>>Luanda</option>
                                <option value="Bengo" <?= ($member['province'] ?? '') == 'Bengo' ? 'selected' : '' ?>>Bengo</option>
                                <option value="Benguela" <?= ($member['province'] ?? '') == 'Benguela' ? 'selected' : '' ?>>Benguela</option>
                                <option value="Huíla" <?= ($member['province'] ?? '') == 'Huíla' ? 'selected' : '' ?>>Huíla</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Município</label>
                            <select name="municipality" id="municipality" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500 transition">
                                <option value="<?= $member['municipality'] ?? '' ?>"><?= $member['municipality'] ?? 'Selecione a província primeiro' ?></option>
                            </select>
                        </div>
                    </div>
                    <div class="mt-8 flex justify-end space-x-3">
                        <button type="button" onclick="closeEditProfileModal()" class="px-6 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 font-medium transition">Cancelar</button>
                        <button type="submit" class="px-6 py-2 bg-gradient-to-r from-red-600 to-red-700 text-white rounded-lg hover:from-red-700 hover:to-red-800 font-bold shadow-lg transform hover:scale-105 transition">Salvar Alterações</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Messages Modal -->
    <div id="messagesModal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
            <div class="fixed inset-0 bg-gray-900 bg-opacity-75 transition-opacity backdrop-blur-sm" aria-hidden="true" onclick="closeMessagesModal()"></div>
            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
            <div class="inline-block align-bottom bg-white rounded-2xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-4xl sm:w-full h-[600px] flex flex-col">
                <div class="bg-gradient-to-r from-blue-600 to-blue-800 px-6 py-4 flex justify-between items-center flex-shrink-0">
                    <h3 class="text-xl font-bold text-white flex items-center">
                        <i class="fas fa-envelope mr-3"></i> Mensagens
                    </h3>
                    <button onclick="closeMessagesModal()" class="text-white hover:text-gray-200 transition">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>
                <div class="flex flex-1 overflow-hidden">
                    <div class="w-1/3 border-r border-gray-200 overflow-y-auto bg-gray-50 hidden md:block">
                        <div class="p-4">
                            <button onclick="showCompose()" class="w-full bg-blue-600 text-white py-2 px-4 rounded-lg font-bold hover:bg-blue-700 transition shadow-md mb-4">
                                <i class="fas fa-pen mr-2"></i> Nova Mensagem
                            </button>
                            <div class="space-y-2">
                                <?php if (empty($messages)): ?>
                                    <p class="text-center text-gray-500 text-sm py-4">Nenhuma mensagem.</p>
                                <?php else: ?>
                                    <?php foreach ($messages as $msg): ?>
                                    <div onclick="showMessageDetails(<?= $msg['id'] ?>)" class="bg-white p-3 rounded-lg shadow-sm cursor-pointer hover:bg-blue-50 transition border border-gray-100 <?= $msg['is_read'] ? '' : 'border-l-4 border-l-blue-500' ?>">
                                        <div class="flex justify-between items-start mb-1">
                                            <span class="font-bold text-gray-900 text-sm truncate"><?= $msg['sender_name'] ?></span>
                                            <span class="text-xs text-gray-500"><?= date('d/m', strtotime($msg['created_at'])) ?></span>
                                        </div>
                                        <p class="text-sm text-gray-800 font-medium truncate"><?= $msg['subject'] ?></p>
                                        <p class="text-xs text-gray-500 truncate"><?= substr($msg['body'], 0, 50) ?>...</p>
                                    </div>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <div class="w-full md:w-2/3 overflow-y-auto p-6 bg-white" id="message-content-area">
                        <div class="h-full flex flex-col items-center justify-center text-gray-400" id="empty-state">
                            <i class="fas fa-envelope-open-text text-6xl mb-4 opacity-20"></i>
                            <p>Selecione uma mensagem para ler</p>
                        </div>
                        <div id="message-detail-content"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Notifications Modal -->
    <div id="notificationsModal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
            <div class="fixed inset-0 bg-gray-900 bg-opacity-75 transition-opacity backdrop-blur-sm" aria-hidden="true" onclick="closeNotificationsModal()"></div>
            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
            <div class="inline-block align-bottom bg-white rounded-2xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                <div class="bg-gradient-to-r from-purple-600 to-purple-800 px-6 py-4 flex justify-between items-center">
                    <h3 class="text-xl font-bold text-white flex items-center">
                        <i class="fas fa-bell mr-3"></i> Notificações
                    </h3>
                    <button onclick="closeNotificationsModal()" class="text-white hover:text-gray-200 transition">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>
                <div class="p-0 max-h-[500px] overflow-y-auto">
                    <?php if (empty($notifications)): ?>
                        <div class="p-8 text-center text-gray-500">
                            <i class="fas fa-bell-slash text-4xl mb-3 opacity-30"></i>
                            <p>Nenhuma notificação recente.</p>
                        </div>
                    <?php else: ?>
                        <div class="divide-y divide-gray-100">
                            <?php foreach ($notifications as $notif): ?>
                            <div class="p-4 hover:bg-purple-50 transition <?= $notif['is_read'] ? '' : 'bg-purple-50/50' ?>">
                                <div class="flex items-start">
                                    <div class="flex-shrink-0 pt-1">
                                        <i class="fas fa-info-circle text-purple-500 text-lg"></i>
                                    </div>
                                    <div class="ml-3 flex-1">
                                        <p class="text-sm font-bold text-gray-900"><?= $notif['title'] ?></p>
                                        <p class="text-sm text-gray-600 mt-1"><?= $notif['message'] ?></p>
                                        <p class="text-xs text-gray-400 mt-2"><?= date('d/m/Y H:i', strtotime($notif['created_at'])) ?></p>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
                <div class="bg-gray-50 px-6 py-3 text-right">
                    <button onclick="closeNotificationsModal()" class="text-sm text-gray-600 hover:text-gray-900 font-medium">Fechar</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Payment Modal -->
    <div id="paymentModal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
            <div class="fixed inset-0 bg-gray-900 bg-opacity-75 transition-opacity backdrop-blur-sm" aria-hidden="true" onclick="closePaymentModal()"></div>
            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
            <div class="inline-block align-bottom bg-white rounded-2xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-md sm:w-full">
                <div class="bg-gradient-to-r from-green-600 to-green-800 px-6 py-4 flex justify-between items-center">
                    <h3 class="text-xl font-bold text-white flex items-center">
                        <i class="fas fa-credit-card mr-3"></i> Pagar Cotas
                    </h3>
                    <button onclick="closePaymentModal()" class="text-white hover:text-gray-200 transition">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>
                <form action="<?= url('member/payment/process') ?>" method="POST" class="p-6">
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Selecione o Mês</label>
                            <select name="month" id="payment-month" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 transition">
                                <option value="">Selecione...</option>
                                <?php foreach ($pendingPayments as $payment): ?>
                                    <option value="<?= $payment['month'] ?>" data-amount="<?= $payment['amount'] ?>"><?= $payment['month'] ?> - <?= number_format($payment['amount'], 2, ',', '.') ?> Kz</option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Método de Pagamento</label>
                            <select name="payment_method" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 transition">
                                <option value="multicaixa">Multicaixa Express</option>
                                <option value="transferencia">Transferência Bancária</option>
                                <option value="dinheiro">Dinheiro (Presencial)</option>
                            </select>
                        </div>
                        <div class="bg-green-50 border border-green-200 rounded-lg p-4">
                            <p class="text-sm text-gray-700"><strong>Valor Total:</strong> <span id="payment-amount" class="text-green-600 font-bold">0,00 Kz</span></p>
                        </div>
                    </div>
                    <div class="mt-6 flex justify-end space-x-3">
                        <button type="button" onclick="closePaymentModal()" class="px-6 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 font-medium transition">Cancelar</button>
                        <button type="submit" class="px-6 py-2 bg-gradient-to-r from-green-600 to-green-700 text-white rounded-lg hover:from-green-700 hover:to-green-800 font-bold shadow-lg transform hover:scale-105 transition">Confirmar Pagamento</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        // Modal functions
        function openEditProfileModal() {
            document.getElementById('editProfileModal').classList.remove('hidden');
        }
        function closeEditProfileModal() {
            document.getElementById('editProfileModal').classList.add('hidden');
        }
        function openMessagesModal() {
            document.getElementById('messagesModal').classList.remove('hidden');
        }
        function closeMessagesModal() {
            document.getElementById('messagesModal').classList.add('hidden');
        }
        function openNotificationsModal() {
            document.getElementById('notificationsModal').classList.remove('hidden');
        }
        function closeNotificationsModal() {
            document.getElementById('notificationsModal').classList.add('hidden');
        }
        function openPaymentModal() {
            document.getElementById('paymentModal').classList.remove('hidden');
        }
        function closePaymentModal() {
            document.getElementById('paymentModal').classList.add('hidden');
        }

        // Sidebar toggle
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const backdrop = document.getElementById('sidebarBackdrop');
            sidebar.classList.toggle('-translate-x-full');
            backdrop.classList.toggle('hidden');
        }

        function toggleSidebarIfMobile() {
            if (window.innerWidth < 768) {
                toggleSidebar();
            }
        }

        // Image preview
        function previewImage(input) {
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('preview-photo').src = e.target.result;
                        <i class="fas fa-envelope mr-3"></i> Mensagens
                    </h3>
                    <button onclick="closeMessagesModal()" class="text-white hover:text-gray-200 transition">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>
                <div class="flex flex-1 overflow-hidden">
                    <div class="w-1/3 border-r border-gray-200 overflow-y-auto bg-gray-50 hidden md:block">
                        <div class="p-4">
                            <button onclick="showCompose()" class="w-full bg-blue-600 text-white py-2 px-4 rounded-lg font-bold hover:bg-blue-700 transition shadow-md mb-4">
                                <i class="fas fa-pen mr-2"></i> Nova Mensagem
                            </button>
                            <div class="space-y-2">
                                <?php if (empty($messages)): ?>
                                    <p class="text-center text-gray-500 text-sm py-4">Nenhuma mensagem.</p>
                                <?php else: ?>
                                    <?php foreach ($messages as $msg): ?>
                                    <div onclick="showMessageDetails(<?= $msg['id'] ?>)" class="bg-white p-3 rounded-lg shadow-sm cursor-pointer hover:bg-blue-50 transition border border-gray-100 <?= $msg['is_read'] ? '' : 'border-l-4 border-l-blue-500' ?>">
                                        <div class="flex justify-between items-start mb-1">
                                            <span class="font-bold text-gray-900 text-sm truncate"><?= $msg['sender_name'] ?></span>
                                            <span class="text-xs text-gray-500"><?= date('d/m', strtotime($msg['created_at'])) ?></span>
                                        </div>
                                        <p class="text-sm text-gray-800 font-medium truncate"><?= $msg['subject'] ?></p>
                                        <p class="text-xs text-gray-500 truncate"><?= substr($msg['body'], 0, 50) ?>...</p>
                                    </div>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <div class="w-full md:w-2/3 overflow-y-auto p-6 bg-white" id="message-content-area">
                        <div class="h-full flex flex-col items-center justify-center text-gray-400" id="empty-state">
                            <i class="fas fa-envelope-open-text text-6xl mb-4 opacity-20"></i>
                            <p>Selecione uma mensagem para ler</p>
                        </div>
                        <div id="message-detail-content"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Notifications Modal -->
    <div id="notificationsModal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
            <div class="fixed inset-0 bg-gray-900 bg-opacity-75 transition-opacity backdrop-blur-sm" aria-hidden="true" onclick="closeNotificationsModal()"></div>
            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
            <div class="inline-block align-bottom bg-white rounded-2xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                <div class="bg-gradient-to-r from-purple-600 to-purple-800 px-6 py-4 flex justify-between items-center">
                    <h3 class="text-xl font-bold text-white flex items-center">
                        <i class="fas fa-bell mr-3"></i> Notificações
                    </h3>
                    <button onclick="closeNotificationsModal()" class="text-white hover:text-gray-200 transition">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>
                <div class="p-0 max-h-[500px] overflow-y-auto">
                    <?php if (empty($notifications)): ?>
                        <div class="p-8 text-center text-gray-500">
                            <i class="fas fa-bell-slash text-4xl mb-3 opacity-30"></i>
                            <p>Nenhuma notificação recente.</p>
                        </div>
                    <?php else: ?>
                        <div class="divide-y divide-gray-100">
                            <?php foreach ($notifications as $notif): ?>
                            <div class="p-4 hover:bg-purple-50 transition <?= $notif['is_read'] ? '' : 'bg-purple-50/50' ?>">
                                <div class="flex items-start">
                                    <div class="flex-shrink-0 pt-1">
                                        <i class="fas fa-info-circle text-purple-500 text-lg"></i>
                                    </div>
                                    <div class="ml-3 flex-1">
                                        <p class="text-sm font-bold text-gray-900"><?= $notif['title'] ?></p>
                                        <p class="text-sm text-gray-600 mt-1"><?= $notif['message'] ?></p>
                                        <p class="text-xs text-gray-400 mt-2"><?= date('d/m/Y H:i', strtotime($notif['created_at'])) ?></p>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
                <div class="bg-gray-50 px-6 py-3 text-right">
                    <button onclick="closeNotificationsModal()" class="text-sm text-gray-600 hover:text-gray-900 font-medium">Fechar</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Payment Modal -->
    <div id="paymentModal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
            <div class="fixed inset-0 bg-gray-900 bg-opacity-75 transition-opacity backdrop-blur-sm" aria-hidden="true" onclick="closePaymentModal()"></div>
            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
            <div class="inline-block align-bottom bg-white rounded-2xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-md sm:w-full">
                <div class="bg-gradient-to-r from-green-600 to-green-800 px-6 py-4 flex justify-between items-center">
                    <h3 class="text-xl font-bold text-white flex items-center">
                        <i class="fas fa-credit-card mr-3"></i> Pagar Cotas
                    </h3>
                    <button onclick="closePaymentModal()" class="text-white hover:text-gray-200 transition">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>
                <form action="<?= url('member/payment/process') ?>" method="POST" class="p-6">
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Selecione o Mês</label>
                            <select name="month" id="payment-month" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 transition">
                                <option value="">Selecione...</option>
                                <?php foreach ($pendingPayments as $payment): ?>
                                    <option value="<?= $payment['month'] ?>" data-amount="<?= $payment['amount'] ?>"><?= $payment['month'] ?> - <?= number_format($payment['amount'], 2, ',', '.') ?> Kz</option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Método de Pagamento</label>
                            <select name="payment_method" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 transition">
                                <option value="multicaixa">Multicaixa Express</option>
                                <option value="transferencia">Transferência Bancária</option>
                                <option value="dinheiro">Dinheiro (Presencial)</option>
                            </select>
                        </div>
                        <div class="bg-green-50 border border-green-200 rounded-lg p-4">
                            <p class="text-sm text-gray-700"><strong>Valor Total:</strong> <span id="payment-amount" class="text-green-600 font-bold">0,00 Kz</span></p>
                        </div>
                    </div>
                    <div class="mt-6 flex justify-end space-x-3">
                        <button type="button" onclick="closePaymentModal()" class="px-6 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 font-medium transition">Cancelar</button>
                        <button type="submit" class="px-6 py-2 bg-gradient-to-r from-green-600 to-green-700 text-white rounded-lg hover:from-green-700 hover:to-green-800 font-bold shadow-lg transform hover:scale-105 transition">Confirmar Pagamento</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        // Modal functions
        function openEditProfileModal() {
            document.getElementById('editProfileModal').classList.remove('hidden');
        }
        function closeEditProfileModal() {
            document.getElementById('editProfileModal').classList.add('hidden');
        }
        function openMessagesModal() {
            document.getElementById('messagesModal').classList.remove('hidden');
        }
        function closeMessagesModal() {
            document.getElementById('messagesModal').classList.add('hidden');
        }
        function openNotificationsModal() {
            document.getElementById('notificationsModal').classList.remove('hidden');
        }
        function closeNotificationsModal() {
            document.getElementById('notificationsModal').classList.add('hidden');
        }
        function openPaymentModal() {
            document.getElementById('paymentModal').classList.remove('hidden');
        }
        function closePaymentModal() {
            document.getElementById('paymentModal').classList.add('hidden');
        }

        // Sidebar toggle
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const backdrop = document.getElementById('sidebarBackdrop');
            sidebar.classList.toggle('-translate-x-full');
            backdrop.classList.toggle('hidden');
        }

        function toggleSidebarIfMobile() {
            if (window.innerWidth < 768) {
                toggleSidebar();
            }
        }

        // Image preview
        function previewImage(input) {
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('preview-photo').src = e.target.result;
                };
                reader.readAsDataURL(input.files[0]);
            }
        }

        // Payment amount update
        document.getElementById('payment-month')?.addEventListener('change', function() {
            const amount = this.options[this.selectedIndex].dataset.amount;
            if (amount) {
                document.getElementById('payment-amount').textContent = parseFloat(amount).toLocaleString('pt-AO', {minimumFractionDigits: 2, maximumFractionDigits: 2}) + ' Kz';
            }
        });

        // Download PDF
        function downloadPDF() {
            const element = document.getElementById('card-container');
            const opt = {
                margin: 0.5,
                filename: 'cartao-socio-1agosto.pdf',
                image: { type: 'jpeg', quality: 0.98 },
                html2canvas: { scale: 2 },
                jsPDF: { unit: 'in', format: 'letter', orientation: 'portrait' }
            };
            html2pdf().set(opt).from(element).save();
        }

        // Message details
        function showMessageDetails(id) {
            // Hide empty state
            document.getElementById('empty-state').classList.add('hidden');
            
            // In a real app, fetch message details via AJAX. 
            // For now, we'll just show a placeholder since we don't have the full body in the JS object
            const contentDiv = document.getElementById('message-detail-content');
            contentDiv.innerHTML = `
                <div class="h-full flex flex-col p-4">
                    <div class="border-b border-gray-200 pb-4 mb-4">
                        <h3 class="text-xl font-bold text-gray-800 mb-2">Assunto da Mensagem ${id}</h3>
                        <div class="flex justify-between items-center text-sm text-gray-500">
                            <span class="font-medium text-gray-700">De: Remetente Exemplo</span>
                            <span>${new Date().toLocaleDateString()}</span>
                        </div>
                    </div>
                    <div class="flex-1 overflow-y-auto prose max-w-none text-gray-600">
                        <p>Esta é uma visualização de exemplo. Em um ambiente de produção, o conteúdo da mensagem seria carregado aqui via AJAX.</p>
                        <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</p>
                    </div>
                    <div class="mt-4 pt-4 border-t border-gray-200 flex justify-end">
                        <button onclick="showCompose()" class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition font-medium">
                            <i class="fas fa-reply mr-2"></i> Responder
                        </button>
                    </div>
                </div>
            `;
        }

        // Compose message
        function showCompose() {
            document.getElementById('empty-state').classList.add('hidden');
            const contentDiv = document.getElementById('message-detail-content');
            
            contentDiv.innerHTML = `
                <div class="h-full flex flex-col p-2">
                    <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center">
                        <i class="fas fa-pen-nib text-blue-600 mr-2"></i> Nova Mensagem
                    </h3>
                    <form action="<?= url('member/messages/send') ?>" method="POST" class="flex-1 flex flex-col">
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Assunto</label>
                            <input type="text" name="subject" required placeholder="Digite o assunto..." class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition outline-none">
                        </div>
                        <div class="mb-4 flex-1 flex flex-col">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Mensagem</label>
                            <textarea name="message" required placeholder="Escreva sua mensagem aqui..." class="w-full flex-1 px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition outline-none resize-none"></textarea>
                        </div>
                        <div class="flex justify-end pt-2">
                            <button type="submit" class="px-6 py-2 bg-gradient-to-r from-blue-600 to-blue-700 text-white rounded-lg font-bold hover:from-blue-700 hover:to-blue-800 transition shadow-md transform hover:scale-105 flex items-center">
                                <i class="fas fa-paper-plane mr-2"></i> Enviar Mensagem
                            </button>
                        </div>
                    </form>
                </div>
            `;
        }

        // Pay specific
        function paySpecific(month, amount) {
            document.getElementById('payment-month').value = month;
            document.getElementById('payment-amount').textContent = parseFloat(amount).toLocaleString('pt-AO', {minimumFractionDigits: 2, maximumFractionDigits: 2}) + ' Kz';
            openPaymentModal();
        }

        // Municipalities update
        function updateMunicipalities() {
            // Implement municipalities update based on province
            console.log('Update municipalities');
        }
    </script>

</body>
</html>