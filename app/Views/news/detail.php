<!-- Hero Section -->
<section class="relative h-[60vh] min-h-[500px] bg-gray-900 text-white overflow-hidden">
    <!-- Background Image with Overlay -->
    <div class="absolute inset-0 z-0">
        <?php
        // Get image source - handle both absolute URLs and relative paths
        $heroImageSrc = $article['image_url'] ?? '';
        
        if (empty($heroImageSrc)) {
            $heroImageSrc = img('novoj.webp');
        } elseif (filter_var($heroImageSrc, FILTER_VALIDATE_URL)) {
            // Already a full URL
        } elseif (strpos($heroImageSrc, 'assets/') === 0) {
            $heroImageSrc = BASE_URL . '/' . $heroImageSrc;
        } elseif (strpos($heroImageSrc, '/assets/') === 0) {
            $heroImageSrc = BASE_URL . $heroImageSrc;
        } elseif (strpos($heroImageSrc, 'uploads/') === 0) {
            $heroImageSrc = BASE_URL . '/public/' . $heroImageSrc;
        } else {
            $heroImageSrc = img($heroImageSrc);
        }
        ?>
        <img src="<?= $heroImageSrc ?>" alt="<?= htmlspecialchars($article['title'] ?? '') ?>" class="w-full h-full object-cover opacity-60">
        <div class="absolute inset-0 bg-gradient-to-t from-gray-900 via-gray-900/40 to-transparent"></div>
    </div>

    <!-- Hero Content -->
    <div class="container mx-auto px-4 md:px-6 relative z-10 h-full flex flex-col justify-end pb-16">
        <div class="max-w-4xl">
            <div class="flex items-center gap-4 mb-6">
                <span class="bg-red-600 text-white text-xs font-bold px-3 py-1 uppercase tracking-wider rounded-full">
                    <?= $article['category'] ?>
                </span>
                <span class="flex items-center text-gray-300 text-sm font-medium">
                    <i class="far fa-calendar-alt mr-2"></i>
                    <?= date('d M Y', strtotime($article['created_at'])) ?>
                </span>
            </div>
            
            <h1 class="text-4xl md:text-5xl lg:text-6xl font-black italic leading-tight mb-6 text-shadow-lg">
                <?= $article['title'] ?>
            </h1>
            
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-full bg-gray-700 flex items-center justify-center text-white font-bold">
                    <i class="fas fa-user"></i>
                </div>
                <div>
                    <p class="text-sm font-bold text-white"><?= $article['author'] ?? 'Redação' ?></p>
                    <p class="text-xs text-gray-400">Clube Desportivo 1º de Agosto</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Content Section -->
<section class="py-16 bg-white">
    <div class="container mx-auto px-4 md:px-6">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12">
            
            <!-- Main Article Content -->
            <div class="lg:col-span-8">
                <div class="prose prose-lg max-w-none text-gray-700">
                    <p class="lead text-xl md:text-2xl font-medium text-gray-900 mb-8 italic border-l-4 border-red-600 pl-6">
                        <?= $article['summary'] ?>
                    </p>
                    
                    <div class="article-body">
                        <?= $article['content'] ?? $article['summary'] ?>
                    </div>
                </div>

                <!-- Share Buttons -->
                <div class="mt-12 pt-8 border-t border-gray-100">
                    <h3 class="text-sm font-bold text-gray-900 uppercase tracking-wider mb-4">Partilhar Notícia</h3>
                    <div class="flex gap-3">
                        <a href="#" class="w-10 h-10 rounded-full bg-blue-600 text-white flex items-center justify-center hover:bg-blue-700 transition transform hover:-translate-y-1">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="#" class="w-10 h-10 rounded-full bg-sky-500 text-white flex items-center justify-center hover:bg-sky-600 transition transform hover:-translate-y-1">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="#" class="w-10 h-10 rounded-full bg-green-500 text-white flex items-center justify-center hover:bg-green-600 transition transform hover:-translate-y-1">
                            <i class="fab fa-whatsapp"></i>
                        </a>
                        <a href="#" class="w-10 h-10 rounded-full bg-gray-200 text-gray-600 flex items-center justify-center hover:bg-gray-300 transition transform hover:-translate-y-1">
                            <i class="fas fa-link"></i>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="lg:col-span-4 space-y-12">
                <!-- Related News -->
                <div class="bg-gray-50 rounded-2xl p-8 border border-gray-100">
                    <h3 class="text-xl font-black italic text-gray-900 mb-6 flex items-center gap-2">
                        <span class="w-1 h-6 bg-red-600 rounded-full"></span>
                        NOTÍCIAS RELACIONADAS
                    </h3>
                    
                    <div class="space-y-6">
                        <?php foreach ($related as $item): ?>
                        <?php
                        // Get related image source 
                        $relatedImgSrc = $item['image_url'] ?? '';
                        if (empty($relatedImgSrc)) {
                            $relatedImgSrc = img('novoj.webp');
                        } elseif (filter_var($relatedImgSrc, FILTER_VALIDATE_URL)) {
                            // Already a full URL
                        } elseif (strpos($relatedImgSrc, 'assets/') === 0) {
                            $relatedImgSrc = BASE_URL . '/' . $relatedImgSrc;
                        } elseif (strpos($relatedImgSrc, '/assets/') === 0) {
                            $relatedImgSrc = BASE_URL . $relatedImgSrc;
                        } elseif (strpos($relatedImgSrc, 'uploads/') === 0) {
                            $relatedImgSrc = BASE_URL . '/public/' . $relatedImgSrc;
                        } else {
                            $relatedImgSrc = img($relatedImgSrc);
                        }
                        ?>
                        <a href="<?= url('news/' . $item['id']) ?>" class="group flex gap-4 items-start">
                            <div class="w-20 h-20 rounded-lg overflow-hidden flex-shrink-0">
                                <img src="<?= $relatedImgSrc ?>" alt="<?= htmlspecialchars($item['title'] ?? '') ?>" class="w-full h-full object-cover transform group-hover:scale-110 transition duration-500">
                            </div>
                            <div>
                                <span class="text-xs font-bold text-red-600 uppercase tracking-wider mb-1 block"><?= htmlspecialchars($item['category'] ?? 'Notícia') ?></span>
                                <h4 class="font-bold text-gray-900 leading-tight group-hover:text-red-600 transition line-clamp-2">
                                    <?= htmlspecialchars($item['title'] ?? '') ?>
                                </h4>
                            </div>
                        </a>
                        <?php endforeach; ?>
                    </div>
                    
                    <div class="mt-8 pt-6 border-t border-gray-200">
                        <a href="<?= url('news') ?>" class="inline-flex items-center text-sm font-bold text-gray-600 hover:text-red-600 transition">
                            Ver todas as notícias <i class="fas fa-arrow-right ml-2"></i>
                        </a>
                    </div>
                </div>

                <!-- Newsletter Widget -->
                <div class="bg-red-600 rounded-2xl p-8 text-white relative overflow-hidden">
                    <div class="absolute top-0 right-0 -mt-4 -mr-4 w-24 h-24 bg-white opacity-10 rounded-full blur-xl"></div>
                    <div class="relative z-10">
                        <h3 class="text-2xl font-black italic mb-2">NEWSLETTER</h3>
                        <p class="text-red-100 text-sm mb-6">Receba as últimas novidades do clube diretamente no seu email.</p>
                        <form class="space-y-3">
                            <input type="email" placeholder="Seu email" class="w-full bg-white/10 border border-white/20 rounded-lg px-4 py-3 text-white placeholder-red-200 focus:outline-none focus:bg-white/20 transition">
                            <button type="submit" class="w-full bg-white text-red-600 font-bold py-3 rounded-lg hover:bg-gray-100 transition shadow-lg">
                                Subscrever
                            </button>
                        </form>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- Navigation Footer -->
<div class="bg-gray-50 border-t border-gray-200 py-8">
    <div class="container mx-auto px-4 md:px-6 flex justify-between items-center">
        <a href="<?= url('news') ?>" class="inline-flex items-center gap-2 text-gray-600 hover:text-red-600 font-bold transition">
            <i class="fas fa-arrow-left"></i> Voltar às Notícias
        </a>
    </div>
</div>

<style>
    .text-shadow-lg {
        text-shadow: 0 4px 8px rgba(0,0,0,0.5);
    }
    .prose p {
        margin-bottom: 1.5em;
        line-height: 1.8;
    }
</style>
