<div class="page-header">
    <div>
        <h1 class="page-title">Notificações</h1>
        <p class="page-subtitle">Acompanhe os avisos do sistema e novas mensagens.</p>
    </div>
</div>

<div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="p-4 flex items-center justify-between border-b border-gray-100">
        <div class="flex items-center gap-2">
            <span class="inline-flex items-center justify-center w-9 h-9 rounded-xl bg-red-50 text-red-600">
                <i class="fas fa-bell"></i>
            </span>
            <div>
                <p class="text-sm font-bold text-gray-900">Notificações</p>
                <p class="text-xs text-gray-500">Clique para marcar como lida</p>
            </div>
        </div>
        <span class="px-3 py-1 text-xs font-bold rounded-full bg-red-100 text-red-700">
            <?= $unreadCount ?? 0 ?> novas
        </span>
    </div>

    <?php if (empty($notifications)): ?>
        <div class="p-8 text-center text-gray-500">
            <div class="w-14 h-14 mx-auto mb-3 rounded-full bg-gray-100 flex items-center justify-center text-gray-400">
                <i class="fas fa-inbox text-xl"></i>
            </div>
            <p class="font-semibold text-gray-800">Sem notificações no momento</p>
            <p class="text-sm text-gray-500">Novos avisos aparecerão aqui.</p>
        </div>
    <?php else: ?>
        <div class="divide-y divide-gray-100">
            <?php foreach ($notifications as $notification): ?>
                <div class="p-4 <?= !$notification['is_read'] ? 'bg-red-50' : 'hover:bg-gray-50' ?> transition">
                    <div class="flex items-start justify-between gap-4">
                        <div class="flex items-start gap-3">
                            <div class="w-10 h-10 rounded-full <?= !$notification['is_read'] ? 'bg-red-100' : 'bg-gray-100' ?> flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-bell <?= !$notification['is_read'] ? 'text-red-600' : 'text-gray-400' ?>"></i>
                            </div>
                            <div>
                                <div class="flex items-center gap-2">
                                    <p class="text-sm font-bold text-gray-900"><?= htmlspecialchars($notification['title']) ?></p>
                                    <?php if (!$notification['is_read']): ?>
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-semibold bg-red-100 text-red-800">Novo</span>
                                    <?php endif; ?>
                                </div>
                                <p class="text-sm text-gray-700 mt-1"><?= htmlspecialchars($notification['message']) ?></p>
                                <p class="text-xs text-gray-500 mt-2"><?= date('d/m/Y H:i', strtotime($notification['created_at'])) ?></p>
                            </div>
                        </div>
                        <?php if (!$notification['is_read']): ?>
                            <a href="<?= url('admin/notifications/mark-read/' . $notification['id']) ?>" class="text-red-600 hover:text-red-700 text-sm font-semibold">Marcar como lida</a>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
