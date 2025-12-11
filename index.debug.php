<?php
// Debug version - logs everything to a file
$logFile = __DIR__ . '/debug.log';
file_put_contents($logFile, date('Y-m-d H:i:s') . " - Start\n", FILE_APPEND);

error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('log_errors', 1);
ini_set('error_log', $logFile);

file_put_contents($logFile, date('Y-m-d H:i:s') . " - Loading config\n", FILE_APPEND);

try {
    require_once __DIR__ . '/app/Config/config.php';
    file_put_contents($logFile, date('Y-m-d H:i:s') . " - Config loaded OK\n", FILE_APPEND);
} catch (Throwable $e) {
    file_put_contents($logFile, date('Y-m-d H:i:s') . " - Config ERROR: " . $e->getMessage() . "\n", FILE_APPEND);
    die("Config Error: " . $e->getMessage());
}

file_put_contents($logFile, date('Y-m-d H:i:s') . " - Loading helpers\n", FILE_APPEND);

try {
    require_once __DIR__ . '/app/Helpers/url_helper.php';
    file_put_contents($logFile, date('Y-m-d H:i:s') . " - Helpers loaded OK\n", FILE_APPEND);
} catch (Throwable $e) {
    file_put_contents($logFile, date('Y-m-d H:i:s') . " - Helpers ERROR: " . $e->getMessage() . "\n", FILE_APPEND);
    die("Helper Error: " . $e->getMessage());
}

file_put_contents($logFile, date('Y-m-d H:i:s') . " - Setting up autoloader\n", FILE_APPEND);

// Autoloader
spl_autoload_register(function ($class) {
    global $logFile;
    $prefix = 'App\\';
    $base_dir = __DIR__ . '/app/';

    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) {
        return;
    }

    $relative_class = substr($class, $len);
    $file = $base_dir . str_replace('\\', '/', $relative_class) . '.php';

    file_put_contents($logFile, date('Y-m-d H:i:s') . " - Autoload: $class -> $file\n", FILE_APPEND);
    
    if (file_exists($file)) {
        require $file;
        file_put_contents($logFile, date('Y-m-d H:i:s') . " - Loaded: $file\n", FILE_APPEND);
    } else {
        file_put_contents($logFile, date('Y-m-d H:i:s') . " - NOT FOUND: $file\n", FILE_APPEND);
    }
});

file_put_contents($logFile, date('Y-m-d H:i:s') . " - Autoloader registered\n", FILE_APPEND);

use App\Core\Router;
use App\Controllers\HomeController;
use App\Controllers\AuthController;
use App\Controllers\AdminController;
use App\Controllers\MemberController;
use App\Controllers\MessageController;
use App\Controllers\NotificationController;

file_put_contents($logFile, date('Y-m-d H:i:s') . " - Creating router\n", FILE_APPEND);

$router = new Router();

file_put_contents($logFile, date('Y-m-d H:i:s') . " - Router created, adding routes\n", FILE_APPEND);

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

// Admin Routes
$router->get('/admin/dashboard', [AdminController::class, 'index']);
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
$router->get('/admin/quotas', [AdminController::class, 'quotas']);
$router->get('/admin/quotas/create', [AdminController::class, 'createQuota']);
$router->post('/admin/quotas/store', [AdminController::class, 'storeQuota']);
$router->get('/admin/quotas/edit/{id}', [AdminController::class, 'editQuota']);
$router->post('/admin/quotas/update/{id}', [AdminController::class, 'updateQuota']);
$router->get('/admin/quotas/delete/{id}', [AdminController::class, 'deleteQuota']);
$router->post('/admin/quotas/assign', [AdminController::class, 'assignQuota']);
$router->post('/admin/quotas/remind', [AdminController::class, 'sendQuotaReminder']);
$router->get('/admin/member/{id}/quotas', [AdminController::class, 'memberQuotas']);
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

file_put_contents($logFile, date('Y-m-d H:i:s') . " - Routes added, resolving\n", FILE_APPEND);
file_put_contents($logFile, date('Y-m-d H:i:s') . " - REQUEST_URI: " . ($_SERVER['REQUEST_URI'] ?? 'N/A') . "\n", FILE_APPEND);

try {
    $router->resolve();
    file_put_contents($logFile, date('Y-m-d H:i:s') . " - Resolve completed OK\n", FILE_APPEND);
} catch (Throwable $e) {
    file_put_contents($logFile, date('Y-m-d H:i:s') . " - RESOLVE ERROR: " . $e->getMessage() . "\n", FILE_APPEND);
    file_put_contents($logFile, date('Y-m-d H:i:s') . " - File: " . $e->getFile() . ":" . $e->getLine() . "\n", FILE_APPEND);
    file_put_contents($logFile, date('Y-m-d H:i:s') . " - Trace: " . $e->getTraceAsString() . "\n", FILE_APPEND);
    echo "Error: " . $e->getMessage();
    exit;
}
