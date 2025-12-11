<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mensagem - 1º de Agosto</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-gray-50">
    <div class="min-h-screen py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl mx-auto">
            <div class="mb-4">
                <a href="<?= url('member/messages') ?>" class="text-red-600 hover:text-red-700 font-medium">
                    <i class="fas fa-arrow-left mr-2"></i> Voltar para Caixa de Entrada
                </a>
            </div>

            <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
                <div class="p-6 border-b border-gray-100 bg-gradient-to-r from-red-50 to-white">
                    <h3 class="text-2xl font-bold text-gray-900"><?= htmlspecialchars($message['subject']) ?></h3>
                    <div class="flex items-center gap-4 mt-3 text-sm text-gray-600">
                        <div class="flex items-center">
                            <i class="fas fa-user-circle text-red-600 mr-2"></i>
                            <span><strong>De:</strong> <?= htmlspecialchars($message['sender_name']) ?></span>
                        </div>
                        <div class="flex items-center">
                            <i class="fas fa-calendar text-red-600 mr-2"></i>
                            <span><?= date('d/m/Y H:i', strtotime($message['created_at'])) ?></span>
                        </div>
                    </div>
                </div>

                <div class="p-6">
                    <div class="prose max-w-none">
                        <p class="text-gray-700 whitespace-pre-wrap"><?= htmlspecialchars($message['body']) ?></p>
                    </div>

                    <?php if ($message['attachment_path']): ?>
                        <?php 
                            // Build proper attachment URL with public/ prefix
                            $attachmentPath = $message['attachment_path'];
                            if (strpos($attachmentPath, 'http') === 0) {
                                $attachmentUrl = $attachmentPath;
                            } elseif (strpos($attachmentPath, '/') === 0) {
                                $attachmentUrl = BASE_URL . $attachmentPath;
                            } else {
                                $attachmentUrl = BASE_URL . '/public/' . $attachmentPath;
                            }
                            $ext = strtolower(pathinfo($attachmentPath, PATHINFO_EXTENSION));
                            $isImage = in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp']);
                        ?>
                        <div class="mt-6 p-4 bg-gray-50 rounded-lg border border-gray-200">
                            <?php if ($isImage): ?>
                                <div class="mb-4">
                                    <a href="<?= $attachmentUrl ?>" target="_blank">
                                        <img src="<?= $attachmentUrl ?>" alt="Anexo" class="max-w-full max-h-96 rounded-lg shadow-sm mx-auto">
                                    </a>
                                </div>
                            <?php endif; ?>
                            <div class="flex items-center justify-between">
                                <div class="flex items-center">
                                    <i class="fas fa-paperclip text-red-600 text-xl mr-3"></i>
                                    <div>
                                        <p class="text-sm font-medium text-gray-900">Anexo</p>
                                        <p class="text-xs text-gray-500"><?= basename($message['attachment_path']) ?></p>
                                    </div>
                                </div>
                                <a href="<?= $attachmentUrl ?>" download class="px-3 py-1.5 bg-red-600 text-white text-xs font-bold rounded-lg hover:bg-red-700 transition">
                                    <i class="fas fa-download mr-1"></i> Baixar
                                </a>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="p-6 border-t border-gray-100 bg-gray-50">
                    <h4 class="text-lg font-bold text-gray-900 mb-4">Responder</h4>
                    <form action="<?= url('member/messages/reply/' . $message['id']) ?>" method="POST" enctype="multipart/form-data">
                        <div class="space-y-4">
                            <div>
                                <label for="body" class="block text-sm font-medium text-gray-700">Sua Resposta</label>
                                <textarea name="body" id="body" rows="4" required
                                    class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-red-500 focus:border-red-500 sm:text-sm"
                                    placeholder="Digite sua resposta aqui..."></textarea>
                            </div>

                            <div>
                                <label for="reply-attachment" class="block text-sm font-medium text-gray-700">Anexo (Opcional)</label>
                                <div class="mt-1 flex items-center">
                                    <label for="reply-attachment" class="cursor-pointer inline-flex items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500">
                                        <i class="fas fa-paperclip mr-2"></i> Anexar Arquivo
                                        <input id="reply-attachment" name="attachment" type="file" class="sr-only" onchange="displayReplyFileName(this)">
                                    </label>
                                    <span id="reply-file-name" class="ml-3 text-sm text-gray-600"></span>
                                </div>
                            </div>

                            <div class="flex justify-end">
                                <button type="submit"
                                    class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-red-600 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500">
                                    <i class="fas fa-reply mr-2"></i> Enviar Resposta
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        function displayReplyFileName(input) {
            const fileName = input.files[0]?.name;
            const fileNameDisplay = document.getElementById('reply-file-name');
            if (fileName) {
                fileNameDisplay.textContent = '📎 ' + fileName;
            } else {
                fileNameDisplay.textContent = '';
            }
        }
    </script>
</body>
</html>
