<?php

// Error handling for production
error_reporting(E_ALL);
ini_set('display_errors', 0); // Don't display errors in production
ini_set('log_errors', 1);

// Set error handler to catch fatal errors
register_shutdown_function(function() {
    $error = error_get_last();
    if ($error !== NULL && in_array($error['type'], [E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR])) {
        // Log the error
        error_log("Fatal Error: " . $error['message'] . " in " . $error['file'] . " on line " . $error['line']);
        // Show generic error message
        http_response_code(500);
        echo "Erro interno do servidor. Por favor, tente novamente mais tarde.";
    }
});

// Load Configuration
try {
    require_once __DIR__ . '/app/Config/config.php';
} catch (Throwable $e) {
    error_log("Config Error: " . $e->getMessage());
    http_response_code(500);
    echo "Erro ao carregar configuração.";
    exit;
}

// Load Helpers
try {
    require_once __DIR__ . '/app/Helpers/url_helper.php';
} catch (Throwable $e) {
    error_log("Helper Error: " . $e->getMessage());
    http_response_code(500);
    echo "Erro ao carregar helpers.";
    exit;
}

// Autoloader
spl_autoload_register(function ($class) {
    $prefix = 'App\\';
    $base_dir = __DIR__ . '/app/';

    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) {
        return;
    }

    $relative_class = substr($class, $len);
    $file = $base_dir . str_replace('\\', '/', $relative_class) . '.php';

    if (file_exists($file)) {
        try {
            require $file;
        } catch (Throwable $e) {
            error_log("Autoload Error: Failed to load class $class from $file - " . $e->getMessage());
            throw $e;
        }
    }
});

use App\Core\Router;
use App\Controllers\HomeController;
use App\Controllers\AuthController;
use App\Controllers\AdminController;
use App\Controllers\MemberController;
use App\Controllers\MessageController;
use App\Controllers\NotificationController;
use App\Controllers\ReportController;

$router = new Router();

// Public Routes
$router->get('/', [HomeController::class, 'index']);
$router->get('/games', [HomeController::class, 'games']);
$router->get('/calendar', [HomeController::class, 'calendar']);
$router->get('/results', [HomeController::class, 'results']);
$router->get('/news', [HomeController::class, 'news']);
$router->get('/news/{id}', [HomeController::class, 'newsDetail']);
$router->get('/categories', [HomeController::class, 'categories']);
$router->get('/shop', [HomeController::class, 'shop']);
$router->get('/cart', [HomeController::class, 'cart']);
$router->get('/checkout', [HomeController::class, 'checkout']);
$router->get('/shop/product/{id}', [HomeController::class, 'productDetail']);

// Auth Routes
$router->get('/login', [AuthController::class, 'login']);
$router->post('/login', [AuthController::class, 'authenticate']);
$router->get('/register', [AuthController::class, 'register']);
$router->post('/register', [AuthController::class, 'store']);
$router->get('/logout', [AuthController::class, 'logout']);

// Member Routes
$router->get('/member/dashboard', [MemberController::class, 'dashboard']);
$router->get('/member/card', [MemberController::class, 'card']);
$router->get('/member/profile/edit', [MemberController::class, 'editProfile']);
$router->post('/member/profile/update', [MemberController::class, 'updateProfile']);
$router->post('/member/pay', [MemberController::class, 'payQuota']);
$router->get('/member/quotas', [MemberController::class, 'quotas']);
$router->post('/member/toggle-bank-deduction', [MemberController::class, 'toggleBankDeduction']);
$router->get('/member/registration-form', [MemberController::class, 'registrationForm']);

// Message Routes
$router->get('/member/messages', [MessageController::class, 'inbox']);
$router->get('/member/messages/create', [MessageController::class, 'create']);
$router->post('/member/messages/store', [MessageController::class, 'store']);
$router->post('/member/messages/send', [MessageController::class, 'sendFromDashboard']);
$router->get('/member/messages/list', [MessageController::class, 'getMessages']);
$router->get('/member/messages/conversation/{id}', [MessageController::class, 'getConversation']);
$router->post('/member/messages/reply-ajax/{id}', [MessageController::class, 'replyAjax']);
$router->get('/member/messages/{id}', [MessageController::class, 'show']);
$router->post('/member/messages/reply/{id}', [MessageController::class, 'reply']);

// Notification Routes
$router->get('/member/notifications', [NotificationController::class, 'index']);
$router->get('/member/notifications/mark-read/{id}', [NotificationController::class, 'markAsRead']);
$router->get('/member/notifications/check', [NotificationController::class, 'getUnreadCount']);

// Admin Routes
$router->get('/admin/dashboard', [AdminController::class, 'index']);
$router->get('/admin/profile', [AdminController::class, 'profile']);
$router->post('/admin/profile/update', [AdminController::class, 'updateProfile']);
$router->post('/admin/profile/password', [AdminController::class, 'updatePassword']);
$router->post('/admin/profile/photo', [AdminController::class, 'updateProfilePhoto']);
$router->get('/admin/games', [AdminController::class, 'games']);
$router->get('/admin/games/create', [AdminController::class, 'createGame']);
$router->post('/admin/games/store', [AdminController::class, 'storeGame']);
$router->get('/admin/games/edit/{id}', [AdminController::class, 'editGame']);
$router->post('/admin/games/update/{id}', [AdminController::class, 'updateGame']);
$router->post('/admin/games/update-score/{id}', [AdminController::class, 'updateScore']);
$router->get('/admin/games/delete/{id}', [AdminController::class, 'deleteGame']);
$router->get('/admin/news', [AdminController::class, 'news']);
$router->get('/admin/news/create', [AdminController::class, 'createNews']);
$router->post('/admin/news/store', [AdminController::class, 'storeNews']);
$router->get('/admin/members', [AdminController::class, 'members']);
$router->post('/admin/members/store', [AdminController::class, 'storeMember']);
$router->get('/admin/members/block/{id}', [AdminController::class, 'toggleMemberBlock']);
$router->get('/admin/members/delete/{id}', [AdminController::class, 'deleteMember']);
$router->get('/admin/members/edit/{id}', [AdminController::class, 'editMember']);
$router->post('/admin/members/update/{id}', [AdminController::class, 'updateMember']);
$router->post('/admin/members/reset-password', [AdminController::class, 'resetMemberPassword']);
$router->get('/admin/quotas', [AdminController::class, 'quotas']);
$router->get('/admin/quotas/create', [AdminController::class, 'createQuota']);
$router->post('/admin/quotas/store', [AdminController::class, 'storeQuota']);
$router->get('/admin/quotas/edit/{id}', [AdminController::class, 'editQuota']);
$router->post('/admin/quotas/update/{id}', [AdminController::class, 'updateQuota']);
$router->get('/admin/quotas/delete/{id}', [AdminController::class, 'deleteQuota']);
$router->post('/admin/quotas/assign', [AdminController::class, 'assignQuota']);
$router->post('/admin/quotas/remind', [AdminController::class, 'sendQuotaReminder']);
$router->get('/admin/member/{id}/quotas', [AdminController::class, 'memberQuotas']);
$router->get('/admin/member/{id}/registration-form', [AdminController::class, 'memberRegistrationForm']);
$router->get('/admin/quota/{id}/invoice', [AdminController::class, 'quotaInvoice']);
$router->get('/admin/shop', [AdminController::class, 'shop']);
$router->get('/admin/shop/create', [AdminController::class, 'createProduct']);
$router->post('/admin/shop/store', [AdminController::class, 'storeProduct']);
$router->get('/admin/shop/edit/{id}', [AdminController::class, 'editProduct']);
$router->post('/admin/shop/update/{id}', [AdminController::class, 'updateProduct']);
$router->get('/admin/shop/delete/{id}', [AdminController::class, 'deleteProduct']);
$router->get('/admin/team', [App\Controllers\TeamController::class, 'index']);
$router->get('/admin/team/create', [App\Controllers\TeamController::class, 'create']);
$router->post('/admin/team/store', [App\Controllers\TeamController::class, 'store']);
$router->post('/admin/team/update/{id}', [App\Controllers\TeamController::class, 'update']);
$router->get('/admin/team/delete/{id}', [App\Controllers\TeamController::class, 'delete']);

// Admin Messages Routes
$router->get('/admin/messages', [AdminController::class, 'messages']);
$router->get('/admin/messages/list', [AdminController::class, 'getMessagesList']);
$router->get('/admin/messages/conversation/{id}', [AdminController::class, 'getConversation']);
$router->post('/admin/messages/reply/{id}', [AdminController::class, 'replyMessage']);

// Admin Notifications
$router->get('/admin/notifications', [App\Controllers\AdminNotificationController::class, 'index']);
$router->get('/admin/notifications/mark-read/{id}', [App\Controllers\AdminNotificationController::class, 'markAsRead']);
$router->get('/admin/notifications/recent', [AdminController::class, 'getRecentNotifications']);

// Admin Search
$router->get('/admin/search', [AdminController::class, 'search']);

// Admin Settings
$router->get('/admin/settings', [AdminController::class, 'settings']);
$router->post('/admin/settings/update', [AdminController::class, 'updateSettings']);
$router->post('/admin/settings/update-social', [AdminController::class, 'updateSocialSettings']);
$router->post('/admin/settings/update-payment', [AdminController::class, 'updatePaymentSettings']);
$router->post('/admin/settings/update-email', [AdminController::class, 'updateEmailSettings']);
$router->post('/admin/settings/update-notifications', [AdminController::class, 'updateNotificationSettings']);
$router->post('/admin/settings/test-email', [AdminController::class, 'testEmailSettings']);
$router->get('/admin/profile', [AdminController::class, 'profile']);
$router->post('/admin/profile/update', [AdminController::class, 'updateProfile']);
$router->post('/admin/profile/password', [AdminController::class, 'updatePassword']);
$router->get('/admin/backup', [AdminController::class, 'backup']);
$router->get('/admin/backup/create', [AdminController::class, 'createBackup']);
$router->get('/admin/backup/download', [AdminController::class, 'downloadBackup']);
$router->get('/admin/backup/delete', [AdminController::class, 'deleteBackupFile']);
$router->post('/admin/backup/restore', [AdminController::class, 'restoreBackup']);
$router->get('/admin/system', [AdminController::class, 'system']);

// Admin Reports
$router->get('/admin/reports', [ReportController::class, 'index']);
$router->get('/admin/reports/members', [ReportController::class, 'membersReport']);
$router->get('/admin/reports/revenue', [ReportController::class, 'revenueReport']);
$router->get('/admin/reports/shop', [ReportController::class, 'shopReport']);
$router->get('/admin/reports/games', [ReportController::class, 'gamesReport']);
$router->get('/admin/reports/bank-invoices', [ReportController::class, 'bankInvoicesReport']);
$router->get('/admin/reports/payments', [ReportController::class, 'paymentsReport']);
$router->get('/admin/reports/players', [ReportController::class, 'playersReport']);
$router->get('/admin/reports/admins', [ReportController::class, 'adminsReport']);
$router->get('/admin/reports/general', [ReportController::class, 'generalReport']);

// Admin Banks
$router->get('/admin/banks', [AdminController::class, 'banks']);
$router->post('/admin/banks/store', [AdminController::class, 'storeBank']);
$router->post('/admin/banks/update/{id}', [AdminController::class, 'updateBank']);
$router->get('/admin/banks/toggle/{id}', [AdminController::class, 'toggleBank']);
$router->get('/admin/banks/delete/{id}', [AdminController::class, 'deleteBank']);

// Admin Bank Invoices
$router->get('/admin/bank-invoices', [AdminController::class, 'bankInvoices']);
$router->post('/admin/bank-invoices/send/{id}', [AdminController::class, 'sendBankInvoice']);
$router->post('/admin/bank-invoices/send-bulk', [AdminController::class, 'sendBulkBankInvoices']);
$router->post('/admin/bank-invoices/approve', [AdminController::class, 'approveBankInvoices']);
$router->post('/admin/members/update-bank-deduction/{id}', [AdminController::class, 'updateBankDeduction']);

// Admin Payments
$router->get('/admin/payments', [AdminController::class, 'payments']);

// Admin User Management
$router->get('/admin/users', [App\Controllers\AdminUserController::class, 'index']);
$router->get('/admin/users/create', [App\Controllers\AdminUserController::class, 'create']);
$router->post('/admin/users/store', [App\Controllers\AdminUserController::class, 'store']);
$router->get('/admin/users/edit/{id}', [App\Controllers\AdminUserController::class, 'edit']);
$router->post('/admin/users/update/{id}', [App\Controllers\AdminUserController::class, 'update']);

// Admin Roles (Cargos)
$router->get('/admin/users/roles', [App\Controllers\AdminUserController::class, 'roles']);
$router->get('/admin/users/roles/create', [App\Controllers\AdminUserController::class, 'createRole']);
$router->post('/admin/users/roles/store', [App\Controllers\AdminUserController::class, 'storeRole']);
$router->get('/admin/users/roles/edit/{id}', [App\Controllers\AdminUserController::class, 'editRole']);
$router->post('/admin/users/roles/update/{id}', [App\Controllers\AdminUserController::class, 'updateRole']);
$router->get('/admin/users/roles/delete/{id}', [App\Controllers\AdminUserController::class, 'deleteRole']);

// Member Notifications Count (AJAX)
$router->get('/member/notifications/count', [NotificationController::class, 'getUnreadCount']);


try {
    $router->resolve();
} catch (Throwable $e) {
    error_log("Router Error: " . $e->getMessage() . " in " . $e->getFile() . " on line " . $e->getLine());
    http_response_code(500);
    // Show detailed error for easier debugging
    echo "<h3>Erro ao processar requisição.</h3>";
    echo "<p><strong>Erro:</strong> " . htmlspecialchars($e->getMessage()) . "</p>";
    echo "<p><strong>Ficheiro:</strong> " . htmlspecialchars($e->getFile()) . "</p>";
    echo "<p><strong>Linha:</strong> " . $e->getLine() . "</p>";
    echo "<details><summary>Stack Trace</summary><pre>" . htmlspecialchars($e->getTraceAsString()) . "</pre></details>";
    exit;
}
