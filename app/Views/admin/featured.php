<!-- Header Section -->
<div class="page-header">
    <div>
        <h1 class="page-title">Destaques</h1>
        <p class="page-subtitle">Gerencie os jogos em destaque na página inicial.</p>
    </div>
</div>

<!-- Games List -->
<div class="admin-card">
    <div class="admin-card-body p-0">
        <div class="overflow-x-auto">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Jogo</th>
                        <th>Data</th>
                        <th>Local</th>
                        <th class="text-center">Status</th>
                        <th class="text-right">Ação</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($games as $game): ?>
                    <tr>
                        <td>
                            <div class="flex items-center gap-4">
                                <div class="w-12 h-12 rounded-xl bg-gray-100 flex items-center justify-center text-xl overflow-hidden">
                                    <?php if ($game['image_url'] && $game['image_url'] !== 'default_game.jpg'): ?>
                                        <img src="<?= url('assets/img/' . $game['image_url']) ?>" class="w-full h-full object-cover" alt="<?= htmlspecialchars($game['opponent']) ?>">
                                    <?php else: ?>
                                        <span class="text-2xl">⚽</span>
                                    <?php endif; ?>
                                </div>
                                <div>
                                    <p class="text-sm font-semibold text-gray-900">1º de Agosto vs <?= htmlspecialchars($game['opponent']) ?></p>
                                    <p class="text-xs text-gray-500 font-medium uppercase tracking-wide"><?= htmlspecialchars($game['sport_category']) ?></p>
                                </div>
                            </div>
                        </td>
                        <td class="whitespace-nowrap">
                            <div class="flex flex-col">
                                <span class="text-sm font-semibold text-gray-900"><?= date('d/m/Y', strtotime($game['date_time'])) ?></span>
                                <span class="text-xs text-gray-500"><?= date('H:i', strtotime($game['date_time'])) ?></span>
                            </div>
                        </td>
                        <td class="whitespace-nowrap text-sm text-gray-600 font-medium">
                            <?= htmlspecialchars($game['location']) ?>
                        </td>
                        <td class="text-center">
                            <?php if ($game['is_featured']): ?>
                                <span class="badge badge-warning">Em destaque</span>
                            <?php else: ?>
                                <span class="badge badge-gray">Normal</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-right">
                            <form action="<?= url('admin/featured/toggle/' . $game['id']) ?>" method="POST" class="inline-flex">
                                <?php if ($game['is_featured']): ?>
                                    <button type="submit" class="btn btn-secondary btn-sm">
                                        <i class="fas fa-minus-circle"></i>
                                        Remover Destaque
                                    </button>
                                <?php else: ?>
                                    <button type="submit" class="btn btn-warning btn-sm">
                                        <i class="fas fa-star"></i>
                                        Destacar
                                    </button>
                                <?php endif; ?>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>

                    <?php if (empty($games)): ?>
                    <tr>
                        <td colspan="5">
                            <div class="empty-state">
                                <div class="empty-state-icon">
                                    <i class="fas fa-futbol"></i>
                                </div>
                                <h3 class="text-lg font-semibold text-gray-800">Nenhum jogo em destaque</h3>
                                <p class="text-sm text-gray-500">Selecione jogos para ganhar destaque na página inicial.</p>
                            </div>
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
