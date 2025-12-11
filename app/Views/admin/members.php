<?php
/**
 * Admin - Gestão de Sócios
 * Features: List, Create, Delete, Export to PDF/Excel/Word/CSV
 */
?>
<!-- SheetJS for Excel export -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
<!-- jsPDF for PDF export -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.31/jspdf.plugin.autotable.min.js"></script>

<div class="page-header">
    <div>
        <h1 class="page-title">Gestão de Sócios</h1>
        <p class="page-subtitle">Gerencie os sócios, atribua cotas e envie lembretes de pagamento.</p>
    </div>
    <div class="flex gap-3">
        <!-- Export Dropdown -->
        <div class="relative" id="exportDropdown">
            <button onclick="toggleExportMenu()" class="btn btn-secondary">
                <i class="fas fa-file-export"></i>
                <span class="hidden sm:inline">Exportar</span>
                <i class="fas fa-chevron-down text-xs"></i>
            </button>
            <div id="exportMenu" class="hidden absolute right-0 mt-2 w-48 bg-white rounded-xl shadow-lg border border-gray-100 py-2 z-50">
                <button onclick="exportToCSV()" class="w-full text-left px-4 py-2.5 text-sm text-gray-700 hover:bg-red-50 hover:text-red-600 flex items-center gap-2 transition-colors">
                    <i class="fas fa-file-csv text-green-600"></i> Exportar CSV
                </button>
                <button onclick="exportToExcel()" class="w-full text-left px-4 py-2.5 text-sm text-gray-700 hover:bg-red-50 hover:text-red-600 flex items-center gap-2 transition-colors">
                    <i class="fas fa-file-excel text-green-700"></i> Exportar Excel
                </button>
                <button onclick="exportToPDF()" class="w-full text-left px-4 py-2.5 text-sm text-gray-700 hover:bg-red-50 hover:text-red-600 flex items-center gap-2 transition-colors">
                    <i class="fas fa-file-pdf text-red-600"></i> Exportar PDF
                </button>
                <button onclick="exportToWord()" class="w-full text-left px-4 py-2.5 text-sm text-gray-700 hover:bg-red-50 hover:text-red-600 flex items-center gap-2 transition-colors">
                    <i class="fas fa-file-word text-blue-600"></i> Exportar Word
                </button>
            </div>
        </div>
        <button onclick="openNewMemberModal()" class="btn btn-primary">
            <i class="fas fa-user-plus"></i>
            Novo Sócio
        </button>
    </div>
</div>

<div class="admin-card">
    <!-- Filters -->
    <div class="p-4 border-b border-gray-100 flex flex-col sm:flex-row gap-4 justify-between items-center bg-gray-50/50">
        <div class="relative w-full sm:w-64">
            <i class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
            <input type="text" id="searchInput" onkeyup="filterTable()" placeholder="Pesquisar sócio..." class="w-full pl-10 pr-4 py-2 rounded-lg border border-gray-200 focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent text-sm">
        </div>
        <div class="flex gap-2 w-full sm:w-auto">
            <select id="categoryFilter" onchange="filterTable()" class="px-3 py-2 rounded-lg border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-red-500 text-gray-600 bg-white">
                <option value="">Todas Categorias</option>
                <option value="Ouro">Ouro</option>
                <option value="Prata">Prata</option>
                <option value="Bronze">Bronze</option>
                <option value="Vermelho">Vermelho</option>
                <option value="VIP">VIP</option>
            </select>
            <select id="statusFilter" onchange="filterTable()" class="px-3 py-2 rounded-lg border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-red-500 text-gray-600 bg-white">
                <option value="">Todos Status</option>
                <option value="active">Ativo</option>
                <option value="pending">Pendente</option>
            </select>
            <select id="bankFilter" onchange="filterTable()" class="px-3 py-2 rounded-lg border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-red-500 text-gray-600 bg-white">
                <option value="">Todos Bancos</option>
                <?php if (isset($banks) && is_array($banks)): ?>
                    <?php foreach ($banks as $bank): ?>
                        <option value="<?= $bank['id'] ?>"><?= htmlspecialchars($bank['abbreviation'] ?? $bank['name']) ?></option>
                    <?php endforeach; ?>
                <?php endif; ?>
            </select>
        </div>
    </div>

    <!-- Table -->
    <div class="overflow-x-auto">
        <table id="membersTable" class="min-w-full divide-y divide-gray-100">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Sócio</th>
                    <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Contactos</th>
                    <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Categoria</th>
                    <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Status</th>
                    <th class="px-6 py-4 text-center text-xs font-bold text-gray-500 uppercase tracking-wider">Desc. Banco</th>
                    <th class="px-6 py-4 text-right text-xs font-bold text-gray-500 uppercase tracking-wider">Ações</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-100">
                <?php foreach ($members as $member): ?>
                <?php $isMilitary = ($member['category'] ?? '') !== 'Civil'; ?>
                <tr class="hover:bg-gray-50 transition group" data-category="<?= $member['card_type'] ?>" data-status="<?= $member['status'] ?>" data-bank-id="<?= $member['bank_id'] ?? '' ?>">
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="flex items-center">
                            <?php if (!empty($member['profile_photo'])): ?>
                                <img class="h-10 w-10 rounded-full object-cover border-2 border-gray-100" src="<?= BASE_URL . '/public/' . $member['profile_photo'] ?>" alt="">
                            <?php else: ?>
                                <div class="h-10 w-10 rounded-full bg-gray-100 flex items-center justify-center text-gray-500 font-bold border-2 border-gray-100">
                                    <?= strtoupper(substr($member['name'], 0, 1)) ?>
                                </div>
                            <?php endif; ?>
                            <div class="ml-4">
                                <div class="text-sm font-bold text-gray-900"><?= htmlspecialchars($member['name']) ?></div>
                                <div class="text-xs text-gray-500">ID: #<?= str_pad($member['id'], 5, '0', STR_PAD_LEFT) ?></div>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="flex flex-col">
                            <div class="flex items-center text-sm text-gray-600 mb-1">
                                <i class="fas fa-envelope w-4 text-gray-400 mr-2"></i>
                                <?= htmlspecialchars($member['email']) ?>
                            </div>
                            <div class="flex items-center text-sm text-gray-600">
                                <i class="fas fa-phone w-4 text-gray-400 mr-2"></i>
                                <?= htmlspecialchars($member['phone'] ?? 'N/A') ?>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="px-3 py-1 inline-flex text-xs leading-5 font-bold rounded-full 
                            <?php 
                            switch($member['card_type']) {
                                case 'Ouro': echo 'bg-yellow-100 text-yellow-800'; break;
                                case 'Prata': echo 'bg-gray-100 text-gray-800'; break;
                                case 'Bronze': echo 'bg-orange-100 text-orange-800'; break;
                                case 'VIP': echo 'bg-purple-100 text-purple-800'; break;
                                default: echo 'bg-red-100 text-red-800';
                            }
                            ?>">
                            <?= htmlspecialchars($member['card_type']) ?>
                        </span>
                        <div class="text-xs text-gray-500 mt-1"><?= htmlspecialchars($member['category']) ?></div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <?php if ($member['status'] === 'active'): ?>
                            <span class="px-3 py-1 inline-flex text-xs leading-5 font-bold rounded-full bg-green-100 text-green-800 border border-green-200">
                                Ativo
                            </span>
                        <?php else: ?>
                            <span class="px-3 py-1 inline-flex text-xs leading-5 font-bold rounded-full bg-yellow-100 text-yellow-800 border border-yellow-200">
                                Pendente
                            </span>
                        <?php endif; ?>
                    </td>
                    <!-- Bank Deduction Toggle (Military Only) -->
                    <td class="px-6 py-4 whitespace-nowrap text-center">
                        <?php if ($isMilitary): ?>
                            <form action="<?= url('admin/members/update-bank-deduction/' . $member['id']) ?>" method="POST" class="inline">
                                <label class="relative inline-flex items-center cursor-pointer">
                                    <input type="checkbox" name="bank_deduction" value="1" class="sr-only peer" 
                                        <?= !empty($member['bank_deduction']) ? 'checked' : '' ?>
                                        onchange="this.form.submit()">
                                    <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-2 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                                </label>
                            </form>
                        <?php else: ?>
                            <span class="text-xs text-gray-400" title="Apenas para militares">—</span>
                        <?php endif; ?>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                        <div class="flex justify-end gap-2 opacity-100 sm:opacity-0 sm:group-hover:opacity-100 transition-opacity">
                            <!-- Edit Button (Admin Only) -->
                            <?php if (in_array('members_manage', $_SESSION['user_permissions'] ?? []) || in_array('users_manage', $_SESSION['user_permissions'] ?? [])): ?>
                                <a href="<?= url('admin/members/edit/' . $member['id']) ?>" 
                                   class="bg-yellow-500 hover:bg-yellow-600 text-white p-2 rounded-lg shadow-sm hover:shadow-md transition" title="Editar Sócio">
                                    <i class="fas fa-edit"></i>
                                </a>
                            <?php endif; ?>

                            <!-- View Details Button -->
                             <button onclick='openDetailsModal(<?= json_encode($member) ?>)' 
                                class="bg-blue-500 hover:bg-blue-600 text-white p-2 rounded-lg shadow-sm hover:shadow-md transition" title="Ver Detalhes">
                                <i class="fas fa-eye"></i>
                            </button>

                            <!-- Gerir Cotas -->
                            <a href="<?= url('admin/member/' . $member['id'] . '/quotas') ?>" 
                               class="bg-indigo-500 hover:bg-indigo-600 text-white p-2 rounded-lg shadow-sm hover:shadow-md transition" title="Gerir Cotas">
                                <i class="fas fa-file-invoice-dollar"></i>
                            </a>

                            <!-- Ficha de Inscrição -->
                            <a href="<?= url('admin/member/' . $member['id'] . '/registration-form') ?>" target="_blank"
                               class="bg-purple-500 hover:bg-purple-600 text-white p-2 rounded-lg shadow-sm hover:shadow-md transition" title="Ficha de Inscrição">
                                <i class="fas fa-file-alt"></i>
                            </a>

                            <?php if (!empty($member['phone'])): ?>
                            <?php 
                            $phone = preg_replace('/[^0-9]/', '', $member['phone']);
                            $message = urlencode("Prezado(a) {$member['name']}, lembramos que a sua quota mensal do 1º de Agosto está pendente. Por favor, regularize para continuar a usufruir dos benefícios. Saudações Desportivas!");
                            ?>
                            <!-- WhatsApp -->
                            <a href="https://wa.me/<?= $phone ?>?text=<?= $message ?>" target="_blank" 
                               class="bg-[#25D366] hover:bg-[#128C7E] text-white p-2 rounded-lg shadow-sm hover:shadow-md transition" title="Enviar WhatsApp">
                                <i class="fab fa-whatsapp"></i>
                            </a>
                            <?php endif; ?>

                            <!-- Block/Unblock Button -->
                            <?php if (!empty($member['is_blocked'])): ?>
                                <a href="<?= url('/admin/members/block/' . $member['id']) ?>" 
                                   class="bg-gray-800 hover:bg-gray-900 text-white p-2 rounded-lg shadow-sm hover:shadow-md transition" title="Desbloquear Acesso">
                                    <i class="fas fa-lock"></i>
                                </a>
                            <?php else: ?>
                                <a href="<?= url('/admin/members/block/' . $member['id']) ?>" 
                                   class="bg-orange-500 hover:bg-orange-600 text-white p-2 rounded-lg shadow-sm hover:shadow-md transition" title="Bloquear Acesso">
                                    <i class="fas fa-unlock"></i>
                                </a>
                            <?php endif; ?>
                            
                            <!-- Delete Button -->
                            <button onclick="confirmDelete(<?= $member['id'] ?>, '<?= htmlspecialchars($member['name'], ENT_QUOTES) ?>')" 
                               class="bg-red-500 hover:bg-red-600 text-white p-2 rounded-lg shadow-sm hover:shadow-md transition" title="Excluir Sócio">
                                <i class="fas fa-trash-alt"></i>
                            </button>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    
    <!-- Pagination -->
    <div class="bg-white px-4 py-3 border-t border-gray-200 flex items-center justify-between sm:px-6">
        <div class="hidden sm:flex-1 sm:flex sm:items-center sm:justify-between">
            <div>
                <p class="text-sm text-gray-700">
                    Total: <span class="font-medium"><?= count($members) ?></span> sócios
                </p>
            </div>
        </div>
    </div>
</div>

<!-- New Member Modal -->
<div id="newMemberModal" class="fixed inset-0 z-50 hidden overflow-y-auto">
    <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
        <div class="fixed inset-0 bg-gray-900 bg-opacity-75 transition-opacity" onclick="closeNewMemberModal()"></div>
        <span class="hidden sm:inline-block sm:align-middle sm:h-screen">&#8203;</span>
        <div class="inline-block align-bottom bg-white rounded-2xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
            <div class="bg-gradient-to-r from-red-600 to-red-800 px-6 py-4 flex justify-between items-center">
                <h3 class="text-xl font-bold text-white flex items-center">
                    <i class="fas fa-user-plus mr-3"></i> Cadastrar Novo Sócio
                </h3>
                <button onclick="closeNewMemberModal()" class="text-white hover:text-gray-200 transition">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
            <form action="<?= url('admin/members/store') ?>" method="POST" class="p-6">
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Nome Completo *</label>
                        <input type="text" name="name" required placeholder="Nome do sócio" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500 transition">
                    </div>
                    <!-- Contact Info -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Email *</label>
                            <input type="email" name="email" required placeholder="email@exemplo.com" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500 transition">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Telefone</label>
                            <input type="text" name="phone" placeholder="+244 9XX XXX XXX" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500 transition">
                        </div>
                    </div>

                    <!-- Identity & Membership Fields -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="sm:col-span-1">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Categoria *</label>
                            <select name="category" id="memberCategory" onchange="toggleMemberFields()" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500 transition">
                                <option value="">Selecione...</option>
                                <option value="Oficiais Generais">Oficiais Generais</option>
                                <option value="Oficiais Superiores">Oficiais Superiores</option>
                                <option value="Oficiais Capitães">Oficiais Capitães</option>
                                <option value="Oficiais Subalternos">Oficiais Subalternos</option>
                                <option value="Sargento">Sargento</option>
                                <option value="Civil">Civil</option>
                                <option value="VIP">VIP</option>
                            </select>
                        </div>
                        
                        <!-- BI Field (Civil) - Moved here to share row with Category -->
                        <div id="biWrapper" class="hidden sm:col-span-1">
                             <label class="block text-sm font-medium text-gray-700 mb-1">Bilhete de Identidade (BI) *</label>
                             <input type="text" name="bi" id="biInput" placeholder="Número do BI" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500 transition">
                        </div>
                        
                        <!-- NIP Field (Military) -->
                        <div id="nipWrapper" class="hidden sm:col-span-1">
                            <label class="block text-sm font-medium text-gray-700 mb-1">NIP *</label>
                            <input type="text" name="nip" id="nipInput" placeholder="NIP" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500 transition">
                        </div>

                        <!-- Rank (Military) -->
                        <div id="rankWrapper" class="hidden sm:col-span-1">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Patente *</label>
                            <select name="military_rank" id="rankInput" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500 transition">
                                <option value="">Selecione...</option>
                                <optgroup label="Oficiais Generais">
                                    <option value="General de Exército">General de Exército</option>
                                    <option value="General">General</option>
                                    <option value="General de Aviação">General de Aviação</option>
                                    <option value="Almirante da Armada">Almirante da Armada</option>
                                    <option value="Tenente-General">Tenente-General</option>
                                    <option value="Vice-Almirante">Vice-Almirante</option>
                                    <option value="Brigadeiro">Brigadeiro</option>
                                    <option value="Contra-Almirante">Contra-Almirante</option>
                                </optgroup>
                                <optgroup label="Oficiais Superiores">
                                    <option value="Coronel">Coronel</option>
                                    <option value="Capitão de Mar e Guerra">Capitão de Mar e Guerra</option>
                                    <option value="Tenente-Coronel">Tenente-Coronel</option>
                                    <option value="Capitão de Fragata">Capitão de Fragata</option>
                                    <option value="Major">Major</option>
                                    <option value="Capitão de Corveta">Capitão de Corveta</option>
                                </optgroup>
                                <optgroup label="Oficiais Capitães">
                                    <option value="Capitão">Capitão</option>
                                    <option value="Tenente de Navio">Tenente de Navio</option>
                                </optgroup>
                                <optgroup label="Oficiais Subalternos">
                                    <option value="Tenente">Tenente</option>
                                    <option value="Tenente de Fragata">Tenente de Fragata</option>
                                    <option value="Subtenente">Subtenente</option>
                                    <option value="Tenente de Corveta">Tenente de Corveta</option>
                                    <option value="Aspirante">Aspirante</option>
                                    <option value="Guarda-Marinha">Guarda-Marinha</option>
                                </optgroup>
                                <optgroup label="Sargentos">
                                    <option value="Sargento-Maior">Sargento-Maior</option>
                                    <option value="Sargento-Chefe">Sargento-Chefe</option>
                                    <option value="Sargento-Ajudante">Sargento-Ajudante</option>
                                    <option value="Primeiro-Sargento">Primeiro-Sargento</option>
                                    <option value="Segundo-Sargento">Segundo-Sargento</option>
                                    <option value="Sub-Sargento">Sub-Sargento</option>
                                    <option value="Furriel">Furriel</option>
                                    <option value="Segundo-Furriel">Segundo-Furriel</option>
                                </optgroup>
                                <optgroup label="Praças">
                                    <option value="Cabo">Cabo</option>
                                    <option value="Soldado">Soldado</option>
                                    <option value="Grumete">Grumete</option>
                                </optgroup>
                            </select>
                        </div>
                        
                        <!-- Unit (Military) -->
                        <div id="unitWrapper" class="hidden sm:col-span-1">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Unidade *</label>
                            <select name="unit" id="unitInput" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500 transition">
                                <option value="">Selecione...</option>
                                <option value="Estado Maior General">Estado Maior General (EMG)</option>
                                <option value="Exército">Exército (Comando)</option>
                                <option value="Força Aérea Nacional">Força Aérea Nacional (FAN)</option>
                                <option value="Marinha de Guerra Angolana">Marinha de Guerra Angolana (MGA)</option>
                                <option value="Casa Militar do PR">Casa Militar do Presidente da República</option>
                                <option value="UGP">Unidade da Guarda Presidencial (UGP)</option>
                                <option value="USS">Unidade de Segurança de Estado (USS)</option>
                                <option value="RM Luanda">Região Militar Luanda</option>
                                <option value="RM Norte">Região Militar Norte</option>
                                <option value="RM Centro">Região Militar Centro</option>
                                <option value="RM Sul">Região Militar Sul</option>
                                <option value="RM Leste">Região Militar Leste</option>
                                <option value="RM Cabinda">Região Militar Cabinda</option>
                                <option value="ISTM">Instituto Superior Técnico Militar (ISTM)</option>
                                <option value="ESG">Escola Superior de Guerra (ESG)</option>
                                <option value="AMEX">Academia Militar do Exército (AMEX)</option>
                                <option value="Comando da Policia Militar">Comando da Polícia Militar</option>
                                <option value="Outra">Outra</option>
                            </select>
                        </div>

                         <div class="sm:col-span-2"> <!-- Full width at bottom -->
                            <label class="block text-sm font-medium text-gray-700 mb-1">Tipo de Cartão *</label>
                            <select name="card_type" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500 transition">
                                <option value="">Selecione...</option>
                                <option value="Ouro">Ouro</option>
                                <option value="Prata">Prata</option>
                                <option value="Bronze">Bronze</option>
                                <option value="Vermelho">Vermelho</option>
                                <option value="VIP">VIP</option>
                            </select>
                        </div>
                    </div>

                    <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                        <p class="text-sm text-yellow-800">
                            <i class="fas fa-info-circle mr-2"></i>
                            <strong>Credenciais de Teste:</strong><br>
                            Password inicial: <code class="bg-yellow-100 px-2 py-0.5 rounded">123456</code><br>
                            O sócio poderá alterar após o primeiro login.
                        </p>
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
        biInput.setAttribute('required', 'required');
    } else if (category && category !== 'VIP') {
        // Assume military for others (except VIP)
        nipWrapper.classList.remove('hidden');
        rankWrapper.classList.remove('hidden');
        unitWrapper.classList.remove('hidden');
        
        nipInput.setAttribute('required', 'required');
        rankInput.setAttribute('required', 'required');
        unitInput.setAttribute('required', 'required');
    }
    // VIP: no extra fields required
}
</script>
                <div class="mt-6 flex justify-end space-x-3">
                    <button type="button" onclick="closeNewMemberModal()" class="px-6 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 font-medium transition">Cancelar</button>
                    <button type="submit" class="px-6 py-2 bg-gradient-to-r from-red-600 to-red-700 text-white rounded-lg hover:from-red-700 hover:to-red-800 font-bold shadow-lg transform hover:scale-105 transition">
                        <i class="fas fa-save mr-2"></i>Cadastrar Sócio
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Member Details Modal -->
<div id="detailsModal" class="fixed inset-0 z-50 hidden overflow-y-auto">
    <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
        <div class="fixed inset-0 bg-gray-900 bg-opacity-75 transition-opacity" onclick="closeDetailsModal()"></div>
        <span class="hidden sm:inline-block sm:align-middle sm:h-screen">&#8203;</span>
        <div class="inline-block align-bottom bg-white rounded-2xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
            <div class="bg-gradient-to-r from-blue-600 to-blue-800 px-6 py-4 flex justify-between items-center">
                <h3 class="text-xl font-bold text-white flex items-center">
                    <i class="fas fa-id-card mr-3"></i> Detalhes do Sócio
                </h3>
                <button onclick="closeDetailsModal()" class="text-white hover:text-gray-200 transition">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
            <div class="p-6">
                <!-- User Profile Header -->
                <div class="flex items-center gap-4 mb-6 border-b border-gray-100 pb-6">
                    <div class="relative">
                        <div id="detailInitialsContainer" class="w-16 h-16 rounded-full bg-gray-100 flex items-center justify-center text-gray-400 font-bold text-xl border-2 border-white shadow-md">
                            <span id="detailInitials"></span>
                        </div>
                        <img id="detailPhoto" src="" alt="Profile Photo" class="w-16 h-16 rounded-full object-cover border-2 border-white shadow-md hidden">
                    </div>
                    <div>
                        <h4 class="text-xl font-bold text-gray-900 leading-tight" id="detailName"></h4>
                        <p class="text-sm text-gray-500" id="detailEmail"></p>
                         <span id="detailStatusBadge" class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium mt-2"></span>
                    </div>
                </div>

                <!-- Info Grid -->
                <div class="grid grid-cols-2 gap-y-4 gap-x-6">
                    <div class="col-span-2 sm:col-span-1">
                        <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Nº Cartão</label>
                        <p class="text-gray-900 font-medium" id="detailCardNumber"></p>
                    </div>
                    <div class="col-span-2 sm:col-span-1">
                         <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Telefone</label>
                        <p class="text-gray-900 font-medium" id="detailPhone"></p>
                    </div>
                    <div class="col-span-2 sm:col-span-1">
                        <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Categoria</label>
                        <p class="text-gray-900 font-medium" id="detailCategory"></p>
                    </div>
                    <div class="col-span-2 sm:col-span-1">
                        <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Tipo de Cartão</label>
                        <p class="text-gray-900 font-medium" id="detailCardType"></p>
                    </div>
                    
                    <!-- Conditional Fields -->
                    <div class="col-span-2 sm:col-span-1 hidden" id="detailMilitaryRankGroup">
                        <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Patente</label>
                        <p class="text-gray-900 font-medium" id="detailMilitaryRank"></p>
                    </div>
                    <div class="col-span-2 sm:col-span-1 hidden" id="detailUnitGroup">
                        <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Unidade</label>
                        <p class="text-gray-900 font-medium" id="detailUnit"></p>
                    </div>
                     <div class="col-span-2 sm:col-span-1 hidden" id="detailNipGroup">
                        <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">NIP</label>
                        <p class="text-gray-900 font-medium" id="detailNip"></p>
                    </div>
                    <div class="col-span-2 sm:col-span-1 hidden" id="detailBiGroup">
                        <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">BI</label>
                        <p class="text-gray-900 font-medium" id="detailBi"></p>
                    </div>

                    <div class="col-span-2 border-t border-gray-100 pt-4 mt-2">
                        <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Endereço</label>
                        <p class="text-gray-900 font-medium text-sm">
                            <span id="detailAddress"></span><br>
                            <span id="detailLocation" class="text-gray-500"></span>
                        </p>
                    </div>
                </div>
            </div>
             <div class="bg-gray-50 px-6 py-4 flex justify-end">
                <button type="button" onclick="closeDetailsModal()" class="w-full inline-flex justify-center rounded-lg border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:text-gray-500 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 sm:mt-0 sm:w-auto sm:text-sm">
                    Fechar
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    function openDetailsModal(member) {
        // Basic Info
        document.getElementById('detailName').textContent = member.name || '-';
        document.getElementById('detailEmail').textContent = member.email || '-';
        document.getElementById('detailPhone').textContent = member.phone || '-';
        document.getElementById('detailCardNumber').textContent = member.card_number || '-';
        document.getElementById('detailCategory').textContent = member.category || '-';
        document.getElementById('detailCardType').textContent = member.card_type || '-';
        document.getElementById('detailAddress').textContent = member.address || '-';
        document.getElementById('detailLocation').textContent = (member.municipality || '') + ', ' + (member.province || '');

        // Photo / Initials Logic
        const photoEl = document.getElementById('detailPhoto');
        const initialsContainer = document.getElementById('detailInitialsContainer');
        const initialsEl = document.getElementById('detailInitials');

        if (member.profile_photo) {
            photoEl.src = '<?= BASE_URL ?>/public/' + member.profile_photo;
            photoEl.classList.remove('hidden');
            initialsContainer.classList.add('hidden');
        } else {
            photoEl.classList.add('hidden');
            initialsContainer.classList.remove('hidden');
            if(member.name) {
                initialsEl.textContent = member.name.charAt(0).toUpperCase();
            }
        }

        // Status Badge
        const badge = document.getElementById('detailStatusBadge');
        if (member.is_blocked == 1) {
            badge.textContent = 'Bloqueado';
            badge.className = 'inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold mt-2 bg-red-100 text-red-800';
        } else {
            badge.textContent = 'Ativo';
            badge.className = 'inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold mt-2 bg-green-100 text-green-800';
        }

        // Conditional Logic (Military vs Civil)
        const isMilitary = member.category && member.category !== 'Civil' && member.category !== 'VIP';

        if (isMilitary) {
            // Show Military Fields
            document.getElementById('detailMilitaryRankGroup').classList.remove('hidden');
            document.getElementById('detailUnitGroup').classList.remove('hidden');
            document.getElementById('detailNipGroup').classList.remove('hidden');
            document.getElementById('detailBiGroup').classList.add('hidden');

            document.getElementById('detailMilitaryRank').textContent = member.military_rank || '-';
            document.getElementById('detailUnit').textContent = member.unit || '-';
            document.getElementById('detailNip').textContent = member.nip || '-';
        } else {
            // Show Civil Fields
            document.getElementById('detailMilitaryRankGroup').classList.add('hidden');
            document.getElementById('detailUnitGroup').classList.add('hidden');
            document.getElementById('detailNipGroup').classList.add('hidden');
            document.getElementById('detailBiGroup').classList.remove('hidden'); // Assuming BI is for Civil

            document.getElementById('detailBi').textContent = member.bi || '-';
        }

        document.getElementById('detailsModal').classList.remove('hidden');
    }

    function closeDetailsModal() {
        document.getElementById('detailsModal').classList.add('hidden');
    }
</script>

<!-- Delete Confirmation Modal -->
<div id="deleteModal" class="fixed inset-0 z-50 hidden overflow-y-auto">
    <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
        <div class="fixed inset-0 bg-gray-900 bg-opacity-75 transition-opacity" onclick="closeDeleteModal()"></div>
        <span class="hidden sm:inline-block sm:align-middle sm:h-screen">&#8203;</span>
        <div class="inline-block align-bottom bg-white rounded-2xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-md sm:w-full">
            <div class="bg-red-600 px-6 py-4 flex justify-between items-center">
                <h3 class="text-xl font-bold text-white flex items-center">
                    <i class="fas fa-exclamation-triangle mr-3"></i> Confirmar Exclusão
                </h3>
                <button onclick="closeDeleteModal()" class="text-white hover:text-gray-200 transition">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
            <div class="p-6">
                <p class="text-gray-700 mb-4">Tem certeza que deseja excluir o sócio <strong id="deleteMemberName"></strong>?</p>
                <p class="text-sm text-red-600 mb-6">
                    <i class="fas fa-warning mr-1"></i> Esta ação não pode ser desfeita. Todos os dados do sócio serão permanentemente removidos.
                </p>
                <div class="flex justify-end space-x-3">
                    <button onclick="closeDeleteModal()" class="px-6 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 font-medium transition">Cancelar</button>
                    <a id="deleteConfirmBtn" href="#" class="px-6 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg font-bold shadow-lg transition">
                        <i class="fas fa-trash-alt mr-2"></i>Excluir
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Modal functions
function openNewMemberModal() {
    document.getElementById('newMemberModal').classList.remove('hidden');
}
function closeNewMemberModal() {
    document.getElementById('newMemberModal').classList.add('hidden');
}

function confirmDelete(id, name) {
    document.getElementById('deleteMemberName').textContent = name;
    document.getElementById('deleteConfirmBtn').href = '<?= url('admin/members/delete/') ?>' + id;
    document.getElementById('deleteModal').classList.remove('hidden');
}
function closeDeleteModal() {
    document.getElementById('deleteModal').classList.add('hidden');
}

// Export menu toggle
function toggleExportMenu() {
    document.getElementById('exportMenu').classList.toggle('hidden');
}

// Close export menu when clicking outside
document.addEventListener('click', function(e) {
    const dropdown = document.getElementById('exportDropdown');
    if (!dropdown.contains(e.target)) {
        document.getElementById('exportMenu').classList.add('hidden');
    }
});

// Filter table
function filterTable() {
    const search = document.getElementById('searchInput').value.toLowerCase();
    const category = document.getElementById('categoryFilter').value;
    const status = document.getElementById('statusFilter').value;
    const bank = document.getElementById('bankFilter').value;
    const rows = document.querySelectorAll('#membersTable tbody tr');
    
    rows.forEach(row => {
        const text = row.textContent.toLowerCase();
        const rowCategory = row.dataset.category;
        const rowStatus = row.dataset.status;
        const rowBankId = row.dataset.bankId || '';
        
        const matchSearch = text.includes(search);
        const matchCategory = !category || rowCategory === category;
        const matchStatus = !status || rowStatus === status;
        const matchBank = !bank || rowBankId === bank;
        
        row.style.display = (matchSearch && matchCategory && matchStatus && matchBank) ? '' : 'none';
    });
}

// Get table data for export
function getTableData() {
    const rows = document.querySelectorAll('#membersTable tbody tr');
    const data = [];
    
    rows.forEach(row => {
        if (row.style.display !== 'none') {
            const cells = row.querySelectorAll('td');
            const name = cells[0].querySelector('.font-bold').textContent.trim();
            const email = cells[1].querySelector('.fa-envelope').parentNode.textContent.trim();
            const phone = cells[1].querySelector('.fa-phone').parentNode.textContent.trim();
            const cardType = cells[2].querySelector('.rounded-full').textContent.trim();
            const category = cells[2].querySelector('.text-gray-500').textContent.trim();
            const status = cells[3].querySelector('.rounded-full').textContent.trim();
            
            data.push({ name, email, phone, cardType, category, status });
        }
    });
    
    return data;
}

// Export to CSV
function exportToCSV() {
    const data = getTableData();
    let csv = 'Nome,Email,Telefone,Tipo de Cartão,Categoria,Status\n';
    
    data.forEach(row => {
        csv += `"${row.name}","${row.email}","${row.phone}","${row.cardType}","${row.category}","${row.status}"\n`;
    });
    
    const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
    const link = document.createElement('a');
    link.href = URL.createObjectURL(blob);
    link.download = 'socios_1agosto_' + new Date().toISOString().split('T')[0] + '.csv';
    link.click();
    
    toggleExportMenu();
}

// Export to Excel
function exportToExcel() {
    const data = getTableData();
    const ws_data = [['Nome', 'Email', 'Telefone', 'Tipo de Cartão', 'Categoria', 'Status']];
    
    data.forEach(row => {
        ws_data.push([row.name, row.email, row.phone, row.cardType, row.category, row.status]);
    });
    
    const ws = XLSX.utils.aoa_to_sheet(ws_data);
    const wb = XLSX.utils.book_new();
    XLSX.utils.book_append_sheet(wb, ws, 'Sócios');
    XLSX.writeFile(wb, 'socios_1agosto_' + new Date().toISOString().split('T')[0] + '.xlsx');
    
    toggleExportMenu();
}

// Export to PDF
function exportToPDF() {
    const { jsPDF } = window.jspdf;
    const doc = new jsPDF();
    const data = getTableData();
    
    doc.setFontSize(18);
    doc.text('Lista de Sócios - 1º de Agosto', 14, 22);
    doc.setFontSize(10);
    doc.text('Gerado em: ' + new Date().toLocaleDateString('pt-AO'), 14, 30);
    
    const tableData = data.map(row => [row.name, row.email, row.phone, row.cardType, row.status]);
    
    doc.autoTable({
        head: [['Nome', 'Email', 'Telefone', 'Cartão', 'Status']],
        body: tableData,
        startY: 35,
        styles: { fontSize: 8 },
        headStyles: { fillColor: [185, 28, 28] }
    });
    
    doc.save('socios_1agosto_' + new Date().toISOString().split('T')[0] + '.pdf');
    
    toggleExportMenu();
}

// Export to Word (HTML format)
function exportToWord() {
    const data = getTableData();
    let html = `
        <html xmlns:o='urn:schemas-microsoft-com:office:office' xmlns:w='urn:schemas-microsoft-com:office:word'>
        <head><meta charset='utf-8'><title>Sócios 1º de Agosto</title></head>
        <body>
        <h1 style="color:#b91c1c;">Lista de Sócios - 1º de Agosto</h1>
        <p>Gerado em: ${new Date().toLocaleDateString('pt-AO')}</p>
        <table border="1" cellpadding="5" cellspacing="0" style="border-collapse:collapse;">
        <tr style="background:#b91c1c;color:white;">
            <th>Nome</th><th>Email</th><th>Telefone</th><th>Cartão</th><th>Categoria</th><th>Status</th>
        </tr>
    `;
    
    data.forEach(row => {
        html += `<tr><td>${row.name}</td><td>${row.email}</td><td>${row.phone}</td><td>${row.cardType}</td><td>${row.category}</td><td>${row.status}</td></tr>`;
    });
    
    html += '</table></body></html>';
    
    const blob = new Blob(['\ufeff' + html], { type: 'application/msword' });
    const link = document.createElement('a');
    link.href = URL.createObjectURL(blob);
    link.download = 'socios_1agosto_' + new Date().toISOString().split('T')[0] + '.doc';
    link.click();
    
    toggleExportMenu();
}
</script>
