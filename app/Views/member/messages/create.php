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
    <title>Nova Mensagem - 1º de Agosto</title>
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
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-4">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-red-500 to-red-700 flex items-center justify-center shadow-md">
                        <img class="h-6 w-6 object-contain" src="<?= img('logo.png') ?>" alt="1º de Agosto">
                    </div>
                    <div>
                        <h1 class="font-bold text-lg text-gray-900">Nova Mensagem</h1>
                        <p class="text-xs text-gray-500">Enviar para administração</p>
                    </div>
                </div>
                <a href="<?= url('member/dashboard') ?>" class="flex items-center text-gray-500 hover:text-red-600 transition font-medium">
                    <i class="fas fa-arrow-left mr-2"></i> Voltar
                </a>
            </div>
        </div>
    </div>

    <div class="max-w-4xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
        <div class="form-container">
            <!-- Form Header -->
            <div class="form-header">
                <h3><i class="fas fa-pen-nib"></i> Compor Mensagem</h3>
            </div>
            
            <!-- Form Body -->
            <form action="<?= url('member/messages/store') ?>" method="POST" enctype="multipart/form-data" class="form-body">
                <div class="space-y-6">
                    <!-- Recipient -->
                    <div class="form-group">
                        <label class="form-label">
                            Destinatário <span class="required">*</span>
                        </label>
                        <div class="form-input-icon">
                            <i class="fas fa-user-tie"></i>
                            <select name="receiver_id" id="receiver_id" required class="form-input form-select">
                                <option value="">Selecione o destinatário</option>
                                <?php foreach ($admins as $admin): ?>
                                    <option value="<?= $admin['id'] ?>"><?= htmlspecialchars($admin['name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <!-- Subject -->
                    <div class="form-group">
                        <label class="form-label">
                            Assunto <span class="required">*</span>
                        </label>
                        <div class="form-input-icon">
                            <i class="fas fa-tag"></i>
                            <input type="text" name="subject" id="subject" required 
                                class="form-input"
                                placeholder="Digite o assunto da mensagem">
                        </div>
                    </div>

                    <!-- Message Body -->
                    <div class="form-group">
                        <label class="form-label">
                            Mensagem <span class="required">*</span>
                        </label>
                        <textarea name="body" id="body" rows="6" required
                            class="form-input form-textarea"
                            placeholder="Digite sua mensagem aqui..."></textarea>
                    </div>

                    <!-- Attachment -->
                    <div class="form-group">
                        <label class="form-label">Anexo (Opcional)</label>
                        <div class="border-2 border-dashed border-gray-200 rounded-xl p-6 text-center hover:border-red-400 transition bg-gray-50">
                            <div class="space-y-3">
                                <div class="w-14 h-14 mx-auto rounded-xl bg-red-50 flex items-center justify-center">
                                    <i class="fas fa-cloud-upload-alt text-2xl text-red-500"></i>
                                </div>
                                <div class="flex justify-center text-sm text-gray-600">
                                    <label for="attachment" class="relative cursor-pointer rounded-md font-semibold text-red-600 hover:text-red-500 focus-within:outline-none">
                                        <span>Carregar arquivo</span>
                                        <input id="attachment" name="attachment" type="file" class="sr-only" onchange="displayFileName(this)">
                                    </label>
                                    <p class="pl-1">ou arraste e solte</p>
                                </div>
                                <p class="text-xs text-gray-500">PDF, DOC, DOCX, PNG, JPG até 10MB</p>
                                <p id="file-name" class="text-sm text-red-600 font-medium"></p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Form Footer -->
                <div class="form-footer mt-8 -mx-8 -mb-8 px-8 py-6">
                    <a href="<?= url('member/dashboard') ?>" class="btn btn-secondary">
                        <i class="fas fa-times"></i> Cancelar
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-paper-plane"></i> Enviar Mensagem
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function displayFileName(input) {
            const fileName = input.files[0]?.name;
            const fileNameDisplay = document.getElementById('file-name');
            if (fileName) {
                fileNameDisplay.textContent = '📎 ' + fileName;
            } else {
                fileNameDisplay.textContent = '';
            }
        }
    </script>
</body>
</html>
