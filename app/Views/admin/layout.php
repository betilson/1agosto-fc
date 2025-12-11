<?php 
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Security check: Ensure only admin users can access admin layout
if (!isset($_SESSION['user_id']) || !isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
    // Clear any stale session data and redirect
    if (isset($_SESSION['user_id']) && (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin')) {
        // User is logged in but not as admin - redirect to member dashboard
        header('Location: ' . url('member/dashboard'));
    } else {
        // Not logged in at all
        header('Location: ' . url('login'));
    }
    exit;
}

// Ensure admin session variables are set correctly
$adminName = $_SESSION['user_name'] ?? 'Administrador';
$adminEmail = $_SESSION['user_email'] ?? '';
$adminRole = $_SESSION['user_role'] ?? 'admin';
?>
<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel Administrativo - 1º de Agosto</title>
    
    <!-- PWA Meta Tags -->
    <link rel="manifest" href="<?= url('manifest.json') ?>">
    <meta name="theme-color" content="#dc2626">
    
    <!-- iOS PWA Support -->
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="apple-mobile-web-app-title" content="1º Agosto">
    <link rel="apple-touch-icon" href="<?= url('public/icons/icon-152x152.png') ?>">
    <link rel="apple-touch-icon" sizes="180x180" href="<?= url('public/icons/icon-192x192.png') ?>">
    <link rel="apple-touch-icon" sizes="167x167" href="<?= url('public/icons/icon-152x152.png') ?>">
    <link rel="apple-touch-icon" sizes="152x152" href="<?= url('public/icons/icon-152x152.png') ?>">
    <link rel="apple-touch-icon" sizes="120x120" href="<?= url('public/icons/icon-128x128.png') ?>">
    
    <!-- iOS Splash Screens -->
    <link rel="apple-touch-startup-image" href="<?= url('public/icons/icon-512x512.png') ?>">
    
    <!-- Windows Tile -->
    <meta name="msapplication-TileImage" content="<?= url('public/icons/icon-144x144.png') ?>">
    <meta name="msapplication-TileColor" content="#dc2626">
    
    <!-- Mobile Viewport -->
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="format-detection" content="telephone=no">
    
    <!-- Splash Screen Script (load early) -->
    <script src="/public/js/pwa-splash.js"></script>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: {
                            50: '#fef2f2',
                            100: '#fee2e2',
                            200: '#fecaca',
                            300: '#fca5a5',
                            400: '#f87171',
                            500: '#ef4444',
                            600: '#dc2626',
                            700: '#b91c1c',
                            800: '#991b1b',
                            900: '#7f1d1d',
                        },
                        dark: {
                            800: '#1a1a1a',
                            900: '#0f0f0f',
                            950: '#0a0a0a',
                        }
                    }
                }
            }
        }
    </script>
    <style>
        * {
            box-sizing: border-box;
        }
        
        body { 
            font-family: 'Inter', sans-serif; 
            background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
        }
        
        /* Custom Scrollbar */
        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: rgba(0,0,0,0.05); border-radius: 10px; }
        ::-webkit-scrollbar-thumb { background: linear-gradient(180deg, #dc2626, #991b1b); border-radius: 10px; }
        ::-webkit-scrollbar-thumb:hover { background: linear-gradient(180deg, #b91c1c, #7f1d1d); }
        
        /* ========================================
           SIDEBAR / MENU STYLES
           ======================================== */
        .sidebar-container {
            background: linear-gradient(180deg, #0f0f0f 0%, #1a1a1a 50%, #0f0f0f 100%);
        }
        
        .nav-link {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.9rem 1.25rem;
            border-radius: 0.875rem;
            color: rgba(156, 163, 175, 0.9);
            font-weight: 500;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
        }
        
        .nav-link::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            width: 3px;
            background: transparent;
            border-radius: 0 3px 3px 0;
            transition: all 0.3s ease;
        }
        
        .nav-link:hover {
            background: linear-gradient(90deg, rgba(220, 38, 38, 0.15) 0%, rgba(220, 38, 38, 0.05) 100%);
            color: #fff;
            transform: translateX(4px);
        }
        
        .nav-link:hover::before {
            background: linear-gradient(180deg, #ef4444, #dc2626);
        }
        
        .nav-link.active {
            background: linear-gradient(135deg, #dc2626 0%, #b91c1c 50%, #991b1b 100%);
            color: #fff;
            box-shadow: 0 8px 25px -5px rgba(220, 38, 38, 0.5),
                        0 0 20px -5px rgba(220, 38, 38, 0.3);
            transform: translateX(4px);
        }
        
        .nav-link.active::before {
            background: linear-gradient(180deg, #fca5a5, #f87171);
            width: 4px;
        }
        
        .nav-link i {
            width: 1.25rem;
            text-align: center;
            font-size: 1rem;
            transition: transform 0.3s ease;
        }
        
        .nav-link:hover i {
            transform: scale(1.15);
        }
        
        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.9rem 1.25rem;
            border-radius: 0.875rem;
            color: rgba(156, 163, 175, 0.9);
            font-weight: 500;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        .sidebar-link:hover {
            background: linear-gradient(90deg, rgba(220, 38, 38, 0.15) 0%, rgba(220, 38, 38, 0.05) 100%);
            color: #fff;
        }
        
        .sidebar-link.active {
            background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%);
            color: #fff;
            box-shadow: 0 8px 25px -5px rgba(220, 38, 38, 0.5);
        }
        
        /* ========================================
           CARD STYLES
           ======================================== */
        .admin-card {
            background: #ffffff;
            border-radius: 1.25rem;
            border: 1px solid rgba(226, 232, 240, 0.6);
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05),
                        0 10px 15px -3px rgba(0, 0, 0, 0.05);
            overflow: hidden;
            transition: all 0.3s ease;
        }
        
        .admin-card:hover {
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.08),
                        0 20px 40px -10px rgba(0, 0, 0, 0.05);
        }
        
        .admin-card-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 1.25rem 1.5rem;
            border-bottom: 1px solid rgba(226, 232, 240, 0.8);
            background: linear-gradient(180deg, #fafafa 0%, #ffffff 100%);
        }
        
        .admin-card-body {
            padding: 1.5rem;
        }
        
        /* ========================================
           FORM STYLES - PADRONIZADO
           ======================================== */
        .form-group {
            margin-bottom: 1.5rem;
        }
        
        .form-label {
            display: block;
            font-size: 0.75rem;
            font-weight: 700;
            color: #4b5563;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            margin-bottom: 0.625rem;
        }
        
        .form-input,
        .form-select,
        .form-textarea {
            width: 100%;
            padding: 0.875rem 1.125rem;
            background: linear-gradient(180deg, #f9fafb 0%, #f3f4f6 100%);
            border: 2px solid #e5e7eb;
            border-radius: 0.875rem;
            color: #1f2937;
            font-size: 0.9375rem;
            font-weight: 500;
            transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        .form-input::placeholder,
        .form-textarea::placeholder {
            color: #9ca3af;
            font-weight: 400;
        }
        
        .form-input:hover,
        .form-select:hover,
        .form-textarea:hover {
            border-color: #d1d5db;
            background: #ffffff;
        }
        
        .form-input:focus,
        .form-select:focus,
        .form-textarea:focus {
            outline: none;
            background: #ffffff;
            border-color: #dc2626;
            box-shadow: 0 0 0 4px rgba(220, 38, 38, 0.12),
                        0 4px 12px -2px rgba(220, 38, 38, 0.15);
        }
        
        .form-select {
            appearance: none;
            cursor: pointer;
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%23dc2626' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M6 8l4 4 4-4'/%3e%3c/svg%3e");
            background-position: right 1rem center;
            background-repeat: no-repeat;
            background-size: 1.25em 1.25em;
            padding-right: 3rem;
        }
        
        .form-textarea {
            resize: vertical;
            min-height: 140px;
        }
        
        .form-file {
            width: 100%;
            padding: 1rem 1.25rem;
            background: linear-gradient(180deg, #fef2f2 0%, #fff5f5 100%);
            border: 2px dashed #fca5a5;
            border-radius: 0.875rem;
            color: #dc2626;
            font-weight: 500;
            transition: all 0.3s ease;
            cursor: pointer;
        }
        
        .form-file:hover {
            border-color: #dc2626;
            background: linear-gradient(180deg, #fee2e2 0%, #fef2f2 100%);
            transform: translateY(-1px);
        }
        
        .form-checkbox {
            width: 1.375rem;
            height: 1.375rem;
            border-radius: 0.5rem;
            border: 2px solid #d1d5db;
            cursor: pointer;
            accent-color: #dc2626;
            transition: all 0.2s ease;
        }
        
        .form-checkbox:checked {
            background: #dc2626;
            border-color: #dc2626;
        }
        
        .form-helper {
            margin-top: 0.5rem;
            font-size: 0.8125rem;
            color: #6b7280;
        }
        
        .form-error {
            margin-top: 0.5rem;
            font-size: 0.8125rem;
            color: #dc2626;
            font-weight: 500;
        }
        
        /* ========================================
           BUTTON STYLES - PADRONIZADO VERMELHO
           ======================================== */
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            padding: 0.75rem 1.5rem;
            border-radius: 0.875rem;
            font-weight: 600;
            font-size: 0.875rem;
            transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
            cursor: pointer;
            border: none;
            text-decoration: none;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #ef4444 0%, #dc2626 50%, #b91c1c 100%);
            color: #ffffff;
            box-shadow: 0 4px 15px -3px rgba(220, 38, 38, 0.4),
                        0 10px 20px -5px rgba(220, 38, 38, 0.2);
        }
        
        .btn-primary:hover {
            background: linear-gradient(135deg, #dc2626 0%, #b91c1c 50%, #991b1b 100%);
            transform: translateY(-2px);
            box-shadow: 0 8px 25px -5px rgba(220, 38, 38, 0.5),
                        0 15px 30px -8px rgba(220, 38, 38, 0.3);
        }
        
        .btn-primary:active {
            transform: translateY(0);
        }
        
        .btn-secondary {
            background: linear-gradient(180deg, #ffffff 0%, #f9fafb 100%);
            color: #374151;
            border: 2px solid #e5e7eb;
            box-shadow: 0 2px 8px -2px rgba(0, 0, 0, 0.08);
        }
        
        .btn-secondary:hover {
            background: linear-gradient(180deg, #f9fafb 0%, #f3f4f6 100%);
            border-color: #d1d5db;
            transform: translateY(-1px);
        }
        
        .btn-success {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: #ffffff;
            box-shadow: 0 4px 15px -3px rgba(16, 185, 129, 0.4);
        }
        
        .btn-success:hover {
            background: linear-gradient(135deg, #059669 0%, #047857 100%);
            transform: translateY(-2px);
            box-shadow: 0 8px 25px -5px rgba(16, 185, 129, 0.5);
        }
        
        .btn-warning {
            background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
            color: #ffffff;
            box-shadow: 0 4px 15px -3px rgba(245, 158, 11, 0.4);
        }
        
        .btn-warning:hover {
            background: linear-gradient(135deg, #d97706 0%, #b45309 100%);
            transform: translateY(-2px);
        }
        
        .btn-danger {
            background: linear-gradient(135deg, #f87171 0%, #ef4444 50%, #dc2626 100%);
            color: #ffffff;
            box-shadow: 0 4px 15px -3px rgba(239, 68, 68, 0.4);
        }
        
        .btn-danger:hover {
            background: linear-gradient(135deg, #ef4444 0%, #dc2626 50%, #b91c1c 100%);
            transform: translateY(-2px);
            box-shadow: 0 8px 25px -5px rgba(239, 68, 68, 0.5);
        }
        
        .btn-outline {
            background: transparent;
            border: 2px solid #dc2626;
            color: #dc2626;
        }
        
        .btn-outline:hover {
            background: linear-gradient(135deg, #fef2f2 0%, #fee2e2 100%);
            transform: translateY(-1px);
        }
        
        .btn-sm {
            padding: 0.5rem 1rem;
            font-size: 0.8125rem;
            border-radius: 0.75rem;
        }
        
        .btn-lg {
            padding: 1rem 2.25rem;
            font-size: 1rem;
            border-radius: 1rem;
        }
        
        .btn-icon {
            width: 2.5rem;
            height: 2.5rem;
            padding: 0;
            border-radius: 0.75rem;
        }
        
        .btn:disabled {
            opacity: 0.5;
            cursor: not-allowed;
            transform: none !important;
        }
        
        /* ========================================
           TABLE STYLES
           ======================================== */
        .admin-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
        }
        
        .admin-table thead {
            background: linear-gradient(180deg, #f8fafc 0%, #f1f5f9 100%);
        }
        
        .admin-table th {
            padding: 1rem 1.5rem;
            text-align: left;
            font-size: 0.6875rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            color: #64748b;
            border-bottom: 2px solid #e2e8f0;
        }
        
        .admin-table td {
            padding: 1.125rem 1.5rem;
            font-size: 0.9rem;
            color: #475569;
            vertical-align: middle;
            border-bottom: 1px solid #f1f5f9;
        }
        
        .admin-table tbody tr {
            transition: all 0.2s ease;
        }
        
        .admin-table tbody tr:hover {
            background: linear-gradient(90deg, #fef2f2 0%, #ffffff 50%, #ffffff 100%);
        }
        
        /* ========================================
           ACTION BUTTONS - PADRÃO VERMELHO
           ======================================== */
        .action-btn {
            width: 2.25rem;
            height: 2.25rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 0.625rem;
            transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
            border: none;
            cursor: pointer;
        }
        
        /* Visualizar - Vermelho claro */
        .action-btn-view {
            background: linear-gradient(135deg, #fef2f2 0%, #fee2e2 100%);
            color: #dc2626;
            border: 1px solid #fecaca;
        }
        
        .action-btn-view:hover {
            background: linear-gradient(135deg, #fee2e2 0%, #fecaca 100%);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px -2px rgba(220, 38, 38, 0.3);
        }
        
        /* Editar - Vermelho médio */
        .action-btn-edit {
            background: linear-gradient(135deg, #fee2e2 0%, #fecaca 100%);
            color: #b91c1c;
            border: 1px solid #fca5a5;
        }
        
        .action-btn-edit:hover {
            background: linear-gradient(135deg, #fecaca 0%, #fca5a5 100%);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px -2px rgba(185, 28, 28, 0.35);
        }
        
        /* Eliminar - Vermelho escuro */
        .action-btn-delete {
            background: linear-gradient(135deg, #fecaca 0%, #fca5a5 100%);
            color: #7f1d1d;
            border: 1px solid #f87171;
        }
        
        .action-btn-delete:hover {
            background: linear-gradient(135deg, #f87171 0%, #ef4444 100%);
            color: #ffffff;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px -2px rgba(127, 29, 29, 0.4);
        }
        
        /* ========================================
           BADGE STYLES
           ======================================== */
        .badge {
            display: inline-flex;
            align-items: center;
            gap: 0.25rem;
            padding: 0.375rem 0.875rem;
            border-radius: 9999px;
            font-size: 0.6875rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.025em;
        }
        
        .badge-success {
            background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%);
            color: #047857;
            border: 1px solid #6ee7b7;
        }
        
        .badge-warning {
            background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);
            color: #b45309;
            border: 1px solid #fcd34d;
        }
        
        .badge-danger {
            background: linear-gradient(135deg, #fee2e2 0%, #fecaca 100%);
            color: #b91c1c;
            border: 1px solid #fca5a5;
        }
        
        .badge-info {
            background: linear-gradient(135deg, #dbeafe 0%, #bfdbfe 100%);
            color: #1d4ed8;
            border: 1px solid #93c5fd;
        }
        
        .badge-gray {
            background: linear-gradient(135deg, #f3f4f6 0%, #e5e7eb 100%);
            color: #374151;
            border: 1px solid #d1d5db;
        }
        
        /* Badge Primary (vermelho) */
        .badge-primary {
            background: linear-gradient(135deg, #fee2e2 0%, #fecaca 100%);
            color: #dc2626;
            border: 1px solid #fca5a5;
        }
        
        /* ========================================
           STATS CARD
           ======================================== */
        .stat-card {
            background: #ffffff;
            border-radius: 1.25rem;
            padding: 1.75rem;
            border: 1px solid rgba(226, 232, 240, 0.6);
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05),
                        0 10px 15px -3px rgba(0, 0, 0, 0.05);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
        }
        
        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #dc2626, #ef4444, #f87171);
        }
        
        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 30px -8px rgba(220, 38, 38, 0.15),
                        0 20px 40px -15px rgba(0, 0, 0, 0.1);
        }
        
        .stat-icon {
            width: 3.5rem;
            height: 3.5rem;
            border-radius: 1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.375rem;
            background: linear-gradient(135deg, #fee2e2 0%, #fecaca 100%);
            color: #dc2626;
            box-shadow: 0 4px 12px -3px rgba(220, 38, 38, 0.25);
        }
        
        /* ========================================
           PAGE HEADER
           ======================================== */
        .page-header {
            display: flex;
            flex-direction: column;
            gap: 1.25rem;
            margin-bottom: 2rem;
        }
        
        @media (min-width: 640px) {
            .page-header {
                flex-direction: row;
                align-items: center;
                justify-content: space-between;
            }
        }
        
        .page-title {
            font-size: 1.75rem;
            font-weight: 800;
            color: #1e293b;
            letter-spacing: -0.025em;
        }
        
        .page-subtitle {
            font-size: 0.9375rem;
            color: #64748b;
            margin-top: 0.375rem;
        }
        
        /* ========================================
           EMPTY STATE
           ======================================== */
        .empty-state {
            text-align: center;
            padding: 4rem 2rem;
        }
        
        .empty-state-icon {
            width: 5.5rem;
            height: 5.5rem;
            margin: 0 auto 1.25rem auto;
            border-radius: 9999px;
            background: linear-gradient(135deg, #fee2e2 0%, #fecaca 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #dc2626;
            font-size: 2rem;
            box-shadow: 0 4px 15px -3px rgba(220, 38, 38, 0.2);
        }
        
        /* ========================================
           ANIMATIONS
           ======================================== */
        @keyframes fadeIn {
            from { 
                opacity: 0; 
                transform: translateY(12px); 
            }
            to { 
                opacity: 1; 
                transform: translateY(0); 
            }
        }
        
        @keyframes slideIn {
            from { 
                opacity: 0; 
                transform: translateX(-20px); 
            }
            to { 
                opacity: 1; 
                transform: translateX(0); 
            }
        }
        
        @keyframes pulse {
            0%, 100% { 
                opacity: 1; 
            }
            50% { 
                opacity: 0.7; 
            }
        }
        
        .animate-fade-in {
            animation: fadeIn 0.4s ease-out;
        }
        
        .animate-slide-in {
            animation: slideIn 0.4s ease-out;
        }
        
        /* ========================================
           RESPONSIVE UTILITIES
           ======================================== */
        @media (max-width: 640px) {
            .admin-card-body {
                padding: 1rem;
            }
            
            .admin-table th,
            .admin-table td {
                padding: 0.75rem 1rem;
            }
            
            .btn {
                padding: 0.625rem 1rem;
            }
            
            .page-title {
                font-size: 1.5rem;
            }
        }
        
        /* ========================================
           UTILITY REFERENCE
           ========================================
         * Layout & Containers:
         * - page-header: Cabeçalho flexível com título/subtítulo
         * - admin-card / admin-card-header / admin-card-body
         * - stat-card / stat-icon: Cards de estatística
         *
         * Formulários:
         * - form-group, form-label, form-input, form-select, form-textarea
         * - form-file, form-checkbox, form-helper, form-error
         *
         * Botões:
         * - btn + variantes: btn-primary, btn-secondary, btn-success, btn-warning, btn-danger, btn-outline
         * - Tamanhos: btn-sm, btn-lg, btn-icon
         * - action-btn + variantes: action-btn-view, action-btn-edit, action-btn-delete (TODOS VERMELHOS)
         *
         * Tabelas & Listagens:
         * - admin-table
         * - badge + variantes: badge-success, badge-warning, badge-danger, badge-info, badge-gray, badge-primary
         * - empty-state / empty-state-icon
         *
         * Animações:
         * - animate-fade-in, animate-slide-in
         */
    </style>
</head>

<body class="bg-gray-50 text-gray-800 antialiased">
    <div class="flex h-screen overflow-hidden">
        
        <!-- Mobile Sidebar Overlay -->
        <div id="sidebar-overlay" class="fixed inset-0 bg-black/60 backdrop-blur-sm z-40 hidden lg:hidden transition-opacity duration-300 opacity-0" onclick="toggleSidebar()"></div>

        <!-- Sidebar -->
        <aside id="sidebar" class="fixed lg:static inset-y-0 left-0 z-50 w-72 bg-dark-900 text-white transform -translate-x-full lg:translate-x-0 transition-transform duration-300 ease-out flex flex-col">
            
            <!-- Logo -->
            <div class="h-20 flex items-center px-6 border-b border-white/5">
                <a href="<?= url('/') ?>" class="flex items-center gap-3 group">
                    <div class="w-11 h-11 rounded-xl bg-gradient-to-br from-primary-500 to-primary-700 flex items-center justify-center shadow-lg shadow-primary-600/30 group-hover:scale-105 transition-transform">
                        <img src="<?= img('logo.png') ?>" alt="Logo" class="h-7 w-auto">
                    </div>
                    <div>
                        <span class="block font-black text-white text-lg leading-none">1º DE AGOSTO</span>
                        <span class="block text-primary-400 text-[10px] font-bold uppercase tracking-widest mt-0.5">Painel Admin</span>
                    </div>
                </a>
            </div>

            <!-- Navigation -->
            <nav class="flex-1 overflow-y-auto py-6 px-4">
                
                <?php 
                // Refresh permissions from database to ensure changes take effect immediately
                if (isset($_SESSION['user_id'])) {
                    try {
                        $db = new \App\Core\Database();
                        $conn = $db->connect();
                        $stmt = $conn->prepare("SELECT permissions FROM users WHERE id = ?");
                        $stmt->execute([$_SESSION['user_id']]);
                        $userData = $stmt->fetch(\PDO::FETCH_ASSOC);
                        if ($userData) {
                            $_SESSION['user_permissions'] = json_decode($userData['permissions'] ?? '[]', true) ?: [];
                        }
                    } catch (\Exception $e) {
                        // Silent fail - use existing session permissions
                    }
                }
                
                $perms = $_SESSION['user_permissions'] ?? [];
                $isSuperAdmin = in_array('users_manage', $perms);
                
                if (!function_exists('hasPerm')) {
                    function hasPerm($p, $ps, $sa) {
                        return $sa || in_array($p, $ps);
                    }
                }
                ?>

                <div class="mb-6">
                    <p class="px-4 text-[10px] font-bold text-gray-500 uppercase tracking-widest mb-3">Principal</p>
                    <?php if (hasPerm('dashboard_view', $perms, $isSuperAdmin)): ?>
                    <a href="<?= url('admin/dashboard') ?>" class="nav-link <?= strpos($_SERVER['REQUEST_URI'], '/admin/dashboard') !== false ? 'active' : '' ?>">
                        <i class="fas fa-chart-line"></i>
                        <span>Dashboard</span>
                    </a>
                    <?php endif; ?>
                </div>

                <?php if (hasPerm('content_manage', $perms, $isSuperAdmin) || hasPerm('members_view', $perms, $isSuperAdmin)): ?>
                <div class="mb-6">
                    <p class="px-4 text-[10px] font-bold text-gray-500 uppercase tracking-widest mb-3">Gestão Desportiva</p>
                    
                    <?php if (hasPerm('content_manage', $perms, $isSuperAdmin)): ?>
                    <a href="<?= url('admin/games') ?>" class="nav-link <?= strpos($_SERVER['REQUEST_URI'], '/admin/games') !== false ? 'active' : '' ?>">
                        <i class="fas fa-futbol"></i>
                        <span>Jogos & Resultados</span>
                    </a>
                    <a href="<?= url('admin/team') ?>" class="nav-link <?= strpos($_SERVER['REQUEST_URI'], '/admin/team') !== false ? 'active' : '' ?>">
                        <i class="fas fa-users"></i>
                        <span>Plantel</span>
                    </a>
                    <?php endif; ?>
                </div>
                <?php endif; ?>

                <?php if (hasPerm('content_manage', $perms, $isSuperAdmin)): ?>
                <div class="mb-6">
                    <p class="px-4 text-[10px] font-bold text-gray-500 uppercase tracking-widest mb-3">Conteúdo</p>
                    <a href="<?= url('admin/news') ?>" class="nav-link <?= strpos($_SERVER['REQUEST_URI'], '/admin/news') !== false ? 'active' : '' ?>">
                        <i class="fas fa-newspaper"></i>
                        <span>Notícias</span>
                    </a>
                </div>
                <?php endif; ?>

                <?php if (hasPerm('shop_manage', $perms, $isSuperAdmin)): ?>
                <div class="mb-6">
                    <p class="px-4 text-[10px] font-bold text-gray-500 uppercase tracking-widest mb-3">Comercial</p>
                    <a href="<?= url('admin/shop') ?>" class="nav-link <?= strpos($_SERVER['REQUEST_URI'], '/admin/shop') !== false ? 'active' : '' ?>">
                        <i class="fas fa-bag-shopping"></i>
                        <span>Loja Online</span>
                    </a>
                </div>
                <?php endif; ?>

                <?php if (hasPerm('members_view', $perms, $isSuperAdmin)): ?>
                <div class="mb-6">
                    <p class="px-4 text-[10px] font-bold text-gray-500 uppercase tracking-widest mb-3">Sócios</p>
                    <a href="<?= url('admin/members') ?>" class="nav-link <?= strpos($_SERVER['REQUEST_URI'], '/admin/members') !== false || strpos($_SERVER['REQUEST_URI'], '/admin/member/') !== false ? 'active' : '' ?>">
                        <i class="fas fa-id-card"></i>
                        <span>Gestão de Sócios</span>
                    </a>
                </div>
                <?php endif; ?>

                <?php if (hasPerm('financial_manage', $perms, $isSuperAdmin)): ?>
                <div class="mb-6">
                    <p class="px-4 text-[10px] font-bold text-gray-500 uppercase tracking-widest mb-3">Financeiro</p>
                    <a href="<?= url('admin/quotas') ?>" class="nav-link <?= strpos($_SERVER['REQUEST_URI'], '/admin/quotas') !== false ? 'active' : '' ?>">
                        <i class="fas fa-file-invoice-dollar"></i>
                        <span>Quotas</span>
                    </a>
                    <a href="<?= url('admin/bank-invoices') ?>" class="nav-link <?= strpos($_SERVER['REQUEST_URI'], '/admin/bank-invoices') !== false ? 'active' : '' ?>">
                        <i class="fas fa-university"></i>
                        <span>Facturas Bancárias</span>
                    </a>
                    <a href="<?= url('admin/payments') ?>" class="nav-link <?= strpos($_SERVER['REQUEST_URI'], '/admin/payments') !== false ? 'active' : '' ?>">
                        <i class="fas fa-money-bill-wave"></i>
                        <span>Pagamentos</span>
                    </a>
                </div>
                <?php endif; ?>

                <?php if (hasPerm('settings_manage', $perms, $isSuperAdmin) || hasPerm('users_manage', $perms, $isSuperAdmin) || hasPerm('settings_general', $perms, $isSuperAdmin) || hasPerm('system_backup', $perms, $isSuperAdmin) || hasPerm('system_info', $perms, $isSuperAdmin)): ?>
                <div class="mb-6">
                    <p class="px-4 text-[10px] font-bold text-gray-500 uppercase tracking-widest mb-3">Configurações</p>
                    
                    <?php if (hasPerm('users_manage', $perms, $isSuperAdmin)): ?>
                    <a href="<?= url('admin/users') ?>" class="nav-link <?= strpos($_SERVER['REQUEST_URI'], '/admin/users') !== false && strpos($_SERVER['REQUEST_URI'], '/admin/users/roles') === false ? 'active' : '' ?>">
                        <i class="fas fa-user-shield"></i>
                        <span>Administradores</span>
                    </a>
                    <a href="<?= url('admin/users/roles') ?>" class="nav-link <?= strpos($_SERVER['REQUEST_URI'], '/admin/users/roles') !== false ? 'active' : '' ?>">
                        <i class="fas fa-id-badge"></i>
                        <span>Cargos</span>
                    </a>
                    <?php endif; ?>

                    <?php if (hasPerm('settings_manage', $perms, $isSuperAdmin) || hasPerm('settings_general', $perms, $isSuperAdmin)): ?>
                    <a href="<?= url('admin/settings') ?>" class="nav-link <?= strpos($_SERVER['REQUEST_URI'], '/admin/settings') !== false ? 'active' : '' ?>">
                        <i class="fas fa-cog"></i>
                        <span>Sistema</span>
                    </a>
                    <a href="<?= url('admin/banks') ?>" class="nav-link <?= strpos($_SERVER['REQUEST_URI'], '/admin/banks') !== false ? 'active' : '' ?>">
                        <i class="fas fa-landmark"></i>
                        <span>Bancos</span>
                    </a>
                    <?php endif; ?>

                    <?php if (hasPerm('settings_manage', $perms, $isSuperAdmin) || hasPerm('system_backup', $perms, $isSuperAdmin)): ?>
                    <a href="<?= url('admin/backup') ?>" class="nav-link <?= strpos($_SERVER['REQUEST_URI'], '/admin/backup') !== false ? 'active' : '' ?>">
                        <i class="fas fa-database"></i>
                        <span>Backup</span>
                    </a>
                    <?php endif; ?>

                    <?php if (hasPerm('settings_manage', $perms, $isSuperAdmin) || hasPerm('system_info', $perms, $isSuperAdmin)): ?>
                    <a href="<?= url('admin/system') ?>" class="nav-link <?= strpos($_SERVER['REQUEST_URI'], '/admin/system') !== false ? 'active' : '' ?>">
                        <i class="fas fa-server"></i>
                        <span>Info Sistema</span>
                    </a>
                    <?php endif; ?>
                </div>
                <?php endif; ?>

                <div class="mb-6">
                    <p class="px-4 text-[10px] font-bold text-gray-500 uppercase tracking-widest mb-3">Comunicação</p>
                    <a href="<?= url('admin/messages') ?>" class="nav-link <?= strpos($_SERVER['REQUEST_URI'], '/admin/messages') !== false ? 'active' : '' ?>">
                        <i class="fas fa-envelope"></i>
                        <span>Mensagens</span>
                    </a>
                    <a href="<?= url('admin/notifications') ?>" class="nav-link <?= strpos($_SERVER['REQUEST_URI'], '/admin/notifications') !== false ? 'active' : '' ?>">
                        <i class="fas fa-bell"></i>
                        <span>Notificações</span>
                    </a>
                </div>

            </nav>

            <!-- Install App Button -->
            <div class="px-4 mb-2" id="pwa-install-section" style="display: none;">
                <button onclick="installPWA()" class="w-full flex items-center justify-center gap-2 py-3 px-4 rounded-xl bg-gradient-to-r from-green-600 to-green-700 text-white font-medium text-sm hover:from-green-700 hover:to-green-800 transition-all shadow-lg">
                    <i class="fas fa-download"></i>
                    <span>Instalar Aplicação</span>
                </button>
            </div>

            <!-- User Profile -->
            <div class="p-4 border-t border-white/5">
                <div class="flex items-center gap-3 p-3 rounded-xl bg-white/5 hover:bg-white/10 transition-colors cursor-pointer group">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-primary-500 to-primary-700 flex items-center justify-center text-white font-bold shadow-lg">
                        <?= strtoupper(substr($adminName, 0, 1)) ?>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-semibold text-white truncate"><?= htmlspecialchars($adminName) ?></p>
                        <p class="text-xs text-gray-500 truncate"><?= htmlspecialchars($adminEmail) ?></p>
                    </div>
                    <a href="<?= url('logout') ?>" class="w-8 h-8 rounded-lg bg-red-500/10 text-red-400 flex items-center justify-center hover:bg-red-500/20 transition-colors" title="Sair">
                        <i class="fas fa-sign-out-alt text-sm"></i>
                    </a>
                </div>
            </div>
        </aside>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col overflow-hidden">
            
            <!-- Top Header -->
            <header class="h-16 lg:h-20 bg-white border-b border-gray-100 flex items-center justify-between px-4 lg:px-8 sticky top-0 z-30">
                <div class="flex items-center gap-4">
                    <button onclick="toggleSidebar()" class="lg:hidden w-10 h-10 rounded-xl bg-gray-100 text-gray-600 flex items-center justify-center hover:bg-gray-200 transition-colors">
                        <i class="fas fa-bars"></i>
                    </button>
                    
                    <!-- Breadcrumb -->
                    <div class="hidden sm:block">
                        <nav class="flex items-center gap-2 text-sm">
                            <a href="<?= url('admin/dashboard') ?>" class="text-gray-400 hover:text-primary-600 transition-colors">
                                <i class="fas fa-home"></i>
                            </a>
                            <i class="fas fa-chevron-right text-gray-300 text-xs"></i>
                            <span class="text-gray-600 font-medium">Painel</span>
                        </nav>
                    </div>
                </div>

                <div class="flex items-center gap-3">
                    <!-- Search -->
                    <div class="relative hidden md:block">
                        <div class="flex items-center bg-gray-100 rounded-xl px-4 py-2.5 w-64 focus-within:ring-2 focus-within:ring-primary-500/20 focus-within:bg-white transition-all">
                            <i class="fas fa-search text-gray-400 text-sm"></i>
                            <input type="text" id="header-search" placeholder="Pesquisar..." class="bg-transparent border-none focus:outline-none text-sm ml-3 w-full text-gray-700 placeholder-gray-400" onkeyup="handleHeaderSearch(event)">
                        </div>
                        <!-- Search Results Dropdown -->
                        <div id="search-results" class="absolute top-full left-0 right-0 mt-2 bg-white rounded-xl shadow-xl border border-gray-100 max-h-80 overflow-y-auto hidden z-50">
                            <div class="p-3 text-center text-gray-500 text-sm">
                                <i class="fas fa-search mr-2"></i>Digite para pesquisar...
                            </div>
                        </div>
                    </div>

                    <!-- Notifications -->
                    <div class="relative">
                        <button onclick="toggleNotificationsDropdown()" class="relative w-10 h-10 rounded-xl bg-gray-100 text-gray-600 flex items-center justify-center hover:bg-gray-200 transition-colors">
                            <i class="fas fa-bell"></i>
                            <span id="notification-badge" class="absolute -top-1 -right-1 w-5 h-5 bg-primary-600 text-white text-[10px] font-bold rounded-full flex items-center justify-center"><?= $unreadNotifications ?? 0 ?></span>
                        </button>
                        <!-- Notifications Dropdown -->
                        <div id="notifications-dropdown" class="absolute top-full right-0 mt-2 w-80 bg-white rounded-xl shadow-xl border border-gray-100 hidden z-50">
                            <div class="p-4 border-b border-gray-100 flex items-center justify-between">
                                <h4 class="font-bold text-gray-800">Notificações</h4>
                                <a href="<?= url('admin/notifications') ?>" class="text-xs text-primary-600 hover:text-primary-700 font-medium">Ver todas</a>
                            </div>
                            <div id="notifications-list" class="max-h-72 overflow-y-auto">
                                <div class="p-4 text-center text-gray-500 text-sm">
                                    <i class="fas fa-spinner fa-spin"></i> Carregando...
                                </div>
                            </div>
                            <div class="p-3 border-t border-gray-100 bg-gray-50 rounded-b-xl">
                                <a href="<?= url('admin/notifications') ?>" class="block text-center text-sm text-primary-600 hover:text-primary-700 font-medium">
                                    <i class="fas fa-bell mr-1"></i> Gerenciar Notificações
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Settings -->
                    <div class="relative hidden sm:block">
                        <button onclick="toggleSettingsDropdown()" class="w-10 h-10 rounded-xl bg-gray-100 text-gray-600 flex items-center justify-center hover:bg-gray-200 transition-colors">
                            <i class="fas fa-cog"></i>
                        </button>
                        <!-- Settings Dropdown -->
                        <div id="settings-dropdown" class="absolute top-full right-0 mt-2 w-56 bg-white rounded-xl shadow-xl border border-gray-100 hidden z-50">
                            <div class="p-2">
                                <?php if (hasPerm('settings_manage', $perms, $isSuperAdmin) || hasPerm('settings_general', $perms, $isSuperAdmin)): ?>
                                <a href="<?= url('admin/settings') ?>" class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-gray-700 hover:bg-gray-100 transition-colors">
                                    <i class="fas fa-sliders-h w-5 text-gray-400"></i>
                                    <span class="text-sm font-medium">Configurações Gerais</span>
                                </a>
                                <?php endif; ?>
                                <a href="<?= url('admin/profile') ?>" class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-gray-700 hover:bg-gray-100 transition-colors">
                                    <i class="fas fa-user-cog w-5 text-gray-400"></i>
                                    <span class="text-sm font-medium">Meu Perfil</span>
                                </a>
                                <?php if (hasPerm('settings_manage', $perms, $isSuperAdmin) || hasPerm('system_backup', $perms, $isSuperAdmin)): ?>
                                <a href="<?= url('admin/backup') ?>" class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-gray-700 hover:bg-gray-100 transition-colors">
                                    <i class="fas fa-database w-5 text-gray-400"></i>
                                    <span class="text-sm font-medium">Backup</span>
                                </a>
                                <?php endif; ?>
                                <hr class="my-2 border-gray-100">
                                <?php if (hasPerm('settings_manage', $perms, $isSuperAdmin) || hasPerm('system_info', $perms, $isSuperAdmin)): ?>
                                <a href="<?= url('admin/system') ?>" class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-gray-700 hover:bg-gray-100 transition-colors">
                                    <i class="fas fa-server w-5 text-gray-400"></i>
                                    <span class="text-sm font-medium">Sistema</span>
                                </a>
                                <hr class="my-2 border-gray-100">
                                <?php endif; ?>
                                <a href="<?= url('logout') ?>" class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-red-600 hover:bg-red-50 transition-colors">
                                    <i class="fas fa-sign-out-alt w-5"></i>
                                    <span class="text-sm font-medium">Sair</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Content Body -->
            <main class="flex-1 overflow-x-hidden overflow-y-auto p-4 lg:p-8">
                <div class="animate-fade-in">
                    <?php echo $content; ?>
                </div>
            </main>

            <!-- Footer -->
            <footer class="py-4 px-8 border-t border-gray-100 bg-white">
                <p class="text-center text-xs text-gray-400">
                    © <?= date('Y') ?> 1º de Agosto. Todos os direitos reservados.
                </p>
            </footer>
        </div>
    </div>

    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebar-overlay');
            
            if (sidebar.classList.contains('-translate-x-full')) {
                sidebar.classList.remove('-translate-x-full');
                overlay.classList.remove('hidden');
                setTimeout(() => overlay.classList.remove('opacity-0'), 10);
            } else {
                sidebar.classList.add('-translate-x-full');
                overlay.classList.add('opacity-0');
                setTimeout(() => overlay.classList.add('hidden'), 300);
            }
        }

        // Close sidebar on escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                const sidebar = document.getElementById('sidebar');
                if (!sidebar.classList.contains('-translate-x-full')) {
                    toggleSidebar();
                }
                closeAllDropdowns();
            }
        });

        // Close sidebar when clicking outside on mobile
        window.addEventListener('resize', function() {
            if (window.innerWidth >= 1024) {
                const overlay = document.getElementById('sidebar-overlay');
                overlay.classList.add('hidden');
                overlay.classList.add('opacity-0');
            }
        });

        // ========================================
        // NOTIFICATIONS DROPDOWN
        // ========================================
        function toggleNotificationsDropdown() {
            const dropdown = document.getElementById('notifications-dropdown');
            const settingsDropdown = document.getElementById('settings-dropdown');
            const searchResults = document.getElementById('search-results');
            
            // Close other dropdowns
            if (settingsDropdown) settingsDropdown.classList.add('hidden');
            if (searchResults) searchResults.classList.add('hidden');
            
            dropdown.classList.toggle('hidden');
            
            // Load notifications if opening
            if (!dropdown.classList.contains('hidden')) {
                loadNotifications();
            }
        }

        function loadNotifications() {
            const listContainer = document.getElementById('notifications-list');
            
            fetch('<?= url("admin/notifications/recent") ?>')
                .then(res => res.json())
                .then(data => {
                    if (data.success && data.notifications && data.notifications.length > 0) {
                        let html = '';
                        data.notifications.forEach(notif => {
                            const isUnread = !notif.is_read;
                            const icon = getNotificationIcon(notif.type);
                            const time = formatTimeAgo(notif.created_at);
                            
                            // Build link for message notifications
                            let notifLink = '#';
                            let isClickable = false;
                            if (notif.type === 'message' && notif.reference_id) {
                                notifLink = '<?= url("admin/messages") ?>?openMessage=' + notif.reference_id;
                                isClickable = true;
                            }
                            
                            html += `
                                <a href="${notifLink}" class="block p-3 border-b border-gray-50 hover:bg-gray-50 transition-colors ${isUnread ? 'bg-red-50/50' : ''}">
                                    <div class="flex items-start gap-3">
                                        <div class="w-8 h-8 rounded-lg ${icon.bg} flex items-center justify-center flex-shrink-0">
                                            <i class="${icon.icon} text-sm ${icon.color}"></i>
                                        </div>
                                        <div class="flex-1 min-w-0">
                                            <p class="text-sm font-medium text-gray-800 truncate">${notif.title}</p>
                                            <p class="text-xs text-gray-500 truncate">${notif.message || ''}</p>
                                            <p class="text-xs text-gray-400 mt-1">${time}</p>
                                        </div>
                                        ${isClickable ? '<i class="fas fa-chevron-right text-gray-400 text-xs"></i>' : ''}
                                        ${isUnread && !isClickable ? '<span class="w-2 h-2 bg-red-500 rounded-full flex-shrink-0"></span>' : ''}
                                    </div>
                                </a>
                            `;
                        });
                        listContainer.innerHTML = html;
                        
                        // Update badge
                        if (data.unreadCount !== undefined) {
                            const badge = document.getElementById('notification-badge');
                            badge.textContent = data.unreadCount;
                            badge.style.display = data.unreadCount > 0 ? 'flex' : 'none';
                        }
                    } else {
                        listContainer.innerHTML = `
                            <div class="p-6 text-center text-gray-500 text-sm">
                                <i class="fas fa-bell-slash text-2xl mb-2 text-gray-300"></i>
                                <p>Nenhuma notificação</p>
                            </div>
                        `;
                    }
                })
                .catch(() => {
                    listContainer.innerHTML = `
                        <div class="p-6 text-center text-gray-500 text-sm">
                            <i class="fas fa-check-circle text-2xl mb-2 text-green-400"></i>
                            <p>Tudo em dia!</p>
                        </div>
                    `;
                });
        }

        function getNotificationIcon(type) {
            const icons = {
                'message': { icon: 'fas fa-envelope', bg: 'bg-blue-100', color: 'text-blue-600' },
                'payment': { icon: 'fas fa-credit-card', bg: 'bg-green-100', color: 'text-green-600' },
                'member': { icon: 'fas fa-user', bg: 'bg-purple-100', color: 'text-purple-600' },
                'warning': { icon: 'fas fa-exclamation-triangle', bg: 'bg-yellow-100', color: 'text-yellow-600' },
                'system': { icon: 'fas fa-cog', bg: 'bg-gray-100', color: 'text-gray-600' }
            };
            return icons[type] || { icon: 'fas fa-bell', bg: 'bg-red-100', color: 'text-red-600' };
        }

        function formatTimeAgo(dateString) {
            const date = new Date(dateString);
            const now = new Date();
            const diff = Math.floor((now - date) / 1000);
            
            if (diff < 60) return 'Agora mesmo';
            if (diff < 3600) return `${Math.floor(diff / 60)} min atrás`;
            if (diff < 86400) return `${Math.floor(diff / 3600)} h atrás`;
            if (diff < 604800) return `${Math.floor(diff / 86400)} dias atrás`;
            return date.toLocaleDateString('pt-BR');
        }

        // ========================================
        // SETTINGS DROPDOWN
        // ========================================
        function toggleSettingsDropdown() {
            const dropdown = document.getElementById('settings-dropdown');
            const notifDropdown = document.getElementById('notifications-dropdown');
            const searchResults = document.getElementById('search-results');
            
            // Close other dropdowns
            if (notifDropdown) notifDropdown.classList.add('hidden');
            if (searchResults) searchResults.classList.add('hidden');
            
            dropdown.classList.toggle('hidden');
        }

        // ========================================
        // SEARCH FUNCTIONALITY
        // ========================================
        let searchTimeout = null;
        
        function handleHeaderSearch(event) {
            const query = event.target.value.trim();
            const searchResults = document.getElementById('search-results');
            
            // Clear previous timeout
            if (searchTimeout) clearTimeout(searchTimeout);
            
            if (query.length < 2) {
                searchResults.classList.add('hidden');
                return;
            }
            
            // Show loading
            searchResults.classList.remove('hidden');
            searchResults.innerHTML = '<div class="p-3 text-center text-gray-500 text-sm"><i class="fas fa-spinner fa-spin mr-2"></i>Pesquisando...</div>';
            
            // Debounce search
            searchTimeout = setTimeout(() => {
                performSearch(query);
            }, 300);
        }

        function performSearch(query) {
            const searchResults = document.getElementById('search-results');
            
            fetch('<?= url("admin/search") ?>?q=' + encodeURIComponent(query))
                .then(res => res.json())
                .then(data => {
                    if (data.success && data.results && data.results.length > 0) {
                        let html = '';
                        data.results.forEach(item => {
                            html += `
                                <a href="${item.url}" class="block px-4 py-3 hover:bg-gray-50 border-b border-gray-50 transition-colors">
                                    <div class="flex items-center gap-3">
                                        <div class="w-8 h-8 rounded-lg bg-red-100 flex items-center justify-center">
                                            <i class="${item.icon || 'fas fa-file'} text-sm text-red-600"></i>
                                        </div>
                                        <div>
                                            <p class="text-sm font-medium text-gray-800">${item.title}</p>
                                            <p class="text-xs text-gray-500">${item.type}</p>
                                        </div>
                                    </div>
                                </a>
                            `;
                        });
                        searchResults.innerHTML = html;
                    } else {
                        searchResults.innerHTML = `
                            <div class="p-4 text-center text-gray-500 text-sm">
                                <i class="fas fa-search text-2xl mb-2 text-gray-300"></i>
                                <p>Nenhum resultado para "${query}"</p>
                            </div>
                        `;
                    }
                })
                .catch(() => {
                    // Fallback: Show quick links instead
                    searchResults.innerHTML = `
                        <div class="p-3">
                            <p class="text-xs font-bold text-gray-400 uppercase mb-2 px-1">Acesso Rápido</p>
                            <a href="<?= url('admin/members') ?>" class="block px-3 py-2 rounded-lg hover:bg-gray-100 text-sm text-gray-700">
                                <i class="fas fa-users w-5 text-gray-400"></i> Sócios
                            </a>
                            <a href="<?= url('admin/messages') ?>" class="block px-3 py-2 rounded-lg hover:bg-gray-100 text-sm text-gray-700">
                                <i class="fas fa-envelope w-5 text-gray-400"></i> Mensagens
                            </a>
                            <a href="<?= url('admin/quotas') ?>" class="block px-3 py-2 rounded-lg hover:bg-gray-100 text-sm text-gray-700">
                                <i class="fas fa-money-bill w-5 text-gray-400"></i> Cotas
                            </a>
                            <a href="<?= url('admin/news') ?>" class="block px-3 py-2 rounded-lg hover:bg-gray-100 text-sm text-gray-700">
                                <i class="fas fa-newspaper w-5 text-gray-400"></i> Notícias
                            </a>
                        </div>
                    `;
                });
        }

        // ========================================
        // CLOSE DROPDOWNS ON CLICK OUTSIDE
        // ========================================
        function closeAllDropdowns() {
            document.getElementById('notifications-dropdown')?.classList.add('hidden');
            document.getElementById('settings-dropdown')?.classList.add('hidden');
            document.getElementById('search-results')?.classList.add('hidden');
        }

        document.addEventListener('click', function(e) {
            const notifBtn = e.target.closest('[onclick*="toggleNotificationsDropdown"]');
            const settingsBtn = e.target.closest('[onclick*="toggleSettingsDropdown"]');
            const searchInput = e.target.closest('#header-search');
            const dropdown = e.target.closest('#notifications-dropdown, #settings-dropdown, #search-results');
            
            if (!notifBtn && !settingsBtn && !searchInput && !dropdown) {
                closeAllDropdowns();
            }
        });

        // ========================================
        // REAL-TIME NOTIFICATION POLLING
        // ========================================
        let notificationPollingInterval = null;
        
        function startNotificationPolling() {
            // Load notifications immediately on page load
            loadNotifications();
            
            // Poll every 30 seconds for new notifications
            notificationPollingInterval = setInterval(() => {
                checkForNewNotifications();
            }, 30000);
        }
        
        function checkForNewNotifications() {
            fetch('<?= url("admin/notifications/recent") ?>')
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        // Update badge count
                        const badge = document.getElementById('notification-badge');
                        const totalUnread = (data.unreadCount || 0) + (data.unreadMessages || 0);
                        
                        if (badge) {
                            badge.textContent = totalUnread;
                            badge.style.display = totalUnread > 0 ? 'flex' : 'none';
                            
                            // Add pulse animation if there are new notifications
                            if (totalUnread > 0) {
                                badge.classList.add('animate-pulse');
                                setTimeout(() => badge.classList.remove('animate-pulse'), 2000);
                            }
                        }
                    }
                })
                .catch(() => {});
        }
        
        // Start polling when page loads
        document.addEventListener('DOMContentLoaded', startNotificationPolling);
        
        // Stop polling when page is hidden (to save resources)
        document.addEventListener('visibilitychange', () => {
            if (document.hidden) {
                if (notificationPollingInterval) {
                    clearInterval(notificationPollingInterval);
                    notificationPollingInterval = null;
                }
            } else {
                if (!notificationPollingInterval) {
                    startNotificationPolling();
                }
            }
        });
    </script>

    <!-- PWA: Service Worker Registration & Install Prompt -->
    <script>
        // Register Service Worker
        if ('serviceWorker' in navigator) {
            window.addEventListener('load', async () => {
                try {
                    const registration = await navigator.serviceWorker.register('/sw.js', {
                        scope: '/'
                    });
                    console.log('SW registered:', registration.scope);
                    
                    // Check for updates
                    registration.addEventListener('updatefound', () => {
                        const newWorker = registration.installing;
                        newWorker.addEventListener('statechange', () => {
                            if (newWorker.state === 'installed' && navigator.serviceWorker.controller) {
                                showUpdateNotification();
                            }
                        });
                    });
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
            showInstallButton();
        });

        function showInstallButton() {
            // Show sidebar install section
            const sidebarSection = document.getElementById('pwa-install-section');
            if (sidebarSection) {
                sidebarSection.style.display = 'block';
            }
            
            // Also create floating button
            if (!document.getElementById('pwa-install-btn')) {
                const btn = document.createElement('button');
                btn.id = 'pwa-install-btn';
                btn.innerHTML = '<i class="fas fa-download mr-2"></i> Instalar App';
                btn.className = 'fixed bottom-4 right-4 z-50 px-4 py-3 bg-gradient-to-r from-red-600 to-red-700 text-white rounded-xl shadow-lg hover:shadow-xl transition-all font-medium text-sm flex items-center';
                btn.onclick = installPWA;
                document.body.appendChild(btn);
            }
        }

        async function installPWA() {
            if (!deferredPrompt) {
                alert('Para instalar o app:\n\n• Chrome/Edge: Use o menu do navegador → "Instalar aplicativo"\n• Safari/iOS: Toque em Partilhar → "Adicionar à Tela de Início"');
                return;
            }
            
            deferredPrompt.prompt();
            const { outcome } = await deferredPrompt.userChoice;
            console.log('Install outcome:', outcome);
            deferredPrompt = null;
            
            hideInstallButtons();
        }

        function hideInstallButtons() {
            const btn = document.getElementById('pwa-install-btn');
            if (btn) btn.remove();
            const section = document.getElementById('pwa-install-section');
            if (section) section.style.display = 'none';
        }

        window.addEventListener('appinstalled', () => {
            console.log('PWA installed');
            hideInstallButtons();
        });

        // Offline Indicator
        function updateOnlineStatus() {
            const indicator = document.getElementById('offline-indicator');
            if (!navigator.onLine) {
                if (!indicator) {
                    const div = document.createElement('div');
                    div.id = 'offline-indicator';
                    div.className = 'fixed top-0 left-0 right-0 z-[100] bg-yellow-500 text-white text-center py-2 text-sm font-medium';
                    div.innerHTML = '<i class="fas fa-wifi-slash mr-2"></i> Você está offline. Algumas funcionalidades podem não estar disponíveis.';
                    document.body.prepend(div);
                }
            } else {
                if (indicator) indicator.remove();
            }
        }

        window.addEventListener('online', updateOnlineStatus);
        window.addEventListener('offline', updateOnlineStatus);
        updateOnlineStatus();

        // Show update notification
        function showUpdateNotification() {
            const div = document.createElement('div');
            div.className = 'fixed bottom-4 left-4 z-50 bg-blue-600 text-white p-4 rounded-xl shadow-lg max-w-sm';
            div.innerHTML = `
                <p class="font-medium mb-2"><i class="fas fa-sync-alt mr-2"></i>Nova versão disponível!</p>
                <button onclick="window.location.reload()" class="bg-white text-blue-600 px-4 py-2 rounded-lg font-medium text-sm hover:bg-blue-50 transition">
                    Atualizar Agora
                </button>
            `;
            document.body.appendChild(div);
        }
    </script>
    
    <!-- PWA: Enhanced Install Handler -->
    <script src="/public/js/pwa-install.js"></script>
</body>

</html>
