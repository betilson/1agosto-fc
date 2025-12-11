<div class="container mx-auto pb-12">
    <!-- Header Section -->
    <div class="page-header">
        <div>
            <h1 class="page-title">Gestão do Plantel</h1>
            <p class="page-subtitle">Gerencie o elenco principal e a equipa técnica.</p>
        </div>
        <button onclick="openModal()" class="btn btn-primary">
            <i class="fas fa-plus"></i>
            Novo Jogador
        </button>
    </div>

    <!-- Stats Overview -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-10">
        <div class="stat-card">
            <div class="flex items-center gap-4">
                <div class="stat-icon bg-primary-50 text-primary-600">
                    <i class="fas fa-users"></i>
                </div>
                <div>
                    <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Total</p>
                    <p class="text-2xl font-black text-gray-900"><?= count($players) ?></p>
                </div>
            </div>
        </div>
        <div class="stat-card">
            <div class="flex items-center gap-4">
                <div class="stat-icon bg-blue-50 text-blue-600">
                    <i class="fas fa-shield-alt"></i>
                </div>
                <div>
                    <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Defesa</p>
                    <p class="text-2xl font-black text-gray-900">12</p>
                </div>
            </div>
        </div>
        <div class="stat-card">
            <div class="flex items-center gap-4">
                <div class="stat-icon bg-green-50 text-green-600">
                    <i class="fas fa-futbol"></i>
                </div>
                <div>
                    <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Ataque</p>
                    <p class="text-2xl font-black text-gray-900">8</p>
                </div>
            </div>
        </div>
        <div class="stat-card">
            <div class="flex items-center gap-4">
                <div class="stat-icon bg-amber-50 text-amber-600">
                    <i class="fas fa-user-md"></i>
                </div>
                <div>
                    <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Lesionados</p>
                    <p class="text-2xl font-black text-gray-900">2</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="flex overflow-x-auto pb-4 mb-6 gap-2 no-scrollbar" id="position-filters">
        <button onclick="filterPlayers('todos')" data-filter="todos" class="filter-btn active btn btn-primary btn-sm whitespace-nowrap">Todos</button>
        <button onclick="filterPlayers('Guarda-Redes')" data-filter="Guarda-Redes" class="filter-btn btn btn-outline btn-sm whitespace-nowrap">Guarda-Redes</button>
        <button onclick="filterPlayers('Defesa')" data-filter="Defesa" class="filter-btn btn btn-outline btn-sm whitespace-nowrap">Defesas</button>
        <button onclick="filterPlayers('Médio')" data-filter="Médio" class="filter-btn btn btn-outline btn-sm whitespace-nowrap">Médios</button>
        <button onclick="filterPlayers('Avançado')" data-filter="Avançado" class="filter-btn btn btn-outline btn-sm whitespace-nowrap">Avançados</button>
        <button onclick="filterPlayers('Equipa Técnica')" data-filter="Equipa Técnica" class="filter-btn btn btn-outline btn-sm whitespace-nowrap">Equipa Técnica</button>
    </div>

    <!-- Players Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6" id="players-grid">
        <?php foreach ($players as $player): ?>
        <?php
            $playerImage = !empty($player['image']) && $player['image'] !== 'default_player.png'
                ? img($player['image'])
                : img('default_player.png');
        ?>
        <div class="player-card group relative bg-white rounded-3xl shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300 border border-gray-100 overflow-hidden" data-position="<?= htmlspecialchars($player['position']) ?>">
            <!-- Card Header/Image Area -->
            <div class="relative h-72 bg-gradient-to-b from-gray-50 to-white flex items-end justify-center overflow-hidden">
                <!-- Background Pattern -->
                <div class="absolute inset-0 opacity-[0.03]" style="background-image: radial-gradient(#000 1px, transparent 1px); background-size: 20px 20px;"></div>
                
                <!-- Number Badge -->
                <div class="absolute top-4 right-4 z-10">
                    <span class="flex items-center justify-center w-10 h-10 bg-white/80 backdrop-blur-md rounded-full text-lg font-black text-gray-900 shadow-sm border border-white/50">
                        <?= $player['number'] ?>
                    </span>
                </div>

                <!-- Status Dot -->
                <div class="absolute top-5 left-5 z-10 flex items-center gap-2">
                    <span class="relative flex h-3 w-3">
                      <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75"></span>
                      <span class="relative inline-flex rounded-full h-3 w-3 bg-green-500"></span>
                    </span>
                    <span class="text-[10px] font-bold text-green-600 uppercase tracking-wider bg-green-50 px-2 py-0.5 rounded-full">Disponível</span>
                </div>

                <!-- Player Image -->
                <div class="relative z-0 transform group-hover:scale-105 transition-transform duration-500 w-full flex justify-center">
                    <img src="<?= $playerImage ?>" alt="Foto de <?= htmlspecialchars($player['name']) ?>" class="h-48 w-48 object-cover rounded-full border-4 border-white shadow-lg">
                </div>

                <!-- Hover Actions Overlay -->
                <div class="absolute inset-0 bg-black/40 backdrop-blur-[2px] opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-center justify-center gap-3 z-20">
                    <button onclick='openEditModal(<?= json_encode($player) ?>)' class="w-12 h-12 rounded-full bg-white text-gray-900 flex items-center justify-center hover:bg-red-600 hover:text-white transition-all duration-300 shadow-lg hover:scale-110 transform">
                        <i class="fas fa-edit"></i>
                    </button>
                    <a href="<?= url('admin/team/delete/' . $player['id']) ?>" onclick="return confirm('Tem certeza que deseja eliminar este jogador?')" class="w-12 h-12 rounded-full bg-white text-gray-900 flex items-center justify-center hover:bg-red-600 hover:text-white transition-all duration-300 shadow-lg hover:scale-110 transform">
                        <i class="fas fa-trash-alt"></i>
                    </a>
                </div>
            </div>

            <!-- Card Content -->
            <div class="p-6 relative z-10 bg-white">
                <div class="mb-1">
                    <span class="text-[10px] font-bold text-red-600 uppercase tracking-widest border border-red-100 bg-red-50 px-2 py-1 rounded-md">
                        <?= $player['position'] ?>
                    </span>
                </div>
                <h3 class="text-xl font-black text-gray-900 mb-1 truncate" title="<?= $player['name'] ?>">
                    <?= $player['name'] ?>
                </h3>
                <div class="flex items-center justify-between mt-4 pt-4 border-t border-gray-50">
                    <div class="text-xs text-gray-400 font-medium">
                        <i class="far fa-clock mr-1"></i> 24 anos
                    </div>
                    <div class="text-xs text-gray-400 font-medium">
                        <i class="fas fa-ruler-vertical mr-1"></i> 1.85m
                    </div>
                    <div class="text-xs text-gray-400 font-medium">
                        <i class="fas fa-flag mr-1"></i> ANG
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>

        <!-- Add New Card -->
        <button onclick="openModal()" class="group relative h-full min-h-[400px] bg-gray-50 rounded-3xl border-2 border-dashed border-gray-300 hover:border-red-400 hover:bg-red-50/30 transition-all duration-300 flex flex-col items-center justify-center overflow-hidden">
            <div class="w-20 h-20 rounded-full bg-white border border-gray-200 flex items-center justify-center text-gray-300 group-hover:text-red-500 group-hover:border-red-200 group-hover:scale-110 transition-all duration-300 shadow-sm mb-4 z-10">
                <i class="fas fa-plus text-3xl"></i>
            </div>
            <span class="font-bold text-gray-400 group-hover:text-red-600 transition-colors z-10">Adicionar Jogador</span>
            
            <!-- Decorative background elements -->
            <div class="absolute -bottom-10 -right-10 w-40 h-40 bg-red-100 rounded-full opacity-0 group-hover:opacity-50 transition-opacity duration-500 blur-2xl"></div>
        </button>
    </div>
</div>

<!-- Modal Backdrop -->
<div id="playerModal" class="fixed inset-0 z-50 hidden">
    <!-- Backdrop Blur -->
    <div class="absolute inset-0 bg-gray-900/60 backdrop-blur-sm transition-opacity opacity-0" id="modalBackdrop" onclick="closeModal()"></div>
    
    <!-- Modal Content -->
    <div class="absolute inset-0 flex items-center justify-center p-4 sm:p-6 pointer-events-none">
        <div class="admin-card w-full max-w-4xl transform scale-95 opacity-0 transition-all duration-300 pointer-events-auto max-h-[90vh] overflow-y-auto" id="modalContent">
            <!-- Modal Header -->
            <div class="admin-card-header sticky top-0 z-10 bg-white/90 backdrop-blur-md">
                <div>
                    <h2 class="text-sm font-semibold text-gray-900">Novo Jogador</h2>
                    <p class="text-xs text-gray-500">Adicione um novo membro ao plantel</p>
                </div>
                <button onclick="closeModal()" class="action-btn action-btn-delete" title="Fechar">
                    <i class="fas fa-times"></i>
                </button>
            </div>

            <!-- Modal Body -->
            <form action="<?= url('admin/team/store') ?>" method="POST" enctype="multipart/form-data" class="admin-card-body space-y-6">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <!-- Image Upload Section -->
                    <div class="md:col-span-1">
                        <label class="form-label">Foto do Jogador</label>
                        <div class="relative group" onclick="document.getElementById('image').click()">
                            <div class="w-full aspect-[3/4] bg-gray-50 rounded-2xl border-2 border-dashed border-gray-300 flex flex-col items-center justify-center overflow-hidden hover:border-primary-400 hover:bg-primary-50/30 transition-all cursor-pointer">
                                <img id="preview" src="#" alt="Preview" class="w-full h-full object-cover hidden">
                                <div id="placeholder" class="text-center p-6 space-y-2">
                                    <div class="w-16 h-16 rounded-full bg-white border border-gray-200 flex items-center justify-center text-gray-400 mx-auto shadow-sm">
                                        <i class="fas fa-camera text-2xl"></i>
                                    </div>
                                    <p class="text-sm text-gray-500">Clique para carregar (JPG/PNG até 5MB)</p>
                                </div>
                            </div>
                            <input type="file" name="image" id="image" accept="image/*" class="hidden" onchange="previewImage(this)">
                        </div>
                        <p class="form-helper mt-2">Utilize imagens verticais com fundo transparente quando possível.</p>
                    </div>

                    <!-- Form Fields -->
                    <div class="md:col-span-2 space-y-6">
                        <div class="form-group">
                            <label class="form-label">Nome Completo</label>
                            <input type="text" name="name" required class="form-input" placeholder="Ex: Mabululu">
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="form-group">
                                <label class="form-label">Posição</label>
                                <select name="position" required class="form-select">
                                    <option value="">Selecione...</option>
                                    <option value="Guarda-Redes">Guarda-Redes</option>
                                    <option value="Defesa">Defesa</option>
                                    <option value="Médio">Médio</option>
                                    <option value="Avançado">Avançado</option>
                                    <option value="Equipa Técnica">Equipa Técnica</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Número da Camisola</label>
                                <input type="number" name="number" required class="form-input" placeholder="Ex: 10">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Nacionalidade</label>
                                <input type="text" name="nationality" value="Angola" class="form-input" placeholder="Ex: Angola">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Data de Nascimento</label>
                                <input type="date" name="birth_date" class="form-input">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Altura (m)</label>
                                <input type="number" step="0.01" name="height" class="form-input" placeholder="Ex: 1.85">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Peso (kg)</label>
                                <input type="number" step="0.1" name="weight" class="form-input" placeholder="Ex: 78.5">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Biografia Curta</label>
                            <textarea name="bio" rows="4" class="form-textarea" placeholder="Resumo da carreira do jogador..."></textarea>
                        </div>
                    </div>
                </div>

                <div class="flex justify-end gap-3 pt-4 border-t border-gray-100">
                    <button type="button" onclick="closeModal()" class="btn btn-secondary">
                        Cancelar
                    </button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i>
                        Guardar Jogador
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
window.__teamImageBase = "<?= img('') ?>";
function openModal(isEdit = false) {
    const modal = document.getElementById('playerModal');
    const backdrop = document.getElementById('modalBackdrop');
    const content = document.getElementById('modalContent');
    const form = modal.querySelector('form');
    const title = modal.querySelector('.admin-card-header h2');
    const subtitle = modal.querySelector('.admin-card-header p');
    const submitBtn = modal.querySelector('button[type="submit"]');
    
    if (!isEdit) {
        // Reset for Create
        form.action = "<?= url('admin/team/store') ?>";
        form.reset();
        title.textContent = "Novo Jogador";
        subtitle.textContent = "Adicione um novo membro ao plantel";
        submitBtn.textContent = "Salvar Jogador";
        document.getElementById('preview').classList.add('hidden');
        document.getElementById('placeholder').classList.remove('hidden');
    }

    modal.classList.remove('hidden');
    // Trigger reflow
    void modal.offsetWidth;
    
    backdrop.classList.remove('opacity-0');
    content.classList.remove('scale-95', 'opacity-0');
    content.classList.add('scale-100', 'opacity-100');
    
    document.body.style.overflow = 'hidden';
}

function openEditModal(player) {
    const modal = document.getElementById('playerModal');
    const form = modal.querySelector('form');
    const title = modal.querySelector('.admin-card-header h2');
    const subtitle = modal.querySelector('.admin-card-header p');
    const submitBtn = modal.querySelector('button[type="submit"]');

    // Populate Form
    form.action = "<?= url('admin/team/update/') ?>" + player.id;
    form.querySelector('[name="name"]').value = player.name;
    form.querySelector('[name="position"]').value = player.position;
    form.querySelector('[name="number"]').value = player.number;
    form.querySelector('[name="nationality"]').value = player.nationality;
    form.querySelector('[name="birth_date"]').value = player.birth_date;
    form.querySelector('[name="height"]').value = player.height;
    form.querySelector('[name="weight"]').value = player.weight;

    // Handle Image Preview
    const preview = document.getElementById('preview');
    const placeholder = document.getElementById('placeholder');
    if (player.image && player.image !== 'default_player.png') {
        preview.src = window.__teamImageBase + '/' + player.image;
        preview.classList.remove('hidden');
        placeholder.classList.add('hidden');
    } else {
        preview.classList.add('hidden');
        placeholder.classList.remove('hidden');
    }

    // Update UI Text
    title.textContent = "Editar Jogador";
    subtitle.textContent = "Atualize os dados do jogador";
    submitBtn.textContent = "Atualizar Jogador";

    openModal(true);
}

function closeModal() {
    const modal = document.getElementById('playerModal');
    const backdrop = document.getElementById('modalBackdrop');
    const content = document.getElementById('modalContent');
    
    backdrop.classList.add('opacity-0');
    content.classList.remove('scale-100', 'opacity-100');
    content.classList.add('scale-95', 'opacity-0');
    
    setTimeout(() => {
        modal.classList.add('hidden');
        document.body.style.overflow = '';
    }, 300);
}

function previewImage(input) {
    if (input.files && input.files[0]) {
        var reader = new FileReader();
        
        reader.onload = function(e) {
            document.getElementById('preview').src = e.target.result;
            document.getElementById('preview').classList.remove('hidden');
            document.getElementById('placeholder').classList.add('hidden');
        }
        
        reader.readAsDataURL(input.files[0]);
    }
}

// Close modal on escape key
document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape') {
        closeModal();
    }
});

// Filter players by position
function filterPlayers(position) {
    const cards = document.querySelectorAll('.player-card');
    const buttons = document.querySelectorAll('.filter-btn');
    const addCard = document.querySelector('#players-grid > button');
    
    // Update button styles
    buttons.forEach(btn => {
        btn.classList.remove('btn-primary', 'active');
        btn.classList.add('btn-outline');
    });
    
    const activeBtn = document.querySelector(`[data-filter="${position}"]`);
    if (activeBtn) {
        activeBtn.classList.remove('btn-outline');
        activeBtn.classList.add('btn-primary', 'active');
    }
    
    // Filter cards
    let visibleCount = 0;
    cards.forEach(card => {
        const cardPosition = card.dataset.position;
        if (position === 'todos' || cardPosition === position) {
            card.style.display = '';
            visibleCount++;
        } else {
            card.style.display = 'none';
        }
    });
    
    // Always show the "Add New" button
    if (addCard) {
        addCard.style.display = '';
    }
    
    // Show message if no results
    let noResultsMsg = document.getElementById('no-players-msg');
    if (visibleCount === 0) {
        if (!noResultsMsg) {
            noResultsMsg = document.createElement('div');
            noResultsMsg.id = 'no-players-msg';
            noResultsMsg.className = 'col-span-full text-center py-12 text-gray-500';
            noResultsMsg.innerHTML = '<i class="fas fa-users-slash text-4xl mb-4 text-gray-300"></i><p>Nenhum jogador encontrado nesta posição.</p>';
            document.getElementById('players-grid').insertBefore(noResultsMsg, addCard);
        }
        noResultsMsg.style.display = '';
    } else if (noResultsMsg) {
        noResultsMsg.style.display = 'none';
    }
}
</script>
