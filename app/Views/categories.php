<!-- Hero Section -->
<section class="relative bg-gray-900 text-white overflow-hidden">
    <!-- Background Image with Overlay -->
    <div class="absolute inset-0 z-0">
        <img src="<?= img('atletico2.webp') ?>" alt="Background" class="w-full h-full object-cover opacity-40" loading="eager" decoding="async">
        <div class="absolute inset-0 bg-gradient-to-r from-black via-transparent to-black opacity-80"></div>
        <div class="absolute inset-0 bg-gradient-to-t from-black via-transparent to-transparent opacity-90"></div>
    </div>

    <div class="container mx-auto px-4 md:px-6 relative z-10 py-16 md:py-24">
        <div class="max-w-4xl mx-auto text-center">
            <span
                class="inline-block bg-yellow-600 text-black text-xs font-bold px-3 py-1 uppercase tracking-wider mb-4 rounded-sm">Modalidades</span>
            <h1 class="text-4xl md:text-5xl lg:text-6xl font-black italic leading-tight mb-4">
                NOSSAS MODALIDADES
            </h1>
            <p class="text-lg text-gray-300 mb-8">
                Conheça todas as modalidades desportivas do 1º de Agosto
            </p>
        </div>
    </div>
</section>

<!-- Categories Grid Section -->
<section class="py-16 bg-gray-50">
    <div class="container mx-auto px-4 md:px-6">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">

            <!-- Futebol -->
            <a href="#"
                class="group relative bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-2xl transition-all duration-500 hover:-translate-y-3 border border-gray-100">
                <div class="relative h-64 overflow-hidden">
                    <img src="<?= img('jogar.webp') ?>" alt="Futebol"
                        class="w-full h-full object-cover transform group-hover:scale-110 transition duration-700">
                    <div
                        class="absolute inset-0 bg-gradient-to-t from-red-900 via-red-900/50 to-transparent opacity-80 group-hover:opacity-90 transition">
                    </div>
                    <div class="absolute top-4 right-4 w-16 h-16 bg-white/20 backdrop-blur-sm rounded-full flex items-center justify-center transform group-hover:scale-110 group-hover:rotate-12 transition duration-500">
                        <i class="fas fa-futbol text-3xl text-white"></i>
                    </div>
                </div>
                <div class="p-6">
                    <h3 class="text-2xl font-black italic text-gray-900 mb-2 group-hover:text-red-600 transition">
                        FUTEBOL
                    </h3>
                    <p class="text-sm text-gray-600 mb-4">
                        A modalidade principal do clube com história de conquistas nacionais e internacionais
                    </p>
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold text-red-600 uppercase tracking-wider">Ver Mais</span>
                        <i class="fas fa-arrow-right text-red-600 transform group-hover:translate-x-2 transition"></i>
                    </div>
                </div>
            </a>

            <!-- Basquetebol -->
            <a href="#"
                class="group relative bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-2xl transition-all duration-500 hover:-translate-y-3 border border-gray-100">
                <div class="relative h-64 overflow-hidden">
                    <img src="<?= img('atletico2.webp') ?>" alt="Basquetebol"
                        class="w-full h-full object-cover transform group-hover:scale-110 transition duration-700">
                    <div
                        class="absolute inset-0 bg-gradient-to-t from-orange-900 via-orange-900/50 to-transparent opacity-80 group-hover:opacity-90 transition">
                    </div>
                    <div class="absolute top-4 right-4 w-16 h-16 bg-white/20 backdrop-blur-sm rounded-full flex items-center justify-center transform group-hover:scale-110 group-hover:rotate-12 transition duration-500">
                        <i class="fas fa-basketball-ball text-3xl text-white"></i>
                    </div>
                </div>
                <div class="p-6">
                    <h3 class="text-2xl font-black italic text-gray-900 mb-2 group-hover:text-orange-600 transition">
                        BASQUETEBOL
                    </h3>
                    <p class="text-sm text-gray-600 mb-4">
                        Uma das modalidades mais fortes do clube com títulos nacionais e participações africanas
                    </p>
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold text-orange-600 uppercase tracking-wider">Ver Mais</span>
                        <i class="fas fa-arrow-right text-orange-600 transform group-hover:translate-x-2 transition"></i>
                    </div>
                </div>
            </a>

            <!-- Andebol -->
            <a href="#"
                class="group relative bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-2xl transition-all duration-500 hover:-translate-y-3 border border-gray-100">
                <div class="relative h-64 overflow-hidden">
                    <img src="<?= img('andebol.webp') ?>" alt="Andebol"
                        class="w-full h-full object-cover transform group-hover:scale-110 transition duration-700">
                    <div
                        class="absolute inset-0 bg-gradient-to-t from-blue-900 via-blue-900/50 to-transparent opacity-80 group-hover:opacity-90 transition">
                    </div>
                    <div class="absolute top-4 right-4 w-16 h-16 bg-white/20 backdrop-blur-sm rounded-full flex items-center justify-center transform group-hover:scale-110 group-hover:rotate-12 transition duration-500">
                        <i class="fas fa-hand-rock text-3xl text-white"></i>
                    </div>
                </div>
                <div class="p-6">
                    <h3 class="text-2xl font-black italic text-gray-900 mb-2 group-hover:text-blue-600 transition">
                        ANDEBOL
                    </h3>
                    <p class="text-sm text-gray-600 mb-4">
                        Modalidade com grande tradição e conquistas importantes a nível nacional e continental
                    </p>
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold text-blue-600 uppercase tracking-wider">Ver Mais</span>
                        <i class="fas fa-arrow-right text-blue-600 transform group-hover:translate-x-2 transition"></i>
                    </div>
                </div>
            </a>

            <!-- Voleibol -->
            <a href="#"
                class="group relative bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-2xl transition-all duration-500 hover:-translate-y-3 border border-gray-100">
                <div class="relative h-64 overflow-hidden">
                    <img src="<?= img('jogar.webp') ?>" alt="Voleibol"
                        class="w-full h-full object-cover transform group-hover:scale-110 transition duration-700">
                    <div
                        class="absolute inset-0 bg-gradient-to-t from-yellow-900 via-yellow-900/50 to-transparent opacity-80 group-hover:opacity-90 transition">
                    </div>
                    <div class="absolute top-4 right-4 w-16 h-16 bg-white/20 backdrop-blur-sm rounded-full flex items-center justify-center transform group-hover:scale-110 group-hover:rotate-12 transition duration-500">
                        <i class="fas fa-volleyball-ball text-3xl text-white"></i>
                    </div>
                </div>
                <div class="p-6">
                    <h3 class="text-2xl font-black italic text-gray-900 mb-2 group-hover:text-yellow-600 transition">
                        VOLEIBOL
                    </h3>
                    <p class="text-sm text-gray-600 mb-4">
                        Equipa competitiva com presença constante nas principais competições nacionais
                    </p>
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold text-yellow-600 uppercase tracking-wider">Ver Mais</span>
                        <i class="fas fa-arrow-right text-yellow-600 transform group-hover:translate-x-2 transition"></i>
                    </div>
                </div>
            </a>

            <!-- Atletismo -->
            <a href="#"
                class="group relative bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-2xl transition-all duration-500 hover:-translate-y-3 border border-gray-100">
                <div class="relative h-64 overflow-hidden">
                    <img src="<?= img('formacao.webp') ?>" alt="Atletismo"
                        class="w-full h-full object-cover transform group-hover:scale-110 transition duration-700">
                    <div
                        class="absolute inset-0 bg-gradient-to-t from-green-900 via-green-900/50 to-transparent opacity-80 group-hover:opacity-90 transition">
                    </div>
                    <div class="absolute top-4 right-4 w-16 h-16 bg-white/20 backdrop-blur-sm rounded-full flex items-center justify-center transform group-hover:scale-110 group-hover:rotate-12 transition duration-500">
                        <i class="fas fa-running text-3xl text-white"></i>
                    </div>
                </div>
                <div class="p-6">
                    <h3 class="text-2xl font-black italic text-gray-900 mb-2 group-hover:text-green-600 transition">
                        ATLETISMO
                    </h3>
                    <p class="text-sm text-gray-600 mb-4">
                        Formação de atletas de alto nível com participações em competições nacionais e internacionais
                    </p>
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold text-green-600 uppercase tracking-wider">Ver Mais</span>
                        <i class="fas fa-arrow-right text-green-600 transform group-hover:translate-x-2 transition"></i>
                    </div>
                </div>
            </a>

            <!-- Natação -->
            <a href="#"
                class="group relative bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-2xl transition-all duration-500 hover:-translate-y-3 border border-gray-100">
                <div class="relative h-64 overflow-hidden">
                    <img src="<?= img('natacao.webp') ?>" alt="Natação"
                        class="w-full h-full object-cover transform group-hover:scale-110 transition duration-700">
                    <div
                        class="absolute inset-0 bg-gradient-to-t from-cyan-900 via-cyan-900/50 to-transparent opacity-80 group-hover:opacity-90 transition">
                    </div>
                    <div class="absolute top-4 right-4 w-16 h-16 bg-white/20 backdrop-blur-sm rounded-full flex items-center justify-center transform group-hover:scale-110 group-hover:rotate-12 transition duration-500">
                        <i class="fas fa-swimmer text-3xl text-white"></i>
                    </div>
                </div>
                <div class="p-6">
                    <h3 class="text-2xl font-black italic text-gray-900 mb-2 group-hover:text-cyan-600 transition">
                        NATAÇÃO
                    </h3>
                    <p class="text-sm text-gray-600 mb-4">
                        Escola de natação com atletas de destaque em competições nacionais e regionais
                    </p>
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold text-cyan-600 uppercase tracking-wider">Ver Mais</span>
                        <i class="fas fa-arrow-right text-cyan-600 transform group-hover:translate-x-2 transition"></i>
                    </div>
                </div>
            </a>

        </div>

        <!-- CTA Section -->
        <div class="mt-16 text-center bg-white rounded-2xl p-12 shadow-sm border border-gray-100">
            <h2 class="text-3xl font-black italic text-gray-900 mb-4">JUNTE-SE A NÓS</h2>
            <p class="text-lg text-gray-600 mb-8 max-w-2xl mx-auto">
                Faça parte da família do 1º de Agosto e pratique a modalidade que mais gosta
            </p>
            <a href="<?= url('register') ?>"
                class="inline-flex items-center gap-3 bg-gradient-to-r from-red-600 to-red-800 hover:from-red-700 hover:to-red-900 text-white font-bold px-10 py-4 rounded-full shadow-xl hover:shadow-2xl transition-all hover:scale-105">
                <i class="fas fa-user-plus"></i>
                Tornar-se Sócio
            </a>
        </div>
    </div>
</section>