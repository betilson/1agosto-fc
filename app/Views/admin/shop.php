<div class="page-header">
    <div>
        <h1 class="page-title">Loja Online</h1>
        <p class="page-subtitle">Gerencie o catálogo de produtos oficiais.</p>
    </div>
    <button onclick="openProductModal()" class="btn btn-primary">
        <i class="fas fa-plus"></i>
        Novo Produto
    </button>
</div>

<?php if (empty($products)): ?>
    <div class="admin-card">
        <div class="empty-state">
            <div class="empty-state-icon">
                <i class="fas fa-store"></i>
            </div>
            <h3 class="text-lg font-semibold text-gray-800">Nenhum produto cadastrado</h3>
            <p class="text-sm text-gray-500">Adicione o primeiro item da loja para começar a vender.</p>
            <button onclick="openProductModal()" class="btn btn-primary mt-4">
                <i class="fas fa-plus"></i>
                Adicionar Produto
            </button>
        </div>
    </div>
<?php else: ?>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
        <?php foreach ($products as $product): ?>
        <div class="admin-card group">
            <div class="relative aspect-[4/3] bg-gray-50 overflow-hidden rounded-t-2xl">
                <img src="<?= img($product['image']) ?>" alt="<?= htmlspecialchars($product['name']) ?>" class="w-full h-full object-cover object-center group-hover:scale-110 transition duration-700 ease-out">
                <div class="absolute inset-0 bg-gradient-to-t from-black/40 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity"></div>
                <?php if (!empty($product['badge'])): ?>
                <span class="absolute top-4 left-4 badge badge-warning uppercase tracking-wider shadow-sm">
                    <?= htmlspecialchars($product['badge']) ?>
                </span>
                <?php endif; ?>
                <div class="absolute bottom-4 right-4 flex gap-2 translate-y-6 group-hover:translate-y-0 transition-transform">
                    <button type="button"
                        onclick='openProductModal(<?= json_encode([
                            "id" => $product['id'],
                            "name" => $product['name'],
                            "category" => $product['category'],
                            "badge" => $product['badge'],
                            "badge_color" => $product['badge_color'],
                            "description" => $product['description'],
                            "price" => $product['price'],
                            "old_price" => $product['old_price'],
                            "stock" => $product['stock'],
                            "image" => $product['image'],
                            "image_url" => img($product['image'])
                        ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>)'
                        class="action-btn action-btn-edit" title="Editar">
                        <i class="fas fa-pen text-sm"></i>
                    </button>
                    <a href="<?= url('/admin/shop/delete/' . $product['id']) ?>" onclick="return confirm('Tem certeza que deseja eliminar este produto?')" class="action-btn action-btn-delete" title="Eliminar">
                        <i class="fas fa-trash text-sm"></i>
                    </a>
                </div>
            </div>
            <div class="admin-card-body">
                <div class="flex items-center justify-between mb-2">
                    <span class="badge badge-gray">
                        <?= htmlspecialchars($product['category']) ?>
                    </span>
                    <?php if($product['stock'] < 10): ?>
                        <span class="badge badge-warning flex items-center gap-1">
                            <i class="fas fa-exclamation-circle text-xs"></i> Baixo Stock
                        </span>
                    <?php endif; ?>
                </div>
                <h3 class="text-base font-semibold text-gray-900 line-clamp-2 min-h-[3.5rem]"><a><?= htmlspecialchars($product['name']) ?></a></h3>
                <div class="flex items-end justify-between pt-4 border-t border-gray-100">
                    <div>
                        <p class="text-xs text-gray-400 font-medium">Preço</p>
                        <p class="text-xl font-black text-gray-900">
                            <?= number_format($product['price'], 0, ',', '.') ?><span class="text-sm font-semibold text-gray-500 ml-1">Kz</span>
                        </p>
                    </div>
                    <div class="text-right">
                        <p class="text-xs text-gray-400 font-medium">Stock</p>
                        <p class="font-semibold text-gray-700">
                            <?= $product['stock'] ?> <span class="text-xs font-normal text-gray-400">un</span>
                        </p>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<!-- Novo/Editar Produto Modal -->
<div id="productModal" class="fixed inset-0 z-50 hidden">
    <div class="absolute inset-0 bg-black/60 backdrop-blur-sm opacity-0 transition-opacity" id="productModalBackdrop" onclick="closeProductModal()"></div>
    <div class="absolute inset-0 flex items-start sm:items-center justify-center p-4 overflow-y-auto">
        <div class="admin-card w-full max-w-2xl my-4 sm:my-8 transform scale-95 opacity-0 transition-all duration-200" id="productModalContent">
            <!-- Header fixo -->
            <div class="admin-card-header sticky top-0 bg-white z-10">
                <h3 id="productModalTitle" class="text-sm font-semibold text-gray-900">
                    <i class="fas fa-box mr-2 text-red-600"></i>
                    Novo Produto
                </h3>
                <button type="button" onclick="closeProductModal()" class="action-btn action-btn-delete" title="Fechar">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            
            <form id="productForm" action="<?= url('/admin/shop/store') ?>" method="POST" enctype="multipart/form-data">
                <div class="admin-card-body space-y-4">
                    <!-- Row 1: Nome -->
                    <div class="form-group mb-0">
                        <label class="form-label">Nome do Produto</label>
                        <input type="text" name="name" required class="form-input" placeholder="Ex: Camisola Principal 2024">
                    </div>
                    
                    <!-- Row 2: Categoria + Etiqueta -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="form-group mb-0">
                            <label class="form-label">Categoria</label>
                            <select name="category" required class="form-select">
                                <option value="Equipamentos">Equipamentos</option>
                                <option value="Calçado">Calçado</option>
                                <option value="Acessórios">Acessórios</option>
                                <option value="Colecionáveis">Colecionáveis</option>
                            </select>
                        </div>
                        <div class="form-group mb-0">
                            <label class="form-label">Etiqueta (Opcional)</label>
                            <div class="flex gap-2">
                                <input type="text" name="badge" class="form-input flex-1" placeholder="Ex: NOVO">
                                <select name="badge_color" class="form-select w-24">
                                    <option value="">Cor</option>
                                    <option value="red-600">🔴</option>
                                    <option value="blue-600">🔵</option>
                                    <option value="green-600">🟢</option>
                                    <option value="yellow-600">🟡</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Row 3: Preço + Stock + Preço Antigo -->
                    <div class="grid grid-cols-3 gap-4">
                        <div class="form-group mb-0">
                            <label class="form-label">Preço (Kz)</label>
                            <input type="number" name="price" required min="0" step="0.01" class="form-input" placeholder="15000">
                        </div>
                        <div class="form-group mb-0">
                            <label class="form-label">Preço Antigo</label>
                            <input type="number" name="old_price" min="0" step="0.01" class="form-input" placeholder="18000">
                        </div>
                        <div class="form-group mb-0">
                            <label class="form-label">Stock</label>
                            <input type="number" name="stock" required min="0" class="form-input" placeholder="50">
                        </div>
                    </div>
                    
                    <!-- Row 4: Descrição (mais compacta) -->
                    <div class="form-group mb-0">
                        <label class="form-label">Descrição</label>
                        <textarea name="description" rows="2" required class="form-textarea" style="min-height: 70px;" placeholder="Descreva as características do produto..."></textarea>
                    </div>
                    
                    <!-- Row 5: Imagem (mais compacta) -->
                    <div class="form-group mb-0">
                        <label class="form-label">Imagem do Produto</label>
                        <div class="bg-gray-50 rounded-xl border-2 border-dashed border-gray-200 hover:border-red-400 hover:bg-red-50/20 transition-all relative">
                            <input type="file" name="image" accept="image/*" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10">
                            <div id="productImagePlaceholder" class="p-4 text-center flex items-center justify-center gap-4">
                                <div class="w-10 h-10 rounded-full bg-gray-200 flex items-center justify-center text-gray-400 flex-shrink-0">
                                    <i class="fas fa-cloud-upload-alt"></i>
                                </div>
                                <div class="text-left">
                                    <p class="text-sm font-medium text-gray-700">Clique para enviar imagem</p>
                                    <p class="text-xs text-gray-400">PNG, JPG ou WebP até 2MB</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Footer fixo -->
                <div class="admin-card-body border-t border-gray-100 flex justify-end gap-3 py-4 sticky bottom-0 bg-white">
                    <button type="button" onclick="closeProductModal()" class="btn btn-secondary">
                        Cancelar
                    </button>
                    <button type="submit" id="productSubmitButton" class="btn btn-primary">
                        <i class="fas fa-save"></i>
                        Publicar Produto
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
const productModal = document.getElementById('productModal');
const backdrop = document.getElementById('productModalBackdrop');
const modalContent = document.getElementById('productModalContent');
const productForm = document.getElementById('productForm');
const productModalTitle = document.getElementById('productModalTitle');
const productSubmitButton = document.getElementById('productSubmitButton');
const imagePlaceholder = document.getElementById('productImagePlaceholder');
const defaultFormAction = productForm.getAttribute('action');
const defaultModalTitle = productModalTitle.innerHTML;
const defaultSubmitHTML = productSubmitButton.innerHTML;
const defaultImagePlaceholderHTML = imagePlaceholder.innerHTML;
const updateProductBaseUrl = '<?= url('/admin/shop/update') ?>';

function openProductModal(productData = null) {
    resetProductForm();

    const isEdit = !!productData;

    if (isEdit) {
        productModalTitle.innerHTML = '<i class="fas fa-pen mr-2 text-red-600"></i>Editar Produto';
        productSubmitButton.innerHTML = '<i class="fas fa-save"></i> Salvar Alterações';
        productForm.setAttribute('action', `${updateProductBaseUrl}/${productData.id}`);

        productForm.querySelector('[name="name"]').value = productData.name ?? '';
        productForm.querySelector('[name="category"]').value = productData.category ?? '';
        productForm.querySelector('[name="badge"]').value = productData.badge ?? '';
        productForm.querySelector('[name="badge_color"]').value = productData.badge_color ?? '';
        productForm.querySelector('[name="description"]').value = productData.description ?? '';
        productForm.querySelector('[name="price"]').value = productData.price ?? '';
        productForm.querySelector('[name="old_price"]').value = productData.old_price ?? '';
        productForm.querySelector('[name="stock"]').value = productData.stock ?? 0;

        const previewUrl = productData.image_url || '<?= img('default_product.png') ?>';
        imagePlaceholder.innerHTML = `
            <div class="flex items-center gap-4">
                <img src="${previewUrl}" alt="Preview" class="w-16 h-16 object-cover rounded-lg shadow-sm flex-shrink-0">
                <div class="text-left">
                    <p class="text-sm font-medium text-gray-700">Alterar imagem</p>
                    <p class="text-xs text-gray-400">Clique para substituir</p>
                </div>
            </div>
        `;
    }

    productModal.classList.remove('hidden');
    void productModal.offsetWidth;
    backdrop.classList.remove('opacity-0');
    backdrop.classList.add('opacity-100');
    modalContent.classList.remove('scale-95', 'opacity-0');
    modalContent.classList.add('scale-100', 'opacity-100');
    document.body.style.overflow = 'hidden';
}

function closeProductModal() {
    backdrop.classList.remove('opacity-100');
    backdrop.classList.add('opacity-0');
    modalContent.classList.remove('scale-100', 'opacity-100');
    modalContent.classList.add('scale-95', 'opacity-0');

    setTimeout(() => {
        productModal.classList.add('hidden');
        document.body.style.overflow = '';
        resetProductForm();
    }, 200);
}

function resetProductForm() {
    productForm.reset();
    productForm.setAttribute('action', defaultFormAction);
    productModalTitle.innerHTML = defaultModalTitle;
    productSubmitButton.innerHTML = defaultSubmitHTML;
    imagePlaceholder.innerHTML = defaultImagePlaceholderHTML;
}

document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeProductModal();
    }
});
</script>
