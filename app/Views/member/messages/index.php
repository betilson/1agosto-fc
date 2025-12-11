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
    <title>Mensagens - 1º de Agosto</title>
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
                        <h1 class="font-bold text-lg text-gray-900">Mensagens</h1>
                        <p class="text-xs text-gray-500">Caixa de entrada</p>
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
            <div class="card-header flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                <div>
                    <h3><i class="fas fa-inbox text-red-600 mr-2"></i>Caixa de Entrada</h3>
                    <p class="text-sm text-gray-500 mt-1">
                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                            <?= $unreadCount ?> não lidas
                        </span>
                    </p>
                </div>
                <a href="<?= url('member/messages/create') ?>" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Nova Mensagem
                </a>
            </div>

            <!-- Messages List -->
            <div class="divide-y divide-gray-100">
                <?php if (empty($messages)): ?>
                    <div class="p-12 text-center">
                        <div class="w-20 h-20 mx-auto rounded-2xl bg-gray-100 flex items-center justify-center mb-4">
                            <i class="fas fa-inbox text-4xl text-gray-300"></i>
                        </div>
                        <p class="text-gray-500 font-medium">Nenhuma mensagem ainda.</p>
                        <p class="text-sm text-gray-400 mt-1">Clique em "Nova Mensagem" para começar.</p>
                    </div>
                <?php else: ?>
                    <?php foreach ($messages as $message): ?>
                        <a href="<?= url('member/messages/' . $message['id']) ?>" class="list-item hover:bg-red-50 group">
                            <div class="list-item-icon <?= !$message['is_read'] ? 'bg-red-100' : '' ?>">
                                <i class="fas fa-user <?= !$message['is_read'] ? 'text-red-600' : 'text-gray-400' ?>"></i>
                            </div>
                            <div class="list-item-content">
                                <div class="flex items-center gap-2">
                                    <span class="list-item-title group-hover:text-red-600 transition"><?= htmlspecialchars($message['sender_name']) ?></span>
                                    <?php if (!$message['is_read']): ?>
                                        <span class="badge badge-new">Novo</span>
                                    <?php endif; ?>
                                </div>
                                <p class="text-sm font-medium text-gray-700 truncate mt-0.5"><?= htmlspecialchars($message['subject']) ?></p>
                                <p class="list-item-subtitle truncate"><?= substr(htmlspecialchars($message['body']), 0, 100) ?>...</p>
                            </div>
                            <div class="list-item-meta flex items-center gap-3">
                                <?php if ($message['attachment_path']): ?>
                                    <i class="fas fa-paperclip text-gray-400"></i>
                                <?php endif; ?>
                                <span class="text-xs text-gray-500"><?= date('d/m/Y H:i', strtotime($message['created_at'])) ?></span>
                                <i class="fas fa-chevron-right text-gray-300 group-hover:text-red-400 transition"></i>
                            </div>
                        </a>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>
