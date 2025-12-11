<div class="max-w-2xl mx-auto">
    <!-- Page Header -->
    <div class="page-header">
        <div>
            <h1 class="page-title">Editar Cota</h1>
            <p class="page-subtitle">Actualize os dados desta cota.</p>
        </div>
        <a href="<?= url('admin/quotas') ?>" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i>
            Voltar
        </a>
    </div>

    <div class="admin-card">
        <form action="<?= url('admin/quotas/update/' . $quota['id']) ?>" method="POST">
            <div class="admin-card-body space-y-6">
                <!-- Nome -->
                <div class="form-group">
                    <label class="form-label">Nome da Cota</label>
                    <input type="text" name="name" required value="<?= htmlspecialchars($quota['name']) ?>" class="form-input" placeholder="Ex: Cota Prata">
                </div>

                <!-- Tipo de Cartão -->
                <div class="form-group">
                    <label class="form-label">Tipo de Cartão</label>
                    <select name="card_type" required class="form-select">
                        <option value="Bronze" <?= $quota['card_type'] === 'Bronze' ? 'selected' : '' ?>>🥉 Bronze</option>
                        <option value="Prata" <?= $quota['card_type'] === 'Prata' ? 'selected' : '' ?>>🥈 Prata</option>
                        <option value="Ouro" <?= $quota['card_type'] === 'Ouro' ? 'selected' : '' ?>>🥇 Ouro</option>
                        <option value="Vermelho" <?= $quota['card_type'] === 'Vermelho' ? 'selected' : '' ?>>🔴 Vermelho</option>
                        <option value="VIP" <?= $quota['card_type'] === 'VIP' ? 'selected' : '' ?>>⭐ VIP</option>
                    </select>
                </div>

                <!-- Valor -->
                <div class="form-group">
                    <label class="form-label">Valor Mensal (Kz)</label>
                    <div class="relative">
                        <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 font-bold">Kz</span>
                        <input type="number" name="amount" required min="0" step="0.01" value="<?= $quota['amount'] ?>" class="form-input pl-12" placeholder="5000.00">
                    </div>
                </div>

                <!-- Descrição -->
                <div class="form-group mb-0">
                    <label class="form-label">Descrição (opcional)</label>
                    <textarea name="description" rows="3" class="form-textarea" placeholder="Adicione uma descrição para esta cota..."><?= htmlspecialchars($quota['description'] ?? '') ?></textarea>
                </div>
            </div>

            <div class="admin-card-body border-t border-gray-100 flex justify-end gap-3 pt-6">
                <a href="<?= url('admin/quotas') ?>" class="btn btn-secondary">
                    Cancelar
                </a>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i>
                    Guardar Alterações
                </button>
            </div>
        </form>
    </div>
    
    <!-- Delete Section -->
    <div class="admin-card mt-6" style="background: linear-gradient(135deg, #fef2f2 0%, #fee2e2 100%); border-color: #fecaca;">
        <div class="admin-card-body">
            <h3 class="text-red-800 font-bold mb-2">Zona de Perigo</h3>
            <p class="text-red-600 text-sm mb-4">Esta acção não pode ser desfeita. A cota será eliminada permanentemente.</p>
            <a href="<?= url('admin/quotas/delete/' . $quota['id']) ?>" 
               onclick="return confirm('Tem certeza que deseja eliminar esta cota?')"
               class="btn btn-danger">
                <i class="fas fa-trash"></i>
                Eliminar Cota
            </a>
        </div>
    </div>
</div>
