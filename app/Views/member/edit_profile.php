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
    <title>Editar Perfil - 1º de Agosto</title>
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
                        <h1 class="font-bold text-lg text-gray-900">Editar Perfil</h1>
                        <p class="text-xs text-gray-500">Atualize suas informações</p>
                    </div>
                </div>
                <a href="<?= url('member/dashboard') ?>" class="text-gray-500 hover:text-red-600 transition">
                    <i class="fas fa-times text-xl"></i>
                </a>
            </div>
        </div>
    </div>

    <div class="max-w-4xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
        <div class="form-container">
            <form action="<?= url('member/profile/update') ?>" method="POST" enctype="multipart/form-data">
                <!-- Profile Photo Section -->
                <div class="bg-gradient-to-r from-red-50 to-white p-8 border-b border-gray-100">
                    <div class="flex flex-col md:flex-row items-center gap-6">
                        <div class="relative group">
                            <div class="w-32 h-32 rounded-2xl overflow-hidden border-4 border-white shadow-xl bg-gray-100 flex items-center justify-center">
                                <?php if (!empty($member['profile_photo'])): ?>
                                    <img id="preview" src="<?= url($member['profile_photo']) ?>" alt="Foto" class="w-full h-full object-cover">
                                <?php else: ?>
                                    <i id="preview-icon" class="fas fa-user text-5xl text-gray-400"></i>
                                    <img id="preview" src="#" alt="Preview" class="w-full h-full object-cover hidden">
                                <?php endif; ?>
                            </div>
                            <label for="profile_photo" class="absolute -bottom-2 -right-2 w-10 h-10 bg-gradient-to-br from-red-500 to-red-700 text-white rounded-xl flex items-center justify-center cursor-pointer hover:from-red-600 hover:to-red-800 transition shadow-lg transform hover:scale-110">
                                <i class="fas fa-camera"></i>
                                <input type="file" id="profile_photo" name="profile_photo" accept="image/*" class="hidden" onchange="previewImage(event)">
                            </label>
                        </div>
                        <div class="text-center md:text-left">
                            <h3 class="text-2xl font-bold text-gray-900"><?= htmlspecialchars($member['name']) ?></h3>
                            <p class="text-sm text-gray-600 mt-1"><?= htmlspecialchars($member['email']) ?></p>
                            <div class="flex items-center justify-center md:justify-start gap-2 mt-3">
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-red-100 text-red-800">
                                    <i class="fas fa-id-card mr-1"></i> <?= htmlspecialchars($member['card_number']) ?>
                                </span>
                            </div>
                            <p class="text-xs text-gray-500 mt-3">
                                <i class="fas fa-info-circle mr-1"></i> Clique no ícone da câmera para alterar sua foto
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Form Fields -->
                <div class="form-body space-y-8">
                    <!-- Personal Information Section -->
                    <div>
                        <h4 class="text-lg font-bold text-gray-900 mb-6 flex items-center">
                            <div class="w-8 h-8 rounded-lg bg-red-100 flex items-center justify-center mr-3">
                                <i class="fas fa-user-circle text-red-600"></i>
                            </div>
                            Informações Pessoais
                        </h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="form-group">
                                <label class="form-label">Nome Completo</label>
                                <input type="text" name="name" id="name" value="<?= htmlspecialchars($member['name']) ?>" disabled
                                    class="form-input bg-gray-50 text-gray-500 cursor-not-allowed">
                                <p class="form-help">Este campo não pode ser alterado</p>
                            </div>
                            
                            <div class="form-group">
                                <label class="form-label">Email</label>
                                <input type="email" name="email" id="email" value="<?= htmlspecialchars($member['email']) ?>" disabled
                                    class="form-input bg-gray-50 text-gray-500 cursor-not-allowed">
                                <p class="form-help">Este campo não pode ser alterado</p>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Categoria</label>
                                <input type="text" name="category" id="category" value="<?= htmlspecialchars($member['category']) ?>" disabled
                                    class="form-input bg-gray-50 text-gray-500 cursor-not-allowed">
                                <p class="form-help">Este campo não pode ser alterado</p>
                            </div>

                            <div class="form-group">
                                <label class="form-label">
                                    Telefone <span class="text-red-500">*</span>
                                </label>
                                <div class="form-input-icon">
                                    <i class="fas fa-phone"></i>
                                    <input type="tel" name="phone" id="phone" value="<?= isset($member['phone']) ? htmlspecialchars($member['phone']) : '' ?>" required
                                        placeholder="+244 923 456 789"
                                        class="form-input">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Location Section -->
                    <div class="border-t border-gray-200 pt-8">
                        <h4 class="text-lg font-bold text-gray-900 mb-6 flex items-center">
                            <div class="w-8 h-8 rounded-lg bg-red-100 flex items-center justify-center mr-3">
                                <i class="fas fa-map-marker-alt text-red-600"></i>
                            </div>
                            Localização
                        </h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="form-group">
                                <label class="form-label">
                                    Província <span class="text-red-500">*</span>
                                </label>
                                <div class="form-input-icon">
                                    <i class="fas fa-map"></i>
                                    <select name="province" id="province" required onchange="updateMunicipalities()"
                                        class="form-input form-select">
                                        <option value="">Selecione a província</option>
                                        <option value="Bengo" <?= (isset($member['province']) && $member['province'] == 'Bengo') ? 'selected' : '' ?>>Bengo</option>
                                        <option value="Benguela" <?= (isset($member['province']) && $member['province'] == 'Benguela') ? 'selected' : '' ?>>Benguela</option>
                                        <option value="Bié" <?= (isset($member['province']) && $member['province'] == 'Bié') ? 'selected' : '' ?>>Bié</option>
                                        <option value="Cabinda" <?= (isset($member['province']) && $member['province'] == 'Cabinda') ? 'selected' : '' ?>>Cabinda</option>
                                        <option value="Cuando Cubango" <?= (isset($member['province']) && $member['province'] == 'Cuando Cubango') ? 'selected' : '' ?>>Cuando Cubango</option>
                                        <option value="Cuanza Norte" <?= (isset($member['province']) && $member['province'] == 'Cuanza Norte') ? 'selected' : '' ?>>Cuanza Norte</option>
                                        <option value="Cuanza Sul" <?= (isset($member['province']) && $member['province'] == 'Cuanza Sul') ? 'selected' : '' ?>>Cuanza Sul</option>
                                        <option value="Cunene" <?= (isset($member['province']) && $member['province'] == 'Cunene') ? 'selected' : '' ?>>Cunene</option>
                                        <option value="Huambo" <?= (isset($member['province']) && $member['province'] == 'Huambo') ? 'selected' : '' ?>>Huambo</option>
                                        <option value="Huíla" <?= (isset($member['province']) && $member['province'] == 'Huíla') ? 'selected' : '' ?>>Huíla</option>
                                        <option value="Luanda" <?= (isset($member['province']) && $member['province'] == 'Luanda') ? 'selected' : '' ?>>Luanda</option>
                                        <option value="Lunda Norte" <?= (isset($member['province']) && $member['province'] == 'Lunda Norte') ? 'selected' : '' ?>>Lunda Norte</option>
                                        <option value="Lunda Sul" <?= (isset($member['province']) && $member['province'] == 'Lunda Sul') ? 'selected' : '' ?>>Lunda Sul</option>
                                        <option value="Malanje" <?= (isset($member['province']) && $member['province'] == 'Malanje') ? 'selected' : '' ?>>Malanje</option>
                                        <option value="Moxico" <?= (isset($member['province']) && $member['province'] == 'Moxico') ? 'selected' : '' ?>>Moxico</option>
                                        <option value="Namibe" <?= (isset($member['province']) && $member['province'] == 'Namibe') ? 'selected' : '' ?>>Namibe</option>
                                        <option value="Uíge" <?= (isset($member['province']) && $member['province'] == 'Uíge') ? 'selected' : '' ?>>Uíge</option>
                                        <option value="Zaire" <?= (isset($member['province']) && $member['province'] == 'Zaire') ? 'selected' : '' ?>>Zaire</option>
                                    </select>
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="form-label">
                                    Município <span class="text-red-500">*</span>
                                </label>
                                <div class="form-input-icon">
                                    <i class="fas fa-building"></i>
                                    <select name="municipality" id="municipality" required
                                        class="form-input form-select">
                                        <option value="">Selecione o município</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="form-group mt-6">
                            <label class="form-label">
                                Endereço Completo <span class="text-red-500">*</span>
                            </label>
                            <div class="form-input-icon">
                                <i class="fas fa-home" style="top: 20px;"></i>
                                <textarea name="address" id="address" rows="3" required
                                    placeholder="Rua, número, bairro..."
                                    class="form-input form-textarea"><?= isset($member['address']) ? htmlspecialchars($member['address']) : '' ?></textarea>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="form-footer">
                    <a href="<?= url('member/dashboard') ?>" class="btn btn-secondary">
                        <i class="fas fa-times"></i> Cancelar
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Salvar Alterações
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Municipalities by province
        const municipalities = {
            'Bengo': ['Ambriz', 'Bula Atumba', 'Dande', 'Dembos', 'Nambuangongo', 'Pango Aluquém'],
            'Benguela': ['Balombo', 'Baía Farta', 'Benguela', 'Bocoio', 'Caimbambo', 'Catumbela', 'Chongorói', 'Cubal', 'Ganda', 'Lobito'],
            'Bié': ['Andulo', 'Camacupa', 'Catabola', 'Chinguar', 'Chitembo', 'Cuemba', 'Cunhinga', 'Cuíto', 'Nharea'],
            'Cabinda': ['Belize', 'Buco-Zau', 'Cabinda', 'Cacongo'],
            'Cuando Cubango': ['Calai', 'Cuangar', 'Cuchi', 'Cuito Cuanavale', 'Dirico', 'Mavinga', 'Menongue', 'Nankova', 'Rivungo'],
            'Cuanza Norte': ['Ambaca', 'Banga', 'Bolongongo', 'Cambambe', 'Cazengo', 'Golungo Alto', 'Gonguembo', 'Lucala', 'Quiculungo', 'Samba Cajú'],
            'Cuanza Sul': ['Amboim', 'Cassongue', 'Cela', 'Conda', 'Ebo', 'Libolo', 'Mussende', 'Porto Amboim', 'Quibala', 'Quilenda', 'Seles', 'Sumbe', 'Waku Kungo'],
            'Cunene': ['Cahama', 'Cuanhama', 'Curoca', 'Cuvelai', 'Namacunde', 'Ombadja'],
            'Huambo': ['Bailundo', 'Cachiungo', 'Caála', 'Ecunha', 'Huambo', 'Londuimbali', 'Longonjo', 'Mungo', 'Tchicala-Tcholoanga', 'Tchindjenje', 'Ukuma'],
            'Huíla': ['Caconda', 'Cacula', 'Caluquembe', 'Chiange', 'Chibia', 'Chicomba', 'Chipindo', 'Cuvango', 'Humpata', 'Jamba', 'Lubango', 'Matala', 'Quilengues', 'Quipungo'],
            'Luanda': ['Belas', 'Cacuaco', 'Cazenga', 'Ícolo e Bengo', 'Luanda', 'Quiçama', 'Talatona', 'Viana', 'Kilamba Kiaxi'],
            'Lunda Norte': ['Cambulo', 'Capenda-Camulemba', 'Caungula', 'Chitato', 'Cuango', 'Cuílo', 'Lubalo', 'Lucapa', 'Xá-Muteba'],
            'Lunda Sul': ['Cacolo', 'Dala', 'Muconda', 'Saurimo'],
            'Malanje': ['Cacuso', 'Calandula', 'Cambundi-Catembo', 'Cangandala', 'Caombo', 'Cuaba Nzogo', 'Cunda-Dia-Baze', 'Luquembo', 'Malanje', 'Marimba', 'Massango', 'Mucari', 'Quela', 'Quirima'],
            'Moxico': ['Alto Zambeze', 'Bundas', 'Camanongue', 'Cameia', 'Léua', 'Luau', 'Luacano', 'Luchazes', 'Moxico'],
            'Namibe': ['Bibala', 'Camucuio', 'Moçâmedes', 'Tômbwa', 'Virei'],
            'Uíge': ['Alto Cauale', 'Ambuíla', 'Bembe', 'Buengas', 'Bungo', 'Damba', 'Macocola', 'Milunga', 'Mucaba', 'Negage', 'Puri', 'Quimbele', 'Quitexe', 'Sanza Pombo', 'Songo', 'Uíge', 'Zombo'],
            'Zaire': ['Cuimba', 'Mbanza Congo', 'Nóqui', 'Nzeto', 'Soyo', 'Tomboco']
        };

        function updateMunicipalities() {
            const provinceSelect = document.getElementById('province');
            const municipalitySelect = document.getElementById('municipality');
            const selectedProvince = provinceSelect.value;
            
            // Clear current options
            municipalitySelect.innerHTML = '<option value="">Selecione o município</option>';
            
            // Add municipalities for selected province
            if (selectedProvince && municipalities[selectedProvince]) {
                municipalities[selectedProvince].forEach(municipality => {
                    const option = document.createElement('option');
                    option.value = municipality;
                    option.textContent = municipality;
                    <?php if (isset($member['municipality'])): ?>
                    if (municipality === '<?= htmlspecialchars($member['municipality']) ?>') {
                        option.selected = true;
                    }
                    <?php endif; ?>
                    municipalitySelect.appendChild(option);
                });
            }
        }

        // Initialize municipalities on page load
        document.addEventListener('DOMContentLoaded', function() {
            updateMunicipalities();
        });

        function previewImage(event) {
            const file = event.target.files[0];
            if (file) {
                // Check file size (max 2MB)
                if (file.size > 2 * 1024 * 1024) {
                    alert('O arquivo é muito grande. O tamanho máximo é 2MB.');
                    event.target.value = '';
                    return;
                }

                // Check file type
                const validTypes = ['image/jpeg', 'image/png', 'image/gif'];
                if (!validTypes.includes(file.type)) {
                    alert('Tipo de arquivo inválido. Use JPG, PNG ou GIF.');
                    event.target.value = '';
                    return;
                }

                const reader = new FileReader();
                reader.onload = function(e) {
                    const preview = document.getElementById('preview');
                    const icon = document.getElementById('preview-icon');
                    preview.src = e.target.result;
                    preview.classList.remove('hidden');
                    if (icon) icon.classList.add('hidden');
                }
                reader.readAsDataURL(file);
            }
        }
    </script>
</body>
</html>
