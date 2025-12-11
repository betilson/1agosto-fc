<?php
// Ensure session is started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notificações - 1º de Agosto</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/css/member-styles.css">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-gray-50 min-h-screen">
    <!-- Header -->
    <div class="bg-white shadow-sm border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-4">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-red-500 to-red-700 flex items-center justify-center shadow-md">
                        <img class="h-6 w-6 object-contain" src="<?= img('logo.png') ?>" alt="1º de Agosto">
                    </div>
                    <div>
                        <h1 class="font-bold text-lg text-gray-900">Notificações</h1>
                        <p class="text-xs text-gray-500">Central de avisos</p>
                    </div>
                </div>
                <a href="<?= url('member/dashboard') ?>" class="flex items-center text-gray-500 hover:text-red-600 transition font-medium">
                    <i class="fas fa-arrow-left mr-2"></i> Voltar
                </a>
            </div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
        <div class="card">
            <!-- Card Header -->
            <div class="card-header">
                <div>
                    <h3><i class="fas fa-bell text-red-600 mr-2"></i>Suas Notificações</h3>
                    <p class="text-sm text-gray-500 mt-1">
                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                            <?= $unreadCount ?> não lidas
                        </span>
                    </p>
                </div>
            </div>

            <!-- Notifications List -->
            <div class="divide-y divide-gray-100">
                <?php if (empty($notifications)): ?>
                    <div class="p-12 text-center">
                        <div class="w-20 h-20 mx-auto rounded-2xl bg-gray-100 flex items-center justify-center mb-4">
                            <i class="fas fa-bell-slash text-4xl text-gray-300"></i>
                        </div>
                        <p class="text-gray-500 font-medium">Nenhuma notificação ainda.</p>
                        <p class="text-sm text-gray-400 mt-1">Você será notificado sobre atualizações importantes.</p>
                    </div>
                <?php else: ?>
                    <?php foreach ($notifications as $notification): ?>
                        <?php 
                            // Determine the link based on notification type
                            $notificationLink = '#';
                            if ($notification['type'] === 'message' && !empty($notification['reference_id'])) {
                                $notificationLink = url('member/dashboard') . '?openMessage=' . $notification['reference_id'];
                            }
                        ?>
                        <a href="<?= $notificationLink ?>" 
                           class="list-item <?= !$notification['is_read'] ? 'bg-red-50' : 'hover:bg-gray-50' ?> group block cursor-pointer"
                           onclick="<?php if (!$notification['is_read']): ?>markNotificationRead(<?= $notification['id'] ?>)<?php endif; ?>">
                            <div class="flex items-center gap-4 p-4">
                                <div class="list-item-icon <?= !$notification['is_read'] ? 'bg-red-100' : 'bg-gray-100' ?>">
                                    <?php if ($notification['type'] === 'message'): ?>
                                        <i class="fas fa-envelope <?= !$notification['is_read'] ? 'text-red-600' : 'text-gray-400' ?>"></i>
                                    <?php else: ?>
                                        <i class="fas fa-bell <?= !$notification['is_read'] ? 'text-red-600' : 'text-gray-400' ?>"></i>
                                    <?php endif; ?>
                                </div>
                                <div class="list-item-content flex-1">
                                    <div class="flex items-center gap-2">
                                        <span class="list-item-title"><?= htmlspecialchars($notification['title']) ?></span>
                                        <?php if (!$notification['is_read']): ?>
                                            <span class="badge badge-new">Novo</span>
                                        <?php endif; ?>
                                    </div>
                                    <p class="list-item-subtitle mt-1"><?= htmlspecialchars($notification['message']) ?></p>
                                    <p class="text-xs text-gray-400 mt-2">
                                        <i class="fas fa-clock mr-1"></i>
                                        <?= date('d/m/Y H:i', strtotime($notification['created_at'])) ?>
                                    </p>
                                </div>
                                <?php if ($notification['type'] === 'message'): ?>
                                    <div class="text-red-500">
                                        <i class="fas fa-chevron-right"></i>
                                    </div>
                                <?php elseif (!$notification['is_read']): ?>
                                    <div class="list-item-meta">
                                        <span class="btn btn-outline btn-sm" onclick="event.preventDefault(); markNotificationRead(<?= $notification['id'] ?>)">
                                            <i class="fas fa-check"></i> Marcar como lida
                                        </span>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </a>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
<script>
function markNotificationRead(id) {
    // Mark as read via AJAX (fire and forget)
    fetch('<?= url("member/notifications/mark-read") ?>/' + id);
}
</script>
</body>
</html>
