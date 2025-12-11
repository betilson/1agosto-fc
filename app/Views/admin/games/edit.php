<div class="max-w-4xl mx-auto pb-12">
    <!-- Header -->
    <div class="page-header">
        <div>
            <h1 class="page-title">Editar Jogo</h1>
            <p class="page-subtitle">Atualize os detalhes deste confronto.</p>
        </div>
        <a href="<?= url('/admin/games') ?>" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i>
            Voltar à Lista
        </a>
    </div>

    <form action="<?= url('/admin/games/update/' . $game['id']) ?>" method="POST" enctype="multipart/form-data">
        
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            <!-- Main Column (Left - 2/3 width) -->
            <div class="lg:col-span-2 space-y-8">
                
                <!-- Match Details Card -->
                <div class="admin-card">
                    <div class="admin-card-header">
                        <h3 class="text-sm font-semibold text-gray-900 flex items-center gap-2">
                            <span class="w-8 h-8 rounded-full bg-red-50 flex items-center justify-center text-red-600 text-sm"><i class="fas fa-trophy"></i></span>
                            Detalhes do Jogo
                        </h3>
                    </div>
                    <div class="admin-card-body">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="form-group">
                                <label class="form-label">Modalidade</label>
                                <select name="sport_category" required class="form-select">
                                    <?php 
                                    $sports = ['Futebol', 'Basquetebol', 'Andebol', 'Voleibol', 'Hóquei'];
                                    foreach($sports as $sport): ?>
                                        <option value="<?= $sport ?>" <?= $game['sport_category'] == $sport ? 'selected' : '' ?>><?= $sport ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            
                            <div class="form-group">
                                <label class="form-label">Competição</label>
                                <input type="text" name="competition" placeholder="Ex: Girabola" value="<?= htmlspecialchars($game['competition'] ?? '') ?>" class="form-input">
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Adversário</label>
                            <input type="text" name="opponent" required placeholder="Nome da equipa adversária" value="<?= htmlspecialchars($game['opponent']) ?>" class="form-input">
                        </div>

                        <!-- Score Inputs -->
                        <div class="grid grid-cols-2 gap-6">
                            <div class="form-group">
                                <label class="form-label">Golos (1º de Agosto)</label>
                                <input type="number" name="score_home" placeholder="-" value="<?= htmlspecialchars($game['score_home'] ?? '') ?>" class="form-input">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Golos (Adversário)</label>
                                <input type="number" name="score_away" placeholder="-" value="<?= htmlspecialchars($game['score_away'] ?? '') ?>" class="form-input">
                            </div>
                        </div>

                        <div class="form-group mb-0">
                            <label class="form-label">Informações Adicionais</label>
                            <textarea name="description" rows="3" class="form-textarea" placeholder="Detalhes sobre bilhetes, transmissão, etc..."><?= htmlspecialchars($game['description']) ?></textarea>
                        </div>
                    </div>
                </div>

                <!-- Media Details Card -->
                <div class="admin-card">
                    <div class="admin-card-header">
                        <h3 class="text-sm font-semibold text-gray-900 flex items-center gap-2">
                            <span class="w-8 h-8 rounded-full bg-red-50 flex items-center justify-center text-red-600 text-sm"><i class="fas fa-image"></i></span>
                            Capa do Jogo
                        </h3>
                    </div>
                    <div class="admin-card-body">
                        <div class="bg-gray-50 rounded-2xl border-2 border-dashed border-gray-200 group hover:border-red-400 hover:bg-red-50/20 transition-all duration-300 relative">
                            <input type="file" name="image" accept="image/*" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10">
                            <div class="p-8 text-center">
                                <?php if(!empty($game['image_url']) && $game['image_url'] != 'default_game.jpg'): ?>
                                    <img src="<?= url('/public/assets/img/' . $game['image_url']) ?>" class="h-32 mx-auto mb-4 rounded-lg shadow-md object-cover">
                                    <p class="text-sm text-red-600 font-bold">Imagem Atual</p>
                                    <p class="text-xs text-gray-400">Clique para substituir</p>
                                <?php else: ?>
                                    <div class="w-16 h-16 rounded-full bg-gray-200 flex items-center justify-center mx-auto mb-4 text-gray-400 group-hover:scale-110 group-hover:bg-red-100 group-hover:text-red-600 transition-all duration-300">
                                        <i class="fas fa-cloud-upload-alt text-2xl"></i>
                                    </div>
                                    <h4 class="text-gray-900 font-bold mb-1">Banner do Jogo</h4>
                                    <p class="text-sm text-gray-500">PNG, JPG ou WebP (Recomendado: 1920x1080)</p>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>

            </div> <!-- End Main Column -->

            <!-- Side Column (Right - 1/3 width) -->
            <div class="space-y-8">
                
                <!-- Schedule Card -->
                <div class="admin-card">
                    <div class="admin-card-header">
                        <h3 class="text-sm font-semibold text-gray-900 flex items-center gap-2">
                            <span class="w-8 h-8 rounded-full bg-red-50 flex items-center justify-center text-red-600 text-sm"><i class="fas fa-clock"></i></span>
                            Data & Local
                        </h3>
                    </div>
                    <div class="admin-card-body">
                        <div class="form-group">
                            <label class="form-label">Data e Hora</label>
                            <input type="datetime-local" name="date_time" required value="<?= date('Y-m-d\TH:i', strtotime($game['date_time'])) ?>" class="form-input">
                        </div>

                        <div class="form-group mb-0">
                            <label class="form-label">Estádio / Pavilhão</label>
                            <div class="relative">
                                <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"><i class="fas fa-map-marker-alt"></i></span>
                                <input type="text" name="location" required placeholder="Local do jogo" value="<?= htmlspecialchars($game['location']) ?>" class="form-input pl-11">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Featured Toggle -->
                <div class="admin-card">
                    <div class="admin-card-body">
                        <div class="flex items-start gap-4">
                            <div class="flex-1">
                                <label class="block text-sm font-bold text-gray-900 mb-1">Jogo em Destaque</label>
                                <p class="text-xs text-gray-500">Se ativo, aparecerá na homepage para venda de bilhetes com maior visibilidade.</p>
                            </div>
                            <div class="relative inline-block w-12 mr-2 align-middle select-none transition duration-200 ease-in">
                                <input type="checkbox" name="is_featured" value="1" id="toggle" <?= $game['is_featured'] ? 'checked' : '' ?> class="toggle-checkbox absolute block w-6 h-6 rounded-full bg-white border-4 appearance-none cursor-pointer border-gray-300 left-0 transition-all duration-300"/>
                                <label for="toggle" class="toggle-label block overflow-hidden h-6 rounded-full bg-gray-300 cursor-pointer transition-colors duration-300"></label>
                            </div>
                        </div>
                         <style>
                            .toggle-checkbox:checked {
                                right: 0;
                                border-color: #dc2626;
                            }
                            .toggle-checkbox:checked + .toggle-label {
                                background-color: #dc2626;
                            }
                            .toggle-checkbox {
                                right: calc(100% - 1.5rem);
                            }
                        </style>
                    </div>
                </div>

                <!-- Submit Actions -->
                <button type="submit" class="btn btn-primary btn-lg w-full">
                    <i class="fas fa-save"></i>
                    Atualizar Jogo
                </button>

            </div> <!-- End Side Column -->

        </div> <!-- End Grid -->

    </form>
</div>
