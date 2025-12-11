<div class="container mx-auto pb-12">
    <!-- Header Section -->
    <div class="page-header">
        <div>
            <?php
                $catTitles = [
                    'football' => 'Futebol',
                    'modalities' => 'Modalidades',
                    'club' => 'Institucional'
                ];
                $currentCat = (!empty($category) && isset($catTitles[$category])) ? $catTitles[$category] : 'Todas as Notícias';
            ?>
            <h1 class="page-title"><?= $currentCat ?></h1>
            <p class="page-subtitle">Gerencie as notícias do clube.</p>
        </div>
        <a href="<?= url('admin/news/create') ?>" class="btn btn-primary">
            <i class="fas fa-plus"></i>
            Nova Notícia
        </a>
    </div>

    <!-- News List -->
    <div class="admin-card">
        <div class="admin-card-body p-0">
            <div class="overflow-x-auto">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Título</th>
                            <th>Categoria</th>
                            <th>Data Publicação</th>
                            <th class="text-right">Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($news)): ?>
                            <tr>
                                <td colspan="4">
                                    <div class="empty-state">
                                        <div class="empty-state-icon">
                                            <i class="fas fa-newspaper"></i>
                                        </div>
                                        <h3 class="text-lg font-semibold text-gray-800 mb-2">Nenhuma notícia encontrada</h3>
                                        <p class="text-sm text-gray-500 mb-4">Comece a criar conteúdo para o seu clube.</p>
                                        <a href="<?= url('admin/news/create') ?>" class="btn btn-primary">
                                            <i class="fas fa-plus"></i>
                                            Criar Notícia
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($news as $item): ?>
                                <tr>
                                    <td>
                                        <div class="flex items-center gap-4">
                                            <?php if ($item['image_url']): ?>
                                                <img src="<?= $item['image_url'] ?>" class="w-12 h-12 rounded-lg object-cover bg-gray-100" alt="<?= htmlspecialchars($item['title']) ?>">
                                            <?php else: ?>
                                                <div class="w-12 h-12 rounded-lg bg-red-50 flex items-center justify-center text-red-400">
                                                    <i class="fas fa-image"></i>
                                                </div>
                                            <?php endif; ?>
                                            <span class="text-sm font-semibold text-gray-900 line-clamp-2"><?= htmlspecialchars($item['title']) ?></span>
                                        </div>
                                    </td>
                                    <td class="whitespace-nowrap">
                                        <?php 
                                            $cats = [
                                                'football' => ['label' => 'Futebol', 'class' => 'badge-primary'],
                                                'modalities' => ['label' => 'Modalidades', 'class' => 'badge-info'],
                                                'club' => ['label' => 'Institucional', 'class' => 'badge-danger']
                                            ];
                                            $catInfo = $cats[$item['category']] ?? ['label' => $item['category'], 'class' => 'badge-gray'];
                                        ?>
                                        <span class="badge <?= $catInfo['class'] ?>">
                                            <?= htmlspecialchars($catInfo['label']) ?>
                                        </span>
                                    </td>
                                    <td class="whitespace-nowrap text-sm text-gray-600">
                                        <?= date('d/m/Y', strtotime($item['published_at'])) ?>
                                    </td>
                                    <td class="text-right">
                                        <div class="flex items-center justify-end gap-1.5">
                                            <a href="<?= url('admin/news/edit/' . $item['id']) ?>" class="action-btn action-btn-edit" title="Editar">
                                                <i class="fas fa-edit text-sm"></i>
                                            </a>
                                            <a href="<?= url('admin/news/delete/' . $item['id']) ?>" onclick="return confirm('Tem certeza que deseja excluir esta notícia?')" class="action-btn action-btn-delete" title="Eliminar">
                                                <i class="fas fa-trash-alt text-sm"></i>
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
</div>