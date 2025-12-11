<div class="max-w-2xl mx-auto">
    <!-- Page Header -->
    <div class="page-header">
        <div>
            <h1 class="page-title">Nova Cota</h1>
            <p class="page-subtitle">Configure uma nova cota. Qualquer sócio pode receber qualquer tipo de cota.</p>
        </div>
        <a href="<?= url('admin/quotas') ?>" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i>
            Voltar
        </a>
    </div>

    <div class="admin-card">
        <form action="<?= url('admin/quotas/store') ?>" method="POST">
            <div class="admin-card-body space-y-6">
                <!-- Nome -->
                <div class="form-group">
                    <label class="form-label">Nome da Cota</label>
                    <input type="text" name="name" required class="form-input" placeholder="Ex: Cota Prata">
                </div>

                <!-- Tipo de Cartão -->
                <div class="form-group">
                    <label class="form-label">Tipo de Cartão</label>
                    <select name="card_type" required class="form-select">
                        <option value="">Selecione o tipo</option>
                        <option value="Bronze">🥉 Bronze</option>
                        <option value="Prata">🥈 Prata</option>
                        <option value="Ouro">🥇 Ouro</option>
                        <option value="Vermelho">🔴 Vermelho</option>
                        <option value="VIP">⭐ VIP</option>
                    </select>
                </div>

                <!-- Categoria (hidden, default to Geral) -->
                <input type="hidden" name="category" value="Geral">

                <!-- Valor -->
                <div class="form-group">
                    <label class="form-label">Valor Mensal (Kz)</label>
                    <div class="relative">
                        <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 font-bold">Kz</span>
                        <input type="number" name="amount" required min="0" step="0.01" class="form-input pl-12" placeholder="5000.00">
                    </div>
                </div>

                <!-- Descrição -->
                <div class="form-group mb-0">
                    <label class="form-label">Descrição (opcional)</label>
                    <textarea name="description" rows="3" class="form-textarea" placeholder="Adicione uma descrição para esta cota..."></textarea>
                </div>
            </div>

            <div class="admin-card-body border-t border-gray-100 flex justify-end gap-3 pt-6">
                <a href="<?= url('admin/quotas') ?>" class="btn btn-secondary">
                    Cancelar
                </a>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i>
                    Guardar Cota
                </button>
            </div>
        </form>
    </div>
</div>
