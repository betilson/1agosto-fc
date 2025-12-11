<!-- Hero Section -->
<div class="relative bg-black text-white overflow-hidden h-[400px] flex items-center justify-center">
    <div class="absolute inset-0 z-0">
        <img src="<?= img('jogos.webp') ?>" alt="Background" class="w-full h-full object-cover opacity-30 blur-sm scale-105 animate-pulse-slow" loading="eager">
        <div class="absolute inset-0 bg-gradient-to-b from-transparent via-black/50 to-black"></div>
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_center,_var(--tw-gradient-stops))] from-red-900/30 via-transparent to-transparent"></div>
    </div>
    
    <div class="container mx-auto px-4 relative z-10 text-center mt-12">
        <div class="inline-block mb-4 animate-fade-in-up">
            <span class="bg-red-600 text-white text-xs font-bold px-3 py-1 rounded-full uppercase tracking-widest shadow-lg shadow-red-600/30">
                Memórias de Glória
            </span>
        </div>
        <h1 class="text-4xl md:text-6xl font-black italic mb-4 tracking-tight animate-fade-in-up delay-100">
            RESULTADOS <span class="text-transparent bg-clip-text bg-gradient-to-r from-red-500 to-red-800">24/25</span>
        </h1>
        <p class="text-gray-300 text-lg md:text-xl max-w-2xl mx-auto font-light animate-fade-in-up delay-200">
            Cada vitória, cada golo, cada momento que constrói a nossa história.
        </p>
    </div>
</div>

<!-- Main Content -->
<div class="bg-gradient-to-b from-black to-gray-900 min-h-screen py-16 relative">
    
    <!-- Decorative -->
    <div class="absolute top-0 right-0 w-full h-[600px] bg-gradient-to-bl from-red-900/10 to-transparent pointer-events-none"></div>

    <div class="container mx-auto px-4 md:px-6 relative z-10">
        
        <div class="mb-12 flex flex-col md:flex-row justify-between items-center gap-6">
            <a href="<?= url('games') ?>" class="group flex items-center gap-2 text-gray-500 hover:text-white transition-colors duration-300">
                <div class="w-10 h-10 rounded-full bg-gray-800 flex items-center justify-center group-hover:bg-red-600 transition-all duration-300 shadow-lg">
                    <i class="fas fa-arrow-left text-sm"></i>
                </div>
                <span class="font-bold text-sm tracking-wide">VOLTAR AOS JOGOS</span>
            </a>
            
             <div class="flex gap-4">
                <div class="bg-gray-800/50 backdrop-blur border border-gray-700 rounded-xl px-5 py-2 text-center">
                    <span class="block text-2xl font-black text-white leading-none"><?= count($games) ?></span>
                    <span class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">Jogos Realizados</span>
                </div>
            </div>
        </div>

        <?php if (empty($games)): ?>
            <div class="bg-gray-800/50 backdrop-blur rounded-3xl p-16 text-center border border-gray-700 shadow-2xl max-w-2xl mx-auto">
                <div class="w-24 h-24 bg-gray-700/50 rounded-full flex items-center justify-center mx-auto mb-6 ring-4 ring-gray-800">
                    <i class="fas fa-chart-bar text-4xl text-gray-500"></i>
                </div>
                <h3 class="text-2xl font-bold text-white mb-2">Sem Resultados</h3>
                <p class="text-gray-400">A época ainda agora começou. Os resultados aparecerão aqui.</p>
            </div>
        <?php else: ?>
            <div class="grid gap-8">
                <?php foreach ($games as $game): 
                    $scoreHome = $game['score_home'] ?? '-';
                    $scoreAway = $game['score_away'] ?? '-';
                    $homeWin = is_numeric($scoreHome) && is_numeric($scoreAway) && $scoreHome > $scoreAway;
                    $draw = is_numeric($scoreHome) && is_numeric($scoreAway) && $scoreHome == $scoreAway;
                ?>
                    <div class="group relative bg-gray-800/40 hover:bg-gray-800/60 backdrop-blur-md border border-gray-700/50 hover:border-red-500/50 rounded-2xl overflow-hidden transition-all duration-500 hover:transform hover:-translate-y-1 hover:shadow-2xl hover:shadow-red-900/20">
                        
                        <!-- Side Accent (Result Indicator) -->
                        <div class="absolute left-0 top-0 bottom-0 w-2 <?= $homeWin ? 'bg-green-500' : ($draw ? 'bg-yellow-500' : 'bg-gray-600') ?>"></div>

                        <div class="flex flex-col md:flex-row h-full">
                            
                            <!-- Date & Meta (Left Panel) -->
                            <div class="p-6 md:w-64 border-b md:border-b-0 md:border-r border-gray-700/50 bg-gray-900/30 flex flex-col justify-center items-center text-center relative overflow-hidden">
                                <!-- Background Pattern -->
                                <div class="absolute inset-0 opacity-10" style="background-image: radial-gradient(circle at 1px 1px, white 1px, transparent 0); background-size: 20px 20px;"></div>
                                
                                <span class="text-xs font-black text-red-500 uppercase tracking-widest mb-1 relative z-10"><?= date('D', strtotime($game['date_time'])) ?></span>
                                <span class="text-5xl font-black text-white leading-none mb-1 relative z-10"><?= date('d', strtotime($game['date_time'])) ?></span>
                                <span class="text-sm font-bold text-gray-400 uppercase tracking-wide relative z-10"><?= date('M Y', strtotime($game['date_time'])) ?></span>
                                
                                <div class="mt-4 px-3 py-1 rounded-md bg-gray-800 border border-gray-600 relative z-10">
                                    <span class="text-[10px] font-bold text-gray-300 uppercase tracking-wider">
                                        <?= htmlspecialchars($game['sport_category']) ?>
                                    </span>
                                </div>
                            </div>

                            <!-- Match Content (Center) -->
                            <div class="flex-1 p-8 flex flex-col justify-center relative">
                                <!-- Background Logo Watermark -->
                                <img src="<?= img('logo.png') ?>" class="absolute left-1/2 top-1/2 -translate-x-1/2 -translate-y-1/2 w-64 h-64 opacity-[0.02] grayscale pointer-events-none">

                                <div class="flex flex-col md:flex-row items-center justify-between gap-8 relative z-10">
                                    
                                    <!-- Home Team -->
                                    <div class="flex flex-col md:flex-row items-center gap-6 flex-1 justify-end w-full text-center md:text-right">
                                        <span class="text-xl md:text-2xl font-black text-white uppercase tracking-tight hidden md:block">1º de Agosto</span>
                                        <div class="relative">
                                            <div class="absolute -inset-4 bg-red-600/20 blur-xl rounded-full opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                                            <img src="<?= img('logo.png') ?>" class="w-20 h-20 object-contain drop-shadow-xl relative z-10 transform group-hover:scale-110 transition-transform duration-500">
                                        </div>
                                        <span class="text-xl font-black text-white uppercase tracking-tight md:hidden block mt-2">1º de Agosto</span>
                                    </div>

                                    <!-- Score Display -->
                                    <div class="flex flex-col items-center justify-center min-w-[160px] px-4">
                                        <div class="bg-black/40 backdrop-blur rounded-2xl border border-gray-700 px-6 py-3 flex items-center gap-4 shadow-inner">
                                            <span class="text-4xl md:text-5xl font-black text-white w-12 text-center"><?= $scoreHome ?></span>
                                            <div class="h-8 w-px bg-gray-700"></div>
                                            <span class="text-4xl md:text-5xl font-black <?= is_numeric($scoreAway) && is_numeric($scoreHome) && $scoreAway > $scoreHome ? 'text-white' : 'text-gray-400' ?> w-12 text-center"><?= $scoreAway ?></span>
                                        </div>
                                        <span class="text-[10px] font-bold text-gray-500 uppercase tracking-widest mt-3">Final de Jogo</span>
                                    </div>

                                    <!-- Away Team -->
                                    <div class="flex flex-col md:flex-row items-center gap-6 flex-1 justify-start w-full text-center md:text-left flex-row-reverse md:flex-row">
                                        <span class="text-xl md:text-2xl font-black text-white uppercase tracking-tight hidden md:block"><?= htmlspecialchars($game['opponent']) ?></span>
                                        <div class="relative">
                                             <?php if (!empty($game['image_url']) && $game['image_url'] != 'default_game.jpg'): ?>
                                                <div class="w-20 h-20 rounded-full bg-white/10 p-2 shadow-lg overflow-hidden flex items-center justify-center transform group-hover:scale-110 transition-transform duration-500 border border-gray-600/50">
                                                    <img src="<?= url('public/assets/img/' . $game['image_url']) ?>" class="w-full h-full object-contain">
                                                </div>
                                            <?php else: ?>
                                                <div class="w-20 h-20 rounded-full bg-gray-800 border-2 border-gray-700 flex items-center justify-center transform group-hover:scale-110 transition-transform duration-500">
                                                    <span class="text-3xl font-black text-gray-600"><?= substr($game['opponent'], 0, 1) ?></span>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                        <span class="text-xl font-black text-white uppercase tracking-tight md:hidden block mt-2"><?= htmlspecialchars($game['opponent']) ?></span>
                                    </div>

                                </div>
                            </div>

                            <!-- Location Info (Right Panel) -->
                            <div class="p-4 md:w-56 bg-gradient-to-b from-gray-800/30 to-gray-900/30 border-t md:border-t-0 md:border-l border-gray-700/50 flex flex-col justify-center items-center text-center text-sm text-gray-400 group-hover:text-gray-300 transition-colors">
                                <div class="w-10 h-10 rounded-full bg-gray-800 flex items-center justify-center mb-2 group-hover:text-red-500 transition-colors">
                                    <i class="fas fa-map-marker-alt"></i>
                                </div>
                                <span class="font-bold max-w-[150px]"><?= htmlspecialchars($game['location']) ?></span>
                                <?php if(isset($game['competition'])): ?>
                                    <span class="text-xs text-gray-500 mt-1"><?= htmlspecialchars($game['competition']) ?></span>
                                <?php endif; ?>
                            </div>

                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

    </div>
</div>

<style>
    @keyframes fade-in-up {
        0% { opacity: 0; transform: translateY(20px); }
        100% { opacity: 1; transform: translateY(0); }
    }
    .animate-fade-in-up {
        animation: fade-in-up 0.8s ease-out forwards;
    }
    .animate-pulse-slow {
        animation: pulse 4s cubic-bezier(0.4, 0, 0.6, 1) infinite;
    }
    .delay-100 { animation-delay: 0.1s; }
    .delay-200 { animation-delay: 0.2s; }
</style>
