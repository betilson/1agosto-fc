<!-- Hero Section -->
<div class="relative bg-black text-white overflow-hidden h-[400px] flex items-center justify-center">
    <div class="absolute inset-0 z-0">
        <img src="<?= img('jogos.webp') ?>" alt="Background" class="w-full h-full object-cover opacity-30 blur-sm scale-105" loading="eager">
        <div class="absolute inset-0 bg-gradient-to-b from-transparent via-black/50 to-black"></div>
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_center,_var(--tw-gradient-stops))] from-red-900/40 via-transparent to-transparent"></div>
    </div>
    
    <div class="container mx-auto px-4 relative z-10 text-center mt-12">
        <div class="inline-block mb-4 animate-fade-in-up">
            <span class="bg-red-600 text-white text-xs font-bold px-3 py-1 rounded-full uppercase tracking-widest shadow-lg shadow-red-600/30">
                O Nosso Caminho
            </span>
        </div>
        <h1 class="text-4xl md:text-6xl font-black italic mb-4 tracking-tight animate-fade-in-up delay-100">
            CALENDÁRIO <span class="text-transparent bg-clip-text bg-gradient-to-r from-red-500 to-red-800">2024/25</span>
        </h1>
        <p class="text-gray-300 text-lg md:text-xl max-w-2xl mx-auto font-light animate-fade-in-up delay-200">
            Acompanhe todos os desafios do 1º de Agosto rumo à glória.
        </p>
    </div>
</div>

<!-- Main Content -->
<div class="bg-gradient-to-b from-black to-gray-900 min-h-screen py-12 relative">
    
    <!-- Decorative Elements -->
    <div class="absolute top-0 left-0 w-full h-[500px] bg-gradient-to-b from-red-900/10 to-transparent pointer-events-none"></div>

    <div class="container mx-auto px-4 md:px-6 relative z-10">
        
        <div class="mb-10 flex flex-col md:flex-row justify-between items-center gap-6">
            <a href="<?= url('games') ?>" class="group flex items-center gap-2 text-gray-400 hover:text-white transition-colors duration-300">
                <div class="w-10 h-10 rounded-full bg-gray-800 flex items-center justify-center group-hover:bg-red-600 transition-all duration-300 shadow-lg">
                    <i class="fas fa-arrow-left text-sm"></i>
                </div>
                <span class="font-bold text-sm tracking-wide">VOLTAR AOS DESTAQUES</span>
            </a>

            <!-- Stats/Filters Placeholder -->
            <div class="flex gap-4">
                <div class="bg-gray-800/50 backdrop-blur border border-gray-700 rounded-xl px-5 py-2 text-center">
                    <span class="block text-2xl font-black text-white leading-none"><?= count($games) ?></span>
                    <span class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">Jogos</span>
                </div>
            </div>
        </div>

        <?php if (empty($games)): ?>
            <div class="bg-gray-800/50 backdrop-blur rounded-3xl p-12 text-center border border-gray-700 shadow-2xl">
                <div class="w-24 h-24 bg-gray-700/50 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="far fa-calendar-times text-4xl text-gray-500"></i>
                </div>
                <h3 class="text-xl font-bold text-white mb-2">Sem Jogos Agendados</h3>
                <p class="text-gray-400">O calendário para esta época ainda não está disponível.</p>
            </div>
        <?php else: ?>

            <?php
            // Group games by Month
            $gamesByMonth = [];
            $months = [
                1 => 'JANEIRO', 2 => 'FEVEREIRO', 3 => 'MARÇO', 4 => 'ABRIL',
                5 => 'MAIO', 6 => 'JUNHO', 7 => 'JULHO', 8 => 'AGOSTO',
                9 => 'SETEMBRO', 10 => 'OUTUBRO', 11 => 'NOVEMBRO', 12 => 'DEZEMBRO'
            ];
            
            foreach ($games as $game) {
                $time = strtotime($game['date_time']);
                $monthKey = date('Y-m', $time);
                $gamesByMonth[$monthKey]['name'] = $months[date('n', $time)] . ' ' . date('Y', $time);
                $gamesByMonth[$monthKey]['games'][] = $game;
            }
            ksort($gamesByMonth);
            ?>

            <div class="space-y-16">
                <?php foreach ($gamesByMonth as $monthData): ?>
                    <div class="scroll-mt-24">
                        <!-- Month Header -->
                        <div class="flex items-center gap-4 mb-8">
                            <h2 class="text-3xl md:text-5xl font-black text-transparent bg-clip-text bg-gradient-to-r from-white to-gray-500 uppercase italic tracking-tighter">
                                <?= $monthData['name'] ?>
                            </h2>
                            <div class="h-px bg-gradient-to-r from-red-600 to-transparent flex-grow"></div>
                        </div>

                        <!-- Games Grid -->
                        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                            <?php foreach ($monthData['games'] as $game): 
                                $gameDate = strtotime($game['date_time']);
                                $isPast = $gameDate < time();
                                $isHome = true; // Assuming 1Agosto is always home/left for display simplicity, or can be dynamic
                            ?>
                                <div class="group relative bg-gray-800 bg-opacity-40 hover:bg-opacity-60 backdrop-blur-md border border-gray-700 hover:border-red-500/50 rounded-2xl overflow-hidden transition-all duration-300 hover:transform hover:-translate-y-1 hover:shadow-2xl hover:shadow-red-900/20">
                                    
                                    <!-- Date Strip -->
                                    <div class="absolute left-0 top-0 bottom-0 w-16 bg-gray-900/80 border-r border-gray-700 flex flex-col items-center justify-center text-center p-2 z-10">
                                        <span class="text-xs font-bold text-red-500 uppercase tracking-widest"><?= date('D', $gameDate) ?></span>
                                        <span class="text-3xl font-black text-white leading-none my-1"><?= date('d', $gameDate) ?></span>
                                        <span class="text-xs font-medium text-gray-500"><?= date('H:i', $gameDate) ?></span>
                                    </div>

                                    <!-- Content -->
                                    <div class="pl-20 pr-6 py-6 flex items-center justify-between w-full h-full relative">
                                        <!-- Background Logo Overlay -->
                                        <img src="<?= img('logo.png') ?>" class="absolute right-0 bottom-0 w-48 h-48 opacity-[0.03] group-hover:opacity-[0.07] transition-opacity object-contain pointer-events-none grayscale">

                                        <!-- Matchup -->
                                        <div class="flex-1 flex flex-col md:flex-row items-center justify-between gap-6 relative z-10">
                                            
                                            <!-- Team 1 (1Agosto) -->
                                            <div class="flex flex-col items-center gap-3 w-1/3">
                                                <img src="<?= img('logo.png') ?>" alt="1º de Agosto" class="w-16 h-16 md:w-20 md:h-20 object-contain drop-shadow-lg group-hover:scale-110 transition-transform duration-300">
                                                <span class="text-sm font-bold text-white text-center leading-tight">1º de Agosto</span>
                                            </div>

                                            <!-- VS / Score -->
                                            <div class="flex flex-col items-center justify-center w-1/3">
                                                <span class="text-4xl font-black text-white italic group-hover:text-red-500 transition-colors">VS</span>
                                                <span class="text-[10px] font-bold text-gray-400 mt-2 bg-gray-900 px-3 py-1 rounded-full border border-gray-700">
                                                    <?= htmlspecialchars($game['sport_category']) ?>
                                                </span>
                                            </div>

                                            <!-- Team 2 (Opponent) -->
                                            <div class="flex flex-col items-center gap-3 w-1/3">
                                                <?php if (!empty($game['image_url']) && $game['image_url'] != 'default_game.jpg'): ?>
                                                    <div class="w-16 h-16 md:w-20 md:h-20 rounded-full bg-white p-1 shadow-lg group-hover:scale-110 transition-transform duration-300 flex items-center justify-center overflow-hidden">
                                                        <img src="<?= url('public/assets/img/' . $game['image_url']) ?>" alt="<?= htmlspecialchars($game['opponent']) ?>" class="w-full h-full object-contain">
                                                    </div>
                                                <?php else: ?>
                                                    <div class="w-16 h-16 md:w-20 md:h-20 rounded-full bg-gray-700 border-2 border-gray-600 flex items-center justify-center group-hover:border-white transition-colors">
                                                        <span class="text-2xl font-bold text-gray-400 group-hover:text-white"><?= substr($game['opponent'], 0, 1) ?></span>
                                                    </div>
                                                <?php endif; ?>
                                                <span class="text-sm font-bold text-white text-center leading-tight"><?= htmlspecialchars($game['opponent']) ?></span>
                                            </div>

                                        </div>
                                    </div>

                                    <!-- Footer Info -->
                                    <div class="bg-black/40 px-6 py-3 pl-20 border-t border-gray-800 flex justify-between items-center text-xs text-gray-400">
                                        <div class="flex items-center gap-4">
                                            <span class="flex items-center gap-1"><i class="fas fa-map-marker-alt text-red-600"></i> <?= htmlspecialchars($game['location']) ?></span>
                                        </div>
                                        <div>
                                             <?php if ($isPast): ?>
                                                <span class="text-gray-500 font-bold">TERMINADO</span>
                                            <?php else: ?>
                                                <span class="text-green-500 font-bold flex items-center gap-1"><span class="w-2 h-2 rounded-full bg-green-500 animate-pulse"></span> AGENDADO</span>
                                            <?php endif; ?>
                                        </div>
                                    </div>

                                </div>
                            <?php endforeach; ?>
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
    .delay-100 { animation-delay: 0.1s; }
    .delay-200 { animation-delay: 0.2s; }
</style>
