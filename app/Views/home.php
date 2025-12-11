<!-- Hero Section -->
<section class="relative bg-gray-900 text-white overflow-hidden">
    <!-- Background Image with Overlay -->
    <div class="absolute inset-0 z-0">
        <img src="<?= img('home.webp') ?>" alt="Background" class="w-full h-full object-cover opacity-40" loading="eager" fetchpriority="high" decoding="async">
        <div class="absolute inset-0 bg-gradient-to-r from-black via-transparent to-black opacity-80"></div>
        <div class="absolute inset-0 bg-gradient-to-t from-black via-transparent to-transparent opacity-90"></div>
    </div>

    <div class="container mx-auto px-4 md:px-6 relative z-10 py-16 md:py-24">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-end">

            <!-- Left: Featured Article -->
            <div class="lg:col-span-8">
                <div class="max-w-3xl">
                    <span
                        class="inline-block bg-yellow-600 text-black text-xs font-bold px-2 py-1 uppercase tracking-wider mb-4 rounded-sm">Destaque</span>
                    <h1 class="text-4xl md:text-5xl lg:text-6xl font-black italic leading-tight mb-4">
                        ANÁLISE TÁTICA: COMO O 1º DE AGOSTO DOMINOU O GIRABOLA
                    </h1>
                    <p class="text-lg text-gray-300 mb-8 border-l-4 border-red-600 pl-4">
                        Uma vitória convincente sobre o rival histórico marca o início da temporada com chave de ouro.
                    </p>
                    <a href="#"
                        class="inline-flex items-center gap-2 text-red-500 font-bold hover:text-red-400 transition group">
                        Ler Artigo Completo <i
                            class="fas fa-arrow-right transform group-hover:translate-x-1 transition"></i>
                    </a>
                </div>
            </div>

            <!-- Right: Next Game Widget -->
            <div class="lg:col-span-4">
                <div
                    class="bg-gray-900 bg-opacity-90 backdrop-blur-sm border border-gray-800 rounded-lg overflow-hidden shadow-2xl">
                    <div
                        class="bg-gradient-to-r from-gray-800 to-gray-900 p-4 border-b border-gray-700 flex justify-between items-center">
                        <span class="text-yellow-500 text-xs font-bold uppercase tracking-widest"><i
                                class="fas fa-trophy mr-1"></i> Próximo Jogo</span>
                        <span class="bg-red-600 text-white text-xs font-bold px-2 py-0.5 rounded">
                            <?= !empty($featuredGame['sport_category']) ? htmlspecialchars($featuredGame['sport_category']) : 'Destaque' ?>
                        </span>
                    </div>
                    
                    <?php if (!empty($featuredGame)): ?>
                    <div class="p-6">
                        <div class="flex justify-between items-center mb-6">
                            <!-- Home Team -->
                            <div class="text-center flex-1">
                                <img src="<?= img('logo.png') ?>" alt="1º de Agosto"
                                    class="h-16 w-16 mx-auto mb-2 object-contain" width="64" height="64" loading="eager">
                                <span class="block text-sm font-bold leading-tight">1º de Agosto</span>
                            </div>

                            <!-- VS -->
                            <div class="text-center px-2">
                                <span class="text-2xl font-black text-red-600 italic">VS</span>
                            </div>

                            <!-- Away Team -->
                            <div class="text-center flex-1">
                                <?php if (!empty($featuredGame['image_url']) && $featuredGame['image_url'] != 'default_game.jpg'): ?>
                                    <div class="h-16 w-16 mx-auto mb-2 rounded-full overflow-hidden flex items-center justify-center bg-white">
                                        <img src="<?= url('public/assets/img/' . $featuredGame['image_url']) ?>" alt="Oponente"
                                            class="h-full w-full object-contain">
                                    </div>
                                <?php else: ?>
                                    <div class="h-16 w-16 mx-auto mb-2 rounded-full bg-gray-100 flex items-center justify-center text-gray-400 font-bold text-xl ring-2 ring-gray-600">
                                        <?= substr($featuredGame['opponent'], 0, 1) ?>
                                    </div>
                                <?php endif; ?>
                                <span class="block text-sm font-bold leading-tight"><?= htmlspecialchars($featuredGame['opponent']) ?></span>
                            </div>
                        </div>

                        <div class="text-center border-t border-gray-800 pt-4">
                            <div class="flex justify-center items-center gap-4 text-gray-400 text-sm mb-4">
                                <span><i class="far fa-calendar-alt mr-1"></i> <?= date('d/m/Y', strtotime($featuredGame['date_time'])) ?></span>
                                <span><i class="far fa-clock mr-1"></i> <?= date('H:i', strtotime($featuredGame['date_time'])) ?></span>
                            </div>
                            <p class="text-xs text-gray-500 mb-4"><i class="fas fa-map-marker-alt mr-1"></i> <?= htmlspecialchars($featuredGame['location']) ?></p>
                            <a href="<?= url('games') ?>"
                                class="block w-full bg-gradient-to-r from-red-600 to-red-700 hover:from-red-700 hover:to-red-800 text-white font-bold py-3 rounded-xl shadow-lg hover:shadow-xl transition-all transform hover:scale-105 uppercase tracking-wider text-sm">
                                <i class="fas fa-ticket-alt mr-2"></i> Comprar Bilhetes
                            </a>
                        </div>
                    </div>
                    <?php else: ?>
                    <div class="p-6 text-center text-gray-400">
                        <p class="mb-4">Nenhum jogo em destaque no momento.</p>
                        <a href="<?= url('games') ?>" class="text-red-500 hover:text-red-400 font-bold text-sm">Ver Todos os Jogos</a>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- News Grid Section -->
<section class="py-16 bg-white">
    <div class="container mx-auto px-4 md:px-6">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">

            <!-- Column 1: Futebol -->
            <div>
                <div class="flex items-center justify-between mb-6 border-b-2 border-gray-100 pb-2">
                    <h2 class="text-2xl font-black italic text-gray-900 uppercase">Futebol</h2>
                    <span
                        class="bg-red-600 text-white text-[10px] font-bold px-2 py-0.5 rounded uppercase">Principal</span>
                </div>

                <?php 
                // Filter news for 'Futebol' category or take first 2
                $futebolNews = array_filter($news ?? [], function($item) {
                    return $item['category'] === 'Futebol';
                });
                $futebolNews = array_slice($futebolNews, 0, 2);
                
                foreach ($futebolNews as $item): 
                ?>
                <!-- Featured Item -->
                <div class="mb-6 group cursor-pointer">
                    <div class="overflow-hidden rounded-lg mb-3 relative">
                        <a href="<?= url('news/' . $item['id']) ?>">
                            <img src="<?= $item['image_url'] ?>" alt="<?= $item['title'] ?>"
                                class="w-full h-48 object-cover transform group-hover:scale-110 transition duration-500" loading="lazy" decoding="async">
                        </a>
                        <div class="absolute top-2 left-2 bg-red-600 text-white text-xs font-bold px-2 py-1">
                            <?= $item['category'] ?>
                        </div>
                    </div>
                    <h3 class="text-lg font-bold leading-tight mb-2 group-hover:text-red-600 transition">
                        <a href="<?= url('news/' . $item['id']) ?>">
                            <?= $item['title'] ?>
                        </a>
                    </h3>
                    <p class="text-sm text-gray-500 line-clamp-2">
                        <?= $item['summary'] ?>
                    </p>
                </div>
                <?php endforeach; ?>
            </div>

            <!-- Column 2: Modalidades -->
            <div>
                <div class="flex items-center justify-between mb-6 border-b-2 border-gray-100 pb-2">
                    <h2 class="text-2xl font-black italic text-gray-900 uppercase">Modalidades</h2>
                    <span
                        class="bg-yellow-600 text-white text-[10px] font-bold px-2 py-0.5 rounded uppercase">Atlético</span>
                </div>

                <?php 
                // Filter news for other categories (excluding Futebol/Girabola)
                $modalidadesNews = array_filter($news ?? [], function($item) {
                    return !in_array($item['category'], ['Futebol', 'Girabola']);
                });
                $modalidadesNews = array_values($modalidadesNews); // Re-index
                
                // Featured Item (First one)
                if (isset($modalidadesNews[0])):
                    $feat = $modalidadesNews[0];
                ?>
                <div class="mb-6 group cursor-pointer">
                    <div class="overflow-hidden rounded-lg mb-3 relative">
                        <a href="<?= url('news/' . $feat['id']) ?>">
                            <img src="<?= $feat['image_url'] ?>" alt="<?= $feat['title'] ?>"
                                class="w-full h-48 object-cover transform group-hover:scale-110 transition duration-500" loading="lazy" decoding="async">
                        </a>
                        <div class="absolute top-2 left-2 bg-yellow-600 text-black text-xs font-bold px-2 py-1">
                            <?= $feat['category'] ?>
                        </div>
                    </div>
                    <h3 class="text-lg font-bold leading-tight mb-2 group-hover:text-yellow-600 transition">
                        <a href="<?= url('news/' . $feat['id']) ?>">
                            <?= $feat['title'] ?>
                        </a>
                    </h3>
                    <p class="text-sm text-gray-500 line-clamp-2">
                        <?= $feat['summary'] ?>
                    </p>
                </div>
                <?php endif; ?>

                <!-- Secondary Featured (Next 3) -->
                <?php 
                for ($i = 1; $i < 4; $i++):
                    if (isset($modalidadesNews[$i])):
                        $item = $modalidadesNews[$i];
                ?>
                <div class="mb-4 group cursor-pointer flex gap-3">
                    <div class="w-24 h-16 flex-shrink-0 overflow-hidden rounded">
                        <a href="<?= url('news/' . $item['id']) ?>">
                            <img src="<?= $item['image_url'] ?>"
                                class="w-full h-full object-cover transform group-hover:scale-110 transition" loading="lazy" decoding="async">
                        </a>
                    </div>
                    <div>
                        <span class="text-[10px] font-bold text-blue-600 uppercase"><?= $item['category'] ?></span>
                        <h4 class="text-sm font-semibold group-hover:text-blue-600 transition leading-snug">
                            <a href="<?= url('news/' . $item['id']) ?>">
                                <?= $item['title'] ?>
                            </a>
                        </h4>
                    </div>
                </div>
                <?php 
                    endif;
                endfor; 
                ?>
            </div>

            <!-- Column 3: O Clube -->
            <div>
                <div class="flex items-center justify-between mb-6 border-b-2 border-gray-100 pb-2">
                    <h2 class="text-2xl font-black italic text-gray-900 uppercase">O Clube</h2>
                    <span
                        class="bg-gray-800 text-white text-[10px] font-bold px-2 py-0.5 rounded uppercase">Institucional</span>
                </div>

                <!-- Novos Sócios Section -->
                <div class="mb-6">
                    <h3 class="text-sm font-bold text-gray-700 uppercase tracking-wider mb-3 flex items-center gap-2">
                        <i class="fas fa-users text-red-600"></i> Novos Sócios
                    </h3>
                    <?php if (!empty($recentMembers)): ?>
                        <div class="flex -space-x-2 mb-3">
                            <?php foreach (array_slice($recentMembers, 0, 5) as $member): ?>
                                <div class="relative group">
                                    <?php if (!empty($member['profile_photo'])): ?>
                                        <img src="<?= BASE_URL . '/public/' . htmlspecialchars($member['profile_photo']) ?>" 
                                             alt="<?= htmlspecialchars($member['name']) ?>"
                                             class="w-10 h-10 rounded-full border-2 border-white object-cover hover:scale-110 transition-transform cursor-pointer"
                                             title="<?= htmlspecialchars($member['name']) ?>">
                                    <?php else: ?>
                                        <div class="w-10 h-10 rounded-full border-2 border-white bg-red-600 flex items-center justify-center text-white font-bold text-xs hover:scale-110 transition-transform cursor-pointer"
                                             title="<?= htmlspecialchars($member['name']) ?>">
                                            <?= strtoupper(substr($member['name'], 0, 1)) ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        <p class="text-xs text-gray-500 mb-4">
                            <?= count($recentMembers) ?> novos sócios juntaram-se recentemente
                        </p>
                    <?php else: ?>
                        <p class="text-sm text-gray-500 mb-4">Nenhum novo sócio recentemente</p>
                    <?php endif; ?>
                </div>

                <!-- Institutional Posts -->
                <ul class="space-y-4">
                    <li class="flex gap-3 group cursor-pointer border-b border-gray-50 pb-3">
                        <i class="fas fa-bullhorn text-gray-400 mt-1"></i>
                        <div>
                            <h4 class="text-sm font-semibold group-hover:text-red-600 transition leading-snug">Campanha
                                de Novos Sócios 2024</h4>
                            <span class="text-xs text-gray-400">Comunicado</span>
                        </div>
                    </li>
                    <li class="flex gap-3 group cursor-pointer border-b border-gray-50 pb-3">
                        <i class="fas fa-file-invoice-dollar text-gray-400 mt-1"></i>
                        <div>
                            <h4 class="text-sm font-semibold group-hover:text-red-600 transition leading-snug">
                                Assembleia Geral: Relatório de Contas Aprovado</h4>
                            <span class="text-xs text-gray-400">Relatório Financeiro</span>
                        </div>
                    </li>
                    <li class="flex gap-3 group cursor-pointer border-b border-gray-50 pb-3">
                        <i class="fas fa-heart text-gray-400 mt-1"></i>
                        <div>
                            <h4 class="text-sm font-semibold group-hover:text-red-600 transition leading-snug">Nota de
                                Condolências</h4>
                            <span class="text-xs text-gray-400">Institucional</span>
                        </div>
                    </li>
                </ul>
            </div>

        </div>
    </div>
</section>

<!-- Shop Section -->
<section class="py-16 bg-gray-50">
    <div class="container mx-auto px-4 md:px-6">
        <div class="text-center mb-12">
            <span class="text-red-600 font-bold text-sm tracking-widest uppercase mb-2 block">Loja Oficial</span>
            <h2 class="text-3xl md:text-4xl font-black italic text-gray-900">VISTA A CAMISOLA DO CAMPEÃO</h2>
            <div class="w-24 h-1 bg-red-600 mx-auto mt-4"></div>
        </div>

        <!-- Swiper CSS -->
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
        
        <style>
            .product-card-home {
                transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
                background: white;
                border-radius: 20px;
                overflow: hidden;
                position: relative;
                border: 1px solid #e5e7eb;
                box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
                height: 100%;
            }
            
            .product-card-home:hover {
                transform: translateY(-8px);
                box-shadow: 0 12px 24px rgba(0, 0, 0, 0.08);
                border-color: rgba(220, 38, 38, 0.15);
            }
            
            .swiper-button-next, .swiper-button-prev {
                background: white;
                width: 50px;
                height: 50px;
                border-radius: 50%;
                box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
                transition: all 0.3s ease;
            }
            
            .swiper-button-next:hover, .swiper-button-prev:hover {
                background: #dc2626;
                transform: scale(1.1);
            }
            
            .swiper-button-next:after, .swiper-button-prev:after {
                font-size: 20px;
                font-weight: bold;
                color: #374151;
            }
            
            .swiper-button-next:hover:after, .swiper-button-prev:hover:after {
                color: white;
            }
            
            .swiper-pagination-bullet {
                width: 12px;
                height: 12px;
                background: #d1d5db;
                opacity: 1;
                transition: all 0.3s ease;
            }
            
            .swiper-pagination-bullet-active {
                background: #dc2626;
                width: 32px;
                border-radius: 6px;
            }
        </style>

        <!-- Swiper Slider -->
        <div class="swiper productSwiper mb-8">
            <div class="swiper-wrapper">
                <?php if (!empty($products)): ?>
                    <?php foreach ($products as $product): ?>
                    <div class="swiper-slide">
                        <div class="product-card-home">
                            <div class="relative bg-gray-50 h-72 flex items-center justify-center p-6 group">
                                <?php if (!empty($product['badge'])): ?>
                                    <span class="absolute top-4 left-4 <?= $product['badge_color'] ?? 'bg-red-600' ?> text-white text-[10px] font-bold px-3 py-1 rounded-full tracking-wider z-10">
                                        <?= htmlspecialchars($product['badge']) ?>
                                    </span>
                                <?php endif; ?>
                                
                                <?php 
                                    $imgUrl = !empty($product['image']) ? url('assets/img/' . $product['image']) : url('assets/img/default_product.png');
                                    // Fallback for old hardcoded images if they were paths like "products/image.webp"
                                    if (!empty($product['image']) && strpos($product['image'], '/') === false && file_exists('assets/images/products/' . $product['image'])) {
                                        $imgUrl = url('assets/images/products/' . $product['image']);
                                    }
                                ?>
                                <img src="<?= $imgUrl ?>" alt="<?= htmlspecialchars($product['name']) ?>"
                                    class="w-full h-full object-contain transform group-hover:scale-110 transition duration-500" loading="lazy" decoding="async">
                            </div>
                            <div class="p-5">
                                <span class="text-xs font-bold text-red-600 uppercase tracking-wider bg-red-50 px-2 py-1 rounded-sm"><?= htmlspecialchars($product['category']) ?></span>
                                <h3 class="font-bold text-gray-900 text-lg my-2 line-clamp-1" title="<?= htmlspecialchars($product['name']) ?>"><?= htmlspecialchars($product['name']) ?></h3>
                                <div class="flex items-end justify-between mt-4">
                                    <div>
                                        <?php if (!empty($product['old_price'])): ?>
                                            <div class="text-sm text-gray-400 line-through"><?= number_format($product['old_price'], 0, ',', '.') ?> Kz</div>
                                        <?php endif; ?>
                                        <span class="text-2xl font-black text-red-600"><?= number_format($product['price'], 0, ',', '.') ?> Kz</span>
                                    </div>
                                    <button onclick="addToCart(<?= $product['id'] ?>)" class="bg-red-600 hover:bg-red-700 text-white p-3 rounded-full transition transform hover:scale-110">
                                        <i class="fas fa-shopping-cart"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="swiper-slide">
                        <div class="p-10 text-center text-gray-500">
                            <i class="fas fa-box-open text-4xl mb-4"></i>
                            <p>Novos produtos em breve!</p>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
            
            <!-- Navigation -->
            <div class="swiper-button-next"></div>
            <div class="swiper-button-prev"></div>
            
            <!-- Pagination -->
            <div class="swiper-pagination"></div>
        </div>

        <!-- View All Button -->
        <div class="text-center">
            <a href="<?= url('shop') ?>" class="inline-flex items-center gap-3 bg-gradient-to-r from-red-600 to-red-800 hover:from-red-700 hover:to-red-900 text-white font-bold px-10 py-4 rounded-full shadow-xl hover:shadow-2xl transition-all hover:scale-105">
                Ver Catálogo Completo
                <i class="fas fa-arrow-right"></i>
            </a>
        </div>
    </div>
</section>

<!-- Newsletter Section -->
<section class="py-16 bg-gradient-to-r from-red-600 to-red-800 text-white text-center">
    <div class="container mx-auto px-4 md:px-6">
        <h2 class="text-3xl md:text-4xl font-black italic mb-4">FIQUE POR DENTRO</h2>
        <p class="text-lg mb-8 max-w-2xl mx-auto text-red-100">Receba as últimas notícias, promoções exclusivas e atualizações do clube diretamente no seu email.</p>

        <form class="max-w-md mx-auto flex flex-col sm:flex-row gap-4">
            <input type="email" placeholder="O seu melhor email"
                class="flex-grow px-6 py-4 rounded text-gray-900 focus:outline-none focus:ring-4 focus:ring-red-400 shadow-lg">
            <button type="submit"
                class="bg-gray-900 hover:bg-black text-white font-bold py-4 px-8 rounded shadow-lg transition uppercase tracking-wider">
                Subscrever
            </button>
        </form>
    </div>
</section>

<!-- Swiper JS -->
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script>
    // Initialize Swiper
    const swiper = new Swiper('.productSwiper', {
        slidesPerView: 1,
        spaceBetween: 20,
        loop: true,
        autoplay: {
            delay: 3500,
            disableOnInteraction: false,
            pauseOnMouseEnter: true,
        },
        pagination: {
            el: '.swiper-pagination',
            clickable: true,
        },
        navigation: {
            nextEl: '.swiper-button-next',
            prevEl: '.swiper-button-prev',
        },
        breakpoints: {
            640: {
                slidesPerView: 2,
                spaceBetween: 20,
            },
            1024: {
                slidesPerView: 3,
                spaceBetween: 24,
            },
            1280: {
                slidesPerView: 4,
                spaceBetween: 24,
            },
        },
    });

    // Shopping Cart Functionality
    let cart = JSON.parse(localStorage.getItem('cart')) || [];

    function addToCart(productId) {
        cart.push(productId);
        localStorage.setItem('cart', JSON.stringify(cart));
        showNotification('Produto adicionado ao carrinho!');
    }

    function showNotification(message) {
        const notification = document.createElement('div');
        notification.className = 'fixed top-8 right-8 bg-gradient-to-r from-green-500 to-green-600 text-white px-8 py-5 rounded-2xl shadow-2xl z-50 transform transition-all duration-300';
        notification.style.transform = 'translateX(400px)';
        notification.innerHTML = `
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 bg-white/20 rounded-full flex items-center justify-center">
                    <i class="fas fa-check-circle text-2xl"></i>
                </div>
                <div>
                    <div class="font-bold text-lg">${message}</div>
                    <div class="text-green-100 text-sm">Veja seu carrinho para finalizar</div>
                </div>
            </div>
        `;
        document.body.appendChild(notification);
        
        setTimeout(() => {
            notification.style.transform = 'translateX(0)';
        }, 100);
        
        setTimeout(() => {
            notification.style.transform = 'translateX(400px)';
            setTimeout(() => notification.remove(), 300);
        }, 3000);
    }
</script>