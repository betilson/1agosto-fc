<div class="max-w-5xl mx-auto pb-12">
    <!-- Header -->
    <div class="page-header">
        <div>
            <h1 class="page-title"><?= isset($product) ? 'Editar Produto' : 'Novo Produto' ?></h1>
            <p class="page-subtitle">Preencha os detalhes abaixo para publicar na loja.</p>
        </div>
        <a href="<?= url('/admin/shop') ?>" class="btn btn-outline">
            <i class="fas fa-arrow-left"></i>
            Voltar à Loja
        </a>
    </div>

    <form action="<?= isset($product) ? url('/admin/shop/update/' . $product['id']) : url('/admin/shop/store') ?>" method="POST" enctype="multipart/form-data">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Main Column -->
            <div class="lg:col-span-2 space-y-6">
                <div class="admin-card">
                    <div class="admin-card-header">
                        <h3 class="text-sm font-semibold text-gray-900">
                            <i class="fas fa-info-circle mr-2 text-primary-600"></i>
                            Informações Básicas
                        </h3>
                    </div>
                    <div class="admin-card-body space-y-6">
                        <div class="form-group">
                            <label class="form-label">Nome do Produto</label>
                            <input type="text" name="name" value="<?= $product['name'] ?? '' ?>" required class="form-input" placeholder="Ex: Camisola Principal 2024">
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="form-group">
                                <label class="form-label">Categoria</label>
                                <select name="category" required class="form-select">
                                    <option value="Equipamentos" <?= (isset($product) && $product['category'] == 'Equipamentos') ? 'selected' : '' ?>>Equipamentos</option>
                                    <option value="Calçado" <?= (isset($product) && $product['category'] == 'Calçado') ? 'selected' : '' ?>>Calçado</option>
                                    <option value="Acessórios" <?= (isset($product) && $product['category'] == 'Acessórios') ? 'selected' : '' ?>>Acessórios</option>
                                    <option value="Colecionáveis" <?= (isset($product) && $product['category'] == 'Colecionáveis') ? 'selected' : '' ?>>Colecionáveis</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Etiqueta (Opcional)</label>
                                <div class="flex gap-2">
                                    <input type="text" name="badge" value="<?= $product['badge'] ?? '' ?>" class="form-input" placeholder="Ex: NOVO">
                                    <select name="badge_color" class="form-select w-32">
                                        <option value="">Cor...</option>
                                        <option value="red-600" <?= (isset($product) && $product['badge_color'] == 'red-600') ? 'selected' : '' ?>>Vermelho</option>
                                        <option value="blue-600" <?= (isset($product) && $product['badge_color'] == 'blue-600') ? 'selected' : '' ?>>Azul</option>
                                        <option value="green-600" <?= (isset($product) && $product['badge_color'] == 'green-600') ? 'selected' : '' ?>>Verde</option>
                                        <option value="yellow-600" <?= (isset($product) && $product['badge_color'] == 'yellow-600') ? 'selected' : '' ?>>Amarelo</option>
                                        <option value="gray-900" <?= (isset($product) && $product['badge_color'] == 'gray-900') ? 'selected' : '' ?>>Preto</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Descrição Detalhada</label>
                            <textarea name="description" rows="6" required class="form-textarea" placeholder="Descreva as características do produto..."><?= $product['description'] ?? '' ?></textarea>
                        </div>
                    </div>
                </div>

                <div class="admin-card">
                    <div class="admin-card-header">
                        <h3 class="text-sm font-semibold text-gray-900">
                            <i class="fas fa-image mr-2 text-primary-600"></i>
                            Multimédia
                        </h3>
                    </div>
                    <div class="admin-card-body">
                        <div class="bg-gray-50 rounded-2xl border-2 border-dashed border-gray-200 group hover:border-primary-300 hover:bg-primary-50/20 transition-all relative">
                            <input type="file" name="image" accept="image/*" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10">
                            <div class="p-8 text-center space-y-3">
                                <?php if (isset($product) && $product['image']): ?>
                                    <div class="relative w-32 h-32 mx-auto">
                                        <img src="<?= img($product['image']) ?>" alt="Preview" class="w-full h-full object-cover rounded-xl shadow-sm">
                                        <div class="absolute inset-0 bg-black/40 rounded-xl flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity">
                                            <p class="text-white font-bold text-xs">Alterar</p>
                                        </div>
                                    </div>
                                    <p class="text-sm text-gray-500">Clique ou arraste para substituir a imagem</p>
                                <?php else: ?>
                                    <div class="w-16 h-16 rounded-full bg-gray-200 flex items-center justify-center mx-auto text-gray-400 group-hover:scale-110 group-hover:bg-primary-100 group-hover:text-primary-600 transition">
                                        <i class="fas fa-cloud-upload-alt text-2xl"></i>
                                    </div>
                                    <p class="text-sm text-gray-500">PNG, JPG ou WebP até 2MB</p>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Side Column -->
            <div class="space-y-6">
                <div class="admin-card">
                    <div class="admin-card-header">
                        <h3 class="text-sm font-semibold text-gray-900">
                            <i class="fas fa-tag mr-2 text-emerald-600"></i>
                            Preço & Stock
                        </h3>
                    </div>
                    <div class="admin-card-body space-y-5">
                        <div class="form-group">
                            <label class="form-label">Preço (Kz)</label>
                            <div class="relative">
                                <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 font-semibold">Kz</span>
                                <input type="number" name="price" value="<?= $product['price'] ?? '' ?>" required min="0" step="0.01" class="form-input pl-12">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Preço Antigo (Opcional)</label>
                            <div class="relative">
                                <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 font-semibold">Kz</span>
                                <input type="number" name="old_price" value="<?= $product['old_price'] ?? '' ?>" min="0" step="0.01" class="form-input pl-12" placeholder="Ex: 15000">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Stock Disponível</label>
                            <input type="number" name="stock" value="<?= $product['stock'] ?? '0' ?>" required min="0" class="form-input" placeholder="Quantidade em estoque">
                        </div>
                    </div>
                </div>

                <div class="admin-card sticky top-24">
                    <div class="admin-card-body space-y-3">
                        <button type="submit" class="btn btn-primary w-full justify-center">
                            <i class="fas fa-save"></i>
                            <?= isset($product) ? 'Salvar Alterações' : 'Publicar Produto' ?>
                        </button>
                        <a href="<?= url('/admin/shop') ?>" class="btn btn-secondary w-full justify-center">
                            Cancelar e Descartar
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
