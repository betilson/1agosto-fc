<div class="container mx-auto pb-12">
    <!-- Page Header -->
    <div class="page-header">
        <div>
            <h1 class="page-title">Nova Notícia</h1>
            <p class="page-subtitle">Crie e publique conteúdo para o site.</p>
        </div>
        <a href="<?= url('admin/news') ?>" class="btn btn-outline">
            <i class="fas fa-arrow-left"></i>
            Voltar
        </a>
    </div>

    <!-- Form -->
    <div class="admin-card max-w-4xl mx-auto">
        <form action="<?= url('admin/news/store') ?>" method="POST">
            <div class="admin-card-body space-y-6">
                <div class="form-group">
                    <label class="form-label">Título da Notícia</label>
                    <input type="text" name="title" required class="form-input" placeholder="Ex: 1º de Agosto vence clássico">
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="form-group">
                        <label class="form-label">Categoria</label>
                        <select name="category" required class="form-select">
                            <option value="">Selecione...</option>
                            <option value="football" <?= ($category === 'football') ? 'selected' : '' ?>>Futebol</option>
                            <option value="modalities" <?= ($category === 'modalities') ? 'selected' : '' ?>>Modalidades</option>
                            <option value="club" <?= ($category === 'club') ? 'selected' : '' ?>>Institucional</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">URL da Imagem</label>
                        <input type="text" name="image_url" class="form-input" placeholder="https://...">
                        <p class="form-helper">Opcional: utilize uma imagem em alta resolução (recomendado 1200x800).</p>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Conteúdo</label>
                    <textarea name="content" rows="12" required class="form-textarea" placeholder="Escreva o conteúdo da notícia aqui..."></textarea>
                </div>
            </div>
            <div class="admin-card-body border-t border-gray-100 flex justify-end gap-3 pt-6">
                <a href="<?= url('admin/news') ?>" class="btn btn-secondary">
                    Cancelar
                </a>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i>
                    Publicar Notícia
                </button>
            </div>
        </form>
    </div>
</div>