<!-- Hero Section -->
<section class="relative bg-gray-900 text-white overflow-hidden">
    <!-- Background Image with Overlay -->
    <div class="absolute inset-0 z-0">
        <img src="<?= img('novoj.webp') ?>" alt="Background" class="w-full h-full object-cover opacity-40" loading="eager" decoding="async">
        <div class="absolute inset-0 bg-gradient-to-r from-black via-transparent to-black opacity-80"></div>
        <div class="absolute inset-0 bg-gradient-to-t from-black via-transparent to-transparent opacity-90"></div>
    </div>

    <div class="container mx-auto px-4 md:px-6 relative z-10 py-16 md:py-24">
        <div class="max-w-4xl mx-auto text-center">
            <span
                class="inline-block bg-yellow-600 text-black text-xs font-bold px-3 py-1 uppercase tracking-wider mb-4 rounded-sm">Notícias</span>
            <h1 class="text-4xl md:text-5xl lg:text-6xl font-black italic leading-tight mb-4">
                ÚLTIMAS NOTÍCIAS
            </h1>
            <p class="text-lg text-gray-300 mb-8">
                Fique por dentro de tudo o que acontece no 1º de Agosto
            </p>
        </div>
    </div>
</section>

<!-- News Grid Section -->
<section class="py-16 bg-gray-50">
    <div class="container mx-auto px-4 md:px-6">

        <!-- Filter/Categories -->
        <div class="flex flex-wrap justify-center gap-3 mb-12">
            <a href="#"
                class="px-6 py-2.5 bg-red-600 text-white font-bold rounded-full shadow-md hover:shadow-lg transition-all hover:scale-105">
                Todas
            </a>
            <a href="#"
                class="px-6 py-2.5 bg-white text-gray-700 font-bold rounded-full shadow-sm hover:shadow-md hover:bg-red-50 hover:text-red-600 transition-all">
                Futebol
            </a>
            <a href="#"
                class="px-6 py-2.5 bg-white text-gray-700 font-bold rounded-full shadow-sm hover:shadow-md hover:bg-yellow-50 hover:text-yellow-600 transition-all">
                Modalidades
            </a>
            <a href="#"
                class="px-6 py-2.5 bg-white text-gray-700 font-bold rounded-full shadow-sm hover:shadow-md hover:bg-gray-100 hover:text-gray-900 transition-all">
                Institucional
            </a>
        </div>

        <?php if (empty($news)): ?>
            <div class="text-center py-12">
                <p class="text-gray-500 text-lg">Não há notícias disponíveis no momento.</p>
            </div>
        <?php else: ?>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <?php foreach ($news as $item): ?>
                    <article
                        class="bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-lg transition-all duration-300 hover:-translate-y-2 group flex flex-col h-full border border-gray-100">
                        <div class="relative h-56 overflow-hidden">
                            <?php
                            // Get image source - handle both absolute URLs and relative paths
                            $imageSrc = $item['image_url'] ?? '';
                            
                            if (empty($imageSrc)) {
                                // Default placeholder
                                $imageSrc = img('novoj.webp');
                            } elseif (filter_var($imageSrc, FILTER_VALIDATE_URL)) {
                                // Already a full URL, use as-is
                            } elseif (strpos($imageSrc, 'assets/') === 0) {
                                // Relative path starting with assets/ - prepend BASE_URL
                                $imageSrc = BASE_URL . '/' . $imageSrc;
                            } elseif (strpos($imageSrc, '/assets/') === 0) {
                                // Relative path starting with /assets/ - prepend BASE_URL
                                $imageSrc = BASE_URL . $imageSrc;
                            } elseif (strpos($imageSrc, 'uploads/') === 0) {
                                // Uploads folder
                                $imageSrc = BASE_URL . '/public/' . $imageSrc;
                            } else {
                                // Assume it's an image name in the default img folder
                                $imageSrc = img($imageSrc);
                            }
                            ?>
                            <img src="<?= $imageSrc ?>" alt="<?= htmlspecialchars($item['title'] ?? '') ?>"
                                class="w-full h-full object-cover transform group-hover:scale-110 transition duration-500">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                            <div class="absolute top-4 left-4 bg-red-600 text-white text-xs font-bold px-4 py-2 rounded-full shadow-lg">
                                <?= htmlspecialchars($item['category'] ?? 'Notícia') ?>
                            </div>
                        </div>
                        <div class="p-6 flex-1 flex flex-col">
                            <div class="flex items-center text-xs text-gray-400 mb-3 gap-4">
                                <span class="flex items-center gap-1">
                                    <i class="far fa-calendar-alt text-red-600"></i>
                                    <?= date('d/m/Y', strtotime($item['created_at'])) ?>
                                </span>
                                <span class="flex items-center gap-1">
                                    <i class="far fa-clock text-red-600"></i>
                                    <?= date('H:i', strtotime($item['created_at'])) ?>
                                </span>
                            </div>
                            <h3 class="text-xl font-bold text-gray-900 mb-3 leading-tight group-hover:text-red-600 transition line-clamp-2">
                                <a href="<?= url('news/' . $item['id']) ?>" class="hover:text-red-600 transition">
                                    <?= htmlspecialchars($item['title']) ?>
                                </a>
                            </h3>
                            <p class="text-sm text-gray-600 mb-4 line-clamp-3 flex-grow">
                                <?= htmlspecialchars($item['summary'] ?? '') ?>
                            </p>
                            <a href="<?= url('news/' . $item['id']) ?>"
                                class="inline-flex items-center gap-2 text-red-600 font-bold hover:text-red-700 transition group/link mt-auto">
                                Ler Mais
                                <i class="fas fa-arrow-right text-xs transform group-hover/link:translate-x-1 transition"></i>
                            </a>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <!-- Pagination -->
        <div class="mt-16 flex justify-center">
            <nav class="flex items-center gap-2">
                <a href="#"
                    class="w-10 h-10 flex items-center justify-center rounded-lg bg-white border border-gray-200 text-gray-600 hover:bg-red-600 hover:text-white hover:border-red-600 transition shadow-sm hover:shadow-md">
                    <i class="fas fa-chevron-left text-sm"></i>
                </a>
                <a href="#"
                    class="w-10 h-10 flex items-center justify-center rounded-lg bg-red-600 text-white font-bold shadow-md">
                    1
                </a>
                <a href="#"
                    class="w-10 h-10 flex items-center justify-center rounded-lg bg-white border border-gray-200 text-gray-600 hover:bg-red-600 hover:text-white hover:border-red-600 transition shadow-sm hover:shadow-md font-bold">
                    2
                </a>
                <a href="#"
                    class="w-10 h-10 flex items-center justify-center rounded-lg bg-white border border-gray-200 text-gray-600 hover:bg-red-600 hover:text-white hover:border-red-600 transition shadow-sm hover:shadow-md font-bold">
                    3
                </a>
                <span class="px-2 text-gray-400">...</span>
                <a href="#"
                    class="w-10 h-10 flex items-center justify-center rounded-lg bg-white border border-gray-200 text-gray-600 hover:bg-red-600 hover:text-white hover:border-red-600 transition shadow-sm hover:shadow-md font-bold">
                    10
                </a>
                <a href="#"
                    class="w-10 h-10 flex items-center justify-center rounded-lg bg-white border border-gray-200 text-gray-600 hover:bg-red-600 hover:text-white hover:border-red-600 transition shadow-sm hover:shadow-md">
                    <i class="fas fa-chevron-right text-sm"></i>
                </a>
            </nav>
        </div>
    </div>
</section>

<!-- Newsletter Section -->
<section class="py-20 bg-gradient-to-r from-red-600 to-red-800 text-white relative overflow-hidden">
    <div class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/carbon-fibre.png')] opacity-10">
    </div>
    <div class="container mx-auto px-4 md:px-6 relative z-10 text-center">
        <h2 class="text-3xl md:text-4xl font-black italic mb-4">FIQUE POR DENTRO</h2>
        <p class="text-lg mb-8 max-w-2xl mx-auto text-red-100">Receba as últimas notícias diretamente no seu email</p>
        <form class="max-w-md mx-auto flex flex-col sm:flex-row gap-4">
            <input type="email" placeholder="O seu melhor email"
                class="flex-grow px-6 py-3 rounded-lg text-gray-900 focus:outline-none focus:ring-4 focus:ring-red-400 shadow-lg">
            <button type="submit"
                class="bg-gray-900 hover:bg-black text-white font-bold py-3 px-8 rounded-lg shadow-lg transition uppercase tracking-wider">
                Subscrever
            </button>
        </form>
    </div>
</section>