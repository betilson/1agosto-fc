<?php
/**
 * Admin - Editar Sócio
 */
?>
<div class="page-header">
    <div>
        <h1 class="page-title">Editar Sócio</h1>
        <p class="page-subtitle">Atualizar as informações do sócio.</p>
    </div>
    <div class="flex gap-3">
        <a href="<?= url('admin/members') ?>" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Voltar
        </a>
    </div>
</div>

<div class="max-w-4xl mx-auto">
    <!-- Feedback Messages -->
    <?php if (isset($_SESSION['error'])): ?>
        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded-r-lg shadow-sm flex items-center" role="alert">
            <i class="fas fa-exclamation-circle text-xl mr-3"></i>
            <div>
                <p class="font-bold">Erro</p>
                <p><?= $_SESSION['error'] ?></p>
            </div>
            <?php unset($_SESSION['error']); ?>
        </div>
    <?php endif; ?>

    <div class="admin-card">
        <div class="admin-card-header bg-gray-50 border-b border-gray-100">
            <h3 class="font-bold text-lg text-gray-800 flex items-center">
                <i class="fas fa-user-edit mr-3 text-red-600"></i> Dados do Sócio
            </h3>
        </div>
        
        <form action="<?= url('admin/members/update/' . $member['id']) ?>" method="POST" class="p-6">
            <div class="space-y-6">
                <!-- Basic Info Section -->
                <div class="bg-gray-50 p-4 rounded-xl border border-gray-200">
                    <h4 class="text-sm font-bold text-gray-500 uppercase tracking-wider mb-4 border-b border-gray-200 pb-2">Informações Pessoais</h4>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Nome Completo *</label>
                            <input type="text" name="name" required value="<?= htmlspecialchars($member['name']) ?>" 
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500 transition">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Email *</label>
                            <input type="email" name="email" required value="<?= htmlspecialchars($member['email']) ?>" 
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500 transition">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Telefone</label>
                            <input type="text" name="phone" value="<?= htmlspecialchars($member['phone'] ?? '') ?>" placeholder="+244 9XX XXX XXX" 
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500 transition">
                        </div>
                    </div>
                </div>

                <!-- Membership Info Section -->
                <div class="bg-gray-50 p-4 rounded-xl border border-gray-200">
                    <h4 class="text-sm font-bold text-gray-500 uppercase tracking-wider mb-4 border-b border-gray-200 pb-2">Dados de Filiação</h4>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Category -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Categoria *</label>
                            <select name="category" id="memberCategory" onchange="toggleMemberFields()" required 
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500 transition bg-white">
                                <option value="">Selecione...</option>
                                <?php
                                $categories = [
                                    'Oficiais Generais', 'Oficiais Superiores', 'Oficiais Capitães', 
                                    'Oficiais Subalternos', 'Sargento', 'Civil', 'VIP'
                                ];
                                foreach ($categories as $cat) {
                                    $selected = ($member['category'] === $cat) ? 'selected' : '';
                                    echo "<option value=\"$cat\" $selected>$cat</option>";
                                }
                                ?>
                            </select>
                        </div>
                        
                        <!-- Card Type -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Tipo de Cartão *</label>
                            <select name="card_type" required 
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500 transition bg-white">
                                <option value="">Selecione...</option>
                                <?php
                                $cards = ['Ouro', 'Prata', 'Bronze', 'Vermelho', 'VIP'];
                                foreach ($cards as $card) {
                                    $selected = ($member['card_type'] === $card) ? 'selected' : '';
                                    echo "<option value=\"$card\" $selected>$card</option>";
                                }
                                ?>
                            </select>
                        </div>

                        <!-- BI Field (Civil) -->
                        <div id="biWrapper" class="<?= ($member['category'] === 'Civil') ? '' : 'hidden' ?>">
                             <label class="block text-sm font-medium text-gray-700 mb-1">Bilhete de Identidade (BI)</label>
                             <input type="text" name="bi" id="biInput" value="<?= htmlspecialchars($member['bi'] ?? '') ?>" placeholder="Número do BI" 
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500 transition">
                        </div>
                        
                        <!-- NIP Field (Military) -->
                        <div id="nipWrapper" class="<?= ($member['category'] !== 'Civil' && $member['category'] !== 'VIP') ? '' : 'hidden' ?>">
                            <label class="block text-sm font-medium text-gray-700 mb-1">NIP</label>
                            <input type="text" name="nip" id="nipInput" value="<?= htmlspecialchars($member['nip'] ?? '') ?>" placeholder="NIP" 
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500 transition">
                        </div>

                        <!-- Rank (Military) -->
                        <div id="rankWrapper" class="<?= ($member['category'] !== 'Civil' && $member['category'] !== 'VIP') ? '' : 'hidden' ?>">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Patente</label>
                            <select name="military_rank" id="rankInput" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500 transition bg-white">
                                <option value="">Selecione...</option>
                                <?php
                                $ranks = [
                                    "Oficiais Generais" => ["General de Exército", "General", "General de Aviação", "Almirante da Armada", "Tenente-General", "Vice-Almirante", "Brigadeiro", "Contra-Almirante"],
                                    "Oficiais Superiores" => ["Coronel", "Capitão de Mar e Guerra", "Tenente-Coronel", "Capitão de Fragata", "Major", "Capitão de Corveta"],
                                    "Oficiais Capitães" => ["Capitão", "Tenente de Navio"],
                                    "Oficiais Subalternos" => ["Tenente", "Tenente de Fragata", "Subtenente", "Tenente de Corveta", "Aspirante", "Guarda-Marinha"],
                                    "Sargentos" => ["Sargento-Maior", "Sargento-Chefe", "Sargento-Ajudante", "Primeiro-Sargento", "Segundo-Sargento", "Sub-Sargento", "Furriel", "Segundo-Furriel"],
                                    "Praças" => ["Cabo", "Soldado", "Grumete"]
                                ];
                                foreach ($ranks as $group => $options) {
                                    echo "<optgroup label=\"$group\">";
                                    foreach ($options as $rank) {
                                        $selected = ($member['military_rank'] === $rank) ? 'selected' : '';
                                        echo "<option value=\"$rank\" $selected>$rank</option>";
                                    }
                                    echo "</optgroup>";
                                }
                                ?>
                            </select>
                        </div>
                        
                        <!-- Unit (Military) -->
                        <div id="unitWrapper" class="<?= ($member['category'] !== 'Civil' && $member['category'] !== 'VIP') ? '' : 'hidden' ?>">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Unidade</label>
                            <select name="unit" id="unitInput" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500 transition bg-white">
                                <option value="">Selecione...</option>
                                <?php
                                $units = [
                                    "Estado Maior General", "Exército", "Força Aérea Nacional", "Marinha de Guerra Angolana", 
                                    "Casa Militar do PR", "UGP", "USS", "RM Luanda", "RM Norte", "RM Centro", "RM Sul", 
                                    "RM Leste", "RM Cabinda", "ISTM", "ESG", "AMEX", "Comando da Policia Militar", "Outra"
                                ];
                                foreach ($units as $unit) {
                                    $selected = ($member['unit'] === $unit) ? 'selected' : '';
                                    echo "<option value=\"$unit\" $selected>$unit</option>";
                                }
                                ?>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Password Reset Section -->
                <div class="bg-yellow-50 p-4 rounded-xl border border-yellow-200">
                    <h4 class="text-sm font-bold text-yellow-700 uppercase tracking-wider mb-4 border-b border-yellow-200 pb-2">
                        <i class="fas fa-key mr-2"></i>Segurança da Conta
                    </h4>
                    <p class="text-sm text-yellow-800 mb-4">
                        <i class="fas fa-info-circle mr-1"></i>
                        Redefina a senha do sócio para a senha padrão <strong>(123456)</strong>. 
                        O sócio receberá uma notificação e deverá alterar a senha no primeiro acesso.
                    </p>
                    <button type="button" onclick="confirmPasswordReset(<?= $member['id'] ?>)" 
                        class="px-4 py-2 bg-yellow-500 hover:bg-yellow-600 text-white rounded-lg font-medium shadow transition flex items-center">
                        <i class="fas fa-redo mr-2"></i>Redefinir Senha
                    </button>
                </div>

                <div class="flex justify-end pt-4">
                    <button type="submit" class="px-8 py-3 bg-gradient-to-r from-red-600 to-red-700 text-white rounded-lg hover:from-red-700 hover:to-red-800 font-bold shadow-lg transform hover:scale-105 transition flex items-center">
                        <i class="fas fa-save mr-2"></i>Salvar Alterações
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
function toggleMemberFields() {
    const category = document.getElementById('memberCategory').value;
    
    // Wrappers
    const biWrapper = document.getElementById('biWrapper');
    const nipWrapper = document.getElementById('nipWrapper');
    const rankWrapper = document.getElementById('rankWrapper');
    const unitWrapper = document.getElementById('unitWrapper');
    
    // Inputs/Selects
    const biInput = document.getElementById('biInput');
    const nipInput = document.getElementById('nipInput');
    const rankInput = document.getElementById('rankInput');
    const unitInput = document.getElementById('unitInput');

    // Reset visibility and requirements
    biWrapper.classList.add('hidden');
    nipWrapper.classList.add('hidden');
    rankWrapper.classList.add('hidden');
    unitWrapper.classList.add('hidden');
    
    biInput.removeAttribute('required');
    nipInput.removeAttribute('required');
    rankInput.removeAttribute('required');
    unitInput.removeAttribute('required');

    if (category === 'Civil') {
        biWrapper.classList.remove('hidden');
    } else if (category && category !== 'VIP') {
        // Assume military for others (except VIP)
        nipWrapper.classList.remove('hidden');
        rankWrapper.classList.remove('hidden');
        unitWrapper.classList.remove('hidden');
    }
}

// Run on load to set initial state correctly (redundant with PHP logic but safe)
document.addEventListener('DOMContentLoaded', toggleMemberFields);

function confirmPasswordReset(memberId) {
    if (!confirm('Tem certeza que deseja redefinir a senha deste sócio para a senha padrão (123456)?\n\nO sócio receberá uma notificação sobre esta alteração.')) {
        return;
    }
    
    // Create and submit form
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = '<?= url("admin/members/reset-password") ?>';
    
    const input = document.createElement('input');
    input.type = 'hidden';
    input.name = 'member_id';
    input.value = memberId;
    form.appendChild(input);
    
    document.body.appendChild(form);
    form.submit();
}
</script>
