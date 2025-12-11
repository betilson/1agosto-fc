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

// Check for payment messages
$payment_success = $_SESSION['payment_success'] ?? '';
$payment_error = $_SESSION['payment_error'] ?? '';

// Check for profile update messages
$profile_success = $_SESSION['profile_success'] ?? '';
$profile_error = $_SESSION['profile_error'] ?? '';

// Clear session messages
unset($_SESSION['payment_success']);
unset($_SESSION['payment_error']);
unset($_SESSION['profile_success']);
unset($_SESSION['profile_error']);

// Data is passed from MemberController:
// $member, $payments, $pendingPayments, $messages, $notifications, $cardStyle, $msgCount, $notifCount
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel do Sócio - 1º de Agosto</title>
    
    <!-- PWA Meta Tags -->
    <link rel="manifest" href="<?= url('manifest.json') ?>">
    <meta name="theme-color" content="#dc2626">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="apple-mobile-web-app-title" content="1º Agosto">
    <link rel="apple-touch-icon" href="<?= url('public/icons/icon-152x152.png') ?>">
    <meta name="msapplication-TileImage" content="<?= url('public/icons/icon-144x144.png') ?>">
    <meta name="msapplication-TileColor" content="#dc2626">
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Outfit:wght@300;400;700;900&family=Great+Vibes&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/css/member-styles.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
    <script src="<?= BASE_URL . '/public/js/cart.js' ?>"></script>
    <style>
        body { font-family: 'Inter', sans-serif; }
        .perspective-1000 { 
            perspective: 1000px; 
            -webkit-perspective: 1000px;
        }
        .transform-style-3d { 
            transform-style: preserve-3d; 
            -webkit-transform-style: preserve-3d;
        }
        .backface-hidden { 
            backface-visibility: hidden; 
            -webkit-backface-visibility: hidden;
        }
        .rotate-y-180 { 
            transform: rotateY(180deg); 
            -webkit-transform: rotateY(180deg);
        }
        
        /* Card flip animation fix for mobile */
        .card-inner {
            transform-style: preserve-3d;
            -webkit-transform-style: preserve-3d;
        }
        .card-inner.rotate-y-180 {
            transform: rotateY(180deg);
            -webkit-transform: rotateY(180deg);
        }
        
        .bg-card-pattern {
            background-image: repeating-linear-gradient(45deg, rgba(0, 0, 0, 0.05) 0px, rgba(0, 0, 0, 0.05) 10px, transparent 10px, transparent 20px);
        }
        .bg-gold-gradient { background: linear-gradient(135deg, #FFD700 0%, #FDB931 50%, #FFD700 100%); }
        .bg-silver-gradient { background: linear-gradient(135deg, #E0E0E0 0%, #BDBDBD 50%, #E0E0E0 100%); }
        .bg-bronze-gradient { background: linear-gradient(135deg, #CD7F32 0%, #A0522D 50%, #CD7F32 100%); }
        .bg-red-gradient { background: linear-gradient(135deg, #EF4444 0%, #B91C1C 100%); }
        
        /* Modern Sidebar Styles */
        .sidebar-modern {
            background: linear-gradient(180deg, #111827 0%, #0F172A 100%);
        }
        .sidebar-link {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
        }
        .sidebar-link::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            height: 100%;
            width: 0;
            background: linear-gradient(90deg, rgba(220, 38, 38, 0.2), transparent);
            transition: width 0.3s ease;
        }
        .sidebar-link:hover::before {
            width: 100%;
        }
        .sidebar-link:hover {
            color: #fff;
            transform: translateX(6px);
        }
        .sidebar-link.active {
            background: linear-gradient(90deg, #DC2626 0%, #B91C1C 100%);
            color: white;
            box-shadow: 0 4px 15px rgba(220, 38, 38, 0.4);
        }
        .sidebar-link.active::after {
            content: '';
            position: absolute;
            left: 0;
            top: 50%;
            transform: translateY(-50%);
            width: 4px;
            height: 60%;
            background: #fff;
            border-radius: 0 4px 4px 0;
        }
        .sidebar-icon {
            width: 36px;
            height: 36px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            transition: all 0.3s ease;
        }
        .sidebar-link:hover .sidebar-icon {
            transform: scale(1.1);
        }
        .icon-dashboard { background: rgba(59, 130, 246, 0.15); color: #3B82F6; }
        .icon-profile { background: rgba(16, 185, 129, 0.15); color: #10B981; }
        .icon-messages { background: rgba(139, 92, 246, 0.15); color: #8B5CF6; }
        .icon-notifications { background: rgba(245, 158, 11, 0.15); color: #F59E0B; }
        .icon-payment { background: rgba(236, 72, 153, 0.15); color: #EC4899; }
        .icon-logout { background: rgba(239, 68, 68, 0.15); color: #EF4444; }
        
        .sidebar-link.active .sidebar-icon {
            background: rgba(255, 255, 255, 0.2);
            color: #fff;
        }
        
        @keyframes slideIn {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-slide-in { animation: slideIn 0.3s ease-out; }
        
        /* Scrollbar customizada */
        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: #1F2937; border-radius: 4px; }
        ::-webkit-scrollbar-thumb { background: #4B5563; border-radius: 4px; }
        ::-webkit-scrollbar-thumb:hover { background: #6B7280; }
        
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
        
        /* Button Standardization */
        .btn-red {
            background: linear-gradient(135deg, #DC2626 0%, #B91C1C 100%);
            color: white;
            padding: 12px 24px;
            border-radius: 12px;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 4px 14px rgba(220, 38, 38, 0.3);
            border: none;
            cursor: pointer;
        }
        .btn-red:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(220, 38, 38, 0.4);
        }
        .btn-red-outline {
            background: transparent;
            color: #DC2626;
            border: 2px solid #DC2626;
            padding: 10px 22px;
            border-radius: 12px;
            font-weight: 600;
            transition: all 0.3s ease;
            cursor: pointer;
        }
        .btn-red-outline:hover {
            background: #DC2626;
            color: white;
        }
        .btn-secondary {
            background: white;
            color: #374151;
            border: 2px solid #D1D5DB;
            padding: 10px 22px;
            border-radius: 12px;
            font-weight: 600;
            transition: all 0.3s ease;
            cursor: pointer;
        }
        .btn-secondary:hover {
            background: #F3F4F6;
            border-color: #9CA3AF;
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
        <aside id="sidebar" class="sidebar-modern fixed inset-y-0 left-0 w-72 text-white flex flex-col shadow-2xl z-40 md:z-auto transform -translate-x-full md:relative md:translate-x-0 transition duration-300 ease-in-out">
            <!-- Logo Section -->
            <div class="p-6 border-b border-white/10 hidden md:block">
                <div class="flex items-center space-x-4">
                    <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-red-500 to-red-700 flex items-center justify-center shadow-lg">
                        <img src="<?= img('logo.png') ?>" alt="Logo" class="h-8 w-8 object-contain">
                    </div>
                    <div>
                        <h1 class="text-lg font-bold text-white">1º de Agosto</h1>
                        <p class="text-xs text-gray-400">Painel do Sócio</p>
                    </div>
                </div>
            </div>

            <!-- Mobile User Info in Sidebar -->
            <div class="p-6 border-b border-white/10 md:hidden mt-14">
                <div class="flex items-center space-x-4">
                    <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-red-500 to-red-700 flex items-center justify-center overflow-hidden ring-2 ring-red-400/30">
                        <?php if (!empty($member['profile_photo'])): ?>
                            <img src="<?= BASE_URL . '/public/' . $member['profile_photo'] ?>" alt="Foto" class="w-full h-full object-cover">
                        <?php else: ?>
                            <i class="fas fa-user text-white text-lg"></i>
                        <?php endif; ?>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-semibold text-white truncate"><?= $member['name'] ?></p>
                        <p class="text-xs text-gray-400 truncate"><?= $member['category'] ?></p>
                        <?php if (!empty($member['card_type'])): ?>
                            <span class="inline-flex items-center px-2 py-0.5 mt-1 rounded-full text-[10px] font-bold bg-yellow-500/20 text-yellow-400">
                                <i class="fas fa-id-card mr-1"></i> Cartão <?= $member['card_type'] ?>
                            </span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Desktop User Profile Card -->
            <div class="p-5 mx-4 mt-4 rounded-2xl bg-gradient-to-br from-white/10 to-white/5 border border-white/10 hidden md:block">
                <div class="flex items-center space-x-4">
                    <div class="w-14 h-14 rounded-xl bg-gradient-to-br from-red-500 to-red-700 flex items-center justify-center overflow-hidden ring-2 ring-red-400/30 shadow-lg">
                        <?php if (!empty($member['profile_photo'])): ?>
                            <img src="<?= BASE_URL . '/public/' . $member['profile_photo'] ?>" alt="Foto" class="w-full h-full object-cover">
                        <?php else: ?>
                            <i class="fas fa-user text-white text-xl"></i>
                        <?php endif; ?>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-bold text-white truncate"><?= $member['name'] ?></p>
                        <p class="text-xs text-gray-400 truncate"><?= $member['category'] ?></p>
                        <?php if (!empty($member['card_type'])): ?>
                            <span class="inline-flex items-center px-2 py-0.5 mt-1 rounded-full text-[10px] font-bold bg-yellow-500/20 text-yellow-400">
                                <i class="fas fa-id-card mr-1"></i> <?= $member['card_type'] ?>
                            </span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Navigation Menu -->
            <nav class="flex-1 px-4 py-6 space-y-2 overflow-y-auto">
                <p class="text-[10px] font-bold text-gray-500 uppercase tracking-wider px-4 mb-3">Menu Principal</p>
                
                <a href="<?= url('member/dashboard') ?>" class="sidebar-link active flex items-center space-x-3 px-4 py-3 rounded-xl">
                    <div class="sidebar-icon icon-dashboard">
                        <i class="fas fa-home"></i>
                    </div>
                    <span class="font-medium">Dashboard</span>
                </a>
                
                <button onclick="openEditProfileModal(); toggleSidebarIfMobile()" class="sidebar-link w-full text-left flex items-center space-x-3 px-4 py-3 rounded-xl text-gray-300">
                    <div class="sidebar-icon icon-profile">
                        <i class="fas fa-user-edit"></i>
                    </div>
                    <span class="font-medium">Editar Perfil</span>
                </button>

                <button onclick="event.stopPropagation(); openMessagesModal(); toggleSidebarIfMobile()" class="sidebar-link w-full text-left flex items-center space-x-3 px-4 py-3 rounded-xl text-gray-300 relative">
                    <div class="sidebar-icon icon-messages">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <span class="font-medium">Mensagens</span>
                    <?php if ($msgCount > 0): ?>
                        <span class="absolute right-4 bg-gradient-to-r from-red-500 to-red-600 text-white text-xs font-bold px-2.5 py-1 rounded-full shadow-lg animate-pulse"><?= $msgCount ?></span>
                    <?php endif; ?>
                </button>

                <button onclick="openNotificationsModal(); toggleSidebarIfMobile()" class="sidebar-link w-full text-left flex items-center space-x-3 px-4 py-3 rounded-xl text-gray-300 relative">
                    <div class="sidebar-icon icon-notifications">
                        <i class="fas fa-bell"></i>
                    </div>
                    <span class="font-medium">Notificações</span>
                    <?php if ($notifCount > 0): ?>
                        <span class="absolute right-4 bg-gradient-to-r from-red-500 to-red-600 text-white text-xs font-bold px-2.5 py-1 rounded-full shadow-lg animate-pulse"><?= $notifCount ?></span>
                    <?php endif; ?>
                </button>

                <button onclick="openPaymentModal(); toggleSidebarIfMobile()" class="sidebar-link w-full text-left flex items-center space-x-3 px-4 py-3 rounded-xl text-gray-300">
                    <div class="sidebar-icon icon-payment">
                        <i class="fas fa-credit-card"></i>
                    </div>
                    <span class="font-medium">Pagar Cotas</span>
                </button>

                <a href="<?= url('member/quotas') ?>" class="sidebar-link w-full text-left flex items-center space-x-3 px-4 py-3 rounded-xl text-gray-300">
                    <div class="sidebar-icon" style="background: linear-gradient(135deg, #F59E0B 0%, #D97706 100%);">
                        <i class="fas fa-file-invoice"></i>
                    </div>
                    <span class="font-medium">Minhas Cotas</span>
                </a>

                <a href="<?= url('member/registration-form') ?>" target="_blank" class="sidebar-link w-full text-left flex items-center space-x-3 px-4 py-3 rounded-xl text-gray-300">
                    <div class="sidebar-icon" style="background: linear-gradient(135deg, #8B5CF6 0%, #7C3AED 100%);">
                        <i class="fas fa-file-alt"></i>
                    </div>
                    <span class="font-medium">Ficha de Inscrição</span>
                </a>

                <div class="pt-6 mt-6 border-t border-white/10">
                    <p class="text-[10px] font-bold text-gray-500 uppercase tracking-wider px-4 mb-3">Conta</p>
                    <a href="<?= url('logout') ?>" class="sidebar-link flex items-center space-x-3 px-4 py-3 rounded-xl text-gray-300 hover:bg-red-500/20">
                        <div class="sidebar-icon icon-logout">
                            <i class="fas fa-sign-out-alt"></i>
                        </div>
                        <span class="font-medium">Sair</span>
                    </a>
                </div>
            </nav>

            <!-- Footer -->
            <div class="p-4 border-t border-white/10">
                <div class="flex items-center justify-center space-x-2">
                    <div class="w-6 h-6 rounded-lg bg-red-600/20 flex items-center justify-center">
                        <i class="fas fa-futbol text-red-500 text-xs"></i>
                    </div>
                    <p class="text-xs text-gray-500">© 2025 1º de Agosto</p>
                </div>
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
                <!-- Payment Messages -->
                <?php if (!empty($payment_success)): ?>
                    <div class="max-w-[1600px] mx-auto mb-6">
                        <div class="bg-green-50 border-l-4 border-green-500 p-4 rounded-lg shadow-sm animate-slide-in">
                            <div class="flex items-center">
                                <i class="fas fa-check-circle text-green-600 text-xl mr-3"></i>
                                <p class="text-green-800 font-medium"><?= htmlspecialchars($payment_success) ?></p>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
                
                <?php if (!empty($payment_error)): ?>
                    <div class="max-w-[1600px] mx-auto mb-6">
                        <div class="bg-red-50 border-l-4 border-red-500 p-4 rounded-lg shadow-sm animate-slide-in">
                            <div class="flex items-center">
                                <i class="fas fa-exclamation-circle text-red-600 text-xl mr-3"></i>
                                <p class="text-red-800 font-medium"><?= htmlspecialchars($payment_error) ?></p>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- Profile Update Messages -->
                <?php if (!empty($profile_success)): ?>
                    <div class="max-w-[1600px] mx-auto mb-6">
                        <div class="bg-green-50 border-l-4 border-green-500 p-4 rounded-lg shadow-sm animate-slide-in">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center">
                                    <i class="fas fa-check-circle text-green-600 text-xl mr-3"></i>
                                    <p class="text-green-800 font-medium"><?= htmlspecialchars($profile_success) ?></p>
                                </div>
                                <button onclick="this.parentElement.parentElement.parentElement.remove()" class="text-green-600 hover:text-green-800">
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
                
                <?php if (!empty($profile_error)): ?>
                    <div class="max-w-[1600px] mx-auto mb-6">
                        <div class="bg-red-50 border-l-4 border-red-500 p-4 rounded-lg shadow-sm animate-slide-in">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center">
                                    <i class="fas fa-exclamation-circle text-red-600 text-xl mr-3"></i>
                                    <p class="text-red-800 font-medium"><?= htmlspecialchars($profile_error) ?></p>
                                </div>
                                <button onclick="this.parentElement.parentElement.parentElement.remove()" class="text-red-600 hover:text-red-800">
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>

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
                                            <div class="absolute w-full h-full backface-hidden rounded-xl overflow-hidden border border-white/10 shadow-inner bg-black">
                                                <!-- Background Image with Opacity -->
                                                <div class="absolute inset-0 bg-cover bg-center opacity-60" style="background-image: url('<?= BASE_URL ?>/assets/img/card.png');"></div>
                                                
                                                <!-- Dark Overlay -->
                                                <div class="absolute inset-0 bg-black/40"></div>
                                                
                                                <!-- Gradient Overlay -->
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
                                                                <div class="text-[8px] md:text-[10px] opacity-80 uppercase tracking-wide">Validade: 05/02/2030</div>
                                                            </div>
                                                        </div>

                                                        <!-- Right: Logo & Signature -->
                                                        <div class="flex flex-col items-end justify-between h-full w-1/2 text-right">
                                                            <div class="flex flex-col items-end">
                                                                <img src="<?= img('logo.png') ?>" alt="Logo" class="w-10 h-10 md:w-14 md:h-14 object-contain drop-shadow-2xl mb-1 md:mb-2">
                                                                <div class="text-white text-[8px] md:text-[10px] uppercase tracking-wider opacity-90">Cartão de Sócio</div>
                                                                <?php
                                                                $cardTypeLabel = !empty($member['card_type']) ? strtoupper($member['card_type']) : strtoupper($member['category']);
                                                                $textClass = 'text-white';
                                                                if (stripos($cardTypeLabel, 'OURO') !== false || stripos($cardTypeLabel, 'VIP') !== false) {
                                                                    $textClass = 'text-gold-metallic';
                                                                } elseif (stripos($cardTypeLabel, 'PRATA') !== false) {
                                                                    $textClass = 'text-gray-300';
                                                                } elseif (stripos($cardTypeLabel, 'BRONZE') !== false) {
                                                                    $textClass = 'text-orange-400';
                                                                }
                                                                ?>
                                                                <div class="text-base md:text-xl font-black <?= $textClass ?> tracking-wide"><?= $cardTypeLabel ?></div>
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
                                            <div class="absolute w-full h-full backface-hidden rotate-y-180 rounded-xl overflow-hidden bg-white border border-gray-200 shadow-xl font-['Inter'] flex flex-col">
                                                <!-- Top Section: Legal Text -->
                                                <div class="relative h-[65%] p-4 flex flex-col items-center justify-center text-center">
                                                    <!-- Watermark -->
                                                    <div class="absolute inset-0 bg-[url('<?= img('logo.png') ?>')] bg-no-repeat bg-center bg-contain opacity-[0.03]"></div>
                                                    
                                                    <div class="relative z-10 space-y-2">
                                                        <h3 class="text-[11px] font-bold text-gray-900 uppercase underline decoration-1 underline-offset-2">Este cartão é pessoal e intransmissível</h3>
                                                        
                                                        <p class="text-[9px] text-gray-600 leading-relaxed px-2">
                                                            A sua validade caduca se for extinta a relação jurídica laboral. - A utilização fraudulenta deste documento, constitui infracção disciplinar grave. Em caso de extravio ou perca deve ser informado imediatamente a Direcção de sócios do Clube. 928 000 000
                                                        </p>
                                                    </div>
                                                </div>

                                                <!-- Bottom Section: Red/Black Pattern & QR -->
                                                <div class="h-[35%] w-full relative overflow-hidden flex items-center justify-between px-6">
                                                    <!-- Background Pattern -->
                                                    <div class="absolute inset-0 bg-gradient-to-br from-black via-[#8B0000] to-black">
                                                        <!-- Diagonal Lines Overlay -->
                                                        <div class="absolute inset-0" style="background-image: repeating-linear-gradient(45deg, transparent, transparent 10px, rgba(0,0,0,0.3) 10px, rgba(0,0,0,0.3) 20px);"></div>
                                                    </div>

                                                    <!-- Motto -->
                                                    <div class="relative z-10 text-white">
                                                        <p class="font-['Great_Vibes'] text-2xl leading-none">1º De Agosto um</p>
                                                        <p class="font-['Great_Vibes'] text-2xl leading-none ml-4">Clube uma nação</p>
                                                    </div>

                                                    <!-- QR Code -->
                                                    <div class="relative z-10 bg-white p-1 rounded-lg shadow-lg">
                                                        <img src="https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=MEMBER-<?= $member['id'] ?>" alt="QR Code" class="w-14 h-14 object-contain">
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
                                            <button type="button" onclick="paySpecific('<?= $payment['month'] ?>', '<?= $payment['amount'] ?>')" class="flex-1 sm:flex-none px-4 py-2 bg-gradient-to-r from-red-600 to-red-700 text-white text-sm font-bold rounded-lg hover:from-red-700 hover:to-red-800 transition shadow-lg transform hover:scale-105">
                                                <i class="fas fa-credit-card mr-1"></i> Pagar a Cota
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

    <!-- Cropper.js CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.1/cropper.min.css">
    
    <!-- Edit Profile Modal - Compact & Responsive -->
    <div id="editProfileModal" class="fixed inset-0 z-50 hidden" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="fixed inset-0 bg-gray-900/80 backdrop-blur-sm transition-opacity" onclick="closeEditProfileModal()"></div>
        <div class="fixed inset-0 flex items-center justify-center p-2 sm:p-4">
            <div class="bg-white rounded-2xl shadow-2xl w-full max-w-lg max-h-[95vh] flex flex-col overflow-hidden transform transition-all">
                <!-- Modal Header -->
                <div class="bg-gradient-to-r from-red-600 to-red-800 px-4 sm:px-6 py-3 sm:py-4 flex justify-between items-center flex-shrink-0">
                    <h3 class="text-lg sm:text-xl font-bold text-white flex items-center">
                        <i class="fas fa-user-edit mr-2 sm:mr-3"></i> Editar Perfil
                    </h3>
                    <button onclick="closeEditProfileModal()" class="text-white hover:text-gray-200 transition p-1">
                        <i class="fas fa-times text-lg sm:text-xl"></i>
                    </button>
                </div>
                
                <!-- Tab Navigation -->
                <div class="flex border-b border-gray-200 bg-gray-50 flex-shrink-0">
                    <button type="button" onclick="switchProfileTab('photo')" id="tab-photo" class="profile-tab active flex-1 py-2.5 sm:py-3 text-xs sm:text-sm font-semibold text-center border-b-2 border-red-600 text-red-600 transition">
                        <i class="fas fa-camera mr-1"></i> Foto
                    </button>
                    <button type="button" onclick="switchProfileTab('info')" id="tab-info" class="profile-tab flex-1 py-2.5 sm:py-3 text-xs sm:text-sm font-semibold text-center border-b-2 border-transparent text-gray-500 hover:text-gray-700 transition">
                        <i class="fas fa-user mr-1"></i> Dados
                    </button>
                    <button type="button" onclick="switchProfileTab('location')" id="tab-location" class="profile-tab flex-1 py-2.5 sm:py-3 text-xs sm:text-sm font-semibold text-center border-b-2 border-transparent text-gray-500 hover:text-gray-700 transition">
                        <i class="fas fa-map-marker-alt mr-1"></i> Local
                    </button>
                    <button type="button" onclick="switchProfileTab('password')" id="tab-password" class="profile-tab flex-1 py-2.5 sm:py-3 text-xs sm:text-sm font-semibold text-center border-b-2 border-transparent text-gray-500 hover:text-gray-700 transition">
                        <i class="fas fa-lock mr-1"></i> Senha
                    </button>
                    <button type="button" onclick="switchProfileTab('bank')" id="tab-bank" class="profile-tab flex-1 py-2.5 sm:py-3 text-xs sm:text-sm font-semibold text-center border-b-2 border-transparent text-gray-500 hover:text-gray-700 transition">
                        <i class="fas fa-university mr-1"></i> Banco
                    </button>
                </div>
                
                <form id="editProfileForm" action="<?= url('member/profile/update') ?>" method="POST" enctype="multipart/form-data" class="flex flex-col flex-1 overflow-hidden">
                    <!-- Scrollable Content Area -->
                    <div class="flex-1 overflow-y-auto p-4 sm:p-6">
                        
                        <!-- Photo Tab -->
                        <div id="panel-photo" class="profile-panel">
                            <div class="text-center">
                                <!-- Current Photo Preview -->
                                <div class="relative inline-block mb-4">
                                    <div class="w-28 h-28 sm:w-36 sm:h-36 rounded-full overflow-hidden border-4 border-red-100 shadow-xl mx-auto bg-gray-100">
                                        <?php if (!empty($member['profile_photo'])): ?>
                                            <img id="preview-photo" src="<?= BASE_URL . '/public/' . $member['profile_photo'] ?>" class="w-full h-full object-cover">
                                        <?php else: ?>
                                            <div id="preview-photo-placeholder" class="w-full h-full flex items-center justify-center bg-gray-100">
                                                <i class="fas fa-user text-4xl text-gray-400"></i>
                                            </div>
                                            <img id="preview-photo" src="" class="w-full h-full object-cover hidden">
                                        <?php endif; ?>
                                    </div>
                                    <div class="absolute -bottom-1 -right-1 w-8 h-8 bg-green-500 rounded-full flex items-center justify-center border-2 border-white shadow" id="photo-status" style="display: none;">
                                        <i class="fas fa-check text-white text-xs"></i>
                                    </div>
                                </div>
                                
                                <p class="text-sm text-gray-600 mb-4"><?= $member['name'] ?></p>
                                
                                <!-- Photo Upload Options -->
                                <div class="grid grid-cols-2 gap-3 max-w-xs mx-auto mb-4">
                                    <!-- Upload from Gallery -->
                                    <label class="flex flex-col items-center justify-center p-3 sm:p-4 border-2 border-dashed border-gray-300 rounded-xl cursor-pointer hover:border-red-400 hover:bg-red-50 transition group">
                                        <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-full bg-red-100 flex items-center justify-center mb-2 group-hover:bg-red-200 transition">
                                            <i class="fas fa-images text-red-600 text-lg"></i>
                                        </div>
                                        <span class="text-xs font-medium text-gray-700">Galeria</span>
                                        <input type="file" id="photo-upload" name="profile_photo" class="hidden" accept="image/jpeg,image/png,image/gif,image/webp" onchange="handlePhotoSelect(this)">
                                    </label>
                                    
                                    <!-- Camera Capture - Uses native camera on mobile -->
                                    <!-- Camera Capture - Uses native camera on mobile -->
                                    <div onclick="openCameraCapture()" class="flex flex-col items-center justify-center p-3 sm:p-4 border-2 border-dashed border-gray-300 rounded-xl cursor-pointer hover:border-red-400 hover:bg-red-50 transition group">
                                        <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-full bg-red-100 flex items-center justify-center mb-2 group-hover:bg-red-200 transition">
                                            <i class="fas fa-camera text-red-600 text-lg"></i>
                                        </div>
                                        <span class="text-xs font-medium text-gray-700">Câmera</span>
                                    </div>
                                </div>
                                
                                <p class="text-xs text-gray-500 mb-2">JPG, PNG ou GIF. Máx 2MB</p>
                                
                                <!-- Mobile hint -->
                                <p class="text-xs text-gray-400 italic" id="mobile-photo-hint"></p>
                                
                                <!-- Hidden input for cropped image data -->
                                <input type="hidden" id="cropped_photo_data" name="cropped_photo_data">
                            </div>
                        </div>
                        
                        <!-- Info Tab -->
                        <div id="panel-info" class="profile-panel hidden">
                            <div class="space-y-4">
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 sm:gap-4">
                                    <div>
                                        <label class="block text-xs font-semibold text-gray-700 mb-1">Nome</label>
                                        <input type="text" name="name" value="<?= $member['name'] ?>" readonly class="w-full px-3 py-2 text-sm border border-gray-200 rounded-lg bg-gray-50 text-gray-500">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-semibold text-gray-700 mb-1">Email</label>
                                        <input type="email" name="email" value="<?= $member['email'] ?>" readonly class="w-full px-3 py-2 text-sm border border-gray-200 rounded-lg bg-gray-50 text-gray-500">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-semibold text-gray-700 mb-1">Telefone <span class="text-red-500">*</span></label>
                                        <input type="text" name="phone" value="<?= $member['phone'] ?? '' ?>" class="w-full px-3 py-2 text-sm border-2 border-gray-200 rounded-lg focus:border-red-500 focus:ring-0 transition" placeholder="+244 9XX XXX XXX">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-semibold text-gray-700 mb-1">Categoria</label>
                                        <select name="category" id="edit-category" onchange="toggleProfileFields()" class="w-full px-3 py-2 text-sm border-2 border-gray-200 rounded-lg focus:border-red-500 focus:ring-0 transition">
                                            <option value="Oficiais Generais" <?= ($member['category'] ?? '') == 'Oficiais Generais' ? 'selected' : '' ?>>Oficiais Generais</option>
                                            <option value="Oficiais Superiores" <?= ($member['category'] ?? '') == 'Oficiais Superiores' ? 'selected' : '' ?>>Oficiais Superiores</option>
                                            <option value="Oficiais Capitães" <?= ($member['category'] ?? '') == 'Oficiais Capitães' ? 'selected' : '' ?>>Oficiais Capitães</option>
                                            <option value="Oficiais Subalternos" <?= ($member['category'] ?? '') == 'Oficiais Subalternos' ? 'selected' : '' ?>>Oficiais Subalternos</option>
                                            <option value="Sargento" <?= ($member['category'] ?? '') == 'Sargento' ? 'selected' : '' ?>>Sargento</option>
                                            <option value="Civil" <?= ($member['category'] ?? '') == 'Civil' ? 'selected' : '' ?>>Civil</option>
                                        </select>
                                    </div>
                                </div>
                                
                                <!-- Civil Field -->
                                <div id="edit-bi-wrapper" class="hidden">
                                    <label class="block text-xs font-semibold text-gray-700 mb-1">BI</label>
                                    <input type="text" name="bi" id="edit-bi" value="<?= $member['bi'] ?? '' ?>" class="w-full px-3 py-2 text-sm border-2 border-gray-200 rounded-lg focus:border-red-500 focus:ring-0 transition">
                                </div>
                                
                                <!-- Military Fields -->
                                <div id="edit-military-wrapper" class="hidden space-y-3">
                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                        <div>
                                            <label class="block text-xs font-semibold text-gray-700 mb-1">NIP</label>
                                            <input type="text" name="nip" id="edit-nip" value="<?= $member['nip'] ?? '' ?>" class="w-full px-3 py-2 text-sm border-2 border-gray-200 rounded-lg focus:border-red-500 focus:ring-0 transition">
                                        </div>
                                        <div>
                                            <label class="block text-xs font-semibold text-gray-700 mb-1">Patente</label>
                                            <select name="military_rank" id="edit-rank" class="w-full px-3 py-2 text-sm border-2 border-gray-200 rounded-lg focus:border-red-500 focus:ring-0 transition">
                                                <option value="">Selecione...</option>
                                                <option value="General" <?= ($member['military_rank'] ?? '') == 'General' ? 'selected' : '' ?>>General</option>
                                                <option value="Coronel" <?= ($member['military_rank'] ?? '') == 'Coronel' ? 'selected' : '' ?>>Coronel</option>
                                                <option value="Tenente-Coronel" <?= ($member['military_rank'] ?? '') == 'Tenente-Coronel' ? 'selected' : '' ?>>Tenente-Coronel</option>
                                                <option value="Major" <?= ($member['military_rank'] ?? '') == 'Major' ? 'selected' : '' ?>>Major</option>
                                                <option value="Capitão" <?= ($member['military_rank'] ?? '') == 'Capitão' ? 'selected' : '' ?>>Capitão</option>
                                                <option value="Tenente" <?= ($member['military_rank'] ?? '') == 'Tenente' ? 'selected' : '' ?>>Tenente</option>
                                                <option value="Sargento" <?= ($member['military_rank'] ?? '') == 'Sargento' ? 'selected' : '' ?>>Sargento</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div>
                                        <label class="block text-xs font-semibold text-gray-700 mb-1">Unidade</label>
                                        <select name="unit" id="edit-unit" class="w-full px-3 py-2 text-sm border-2 border-gray-200 rounded-lg focus:border-red-500 focus:ring-0 transition">
                                            <option value="">Selecione...</option>
                                            <option value="Estado Maior General" <?= ($member['unit'] ?? '') == 'Estado Maior General' ? 'selected' : '' ?>>Estado Maior General</option>
                                            <option value="Exército" <?= ($member['unit'] ?? '') == 'Exército' ? 'selected' : '' ?>>Exército</option>
                                            <option value="Força Aérea Nacional" <?= ($member['unit'] ?? '') == 'Força Aérea Nacional' ? 'selected' : '' ?>>Força Aérea Nacional</option>
                                            <option value="Marinha de Guerra" <?= ($member['unit'] ?? '') == 'Marinha de Guerra' ? 'selected' : '' ?>>Marinha de Guerra</option>
                                        </select>
                                    </div>
                                </div>
                                
                                <div>
                                    <label class="block text-xs font-semibold text-gray-700 mb-1">Tipo de Cartão</label>
                                    <select name="card_type" class="w-full px-3 py-2 text-sm border-2 border-gray-200 rounded-lg focus:border-red-500 focus:ring-0 transition">
                                        <option value="Ouro" <?= ($member['card_type'] ?? '') == 'Ouro' ? 'selected' : '' ?>>Ouro</option>
                                        <option value="Prata" <?= ($member['card_type'] ?? '') == 'Prata' ? 'selected' : '' ?>>Prata</option>
                                        <option value="Bronze" <?= ($member['card_type'] ?? '') == 'Bronze' ? 'selected' : '' ?>>Bronze</option>
                                        <option value="Vermelho" <?= ($member['card_type'] ?? '') == 'Vermelho' ? 'selected' : '' ?>>Vermelho</option>
                                        <option value="VIP" <?= ($member['card_type'] ?? '') == 'VIP' ? 'selected' : '' ?>>VIP</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Location Tab -->
                        <div id="panel-location" class="profile-panel hidden">
                            <div class="space-y-4">
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                    <div>
                                        <label class="block text-xs font-semibold text-gray-700 mb-1">Província</label>
                                        <select name="province" id="province" onchange="updateMunicipalities()" class="w-full px-3 py-2 text-sm border-2 border-gray-200 rounded-lg focus:border-red-500 focus:ring-0 transition">
                                            <option value="">Selecione...</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label class="block text-xs font-semibold text-gray-700 mb-1">Município</label>
                                        <select name="municipality" id="municipality" class="w-full px-3 py-2 text-sm border-2 border-gray-200 rounded-lg focus:border-red-500 focus:ring-0 transition">
                                            <option value="">Selecione a província</option>
                                        </select>
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-gray-700 mb-1">Endereço Completo</label>
                                    <textarea name="address" rows="3" class="w-full px-3 py-2 text-sm border-2 border-gray-200 rounded-lg focus:border-red-500 focus:ring-0 transition resize-none" placeholder="Rua, bairro, referência..."><?= $member['address'] ?? '' ?></textarea>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Password Tab -->
                        <div id="panel-password" class="profile-panel hidden">
                            <div class="space-y-4">
                                <div class="p-3 bg-yellow-50 border border-yellow-200 rounded-lg">
                                    <p class="text-xs text-yellow-800"><i class="fas fa-info-circle mr-1"></i> Preencha apenas se desejar alterar a senha.</p>
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-gray-700 mb-1">Senha Atual</label>
                                    <input type="password" name="current_password" class="w-full px-3 py-2 text-sm border-2 border-gray-200 rounded-lg focus:border-red-500 focus:ring-0 transition" placeholder="Digite sua senha atual">
                                </div>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                    <div>
                                        <label class="block text-xs font-semibold text-gray-700 mb-1">Nova Senha</label>
                                        <input type="password" name="new_password" class="w-full px-3 py-2 text-sm border-2 border-gray-200 rounded-lg focus:border-red-500 focus:ring-0 transition" placeholder="Nova senha">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-semibold text-gray-700 mb-1">Confirmar</label>
                                        <input type="password" name="confirm_password" class="w-full px-3 py-2 text-sm border-2 border-gray-200 rounded-lg focus:border-red-500 focus:ring-0 transition" placeholder="Confirme a nova senha">
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Bank Tab -->
                        <div id="panel-bank" class="profile-panel hidden">
                            <div class="space-y-4">
                                <div class="p-3 bg-blue-50 border border-blue-200 rounded-lg">
                                    <p class="text-xs text-blue-800"><i class="fas fa-info-circle mr-1"></i> Adicione suas coordenadas bancárias para receber pagamentos ou reembolsos.</p>
                                </div>
                                
                                <div>
                                    <label class="block text-xs font-semibold text-gray-700 mb-1">Banco</label>
                                    <select name="bank_id" class="w-full px-3 py-2 text-sm border-2 border-gray-200 rounded-lg focus:border-red-500 focus:ring-0 transition">
                                        <option value="">Selecione o banco...</option>
                                        <?php
                                        // Fetch banks from database
                                        try {
                                            $db = new \App\Core\Database();
                                            $conn = $db->connect();
                                            $banksStmt = $conn->query("SELECT id, name, abbreviation FROM banks WHERE is_active = 1 ORDER BY name");
                                            $banksList = $banksStmt->fetchAll(\PDO::FETCH_ASSOC);
                                            foreach ($banksList as $bank):
                                        ?>
                                            <option value="<?= $bank['id'] ?>" <?= ($member['bank_id'] ?? '') == $bank['id'] ? 'selected' : '' ?>>
                                                <?= htmlspecialchars($bank['abbreviation']) ?> - <?= htmlspecialchars($bank['name']) ?>
                                            </option>
                                        <?php 
                                            endforeach;
                                        } catch (\Exception $e) {
                                            // Banks table may not exist yet
                                        }
                                        ?>
                                    </select>
                                </div>
                                
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                    <div>
                                        <label class="block text-xs font-semibold text-gray-700 mb-1">Número da Conta</label>
                                        <input type="text" name="account_number" value="<?= htmlspecialchars($member['account_number'] ?? '') ?>" class="w-full px-3 py-2 text-sm border-2 border-gray-200 rounded-lg focus:border-red-500 focus:ring-0 transition" placeholder="Ex: 123456789">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-semibold text-gray-700 mb-1">IBAN</label>
                                        <input type="text" name="iban" value="<?= htmlspecialchars($member['iban'] ?? '') ?>" class="w-full px-3 py-2 text-sm border-2 border-gray-200 rounded-lg focus:border-red-500 focus:ring-0 transition" placeholder="Ex: AO06 0000 0000 0000 0000 0">
                                    </div>
                                </div>
                                
                                <div class="p-3 bg-gray-50 rounded-lg">
                                    <p class="text-xs text-gray-600"><i class="fas fa-shield-alt mr-1 text-green-500"></i> Seus dados bancários são armazenados de forma segura e serão usados apenas para transações relacionadas ao clube.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Modal Footer - Fixed -->
                    <div class="flex justify-between items-center px-4 sm:px-6 py-3 sm:py-4 bg-gray-50 border-t border-gray-200 flex-shrink-0">
                        <button type="button" onclick="closeEditProfileModal()" class="px-3 sm:px-4 py-2 text-sm font-medium text-gray-700 hover:text-gray-900 transition" id="cancelProfileBtn">
                            Cancelar
                        </button>
                        <button type="submit" id="saveProfileBtn" class="btn-red px-4 sm:px-6 py-2 text-sm flex items-center gap-2">
                            <i class="fas fa-save" id="saveProfileIcon"></i>
                            <i class="fas fa-spinner fa-spin hidden" id="saveProfileSpinner"></i>
                            <span id="saveProfileText">Salvar</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <!-- Photo Cropper Modal -->
    <div id="photoCropperModal" class="fixed inset-0 z-[60] hidden">
        <div class="fixed inset-0 bg-black/90" onclick="closeCropperModal()"></div>
        <div class="fixed inset-0 flex items-center justify-center p-4">
            <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md overflow-hidden">
                <div class="bg-gradient-to-r from-red-600 to-red-800 px-4 py-3 flex justify-between items-center">
                    <h4 class="text-white font-bold text-sm"><i class="fas fa-crop-alt mr-2"></i>Ajustar Foto</h4>
                    <button onclick="closeCropperModal()" class="text-white/80 hover:text-white">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                <div class="p-4">
                    <div class="relative bg-gray-900 rounded-lg overflow-hidden" style="height: 300px;">
                        <img id="cropperImage" src="" class="max-w-full">
                    </div>
                    <div class="flex justify-center gap-2 mt-4">
                        <button type="button" onclick="rotateCropperLeft()" class="w-10 h-10 bg-gray-100 rounded-lg hover:bg-gray-200 transition">
                            <i class="fas fa-undo text-gray-600"></i>
                        </button>
                        <button type="button" onclick="rotateCropperRight()" class="w-10 h-10 bg-gray-100 rounded-lg hover:bg-gray-200 transition">
                            <i class="fas fa-redo text-gray-600"></i>
                        </button>
                        <button type="button" onclick="zoomCropperIn()" class="w-10 h-10 bg-gray-100 rounded-lg hover:bg-gray-200 transition">
                            <i class="fas fa-search-plus text-gray-600"></i>
                        </button>
                        <button type="button" onclick="zoomCropperOut()" class="w-10 h-10 bg-gray-100 rounded-lg hover:bg-gray-200 transition">
                            <i class="fas fa-search-minus text-gray-600"></i>
                        </button>
                    </div>
                </div>
                <div class="flex justify-end gap-3 px-4 py-3 bg-gray-50 border-t">
                    <button type="button" onclick="closeCropperModal()" class="px-4 py-2 text-sm font-medium text-gray-600 hover:text-gray-800">Cancelar</button>
                    <button type="button" onclick="applyCrop()" class="btn-red px-4 py-2 text-sm">
                        <i class="fas fa-check mr-1"></i> Aplicar
                    </button>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Camera Capture Modal -->
    <div id="cameraCaptureModal" class="fixed inset-0 z-[60] hidden">
        <div class="fixed inset-0 bg-black/90" onclick="closeCameraModal()"></div>
        <div class="fixed inset-0 flex items-center justify-center p-4">
            <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md overflow-hidden">
                <div class="bg-gradient-to-r from-red-600 to-red-800 px-4 py-3 flex justify-between items-center">
                    <h4 class="text-white font-bold text-sm"><i class="fas fa-camera mr-2"></i>Capturar Foto</h4>
                    <button onclick="closeCameraModal()" class="text-white/80 hover:text-white">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                <div class="p-4">
                    <div class="relative bg-gray-900 rounded-lg overflow-hidden" style="height: 300px;">
                        <video id="cameraVideo" autoplay playsinline class="w-full h-full object-cover"></video>
                        <canvas id="cameraCanvas" class="hidden"></canvas>
                    </div>
                </div>
                <div class="flex justify-center gap-3 px-4 py-3 bg-gray-50 border-t">
                    <button type="button" onclick="closeCameraModal()" class="px-4 py-2 text-sm font-medium text-gray-600 hover:text-gray-800">Cancelar</button>
                    <button type="button" onclick="capturePhoto()" class="btn-red px-6 py-2 text-sm">
                        <i class="fas fa-camera mr-1"></i> Capturar
                    </button>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Cropper.js Library -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.1/cropper.min.js"></script>

    <!-- Messages Modal -->
    <div id="messagesModal" class="fixed inset-0 hidden" style="z-index: 9999;">
        <div class="fixed inset-0 bg-black bg-opacity-75" onclick="closeMessagesModal()"></div>
        <div class="fixed inset-0 flex items-center justify-center p-4">
            <div class="bg-white rounded-2xl shadow-2xl w-full max-w-4xl max-h-[90vh] min-h-[400px] flex flex-col relative overflow-hidden">
                <div class="bg-gradient-to-r from-blue-600 to-blue-800 px-6 py-4 flex justify-between items-center flex-shrink-0 rounded-t-2xl">
                    <h3 class="text-xl font-bold text-white flex items-center">
                        <i class="fas fa-envelope mr-3"></i> <span id="modal-title-text">Mensagens</span>
                    </h3>
                    <button onclick="closeMessagesModal()" class="text-white hover:text-gray-200 transition">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>
                <div class="flex flex-1 overflow-hidden">
                    <!-- Messages List Sidebar -->
                    <div id="messages-sidebar" class="w-full md:w-1/3 border-r border-gray-200 overflow-y-auto bg-gray-50 flex flex-col">
                        <div class="p-4 flex-shrink-0">
                            <button onclick="showComposeForm()" class="w-full bg-blue-600 text-white py-2 px-4 rounded-lg font-bold hover:bg-blue-700 transition shadow-md">
                                <i class="fas fa-pen mr-2"></i> Nova Mensagem
                            </button>
                        </div>
                        <div id="messages-list" class="flex-1 overflow-y-auto px-4 pb-4 space-y-2">
                            <div class="text-center py-8 text-gray-400">
                                <i class="fas fa-spinner fa-spin text-2xl"></i>
                                <p class="mt-2 text-sm">Carregando mensagens...</p>
                            </div>
                        </div>
                    </div>
                    <!-- Message Content Area -->
                    <div id="message-content-area" class="hidden md:flex w-full md:w-2/3 flex-col bg-white overflow-y-auto">
                        <div id="empty-state" class="flex-1 flex flex-col items-center justify-center text-gray-400">
                            <i class="fas fa-envelope-open-text text-6xl mb-4 opacity-20"></i>
                            <p>Selecione uma conversa ou crie uma nova mensagem</p>
                        </div>
                        <div id="message-detail-content" class="hidden flex-1 flex flex-col"></div>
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
                <div class="bg-gradient-to-r from-red-600 to-red-800 px-6 py-4 flex justify-between items-center">
                    <h3 class="text-xl font-bold text-white flex items-center">
                        <i class="fas fa-credit-card mr-3"></i> Pagar Cotas
                    </h3>
                    <button onclick="closePaymentModal()" class="text-white hover:text-gray-200 transition">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>
                <!-- Debug: Form action URL = <?= url('member/pay') ?> -->
                <form action="<?= url('member/pay') ?>" method="POST" class="p-6" onsubmit="console.log('Form submitting to:', this.action); return true;">
                    <input type="hidden" name="amount" id="payment-amount-input">
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Selecione o Mês</label>
                            <select name="month" id="payment-month" class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-red-500 transition">
                                <option value="">Selecione...</option>
                                <?php foreach ($pendingPayments as $payment): ?>
                                    <option value="<?= $payment['month'] ?>" data-amount="<?= $payment['amount'] ?>"><?= $payment['month'] ?> - <?= number_format($payment['amount'], 2, ',', '.') ?> Kz</option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Método de Pagamento</label>
                            <select name="payment_method" class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-red-500 transition">
                                <option value="multicaixa">Multicaixa Express</option>
                                <option value="transferencia">Transferência Bancária</option>
                                <option value="dinheiro">Dinheiro (Presencial)</option>
                            </select>
                        </div>
                        <div class="bg-red-50 border-2 border-red-100 rounded-xl p-4">
                            <p class="text-sm text-gray-700"><strong>Valor Total:</strong> <span id="payment-amount" class="text-red-600 font-bold text-lg">0,00 Kz</span></p>
                        </div>
                    </div>
                    <div class="mt-6 flex justify-end space-x-3">
                        <button type="button" onclick="closePaymentModal()" class="btn-secondary"><i class="fas fa-times mr-2"></i>Cancelar</button>
                        <button type="button" onclick="submitPayment()" class="btn-red"><i class="fas fa-check mr-2"></i>Confirmar Pagamento</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        // ===== Profile Tab System =====
        function switchProfileTab(tabId) {
            // Hide all panels
            document.querySelectorAll('.profile-panel').forEach(panel => {
                panel.classList.add('hidden');
            });
            
            // Deactivate all tabs
            document.querySelectorAll('.profile-tab').forEach(tab => {
                tab.classList.remove('border-red-600', 'text-red-600', 'active');
                tab.classList.add('border-transparent', 'text-gray-500');
            });
            
            // Show selected panel
            const panel = document.getElementById('panel-' + tabId);
            if (panel) panel.classList.remove('hidden');
            
            // Activate selected tab
            const tab = document.getElementById('tab-' + tabId);
            if (tab) {
                tab.classList.remove('border-transparent', 'text-gray-500');
                tab.classList.add('border-red-600', 'text-red-600', 'active');
            }
        }
        
        // ===== Photo Cropper System =====
        let cropper = null;
        let cameraStream = null;
        
        function handlePhotoSelect(input) {
            if (input.files && input.files[0]) {
                const file = input.files[0];
                
                // Validate file size (max 2MB)
                if (file.size > 2 * 1024 * 1024) {
                    alert('Arquivo muito grande. Máximo 2MB permitido.');
                    input.value = '';
                    return;
                }
                
                // Validate file type
                if (!file.type.match('image.*')) {
                    alert('Por favor, selecione uma imagem válida.');
                    input.value = '';
                    return;
                }
                
                const reader = new FileReader();
                reader.onload = function(e) {
                    openCropperModal(e.target.result);
                };
                reader.readAsDataURL(file);
            }
        }
        
        function openCropperModal(imageSrc) {
            const modal = document.getElementById('photoCropperModal');
            const cropperImage = document.getElementById('cropperImage');
            
            cropperImage.src = imageSrc;
            modal.classList.remove('hidden');
            
            // Destroy previous cropper if exists
            if (cropper) {
                cropper.destroy();
            }
            
            // Initialize Cropper.js
            setTimeout(() => {
                cropper = new Cropper(cropperImage, {
                    aspectRatio: 1,
                    viewMode: 2,
                    dragMode: 'move',
                    autoCropArea: 0.9,
                    restore: false,
                    guides: true,
                    center: true,
                    highlight: false,
                    cropBoxMovable: true,
                    cropBoxResizable: true,
                    toggleDragModeOnDblclick: false,
                    minContainerWidth: 280,
                    minContainerHeight: 280,
                });
            }, 100);
        }
        
        function closeCropperModal() {
            const modal = document.getElementById('photoCropperModal');
            modal.classList.add('hidden');
            
            if (cropper) {
                cropper.destroy();
                cropper = null;
            }
        }
        
        function rotateCropperLeft() {
            if (cropper) cropper.rotate(-90);
        }
        
        function rotateCropperRight() {
            if (cropper) cropper.rotate(90);
        }
        
        function zoomCropperIn() {
            if (cropper) cropper.zoom(0.1);
        }
        
        function zoomCropperOut() {
            if (cropper) cropper.zoom(-0.1);
        }
        
        function applyCrop() {
            if (!cropper) return;
            
            // Get cropped canvas
            const canvas = cropper.getCroppedCanvas({
                width: 400,
                height: 400,
                imageSmoothingEnabled: true,
                imageSmoothingQuality: 'high',
            });
            
            // Convert to data URL
            const dataURL = canvas.toDataURL('image/jpeg', 0.9);
            
            // Update preview
            const preview = document.getElementById('preview-photo');
            const placeholder = document.getElementById('preview-photo-placeholder');
            
            preview.src = dataURL;
            preview.classList.remove('hidden');
            if (placeholder) placeholder.classList.add('hidden');
            
            // Show success indicator
            const status = document.getElementById('photo-status');
            if (status) status.style.display = 'flex';
            
            // Store in hidden field
            document.getElementById('cropped_photo_data').value = dataURL;
            
            // Close modal
            closeCropperModal();
        }
        
        // ===== Camera Capture System =====
        function openCameraCapture() {
            const modal = document.getElementById('cameraCaptureModal');
            const video = document.getElementById('cameraVideo');
            
            modal.classList.remove('hidden');
            
            // Request camera access
            navigator.mediaDevices.getUserMedia({ 
                video: { 
                    facingMode: 'user',
                    width: { ideal: 640 },
                    height: { ideal: 480 }
                } 
            })
            .then(stream => {
                cameraStream = stream;
                video.srcObject = stream;
            })
            .catch(err => {
                console.error('Camera error:', err);
                alert('Não foi possível acessar a câmera. Verifique as permissões.');
                closeCameraModal();
            });
        }
        
        function closeCameraModal() {
            const modal = document.getElementById('cameraCaptureModal');
            modal.classList.add('hidden');
            
            // Stop camera stream
            if (cameraStream) {
                cameraStream.getTracks().forEach(track => track.stop());
                cameraStream = null;
            }
        }
        
        function capturePhoto() {
            const video = document.getElementById('cameraVideo');
            const canvas = document.getElementById('cameraCanvas');
            
            // Set canvas size to video size
            canvas.width = video.videoWidth;
            canvas.height = video.videoHeight;
            
            // Draw video frame to canvas
            const ctx = canvas.getContext('2d');
            ctx.drawImage(video, 0, 0);
            
            // Get image data
            const imageData = canvas.toDataURL('image/jpeg', 0.9);
            
            // Close camera modal
            closeCameraModal();
            
            // Open cropper with captured image
            openCropperModal(imageData);
        }
        
        // ===== Modal functions =====
        function openEditProfileModal() {
            document.getElementById('editProfileModal').classList.remove('hidden');
            document.body.style.overflow = 'hidden';
            // Initialize to first tab
            switchProfileTab('photo');
            // Initialize profile fields based on category
            toggleProfileFields();
        }
        
        function closeEditProfileModal() {
            document.getElementById('editProfileModal').classList.add('hidden');
            document.body.style.overflow = '';
            // Reset cropped photo data
            document.getElementById('cropped_photo_data').value = '';
            // Reset loading state if needed
            resetProfileSaveButton();
        }
        
        // Profile form submit handler with loading state
        document.addEventListener('DOMContentLoaded', function() {
            const profileForm = document.querySelector('form[action*="member/profile/update"]');
            if (profileForm) {
                profileForm.addEventListener('submit', function(e) {
                    const saveBtn = document.getElementById('saveProfileBtn');
                    const saveIcon = document.getElementById('saveProfileIcon');
                    const saveSpinner = document.getElementById('saveProfileSpinner');
                    const saveText = document.getElementById('saveProfileText');
                    const cancelBtn = document.getElementById('cancelProfileBtn');
                    
                    if (saveBtn && saveIcon && saveSpinner && saveText) {
                        // Show loading state
                        saveBtn.disabled = true;
                        saveBtn.classList.add('opacity-75', 'cursor-not-allowed');
                        saveIcon.classList.add('hidden');
                        saveSpinner.classList.remove('hidden');
                        saveText.textContent = 'Salvando...';
                        
                        // Disable cancel button
                        if (cancelBtn) {
                            cancelBtn.disabled = true;
                            cancelBtn.classList.add('opacity-50', 'cursor-not-allowed');
                        }
                    }
                });
            }
        });
        
        function resetProfileSaveButton() {
            const saveBtn = document.getElementById('saveProfileBtn');
            const saveIcon = document.getElementById('saveProfileIcon');
            const saveSpinner = document.getElementById('saveProfileSpinner');
            const saveText = document.getElementById('saveProfileText');
            const cancelBtn = document.getElementById('cancelProfileBtn');
            
            if (saveBtn && saveIcon && saveSpinner && saveText) {
                saveBtn.disabled = false;
                saveBtn.classList.remove('opacity-75', 'cursor-not-allowed');
                saveIcon.classList.remove('hidden');
                saveSpinner.classList.add('hidden');
                saveText.textContent = 'Salvar';
            }
            
            if (cancelBtn) {
                cancelBtn.disabled = false;
                cancelBtn.classList.remove('opacity-50', 'cursor-not-allowed');
            }
        }
        // Messages System
        let currentConversationId = null;
        let currentUserId = <?= $_SESSION['user_id'] ?? 0 ?>;

        function openMessagesModal() {
            const modal = document.getElementById('messagesModal');
            if (!modal) return;
            modal.style.display = 'block';
            modal.classList.remove('hidden');
            document.body.style.overflow = 'hidden';
            loadMessagesList();
        }

        function closeMessagesModal() {
            const modal = document.getElementById('messagesModal');
            modal.style.display = '';
            modal.classList.add('hidden');
            document.body.style.overflow = '';
            currentConversationId = null;
        }

        function loadMessagesList() {
            const listContainer = document.getElementById('messages-list');
            listContainer.innerHTML = '<div class="text-center py-8 text-gray-400"><i class="fas fa-spinner fa-spin text-2xl"></i><p class="mt-2 text-sm">Carregando...</p></div>';
            
            fetch('<?= url("member/messages/list") ?>')
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        renderMessagesList(data.messages, data.userId);
                    } else {
                        listContainer.innerHTML = '<p class="text-center text-red-500 py-4">' + data.message + '</p>';
                    }
                })
                .catch(err => {
                    listContainer.innerHTML = '<p class="text-center text-red-500 py-4">Erro ao carregar mensagens</p>';
                });
        }

        function renderMessagesList(messages, userId) {
            const listContainer = document.getElementById('messages-list');
            
            if (!messages || messages.length === 0) {
                listContainer.innerHTML = '<p class="text-center text-gray-500 text-sm py-8">Nenhuma mensagem ainda.<br>Clique em "Nova Mensagem" para começar.</p>';
                return;
            }
            
            let html = '';
            messages.forEach(msg => {
                const isUnread = msg.unread_count > 0;
                const isSender = msg.sender_id == userId;
                const displayName = isSender ? 'Administrador' : msg.sender_name;
                const date = new Date(msg.created_at);
                const dateStr = date.toLocaleDateString('pt-BR', {day: '2-digit', month: '2-digit'});
                
                html += `
                    <div onclick="openConversation(${msg.conversation_id || msg.id})" 
                         class="bg-white p-3 rounded-lg shadow-sm cursor-pointer hover:bg-blue-50 transition border ${isUnread ? 'border-l-4 border-l-blue-500' : 'border-gray-100'}">
                        <div class="flex justify-between items-start mb-1">
                            <span class="font-bold text-gray-900 text-sm truncate">${displayName}</span>
                            <span class="text-xs text-gray-500">${dateStr}</span>
                        </div>
                        <p class="text-sm text-gray-800 font-medium truncate">${msg.subject}</p>
                        <p class="text-xs text-gray-500 truncate">${msg.body.substring(0, 50)}...</p>
                    </div>
                `;
            });
            
            listContainer.innerHTML = html;
        }

        function openConversation(conversationId) {
            currentConversationId = conversationId;
            const contentArea = document.getElementById('message-content-area');
            const emptyState = document.getElementById('empty-state');
            const detailContent = document.getElementById('message-detail-content');
            
            // On mobile, hide sidebar and show content
            if (window.innerWidth < 768) {
                document.getElementById('messages-sidebar').classList.add('hidden');
                contentArea.classList.remove('hidden');
                contentArea.classList.add('flex');
            }
            
            emptyState.classList.add('hidden');
            detailContent.classList.remove('hidden');
            detailContent.classList.add('flex');
            detailContent.innerHTML = '<div class="flex-1 flex items-center justify-center"><i class="fas fa-spinner fa-spin text-2xl text-gray-400"></i></div>';
            
            fetch('<?= url("member/messages/conversation") ?>/' + conversationId)
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        renderConversation(data.messages);
                    }
                });
        }

        function renderConversation(messages) {
            const detailContent = document.getElementById('message-detail-content');
            const subject = messages[0]?.subject || 'Conversa';
            
            let messagesHtml = '';
            messages.forEach(msg => {
                const isMe = msg.sender_id == currentUserId;
                const date = new Date(msg.created_at);
                const dateStr = date.toLocaleDateString('pt-BR') + ' ' + date.toLocaleTimeString('pt-BR', {hour: '2-digit', minute: '2-digit'});
                
                // Check for attachment (might be 'attachment' or 'attachment_path')
                const attachmentUrl = msg.attachment || msg.attachment_path;
                let attachmentHtml = '';
                if (attachmentUrl) {
                    const ext = attachmentUrl.split('.').pop().toLowerCase();
                    const isImage = ['jpg', 'jpeg', 'png', 'gif', 'webp'].includes(ext);
                    // Build proper URL - add public/ prefix if not already there
                    let fullUrl = attachmentUrl;
                    if (!attachmentUrl.startsWith('http') && !attachmentUrl.startsWith('/')) {
                        fullUrl = '<?= BASE_URL ?>/public/' + attachmentUrl;
                    } else if (attachmentUrl.startsWith('/')) {
                        fullUrl = '<?= BASE_URL ?>' + attachmentUrl;
                    }
                    if (isImage) {
                        attachmentHtml = `<a href="${fullUrl}" target="_blank" class="block mt-2"><img src="${fullUrl}" class="max-w-[200px] rounded-lg border" alt="Anexo"></a>`;
                    } else {
                        attachmentHtml = `<a href="${fullUrl}" target="_blank" download class="flex items-center mt-2 text-xs ${isMe ? 'text-blue-200' : 'text-blue-600'} hover:underline"><i class="fas fa-paperclip mr-1"></i>Baixar Anexo</a>`;
                    }
                }
                
                messagesHtml += `
                    <div class="flex ${isMe ? 'justify-end' : 'justify-start'} mb-3">
                        <div class="max-w-[80%] ${isMe ? 'bg-blue-600 text-white' : 'bg-gray-100 text-gray-800'} rounded-2xl px-4 py-3 shadow-sm">
                            <p class="text-xs ${isMe ? 'text-blue-200' : 'text-gray-500'} mb-1">${msg.sender_name} • ${dateStr}</p>
                            <p class="text-sm whitespace-pre-wrap">${msg.body}</p>
                            ${attachmentHtml}
                        </div>
                    </div>
                `;
            });
            
            detailContent.innerHTML = `
                <div class="p-4 border-b border-gray-200 flex items-center justify-between flex-shrink-0">
                    <div class="flex items-center">
                        <button onclick="backToList()" class="md:hidden mr-3 text-gray-500 hover:text-gray-700">
                            <i class="fas fa-arrow-left"></i>
                        </button>
                        <h4 class="font-bold text-gray-800 truncate">${subject.replace(/^(Re: )+/, '')}</h4>
                    </div>
                </div>
                <div id="conversation-messages" class="flex-1 overflow-y-auto p-4">
                    ${messagesHtml}
                </div>
                <div class="p-4 border-t border-gray-200 flex-shrink-0">
                    <form onsubmit="sendReply(event)" class="space-y-2">
                        <div class="flex gap-2">
                            <input type="text" id="reply-input" placeholder="Digite sua resposta..." 
                                   class="flex-1 px-4 py-2 border border-gray-300 rounded-full focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
                            <label class="px-3 py-2 bg-gray-100 text-gray-600 rounded-full hover:bg-gray-200 transition cursor-pointer" title="Anexar arquivo">
                                <i class="fas fa-paperclip"></i>
                                <input type="file" id="reply-attachment" class="hidden" accept=".jpg,.jpeg,.png,.gif,.pdf,.doc,.docx,.xls,.xlsx,.txt,.zip">
                            </label>
                            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-full hover:bg-blue-700 transition">
                                <i class="fas fa-paper-plane"></i>
                            </button>
                        </div>
                        <div id="attachment-preview" class="hidden text-xs text-gray-500 pl-4"></div>
                    </form>
                </div>
            `;
            
            // Attachment preview
            document.getElementById('reply-attachment').addEventListener('change', function() {
                const preview = document.getElementById('attachment-preview');
                if (this.files[0]) {
                    preview.innerHTML = '<i class="fas fa-paperclip mr-1"></i>' + this.files[0].name;
                    preview.classList.remove('hidden');
                } else {
                    preview.classList.add('hidden');
                }
            });
            
            // Scroll to bottom
            const messagesContainer = document.getElementById('conversation-messages');
            messagesContainer.scrollTop = messagesContainer.scrollHeight;
        }

        function sendReply(event) {
            event.preventDefault();
            const input = document.getElementById('reply-input');
            const attachmentInput = document.getElementById('reply-attachment');
            const message = input.value.trim();
            
            if (!message || !currentConversationId) return;
            
            input.disabled = true;
            
            const formData = new FormData();
            formData.append('message', message);
            
            if (attachmentInput && attachmentInput.files[0]) {
                formData.append('attachment', attachmentInput.files[0]);
            }
            
            fetch('<?= url("member/messages/reply-ajax") ?>/' + currentConversationId, {
                method: 'POST',
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    input.value = '';
                    if (attachmentInput) attachmentInput.value = '';
                    document.getElementById('attachment-preview').classList.add('hidden');
                    
                    // Add new message to conversation
                    const messagesContainer = document.getElementById('conversation-messages');
                    const msg = data.message;
                    const date = new Date(msg.created_at);
                    const dateStr = date.toLocaleDateString('pt-BR') + ' ' + date.toLocaleTimeString('pt-BR', {hour: '2-digit', minute: '2-digit'});
                    
                    // Check for attachment (might be 'attachment' or 'attachment_path')
                    const attachmentUrl = msg.attachment || msg.attachment_path;
                    let attachmentHtml = '';
                    if (attachmentUrl) {
                        const ext = attachmentUrl.split('.').pop().toLowerCase();
                        const isImage = ['jpg', 'jpeg', 'png', 'gif', 'webp'].includes(ext);
                        let fullUrl = attachmentUrl;
                        if (!attachmentUrl.startsWith('http') && !attachmentUrl.startsWith('/')) {
                            fullUrl = '<?= BASE_URL ?>/public/' + attachmentUrl;
                        } else if (attachmentUrl.startsWith('/')) {
                            fullUrl = '<?= BASE_URL ?>' + attachmentUrl;
                        }
                        if (isImage) {
                            attachmentHtml = `<a href="${fullUrl}" target="_blank" class="block mt-2"><img src="${fullUrl}" class="max-w-[200px] rounded-lg border" alt="Anexo"></a>`;
                        } else {
                            attachmentHtml = `<a href="${fullUrl}" target="_blank" download class="flex items-center mt-2 text-xs text-blue-200 hover:underline"><i class="fas fa-paperclip mr-1"></i>Baixar Anexo</a>`;
                        }
                    }
                    
                    messagesContainer.innerHTML += `
                        <div class="flex justify-end mb-3">
                            <div class="max-w-[80%] bg-blue-600 text-white rounded-2xl px-4 py-3 shadow-sm">
                                <p class="text-xs text-blue-200 mb-1">${msg.sender_name} • ${dateStr}</p>
                                <p class="text-sm whitespace-pre-wrap">${msg.body}</p>
                                ${attachmentHtml}
                            </div>
                        </div>
                    `;
                    messagesContainer.scrollTop = messagesContainer.scrollHeight;
                    loadMessagesList(); // Refresh list
                } else {
                    alert(data.message);
                }
                input.disabled = false;
            })
            .catch(() => {
                alert('Erro ao enviar mensagem');
                input.disabled = false;
            });
        }

        function backToList() {
            document.getElementById('messages-sidebar').classList.remove('hidden');
            document.getElementById('message-content-area').classList.add('hidden');
            document.getElementById('message-detail-content').classList.add('hidden');
            document.getElementById('empty-state').classList.remove('hidden');
        }

        function showComposeForm() {
            const contentArea = document.getElementById('message-content-area');
            const emptyState = document.getElementById('empty-state');
            const detailContent = document.getElementById('message-detail-content');
            
            // On mobile, hide sidebar
            if (window.innerWidth < 768) {
                document.getElementById('messages-sidebar').classList.add('hidden');
                contentArea.classList.remove('hidden');
                contentArea.classList.add('flex');
            }
            
            emptyState.classList.add('hidden');
            detailContent.classList.remove('hidden');
            detailContent.classList.add('flex');
            
            detailContent.innerHTML = `
                <div class="p-4 border-b border-gray-200 flex items-center flex-shrink-0">
                    <button onclick="backToList()" class="md:hidden mr-3 text-gray-500 hover:text-gray-700">
                        <i class="fas fa-arrow-left"></i>
                    </button>
                    <h4 class="font-bold text-gray-800"><i class="fas fa-pen-nib text-blue-600 mr-2"></i>Nova Mensagem</h4>
                </div>
                <form onsubmit="sendNewMessage(event)" class="flex-1 flex flex-col p-4">
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Assunto</label>
                        <input type="text" id="new-msg-subject" required placeholder="Digite o assunto..." 
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
                    </div>
                    <div class="mb-4 flex-1 flex flex-col">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Mensagem para o Administrador</label>
                        <textarea id="new-msg-body" required placeholder="Escreva sua mensagem aqui..." 
                                  class="w-full flex-1 px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none resize-none min-h-[150px]"></textarea>
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Anexo (opcional)</label>
                        <input type="file" id="new-msg-attachment" accept=".jpg,.jpeg,.png,.gif,.pdf,.doc,.docx,.xls,.xlsx,.txt,.zip"
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                        <p class="text-xs text-gray-500 mt-1">Máx: 10MB. Formatos: jpg, png, pdf, doc, xls, txt, zip</p>
                    </div>
                    <div class="flex justify-end gap-2">
                        <button type="button" onclick="backToList()" class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50">
                            Cancelar
                        </button>
                        <button type="submit" id="send-btn" class="px-6 py-2 bg-blue-600 text-white rounded-lg font-bold hover:bg-blue-700 transition shadow-md flex items-center">
                            <i class="fas fa-paper-plane mr-2"></i> Enviar
                        </button>
                    </div>
                </form>
            `;
        }

        function sendNewMessage(event) {
            event.preventDefault();
            const subject = document.getElementById('new-msg-subject').value.trim();
            const message = document.getElementById('new-msg-body').value.trim();
            const attachmentInput = document.getElementById('new-msg-attachment');
            const sendBtn = document.getElementById('send-btn');
            
            if (!subject || !message) return;
            
            sendBtn.disabled = true;
            sendBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Enviando...';
            
            const formData = new FormData();
            formData.append('subject', subject);
            formData.append('message', message);
            
            if (attachmentInput && attachmentInput.files[0]) {
                formData.append('attachment', attachmentInput.files[0]);
            }
            
            fetch('<?= url("member/messages/send") ?>', {
                method: 'POST',
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    alert('Mensagem enviada com sucesso!');
                    loadMessagesList();
                    backToList();
                } else {
                    alert(data.message);
                }
                sendBtn.disabled = false;
                sendBtn.innerHTML = '<i class="fas fa-paper-plane mr-2"></i> Enviar';
            })
            .catch(() => {
                alert('Erro ao enviar mensagem');
                sendBtn.disabled = false;
                sendBtn.innerHTML = '<i class="fas fa-paper-plane mr-2"></i> Enviar';
            });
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
                document.getElementById('payment-amount-input').value = amount;
            }
        });

        // Print Card (PDF)
        function downloadPDF() {
            const cardInner = document.querySelector('.card-inner');
            if (!cardInner) {
                alert('Erro: Cartão não encontrado');
                return;
            }

            // Show loading
            const loadingOverlay = document.createElement('div');
            loadingOverlay.id = 'print-loading';
            loadingOverlay.innerHTML = `
                <div style="position:fixed;inset:0;background:rgba(0,0,0,0.7);z-index:99999;display:flex;align-items:center;justify-content:center;">
                    <div style="background:white;padding:32px 48px;border-radius:16px;text-align:center;box-shadow:0 10px 40px rgba(0,0,0,0.3);">
                        <div style="width:48px;height:48px;border:4px solid #dc2626;border-top-color:transparent;border-radius:50%;animation:spin 1s linear infinite;margin:0 auto 16px;"></div>
                        <p style="color:#374151;font-weight:600;font-size:16px;margin:0;">A preparar impressão...</p>
                        <p style="color:#9ca3af;font-size:13px;margin-top:4px;">Por favor aguarde</p>
                    </div>
                </div>
                <style>@keyframes spin{to{transform:rotate(360deg)}}</style>
            `;
            document.body.appendChild(loadingOverlay);

            try {
                // Clone faces
                const frontSelector = cardInner.querySelector('.absolute:not(.rotate-y-180)');
                const backSelector = cardInner.querySelector('.rotate-y-180');
                
                if (!frontSelector || !backSelector) {
                    throw new Error('Faces do cartão não encontradas');
                }
                
                const frontFace = frontSelector.cloneNode(true);
                const backFace = backSelector.cloneNode(true);

                // Create print window
                const printWindow = window.open('', '_blank', 'width=800,height=600');
                
                if (!printWindow) {
                    throw new Error('Popup bloqueado. Permita popups para imprimir.');
                }
                
                printWindow.document.write(`
                    <html>
                    <head>
                        <title>Cartão de Sócio - 1º de Agosto</title>
                        <link rel="preconnect" href="https://fonts.googleapis.com">
                        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Outfit:wght@400;700;900&family=Great+Vibes&display=swap" rel="stylesheet">
                        <script src="https://cdn.tailwindcss.com"><\/script>
                        <style>
                            * { box-sizing: border-box; }
                            body {
                                margin: 0;
                                padding: 20px;
                                display: flex;
                                flex-direction: column;
                                align-items: center;
                                background: white;
                                -webkit-print-color-adjust: exact !important;
                                print-color-adjust: exact !important;
                                font-family: 'Inter', -apple-system, sans-serif;
                            }
                            .font-signature { font-family: 'Great Vibes', cursive !important; }
                            .font-outfit { font-family: 'Outfit', sans-serif !important; }
                            .text-gold-metallic {
                                color: #FFD700 !important;
                                text-shadow: 0 2px 4px rgba(0,0,0,0.5);
                            }
                            .card-face {
                                width: 85.6mm;
                                height: 53.98mm;
                                position: relative;
                                margin-bottom: 20px;
                                border-radius: 12px;
                                overflow: hidden;
                                transform: none !important;
                            }
                            @media print {
                                @page { margin: 10mm; size: auto; }
                                body { margin: 0; padding: 10px; }
                            }
                        </style>
                    </head>
                    <body>
                        <h2 style="font-size:14px;color:#666;margin-bottom:20px;">Cartão de Sócio - 1º de Agosto</h2>
                        <div id="front-container" class="card-face"></div>
                        <p style="font-size:11px;color:#999;margin:10px 0;">Frente</p>
                        <div id="back-container" class="card-face"></div>
                        <p style="font-size:11px;color:#999;margin:10px 0 20px;">Verso</p>
                        <button onclick="window.print()" style="background:#dc2626;color:white;border:none;padding:12px 32px;border-radius:8px;font-weight:600;cursor:pointer;font-size:14px;">
                            🖨️ Imprimir Cartão
                        </button>
                        <p style="font-size:11px;color:#999;margin-top:16px;">Ou use Ctrl+P / Cmd+P</p>
                    </body>
                    </html>
                `);

                // Clean up styles for print
                [frontFace, backFace].forEach(face => {
                    face.style.position = 'relative';
                    face.style.top = '0';
                    face.style.left = '0';
                    face.style.width = '100%';
                    face.style.height = '100%';
                    face.style.transform = 'none';
                    face.classList.remove('absolute', 'backface-hidden', 'rotate-y-180', 'shadow-inner', 'shadow-2xl');
                });

                // Inject content
                const doc = printWindow.document;
                doc.getElementById('front-container').appendChild(frontFace);
                doc.getElementById('back-container').appendChild(backFace);
                
                printWindow.document.close();
                
                // Remove loading after popup is ready
                setTimeout(() => {
                    document.getElementById('print-loading')?.remove();
                }, 500);
                
            } catch (error) {
                document.getElementById('print-loading')?.remove();
                alert('Erro ao preparar impressão: ' + error.message);
                console.error('Print error:', error);
            }
        }

        // Pay specific
        function paySpecific(month, amount) {
            console.log('paySpecific called with:', month, amount);
            
            const selectEl = document.getElementById('payment-month');
            if (!selectEl) {
                console.error('payment-month select not found!');
                return;
            }
            
            // Find and select the matching option
            for (let i = 0; i < selectEl.options.length; i++) {
                if (selectEl.options[i].value === month) {
                    selectEl.selectedIndex = i;
                    console.log('Selected option:', i);
                    break;
                }
            }
            
            const amountDisplay = document.getElementById('payment-amount');
            const amountInput = document.getElementById('payment-amount-input');
            
            if (amountDisplay) {
                amountDisplay.textContent = parseFloat(amount).toLocaleString('pt-AO', {minimumFractionDigits: 2, maximumFractionDigits: 2}) + ' Kz';
            }
            if (amountInput) {
                amountInput.value = amount;
            }
            
            openPaymentModal();
        }

        // Submit payment function
        function submitPayment() {
            const month = document.getElementById('payment-month').value;
            const amount = document.getElementById('payment-amount-input').value;
            const paymentMethod = document.querySelector('select[name="payment_method"]').value;
            
            if (!month) {
                alert('Por favor selecione o mês');
                return;
            }
            
            // Show loading state
            const submitBtn = event.target;
            const originalText = submitBtn.innerHTML;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Processando...';
            submitBtn.disabled = true;
            
            // Create and submit a form programmatically
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = '<?= url('member/pay') ?>';
            
            const monthInput = document.createElement('input');
            monthInput.type = 'hidden';
            monthInput.name = 'month';
            monthInput.value = month;
            form.appendChild(monthInput);
            
            const amountInput = document.createElement('input');
            amountInput.type = 'hidden';
            amountInput.name = 'amount';
            amountInput.value = amount;
            form.appendChild(amountInput);
            
            const methodInput = document.createElement('input');
            methodInput.type = 'hidden';
            methodInput.name = 'payment_method';
            methodInput.value = paymentMethod;
            form.appendChild(methodInput);
            
            document.body.appendChild(form);
            console.log('Submitting payment form to:', form.action);
            form.submit();
            
            // Reset button state after a delay (in case submission fails)
            setTimeout(() => {
                submitBtn.innerHTML = originalText;
                submitBtn.disabled = false;
            }, 5000);
        }

        // Angola Provinces and Municipalities Data
        const angolaData = {
            "Bengo": ["Ambriz", "Bula Atumba", "Dande", "Dembos", "Nambuangongo", "Pango Aluquém"],
            "Benguela": ["Baía Farta", "Balombo", "Benguela", "Bocoio", "Caimbambo", "Catumbela", "Chongoroi", "Cubal", "Ganda", "Lobito"],
            "Bié": ["Andulo", "Camacupa", "Catabola", "Chinguar", "Chitembo", "Cuemba", "Cunhinga", "Cuito", "Nharea"],
            "Cabinda": ["Belize", "Buco-Zau", "Cabinda", "Cacongo"],
            "Cuando Cubango": ["Calai", "Cuangar", "Cuchi", "Cuito Cuanavale", "Dirico", "Mavinga", "Menongue", "Nancova", "Rivungo"],
            "Cuanza Norte": ["Ambaca", "Banga", "Bolongongo", "Cambambe", "Cazengo", "Golungo Alto", "Gonguembo", "Lucala", "Quiculungo", "Samba Caju"],
            "Cuanza Sul": ["Amboim", "Cassongue", "Cela", "Conda", "Ebo", "Libolo", "Mussende", "Porto Amboim", "Quibala", "Quilenda", "Seles", "Sumbe"],
            "Cunene": ["Cahama", "Cuanhama", "Curoca", "Cuvelai", "Namacunde", "Ombadja"],
            "Huambo": ["Bailundo", "Caála", "Catchiungo", "Chinjenje", "Ecunha", "Huambo", "Londuimbali", "Longonjo", "Mungo", "Tchicala-Tcholohanga", "Tchindjenje", "Ucuma"],
            "Huíla": ["Caconda", "Cacula", "Caluquembe", "Chiange", "Chibia", "Chicomba", "Chipindo", "Cuvango", "Humpata", "Jamba", "Lubango", "Matala", "Quilengues", "Quipungo"],
            "Luanda": ["Belas", "Cacuaco", "Cazenga", "Ícolo e Bengo", "Luanda", "Quiçama", "Talatona", "Viana", "Kilamba Kiaxi"],
            "Lunda Norte": ["Cambulo", "Capenda-Camulemba", "Caungula", "Chitato", "Cuango", "Cuilo", "Lóvua", "Lubalo", "Lucapa", "Xá-Muteba"],
            "Lunda Sul": ["Cacolo", "Dala", "Muconda", "Saurimo"],
            "Malanje": ["Cacuso", "Calandula", "Cambundi-Catembo", "Cangandala", "Caombo", "Cuaba Nzogo", "Cunda-Dia-Baze", "Luquembo", "Malanje", "Marimba", "Massango", "Mucari", "Quela", "Quirima"],
            "Moxico": ["Alto Zambeze", "Bundas", "Camanongue", "Léua", "Luacano", "Luau", "Luchazes", "Lumeje", "Moxico"],
            "Namibe": ["Bibala", "Camacuio", "Moçâmedes", "Tômbua", "Virei"],
            "Uíge": ["Alto Cauale", "Ambuíla", "Bembe", "Buengas", "Bungo", "Cangola", "Damba", "Macocola", "Milunga", "Mucaba", "Negage", "Puri", "Quimbele", "Quitexe", "Songo", "Uíge", "Zombo"],
            "Zaire": ["Cuimba", "M'Banza Kongo", "Noqui", "N'Zeto", "Soyo", "Tomboco"]
        };

        // Municipalities update
        function updateMunicipalities(selectedMunicipality = null) {
            const provinceSelect = document.getElementById('province');
            const municipalitySelect = document.getElementById('municipality');
            const selectedProvince = provinceSelect.value;
            
            municipalitySelect.innerHTML = '<option value="">Selecione o Município</option>';

            if (selectedProvince && angolaData[selectedProvince]) {
                municipalitySelect.disabled = false;
                angolaData[selectedProvince].forEach(municipality => {
                    const option = document.createElement('option');
                    option.value = municipality;
                    option.textContent = municipality;
                    if (selectedMunicipality && municipality === selectedMunicipality) {
                        option.selected = true;
                    }
                    municipalitySelect.appendChild(option);
                });
            } else {
                municipalitySelect.disabled = true;
                municipalitySelect.innerHTML = '<option value="">Selecione a Província Primeiro</option>';
            }
        }

        // Initialize Provinces and Municipalities
        document.addEventListener('DOMContentLoaded', function() {
            const provinceSelect = document.getElementById('province');
            const userProvince = "<?= $member['province'] ?? '' ?>";
            const userMunicipality = "<?= $member['municipality'] ?? '' ?>";

            // Populate Provinces
            for (const province in angolaData) {
                const option = document.createElement('option');
                option.value = province;
                option.textContent = province;
                if (province === userProvince) {
                    option.selected = true;
                }
                provinceSelect.appendChild(option);
            }

            // Trigger municipality update if province is selected
            if (userProvince) {
                updateMunicipalities(userMunicipality);
            }
            
            // Initial toggle check
            toggleProfileFields();
        });

        function toggleProfileFields() {
            const categorySelect = document.getElementById('edit-category');
            if (!categorySelect) return;
            
            const category = categorySelect.value;
            
            const biWrapper = document.getElementById('edit-bi-wrapper');
            const militaryWrapper = document.getElementById('edit-military-wrapper');
            
            const biInput = document.getElementById('edit-bi');
            const nipInput = document.getElementById('edit-nip');
            const rankInput = document.getElementById('edit-rank');
            const unitInput = document.getElementById('edit-unit');

            // Reset visibility
            if (biWrapper) biWrapper.classList.add('hidden');
            if (militaryWrapper) militaryWrapper.classList.add('hidden');

            if (category === 'Civil') {
                if (biWrapper) biWrapper.classList.remove('hidden');
                if (biInput) biInput.setAttribute('required', 'required');
                
                if (nipInput) nipInput.removeAttribute('required');
                if (rankInput) rankInput.removeAttribute('required');
                if (unitInput) unitInput.removeAttribute('required');
            } else if (category && category !== '') {
                // Military
                if (militaryWrapper) militaryWrapper.classList.remove('hidden');
                
                if (biInput) biInput.removeAttribute('required');
                
                if (nipInput) nipInput.setAttribute('required', 'required');
                if (rankInput) rankInput.setAttribute('required', 'required');
                if (unitInput) unitInput.setAttribute('required', 'required');
            } else {
                // None selected
                if (biInput) biInput.removeAttribute('required');
                if (nipInput) nipInput.removeAttribute('required');
                if (rankInput) rankInput.removeAttribute('required');
                if (unitInput) unitInput.removeAttribute('required');
            }
        }
        
        // ===== Auto-open message from notification link =====
        (function checkOpenMessageFromUrl() {
            const urlParams = new URLSearchParams(window.location.search);
            const openMessageId = urlParams.get('openMessage');
            
            if (openMessageId) {
                // Open messages modal first
                setTimeout(() => {
                    openMessagesModal();
                    
                    // Then open the specific conversation
                    setTimeout(() => {
                        openConversation(openMessageId);
                    }, 500);
                }, 300);
                
                // Clean URL to remove the parameter
                if (window.history.replaceState) {
                    const cleanUrl = window.location.pathname;
                    window.history.replaceState({}, document.title, cleanUrl);
                }
            }
        })();
        
        // ========================================
        // REAL-TIME NOTIFICATION POLLING FOR MEMBER
        // ========================================
        let memberNotificationPolling = null;

        function startMemberNotificationPolling() {
            // Poll immediately
            checkMemberNotifications();
            
            // Poll every 30 seconds
            memberNotificationPolling = setInterval(checkMemberNotifications, 30000);
        }

        function checkMemberNotifications() {
            fetch('<?= url("member/notifications/count") ?>')
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        // Update notification badges in sidebar
                        updateNotificationBadges(data);
                    }
                })
                .catch(() => {});
        }

        function updateNotificationBadges(data) {
            // Update notification count badge
            const notifBadges = document.querySelectorAll('.notification-badge');
            notifBadges.forEach(badge => {
                if (data.totalCount > 0) {
                    badge.textContent = data.totalCount;
                    badge.style.display = 'flex';
                    badge.classList.add('animate-pulse');
                    setTimeout(() => badge.classList.remove('animate-pulse'), 2000);
                } else {
                    badge.style.display = 'none';
                }
            });
            
            // Update message count badge
            const msgBadges = document.querySelectorAll('.message-badge');
            msgBadges.forEach(badge => {
                if (data.messageCount > 0) {
                    badge.textContent = data.messageCount;
                    badge.style.display = 'flex';
                } else {
                    badge.style.display = 'none';
                }
            });
        }

        // Start polling on page load
        document.addEventListener('DOMContentLoaded', startMemberNotificationPolling);

        // Pause polling when page hidden
        document.addEventListener('visibilitychange', () => {
            if (document.hidden) {
                if (memberNotificationPolling) {
                    clearInterval(memberNotificationPolling);
                    memberNotificationPolling = null;
                }
            } else {
                if (!memberNotificationPolling) {
                    startMemberNotificationPolling();
                }
            }
        });
    </script>

    <!-- PWA: Service Worker Registration -->
    <script>
        if ('serviceWorker' in navigator) {
            window.addEventListener('load', async () => {
                try {
                    const registration = await navigator.serviceWorker.register('/sw.js', { scope: '/' });
                    console.log('SW registered:', registration.scope);
                } catch (error) {
                    console.log('SW registration failed:', error);
                }
            });
        }

        // Install Prompt
        let deferredPrompt;
        window.addEventListener('beforeinstallprompt', (e) => {
            e.preventDefault();
            deferredPrompt = e;
            const btn = document.createElement('button');
            btn.id = 'pwa-install-btn';
            btn.innerHTML = '<i class="fas fa-download mr-2"></i> Instalar App';
            btn.className = 'fixed bottom-4 right-4 z-50 px-4 py-3 bg-gradient-to-r from-red-600 to-red-700 text-white rounded-xl shadow-lg hover:shadow-xl transition-all font-medium text-sm flex items-center';
            btn.onclick = async () => {
                deferredPrompt.prompt();
                const { outcome } = await deferredPrompt.userChoice;
                deferredPrompt = null;
                btn.remove();
            };
            document.body.appendChild(btn);
        });

        window.addEventListener('appinstalled', () => {
            const btn = document.getElementById('pwa-install-btn');
            if (btn) btn.remove();
        });

        // Offline Indicator
        function updateOnlineStatus() {
            const indicator = document.getElementById('offline-indicator');
            if (!navigator.onLine) {
                if (!indicator) {
                    const div = document.createElement('div');
                    div.id = 'offline-indicator';
                    div.className = 'fixed top-0 left-0 right-0 z-[100] bg-yellow-500 text-white text-center py-2 text-sm font-medium';
                    div.innerHTML = '<i class="fas fa-wifi mr-2"></i> Você está offline. Algumas funcionalidades podem não estar disponíveis.';
                    document.body.prepend(div);
                }
            } else {
                if (indicator) indicator.remove();
            }
        }
        window.addEventListener('online', updateOnlineStatus);
        window.addEventListener('offline', updateOnlineStatus);
        updateOnlineStatus();

        // ============================================
        // REAL-TIME NOTIFICATION POLLING
        // ============================================
        let lastNotificationCheck = Date.now();
        let notificationCount = <?= $data['unreadNotifications'] ?? 0 ?>;

        // Check for new notifications every 30 seconds
        function checkNotifications() {
            if (!navigator.onLine) return;
            
            fetch('<?= url('member/notifications/check') ?>', {
                method: 'GET',
                headers: { 'Accept': 'application/json' }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const newCount = parseInt(data.totalCount || 0);
                    if (newCount > notificationCount) {
                        // Show notification toast
                        showNotificationToast('Você tem ' + (newCount - notificationCount) + ' nova(s) notificação(ões)!');
                        // Update badge if exists
                        updateNotificationBadge(newCount);
                    }
                    notificationCount = newCount;
                }
            })
            .catch(err => console.log('Notification check failed:', err));
        }

        function showNotificationToast(message) {
            const toast = document.createElement('div');
            toast.className = 'fixed bottom-20 right-4 z-[100] bg-red-600 text-white px-6 py-4 rounded-xl shadow-2xl flex items-center gap-3 animate-pulse';
            toast.innerHTML = `
                <i class="fas fa-bell text-xl"></i>
                <div>
                    <p class="font-semibold">${message}</p>
                    <p class="text-sm opacity-90">Clique para ver</p>
                </div>
            `;
            toast.style.cursor = 'pointer';
            toast.onclick = () => {
                window.location.reload();
            };
            document.body.appendChild(toast);
            
            setTimeout(() => {
                toast.style.transition = 'opacity 0.3s';
                toast.style.opacity = '0';
                setTimeout(() => toast.remove(), 300);
            }, 5000);
        }

        function updateNotificationBadge(count) {
            const badges = document.querySelectorAll('.notification-badge');
            badges.forEach(badge => {
                if (count > 0) {
                    badge.textContent = count > 99 ? '99+' : count;
                    badge.classList.remove('hidden');
                } else {
                    badge.classList.add('hidden');
                }
            });
        }

        // Start polling every 30 seconds
        setInterval(checkNotifications, 30000);
        
        // Auto-refresh page every 2 minutes if idle (for real-time updates)
        let lastActivity = Date.now();
        const IDLE_REFRESH_TIMEOUT = 120000; // 2 minutes
        
        document.addEventListener('mousemove', () => lastActivity = Date.now());
        document.addEventListener('keydown', () => lastActivity = Date.now());
        document.addEventListener('click', () => lastActivity = Date.now());
        document.addEventListener('scroll', () => lastActivity = Date.now());
        
        setInterval(() => {
            if (Date.now() - lastActivity > IDLE_REFRESH_TIMEOUT && navigator.onLine) {
                // Only refresh if no modals are open
                const openModals = document.querySelectorAll('.fixed:not(.hidden)');
                let hasOpenModal = false;
                openModals.forEach(m => {
                    if (m.id && m.id.includes('Modal')) hasOpenModal = true;
                });
                if (!hasOpenModal) {
                    window.location.reload();
                }
            }
        }, 30000);
    </script>

</body>
</html>
