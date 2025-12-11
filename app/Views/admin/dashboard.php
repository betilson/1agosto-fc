<!-- Welcome Section -->
<div class="page-header">
    <div>
        <h1 class="page-title">Olá, Administrador 👋</h1>
        <p class="page-subtitle">Aqui está o que está a acontecer no clube hoje.</p>
    </div>
    <div class="flex gap-3">
        <a href="<?= url('admin/reports') ?>" class="btn btn-secondary">
            <i class="fas fa-file-pdf"></i>
            <span class="hidden sm:inline">Relatórios</span>
        </a>
        <a href="<?= url('admin/news/create') ?>" class="btn btn-primary">
            <i class="fas fa-plus"></i>
            <span>Nova Notícia</span>
        </a>
    </div>
</div>

<!-- Stats Cards -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <div class="stat-card">
        <div class="flex justify-between items-start">
            <div>
                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Total Sócios</p>
                <h3 class="text-3xl font-black text-gray-900 mt-2"><?= number_format($totalMembers, 0, ',', '.') ?></h3>
            </div>
            <div class="stat-icon bg-primary-50 text-primary-600">
                <i class="fas fa-users"></i>
            </div>
        </div>
        <div class="flex items-center text-xs mt-4">
            <?php if ($memberGrowth >= 0): ?>
                <span class="badge badge-success">
                    <i class="fas fa-arrow-up mr-1"></i> <?= $memberGrowth ?>%
                </span>
            <?php else: ?>
                <span class="badge badge-danger">
                    <i class="fas fa-arrow-down mr-1"></i> <?= abs($memberGrowth) ?>%
                </span>
            <?php endif; ?>
            <span class="text-gray-400 ml-2">vs mês passado</span>
        </div>
    </div>

    <div class="stat-card">
        <div class="flex justify-between items-start">
            <div>
                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Receita Mensal</p>
                <h3 class="text-3xl font-black text-gray-900 mt-2"><?= number_format($monthlyRevenue, 0, ',', '.') ?> <span class="text-lg">Kz</span></h3>
            </div>
            <div class="stat-icon bg-emerald-50 text-emerald-600">
                <i class="fas fa-wallet"></i>
            </div>
        </div>
        <div class="flex items-center text-xs mt-4">
            <?php if ($revenueGrowth >= 0): ?>
                <span class="badge badge-success">
                    <i class="fas fa-arrow-up mr-1"></i> <?= $revenueGrowth ?>%
                </span>
            <?php else: ?>
                <span class="badge badge-danger">
                    <i class="fas fa-arrow-down mr-1"></i> <?= abs($revenueGrowth) ?>%
                </span>
            <?php endif; ?>
            <span class="text-gray-400 ml-2">vs mês passado</span>
        </div>
    </div>

    <div class="stat-card">
        <div class="flex justify-between items-start">
            <div>
                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Vendas Loja</p>
                <h3 class="text-3xl font-black text-gray-900 mt-2"><?= $shopSales ?></h3>
            </div>
            <div class="stat-icon bg-blue-50 text-blue-600">
                <i class="fas fa-shopping-bag"></i>
            </div>
        </div>
        <div class="flex items-center text-xs mt-4">
            <span class="badge badge-gray">Este mês</span>
        </div>
    </div>

    <div class="stat-card">
        <div class="flex justify-between items-start">
            <div>
                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Próximos Jogos</p>
                <h3 class="text-3xl font-black text-gray-900 mt-2"><?= $upcomingGames ?></h3>
            </div>
            <div class="stat-icon bg-amber-50 text-amber-500">
                <i class="fas fa-calendar-alt"></i>
            </div>
        </div>
        <div class="flex items-center text-xs mt-4">
            <span class="badge badge-gray">Agendados</span>
        </div>
    </div>
</div>

<!-- Charts Section -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-8">
    <!-- Main Chart -->
    <div class="lg:col-span-2 admin-card">
        <div class="admin-card-header">
            <h3 class="font-semibold text-gray-900">Crescimento de Sócios</h3>
            <select class="form-select max-w-xs py-2">
                <option>Últimos 6 meses</option>
                <option>Este ano</option>
            </select>
        </div>
        <div class="admin-card-body">
            <div class="h-64 w-full">
                <canvas id="membersChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Side Chart/List -->
    <div class="admin-card">
        <div class="admin-card-header">
            <h3 class="font-semibold text-gray-900">Categorias Populares</h3>
        </div>
        <div class="admin-card-body">
            <div class="h-48 w-full flex justify-center">
                <canvas id="categoriesChart"></canvas>
            </div>
            <div class="mt-6 space-y-3">
                <div class="flex items-center justify-between text-sm">
                    <div class="flex items-center gap-2">
                        <span class="w-3 h-3 rounded-full bg-primary-600"></span>
                        <span class="text-gray-600">Futebol</span>
                    </div>
                    <span class="font-bold text-gray-900">45%</span>
                </div>
                <div class="flex items-center justify-between text-sm">
                    <div class="flex items-center gap-2">
                        <span class="w-3 h-3 rounded-full bg-amber-500"></span>
                        <span class="text-gray-600">Basquetebol</span>
                    </div>
                    <span class="font-bold text-gray-900">30%</span>
                </div>
                <div class="flex items-center justify-between text-sm">
                    <div class="flex items-center gap-2">
                        <span class="w-3 h-3 rounded-full bg-blue-500"></span>
                        <span class="text-gray-600">Andebol</span>
                    </div>
                    <span class="font-bold text-gray-900">25%</span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Activity Table -->
<div class="admin-card">
    <div class="admin-card-header">
        <h3 class="font-semibold text-gray-900">Últimos Sócios Registados</h3>
        <a href="<?= url('admin/members') ?>" class="btn btn-outline btn-sm">
            <i class="fas fa-list"></i>
            Ver Todos
        </a>
    </div>
    <div class="admin-card-body p-0">
        <div class="overflow-x-auto">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Sócio</th>
                        <th>Categoria</th>
                        <th>Data</th>
                        <th>Status</th>
                        <th class="text-right">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($recentMembers)): ?>
                        <tr>
                            <td colspan="5" class="text-center text-gray-500 py-8">
                                Nenhum sócio registado ainda
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($recentMembers as $member): ?>
                        <?php 
                            $initials = '';
                            $nameParts = explode(' ', $member['name']);
                            if (count($nameParts) >= 2) {
                                $initials = strtoupper(substr($nameParts[0], 0, 1) . substr(end($nameParts), 0, 1));
                            } else {
                                $initials = strtoupper(substr($member['name'], 0, 2));
                            }
                            
                            // Card type badge color
                            $cardBadge = 'badge-gray';
                            if ($member['card_type'] === 'Ouro') $cardBadge = 'badge-warning';
                            elseif ($member['card_type'] === 'Prata') $cardBadge = 'badge-gray';
                            elseif ($member['card_type'] === 'Bronze') $cardBadge = 'badge-warning';
                            elseif ($member['card_type'] === 'VIP') $cardBadge = 'badge-primary';
                            
                            // Status badge
                            $statusBadge = $member['status'] === 'active' ? 'badge-success' : 'badge-gray';
                            $statusText = $member['status'] === 'active' ? 'Ativo' : 'Pendente';
                            
                            // Format date
                            $regDate = date('d/m/Y', strtotime($member['created_at']));
                        ?>
                        <tr>
                            <td class="whitespace-nowrap">
                                <div class="flex items-center">
                                    <?php if (!empty($member['profile_photo'])): ?>
                                        <?php 
                                        $photoPath = $member['profile_photo'];
                                        // If path doesn't start with http, use url() helper
                                        if (strpos($photoPath, 'http') !== 0) {
                                            $photoPath = url($photoPath);
                                        }
                                        ?>
                                        <img src="<?= $photoPath ?>" alt="<?= htmlspecialchars($member['name']) ?>" class="h-10 w-10 rounded-full object-cover flex-shrink-0" onerror="this.style.display='none';this.nextElementSibling.style.display='flex';">
                                        <div class="h-10 w-10 rounded-full bg-gray-200 flex-shrink-0 items-center justify-center text-gray-500 font-bold" style="display:none;">
                                            <?= $initials ?>
                                        </div>
                                    <?php else: ?>
                                        <div class="h-10 w-10 rounded-full bg-gray-200 flex-shrink-0 flex items-center justify-center text-gray-500 font-bold">
                                            <?= $initials ?>
                                        </div>
                                    <?php endif; ?>
                                    <div class="ml-4">
                                        <div class="text-sm font-semibold text-gray-900"><?= htmlspecialchars($member['name']) ?></div>
                                        <div class="text-xs text-gray-500"><?= htmlspecialchars($member['email']) ?></div>
                                    </div>
                                </div>
                            </td>
                            <td class="whitespace-nowrap">
                                <span class="badge <?= $cardBadge ?>"><?= htmlspecialchars($member['card_type'] ?? 'Bronze') ?></span>
                            </td>
                            <td class="whitespace-nowrap text-sm text-gray-500">
                                <?= $regDate ?>
                            </td>
                            <td class="whitespace-nowrap">
                                <span class="badge <?= $statusBadge ?>"><?= $statusText ?></span>
                            </td>
                            <td class="whitespace-nowrap text-right">
                                <div class="flex justify-end gap-1.5">
                                    <?php if (in_array('members_manage', $_SESSION['user_permissions'] ?? []) || in_array('users_manage', $_SESSION['user_permissions'] ?? [])): ?>
                                    <a href="<?= url('admin/members/edit/' . $member['id']) ?>" class="action-btn action-btn-edit" title="Editar">
                                        <i class="fas fa-edit text-sm"></i>
                                    </a>
                                    <?php endif; ?>
                                    <a href="<?= url('admin/member/' . $member['id'] . '/quotas') ?>" class="action-btn action-btn-view" title="Ver Quotas">
                                        <i class="fas fa-file-invoice-dollar text-sm"></i>
                                    </a>
                                    <a href="<?= url('admin/members/delete/' . $member['id']) ?>" class="action-btn action-btn-delete" title="Excluir" onclick="return confirm('Tem certeza que deseja excluir este sócio?');">
                                        <i class="fas fa-trash text-sm"></i>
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
</div>

<script>
    // Members Growth Chart
    const ctxMembers = document.getElementById('membersChart').getContext('2d');
    new Chart(ctxMembers, {
        type: 'line',
        data: {
            labels: ['Jan', 'Fev', 'Mar', 'Abr', 'Mai', 'Jun'],
            datasets: [{
                label: 'Novos Sócios',
                data: [65, 78, 90, 115, 145, 180],
                borderColor: '#dc2626',
                backgroundColor: 'rgba(220, 38, 38, 0.05)',
                borderWidth: 3,
                tension: 0.4,
                fill: true,
                pointBackgroundColor: '#ffffff',
                pointBorderColor: '#dc2626',
                pointBorderWidth: 2,
                pointRadius: 4,
                pointHoverRadius: 6
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                },
                tooltip: {
                    backgroundColor: '#1f2937',
                    padding: 12,
                    titleFont: {
                        family: 'Inter',
                        size: 13
                    },
                    bodyFont: {
                        family: 'Inter',
                        size: 13
                    },
                    cornerRadius: 8,
                    displayColors: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: {
                        borderDash: [4, 4],
                        color: '#f3f4f6',
                        drawBorder: false
                    },
                    ticks: {
                        font: {
                            family: 'Inter',
                            size: 11
                        },
                        color: '#9ca3af',
                        padding: 10
                    }
                },
                x: {
                    grid: {
                        display: false,
                        drawBorder: false
                    },
                    ticks: {
                        font: {
                            family: 'Inter',
                            size: 11
                        },
                        color: '#9ca3af',
                        padding: 10
                    }
                }
            }
        }
    });

    // Categories Chart
    const ctxCategories = document.getElementById('categoriesChart').getContext('2d');
    new Chart(ctxCategories, {
        type: 'doughnut',
        data: {
            labels: ['Futebol', 'Basquetebol', 'Andebol'],
            datasets: [{
                data: [45, 30, 25],
                backgroundColor: [
                    '#dc2626',
                    '#eab308',
                    '#3b82f6'
                ],
                borderWidth: 0,
                hoverOffset: 4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '75%',
            plugins: {
                legend: {
                    display: false
                }
            }
        }
    });
</script>