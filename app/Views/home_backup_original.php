<!-- Hero Section -->
<section class="relative bg-gray-900 text-white overflow-hidden">
    <!-- Background Image with Overlay -->
    <div class="absolute inset-0 z-0">
        <img src="<?= img('home.webp') ?>" alt="Background" class="w-full h-full object-cover opacity-40" loading="eager" decoding="async">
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
                        <span class="bg-red-600 text-white text-xs font-bold px-2 py-0.5 rounded">GIRABOLA</span>
                    </div>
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
                                <img src="<?= img('petro.png') ?>" alt="Petro de Luanda"
                                    class="h-16 w-16 mx-auto mb-2 object-contain" width="64" height="64" loading="eager">
                                <span class="block text-sm font-bold leading-tight">Petro de Luanda</span>
                            </div>
                        </div>

                        <div class="text-center border-t border-gray-800 pt-4">
                            <div class="flex justify-center items-center gap-4 text-gray-400 text-sm mb-4">
                                <span><i class="far fa-calendar-alt mr-1"></i> 15/08/2024</span>
                                <span><i class="far fa-clock mr-1"></i> 16:00</span>
                            </div>
                            <p class="text-xs text-gray-500 mb-4"><i class="fas fa-map-marker-alt mr-1"></i> Estádio 11
                                de Novembro</p>
                            <a href="#"
                                class="block w-full bg-red-600 hover:bg-red-700 text-white font-bold py-3 rounded uppercase tracking-wider text-sm transition">
                                <i class="fas fa-ticket-alt mr-2"></i> Comprar Bilhetes
                            </a>
                        </div>
                    </div>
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

                <!-- Featured Item 1 -->
                <div class="mb-6 group cursor-pointer">
                    <div class="overflow-hidden rounded-lg mb-3 relative">
                        <img src="<?= img('jogar.webp') ?>" alt="News"
                            class="w-full h-48 object-cover transform group-hover:scale-110 transition duration-500" loading="lazy" decoding="async">
                        <div class="absolute top-2 left-2 bg-red-600 text-white text-xs font-bold px-2 py-1">Análise
                        </div>
                    </div>
                    <h3 class="text-lg font-bold leading-tight mb-2 group-hover:text-red-600 transition">Análise Tática:
                        Como o 1º de Agosto Dominou o Girabola</h3>
                    <p class="text-sm text-gray-500 line-clamp-2">Uma vitória convincente sobre o rival histórico marca
                        o início da temporada com chave de ouro...</p>
                </div>

                <!-- Featured Item 2 -->
                <div class="mb-6 group cursor-pointer">
                    <div class="overflow-hidden rounded-lg mb-3 relative">
                        <img src="<?= img('novoj.webp') ?>" alt="News"
                            class="w-full h-48 object-cover transform group-hover:scale-110 transition duration-500" loading="lazy" decoding="async">
                        <div class="absolute top-2 left-2 bg-yellow-600 text-black text-xs font-bold px-2 py-1">Destaque
                        </div>
                    </div>
                    <h3 class="text-lg font-bold leading-tight mb-2 group-hover:text-red-600 transition">Reforços de Inverno: 
                        Clube Anuncia Três Novas Contratações</h3>
                    <p class="text-sm text-gray-500 line-clamp-2">Direção confirma chegada de jogadores experientes para 
                        fortalecer o plantel na segunda metade da época...</p>
                </div>
            </div>

            <!-- Column 2: Modalidades -->
            <div>
                <div class="flex items-center justify-between mb-6 border-b-2 border-gray-100 pb-2">
                    <h2 class="text-2xl font-black italic text-gray-900 uppercase">Modalidades</h2>
                    <span
                        class="bg-yellow-600 text-white text-[10px] font-bold px-2 py-0.5 rounded uppercase">Atlético</span>
                </div>

                <!-- Featured Item -->
                <div class="mb-6 group cursor-pointer">
                    <div class="overflow-hidden rounded-lg mb-3 relative">
                        <img src="<?= img('atletico2.webp') ?>" alt="Basketball"
                            class="w-full h-48 object-cover transform group-hover:scale-110 transition duration-500" loading="lazy" decoding="async">
                        <div class="absolute top-2 left-2 bg-yellow-600 text-black text-xs font-bold px-2 py-1">
                            Basquetebol</div>
                    </div>
                    <h3 class="text-lg font-bold leading-tight mb-2 group-hover:text-yellow-600 transition">Basquetebol:
                        A Caminho da Final do Campeonato</h3>
                    <p class="text-sm text-gray-500 line-clamp-2">Nossa equipa sénior masculina garantiu ontem o lugar
                        na final dos playoffs...</p>
                </div>

                <!-- Secondary Featured -->
                <div class="mb-4 group cursor-pointer flex gap-3">
                    <div class="w-24 h-16 flex-shrink-0 overflow-hidden rounded">
                        <img src="<?= img('andebol.webp') ?>"
                            class="w-full h-full object-cover transform group-hover:scale-110 transition" loading="lazy" decoding="async">
                    </div>
                    <div>
                        <span class="text-[10px] font-bold text-blue-600 uppercase">Andebol</span>
                        <h4 class="text-sm font-semibold group-hover:text-blue-600 transition leading-snug">Andebol
                            Feminino Conquista África</h4>
                    </div>
                </div>
                <div class="mb-4 group cursor-pointer flex gap-3">
                    <div class="w-24 h-16 flex-shrink-0 overflow-hidden rounded">
                        <img src="<?= img('formacao.webp') ?>"
                            class="w-full h-full object-cover transform group-hover:scale-110 transition" loading="lazy" decoding="async">
                    </div>
                    <div>
                        <span class="text-[10px] font-bold text-green-600 uppercase">Formação</span>
                        <h4 class="text-sm font-semibold group-hover:text-green-600 transition leading-snug">Academia
                            D'Agosto: O Futuro Começa Aqui</h4>
                    </div>
                </div>
                <div class="mb-4 group cursor-pointer flex gap-3">
                    <div class="w-24 h-16 flex-shrink-0 overflow-hidden rounded">
                        <img src="<?= img('natacao.webp') ?>"
                            class="w-full h-full object-cover transform group-hover:scale-110 transition" loading="lazy" decoding="async">
                    </div>
                    <div>
                        <span class="text-[10px] font-bold text-cyan-600 uppercase">Natação</span>
                        <h4 class="text-sm font-semibold group-hover:text-cyan-600 transition leading-snug">Nadadores
                            Brilham no Campeonato Nacional</h4>
                    </div>
                </div>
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

        <!-- Product Slider Container -->
        <div class="relative overflow-hidden" id="slider-container">
            <div id="product-slider" class="flex transition-transform duration-700 ease-in-out">
                <!-- Product 1 -->
                <div class="w-full sm:w-1/2 lg:w-1/4 flex-shrink-0 px-3">
                    <div class="bg-white rounded-2xl shadow-sm hover:shadow-xl transition-all duration-300 group border border-gray-100 flex flex-col overflow-hidden h-full">
                        <div class="relative bg-gray-50 h-72 flex items-center justify-center p-6 group-hover:bg-gray-100 transition-colors">
                            <span class="absolute top-4 left-4 bg-gray-900 text-white text-[10px] font-bold px-3 py-1 rounded-full tracking-wider z-10">NOVO</span>
                            <img src="<?= url('assets/images/products/camisa1.webp') ?>" alt="Camisola Principal"
                                class="w-full h-full object-contain transform group-hover:scale-110 transition duration-500 drop-shadow-sm" loading="lazy" decoding="async">
                            
                            <div class="absolute bottom-4 right-4 opacity-0 group-hover:opacity-100 transform translate-y-2 group-hover:translate-y-0 transition-all duration-300">
                                <a href="<?= url('shop/product/1') ?>" class="w-10 h-10 bg-white rounded-full shadow-lg flex items-center justify-center text-red-600 hover:bg-red-600 hover:text-white transition">
                                    <i class="fas fa-shopping-bag"></i>
                                </a>
                            </div>
                        </div>
                        <div class="p-5 flex-1 flex flex-col">
                            <div class="mb-2">
                                <span class="text-xs font-bold text-red-600 uppercase tracking-wider bg-red-50 px-2 py-1 rounded-sm">Equipamentos</span>
                            </div>
                            <h3 class="font-bold text-gray-900 text-lg mb-2 leading-tight group-hover:text-red-600 transition">Camisola Principal 23/24</h3>
                            <div class="mt-auto flex items-end justify-between border-t border-gray-50 pt-4">
                                <div class="flex flex-col">
                                    <span class="text-xs text-gray-400 font-medium">Preço</span>
                                    <span class="text-xl font-black text-gray-900">15,000 Kz</span>
                                </div>
                                <a href="<?= url('shop/product/1') ?>" class="text-sm font-bold text-gray-500 hover:text-red-600 transition flex items-center gap-1">
                                    Ver Detalhes <i class="fas fa-arrow-right text-xs"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Product 2 -->
                <div class="w-full sm:w-1/2 lg:w-1/4 flex-shrink-0 px-3">
                    <div class="bg-white rounded-2xl shadow-sm hover:shadow-xl transition-all duration-300 group border border-gray-100 flex flex-col overflow-hidden h-full">
                        <div class="relative bg-gray-50 h-72 flex items-center justify-center p-6 group-hover:bg-gray-100 transition-colors">
                            <span class="absolute top-4 left-4 bg-red-600 text-white text-[10px] font-bold px-3 py-1 rounded-full tracking-wider z-10">-20%</span>
                            <img src="<?= url('assets/images/products/kit2.webp') ?>" alt="Ténis de Corrida"
                                class="w-full h-full object-contain transform group-hover:scale-110 transition duration-500 drop-shadow-sm" loading="lazy" decoding="async">
                            
                            <div class="absolute bottom-4 right-4 opacity-0 group-hover:opacity-100 transform translate-y-2 group-hover:translate-y-0 transition-all duration-300">
                                <a href="<?= url('shop/product/2') ?>" class="w-10 h-10 bg-white rounded-full shadow-lg flex items-center justify-center text-red-600 hover:bg-red-600 hover:text-white transition">
                                    <i class="fas fa-shopping-bag"></i>
                                </a>
                            </div>
                        </div>
                        <div class="p-5 flex-1 flex flex-col">
                            <div class="mb-2">
                                <span class="text-xs font-bold text-red-600 uppercase tracking-wider bg-red-50 px-2 py-1 rounded-sm">Calçado</span>
                            </div>
                            <h3 class="font-bold text-gray-900 text-lg mb-2 leading-tight group-hover:text-red-600 transition">Ténis de Corrida D'Agosto</h3>
                            <div class="mt-auto flex items-end justify-between border-t border-gray-50 pt-4">
                                <div class="flex flex-col">
                                    <span class="text-xs text-gray-400 font-medium line-through">56,000 Kz</span>
                                    <span class="text-xl font-black text-red-600">45,000 Kz</span>
                                </div>
                                <a href="<?= url('shop/product/2') ?>" class="text-sm font-bold text-gray-500 hover:text-red-600 transition flex items-center gap-1">
                                    Ver Detalhes <i class="fas fa-arrow-right text-xs"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Product 3 -->
                <div class="w-full sm:w-1/2 lg:w-1/4 flex-shrink-0 px-3">
                    <div class="bg-white rounded-2xl shadow-sm hover:shadow-xl transition-all duration-300 group border border-gray-100 flex flex-col overflow-hidden h-full">
                        <div class="relative bg-gray-50 h-72 flex items-center justify-center p-6 group-hover:bg-gray-100 transition-colors">
                            <img src="<?= url('assets/images/products/3.webp') ?>" alt="Bola Oficial"
                                class="w-full h-full object-contain transform group-hover:scale-110 transition duration-500 drop-shadow-sm" loading="lazy" decoding="async">
                            
                            <div class="absolute bottom-4 right-4 opacity-0 group-hover:opacity-100 transform translate-y-2 group-hover:translate-y-0 transition-all duration-300">
                                <a href="<?= url('shop/product/3') ?>" class="w-10 h-10 bg-white rounded-full shadow-lg flex items-center justify-center text-red-600 hover:bg-red-600 hover:text-white transition">
                                    <i class="fas fa-shopping-bag"></i>
                                </a>
                            </div>
                        </div>
                        <div class="p-5 flex-1 flex flex-col">
                            <div class="mb-2">
                                <span class="text-xs font-bold text-red-600 uppercase tracking-wider bg-red-50 px-2 py-1 rounded-sm">Acessórios</span>
                            </div>
                            <h3 class="font-bold text-gray-900 text-lg mb-2 leading-tight group-hover:text-red-600 transition">Bola Oficial Girabola</h3>
                            <div class="mt-auto flex items-end justify-between border-t border-gray-50 pt-4">
                                <div class="flex flex-col">
                                    <span class="text-xs text-gray-400 font-medium">Preço</span>
                                    <span class="text-xl font-black text-gray-900">12,000 Kz</span>
                                </div>
                                <a href="<?= url('shop/product/3') ?>" class="text-sm font-bold text-gray-500 hover:text-red-600 transition flex items-center gap-1">
                                    Ver Detalhes <i class="fas fa-arrow-right text-xs"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Product 4 -->
                <div class="w-full sm:w-1/2 lg:w-1/4 flex-shrink-0 px-3">
                    <div class="bg-white rounded-2xl shadow-sm hover:shadow-xl transition-all duration-300 group border border-gray-100 flex flex-col overflow-hidden h-full">
                        <div class="relative bg-gray-50 h-72 flex items-center justify-center p-6 group-hover:bg-gray-100 transition-colors">
                            <img src="<?= url('assets/images/products/kit1.webp') ?>" alt="Kit Treino"
                                class="w-full h-full object-contain transform group-hover:scale-110 transition duration-500 drop-shadow-sm" loading="lazy" decoding="async">
                            
                            <div class="absolute bottom-4 right-4 opacity-0 group-hover:opacity-100 transform translate-y-2 group-hover:translate-y-0 transition-all duration-300">
                                <a href="<?= url('shop/product/4') ?>" class="w-10 h-10 bg-white rounded-full shadow-lg flex items-center justify-center text-red-600 hover:bg-red-600 hover:text-white transition">
                                    <i class="fas fa-shopping-bag"></i>
                                </a>
                            </div>
                        </div>
                        <div class="p-5 flex-1 flex flex-col">
                            <div class="mb-2">
                                <span class="text-xs font-bold text-red-600 uppercase tracking-wider bg-red-50 px-2 py-1 rounded-sm">Equipamentos</span>
                            </div>
                            <h3 class="font-bold text-gray-900 text-lg mb-2 leading-tight group-hover:text-red-600 transition">Kit Treino Completo</h3>
                            <div class="mt-auto flex items-end justify-between border-t border-gray-50 pt-4">
                                <div class="flex flex-col">
                                    <span class="text-xs text-gray-400 font-medium">Preço</span>
                                    <span class="text-xl font-black text-gray-900">25,000 Kz</span>
                                </div>
                                <a href="<?= url('shop/product/4') ?>" class="text-sm font-bold text-gray-500 hover:text-red-600 transition flex items-center gap-1">
                                    Ver Detalhes <i class="fas fa-arrow-right text-xs"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Product 5 -->
                <div class="w-full sm:w-1/2 lg:w-1/4 flex-shrink-0 px-3">
                    <div class="bg-white rounded-2xl shadow-sm hover:shadow-xl transition-all duration-300 group border border-gray-100 flex flex-col overflow-hidden h-full">
                        <div class="relative bg-gray-50 h-72 flex items-center justify-center p-6 group-hover:bg-gray-100 transition-colors">
                            <span class="absolute top-4 left-4 bg-yellow-600 text-black text-[10px] font-bold px-3 py-1 rounded-full tracking-wider z-10">LIMITADO</span>
                            <img src="<?= url('assets/images/products/1.webp') ?>" alt="Cachecol Oficial"
                                class="w-full h-full object-contain transform group-hover:scale-110 transition duration-500 drop-shadow-sm" loading="lazy" decoding="async">
                            
                            <div class="absolute bottom-4 right-4 opacity-0 group-hover:opacity-100 transform translate-y-2 group-hover:translate-y-0 transition-all duration-300">
                                <a href="<?= url('shop/product/5') ?>" class="w-10 h-10 bg-white rounded-full shadow-lg flex items-center justify-center text-red-600 hover:bg-red-600 hover:text-white transition">
                                    <i class="fas fa-shopping-bag"></i>
                                </a>
                            </div>
                        </div>
                        <div class="p-5 flex-1 flex flex-col">
                            <div class="mb-2">
                                <span class="text-xs font-bold text-red-600 uppercase tracking-wider bg-red-50 px-2 py-1 rounded-sm">Colecionáveis</span>
                            </div>
                            <h3 class="font-bold text-gray-900 text-lg mb-2 leading-tight group-hover:text-red-600 transition">Cachecol Oficial</h3>
                            <div class="mt-auto flex items-end justify-between border-t border-gray-50 pt-4">
                                <div class="flex flex-col">
                                    <span class="text-xs text-gray-400 font-medium">Preço</span>
                                    <span class="text-xl font-black text-gray-900">8,000 Kz</span>
                                </div>
                                <a href="<?= url('shop/product/5') ?>" class="text-sm font-bold text-gray-500 hover:text-red-600 transition flex items-center gap-1">
                                    Ver Detalhes <i class="fas fa-arrow-right text-xs"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Product 6 -->
                <div class="w-full sm:w-1/2 lg:w-1/4 flex-shrink-0 px-3">
                    <div class="bg-white rounded-2xl shadow-sm hover:shadow-xl transition-all duration-300 group border border-gray-100 flex flex-col overflow-hidden h-full">
                        <div class="relative bg-gray-50 h-72 flex items-center justify-center p-6 group-hover:bg-gray-100 transition-colors">
                            <img src="<?= url('assets/images/products/mochila.webp') ?>" alt="Mochila Desportiva"
                                class="w-full h-full object-contain transform group-hover:scale-110 transition duration-500 drop-shadow-sm" loading="lazy" decoding="async">
                            
                            <div class="absolute bottom-4 right-4 opacity-0 group-hover:opacity-100 transform translate-y-2 group-hover:translate-y-0 transition-all duration-300">
                                <a href="<?= url('shop/product/7') ?>" class="w-10 h-10 bg-white rounded-full shadow-lg flex items-center justify-center text-red-600 hover:bg-red-600 hover:text-white transition">
                                    <i class="fas fa-shopping-bag"></i>
                                </a>
                            </div>
                        </div>
                        <div class="p-5 flex-1 flex flex-col">
                            <div class="mb-2">
                                <span class="text-xs font-bold text-red-600 uppercase tracking-wider bg-red-50 px-2 py-1 rounded-sm">Equipamentos</span>
                            </div>
                            <h3 class="font-bold text-gray-900 text-lg mb-2 leading-tight group-hover:text-red-600 transition">Mochila Desportiva</h3>
                            <div class="mt-auto flex items-end justify-between border-t border-gray-50 pt-4">
                                <div class="flex flex-col">
                                    <span class="text-xs text-gray-400 font-medium">Preço</span>
                                    <span class="text-xl font-black text-gray-900">18,000 Kz</span>
                                </div>
                                <a href="<?= url('shop/product/7') ?>" class="text-sm font-bold text-gray-500 hover:text-red-600 transition flex items-center gap-1">
                                    Ver Detalhes <i class="fas fa-arrow-right text-xs"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Navigation Arrows -->
            <button id="prev-slide" class="absolute left-2 top-1/2 -translate-y-1/2 bg-white/90 hover:bg-white text-gray-800 w-12 h-12 rounded-full shadow-xl flex items-center justify-center transition-all hover:scale-110 z-10">
                <i class="fas fa-chevron-left"></i>
            </button>
            <button id="next-slide" class="absolute right-2 top-1/2 -translate-y-1/2 bg-white/90 hover:bg-white text-gray-800 w-12 h-12 rounded-full shadow-xl flex items-center justify-center transition-all hover:scale-110 z-10">
                <i class="fas fa-chevron-right"></i>
            </button>
        </div>

        <!-- View All Button -->
        <div class="text-center mt-12">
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

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const slider = document.getElementById('product-slider');
        const slides = slider.children;
        const totalSlides = slides.length;
        let currentIndex = 0;
        let slidesPerView = 1;

        // Function to update slides per view based on window width
        function updateSlidesPerView() {
            if (window.innerWidth >= 1024) {
                slidesPerView = 4;
            } else if (window.innerWidth >= 640) {
                slidesPerView = 2;
            } else {
                slidesPerView = 1;
            }
        }

        updateSlidesPerView();
        window.addEventListener('resize', updateSlidesPerView);

        function moveSlider() {
            currentIndex++;
            if (currentIndex > totalSlides - slidesPerView) {
                currentIndex = 0;
            }
            const translateValue = -(currentIndex * (100 / slidesPerView));
            slider.style.transform = `translateX(${translateValue}%)`;
        }

        // Auto slide every 3 seconds
        let slideInterval = setInterval(moveSlider, 3000);

        // Pause on hover
        const sliderContainer = document.getElementById('slider-container');
        sliderContainer.addEventListener('mouseenter', () => {
            clearInterval(slideInterval);
        });

        sliderContainer.addEventListener('mouseleave', () => {
            slideInterval = setInterval(moveSlider, 3000);
        });
        
        // Manual controls
        document.getElementById('next-slide').addEventListener('click', () => {
            moveSlider();
        });

        document.getElementById('prev-slide').addEventListener('click', () => {
            currentIndex--;
            if (currentIndex < 0) {
                currentIndex = totalSlides - slidesPerView;
                if(currentIndex < 0) currentIndex = 0;
            }
            const translateValue = -(currentIndex * (100 / slidesPerView));
            slider.style.transform = `translateX(${translateValue}%)`;
        });
    });
</script>