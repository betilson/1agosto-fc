<div class="page-header">
    <div>
        <h1 class="page-title">Jogos e Resultados</h1>
        <p class="page-subtitle">Gerencie o calendário desportivo do clube.</p>
    </div>
    <a href="<?= url('/admin/games/create') ?>" class="btn btn-primary">
        <i class="fas fa-plus"></i>
        Novo Jogo
    </a>
</div>

<div class="admin-card">
    <div class="admin-card-body p-0">
        <div class="overflow-x-auto">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Data & Hora</th>
                        <th>Modalidade</th>
                        <th>Adversário</th>
                        <th>Local</th>
                        <th class="text-right">Ações</th>
                    </tr>
                </thead>
            <tbody class="divide-y divide-gray-100">
                <?php if (empty($games)): ?>
                    <tr>
                        <td colspan="5" class="px-8 py-12 text-center">
                            <div class="flex flex-col items-center justify-center text-gray-400">
                                <i class="fas fa-calendar-times text-4xl mb-3"></i>
                                <p class="font-medium">Nenhum jogo cadastrado.</p>
                            </div>
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($games as $game): ?>
                        <?php
                            $opponentImage = (!empty($game['image_url']) && $game['image_url'] !== 'default_game.jpg')
                                ? url('public/assets/img/' . $game['image_url'])
                                : img('opponent_placeholder.png');
                        ?>
                        <tr class="group hover:bg-gray-50/50 transition-colors duration-200">
                            <td class="px-8 py-5 whitespace-nowrap">
                                <div class="flex flex-col">
                                    <span class="text-sm font-bold text-gray-900"><?= date('d/m/Y', strtotime($game['date_time'])) ?></span>
                                    <span class="text-xs text-gray-500"><?= date('H:i', strtotime($game['date_time'])) ?></span>
                                </div>
                            </td>
                            <td class="px-8 py-5 whitespace-nowrap">
                                <span class="px-3 py-1 rounded-full text-xs font-bold bg-red-50 text-red-600 uppercase tracking-wide">
                                    <?= htmlspecialchars($game['sport_category']) ?>
                                </span>
                            </td>
                            <td class="px-8 py-5 whitespace-nowrap">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-full overflow-hidden bg-gray-100 ring-2 ring-white shadow-sm flex items-center justify-center">
                                        <img src="<?= $opponentImage ?>" alt="Escudo <?= htmlspecialchars($game['opponent']) ?>" class="w-full h-full object-cover">
                                    </div>
                                    <span class="text-sm font-bold text-gray-900"><?= htmlspecialchars($game['opponent']) ?></span>
                                </div>
                            </td>
                            <td class="px-8 py-5 whitespace-nowrap">
                                <div class="flex items-center text-gray-500 text-sm">
                                    <i class="fas fa-map-marker-alt mr-2 text-gray-400"></i>
                                    <?= htmlspecialchars($game['location']) ?>
                                </div>
                            </td>
                            <td class="px-8 py-5 whitespace-nowrap text-right text-sm font-medium">
                                <div class="flex items-center justify-end gap-2 opacity-0 group-hover:opacity-100 transition-opacity duration-200">
                                    <button onclick="openScoreModal('<?= $game['id'] ?>', '<?= htmlspecialchars($game['opponent']) ?>', '<?= $game['score_home'] ?? '' ?>', '<?= $game['score_away'] ?? '' ?>')" 
                                            class="p-2 text-gray-400 hover:text-yellow-600 hover:bg-yellow-50 rounded-lg transition-colors" title="Definir Resultado">
                                        <i class="fas fa-trophy"></i>
                                    </button>
                                    <a href="<?= url('/admin/games/edit/' . $game['id']) ?>" class="p-2 text-gray-400 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition-colors" title="Editar">
                                        <i class="fas fa-pen"></i>
                                    </a>
                                    <a href="<?= url('/admin/games/delete/' . $game['id']) ?>" onclick="return confirm('Tem a certeza que deseja eliminar este jogo?')" class="p-2 text-gray-400 hover:text-red-600 hover:bg-red-50 rounded-lg transition-colors" title="Eliminar">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Score Update Modal -->
<div id="scoreModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden flex items-center justify-center p-4 backdrop-blur-sm transition-opacity duration-300">
    <div class="bg-white rounded-2xl shadow-xl w-full max-w-md transform transition-all duration-300 scale-95 opacity-0" id="scoreModalContent">
        <form id="scoreForm" method="POST" action="">
            <!-- Header -->
            <div class="bg-gradient-to-r from-gray-900 to-gray-800 px-6 py-4 rounded-t-2xl flex justify-between items-center text-white">
                <h3 class="font-bold text-lg flex items-center gap-2">
                    <i class="fas fa-trophy text-yellow-500"></i>
                    Definir Resultado
                </h3>
                <button type="button" onclick="closeScoreModal()" class="text-gray-400 hover:text-white transition-colors">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            
            <!-- Body -->
            <div class="p-6">
                <p class="text-sm text-gray-500 mb-6 text-center">
                    Atualize o placar para o jogo contra <span id="modalOpponentName" class="font-bold text-gray-900">Adversário</span>.
                </p>

                <div class="flex items-center justify-between gap-4 mb-2">
                    <div class="text-center w-1/3">
                        <img src="<?= img('logo.png') ?>" class="w-12 h-12 mx-auto mb-2 object-contain">
                        <span class="block text-xs font-bold text-gray-900">1º de Agosto</span>
                    </div>
                    <span class="text-xl font-black text-gray-300">VS</span>
                    <div class="text-center w-1/3">
                        <div class="w-12 h-12 mx-auto mb-2 rounded-full bg-gray-100 flex items-center justify-center text-gray-400 font-bold border border-gray-200">
                            <i class="fas fa-shield-alt"></i>
                        </div>
                        <span class="block text-xs font-bold text-gray-900" id="modalOpponentLabel">Adversário</span>
                    </div>
                </div>

                <div class="flex items-center justify-center gap-4 mb-6">
                    <input type="number" name="score_home" id="modalScoreHome" placeholder="0" class="w-20 h-16 text-center text-3xl font-black bg-gray-50 border-2 border-gray-200 rounded-xl focus:border-red-600 focus:bg-white focus:outline-none transition-all">
                    <span class="text-2xl font-bold text-gray-300">:</span>
                    <input type="number" name="score_away" id="modalScoreAway" placeholder="0" class="w-20 h-16 text-center text-3xl font-black bg-gray-50 border-2 border-gray-200 rounded-xl focus:border-red-600 focus:bg-white focus:outline-none transition-all">
                </div>

                <button type="submit" class="w-full bg-red-600 hover:bg-red-700 text-white font-bold py-3 rounded-xl shadow-lg hover:shadow-xl transition-all flex items-center justify-center gap-2">
                    <i class="fas fa-save"></i>
                    Salvar Resultado
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function openScoreModal(id, opponent, homeScore, awayScore) {
        const modal = document.getElementById('scoreModal');
        const content = document.getElementById('scoreModalContent');
        const form = document.getElementById('scoreForm');
        
        // Populate Data
        document.getElementById('modalOpponentName').textContent = opponent;
        document.getElementById('modalOpponentLabel').textContent = opponent;
        document.getElementById('modalScoreHome').value = homeScore;
        document.getElementById('modalScoreAway').value = awayScore;
        
        // Set Action
        form.action = '<?= url('/admin/games/update-score/') ?>' + id;
        
        // Show Modal
        modal.classList.remove('hidden');
        // Small delay for transition
        setTimeout(() => {
            content.classList.remove('scale-95', 'opacity-0');
            content.classList.add('scale-100', 'opacity-100');
        }, 10);
    }

    function closeScoreModal() {
        const modal = document.getElementById('scoreModal');
        const content = document.getElementById('scoreModalContent');
        
        content.classList.remove('scale-100', 'opacity-100');
        content.classList.add('scale-95', 'opacity-0');
        
        setTimeout(() => {
            modal.classList.add('hidden');
        }, 300);
    }

    // Close on click outside
    document.getElementById('scoreModal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeScoreModal();
        }
    });
</script>