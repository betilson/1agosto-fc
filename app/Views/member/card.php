<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cartão de Sócio Digital - 1º de Agosto</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;700;900&family=Great+Vibes&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            font-family: 'Outfit', sans-serif;
        }
        .font-signature {
            font-family: 'Great Vibes', cursive;
        }
        .perspective-1000 {
            perspective: 1000px;
        }
        .transform-style-3d {
            transform-style: preserve-3d;
        }
        .backface-hidden {
            backface-visibility: hidden;
        }
        .rotate-y-180 {
            transform: rotateY(180deg);
        }
        
        /* Modern Jersey Pattern Background */
        .bg-jersey {
            background: 
                linear-gradient(to right, rgba(0,0,0,0.8), rgba(0,0,0,0.2), rgba(0,0,0,0.8)),
                repeating-linear-gradient(
                    90deg,
                    #8B0000,
                    #8B0000 30px,
                    #0f0f0f 30px,
                    #0f0f0f 60px
                );
        }

        .text-gold {
            color: #FFD700;
            text-shadow: 0 2px 4px rgba(0,0,0,0.5);
            background: linear-gradient(to bottom, #FFD700, #FDB931);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        
        .border-gold {
            border-color: #FFD700;
        }
        
        /* Glass effect */
        .glass-panel {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(5px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
    </style>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center p-4">

    <div class="max-w-md w-full">
        <div class="mb-8 text-center">
            <h1 class="text-3xl font-bold text-gray-800 mb-2">Seu Cartão Digital</h1>
            <p class="text-gray-500">Toque no cartão para ver o verso</p>
        </div>

        <!-- Card Container -->
        <div class="relative w-full aspect-[1.586/1] perspective-1000 group cursor-pointer" onclick="this.querySelector('.card-inner').classList.toggle('rotate-y-180')">
            <div class="card-inner relative w-full h-full transition-transform duration-700 transform-style-3d shadow-2xl rounded-3xl">
                
                <!-- Front Side -->
                <div class="absolute w-full h-full backface-hidden rounded-3xl overflow-hidden bg-[#8B0000] border border-white/10 shadow-inner">
                    <!-- Background Image Container -->
                    <div class="absolute inset-0">
                        <img alt="Background" 
                             class="w-full h-full object-cover object-center" 
                             src="/1AGOSTO/assets/img/card.png"/>
                    </div>

                    <!-- Shine Effect -->
                    <div class="absolute inset-0 z-10 bg-gradient-to-tr from-white/5 to-transparent pointer-events-none"></div>
                    
                    <!-- Content Wrapper -->
                    <div class="relative h-full p-6 flex flex-col z-10">
                        
                        <!-- Header -->
                        <div class="text-center mb-4">
                            <h2 class="text-white/80 text-[10px] font-bold tracking-[0.2em] uppercase">Clube Desportivo</h2>
                            <h1 class="text-white text-2xl font-black tracking-tighter uppercase leading-none drop-shadow-lg">1º de Agosto</h1>
                        </div>

                        <!-- Main Content Area -->
                        <div class="flex flex-1 items-end justify-between">
                            
                            <!-- Left Side: Photo & User Info -->
                            <div class="flex flex-col gap-3 w-1/2">
                                <!-- Photo -->
                                <div class="w-24 h-28 bg-white p-1 shadow-lg rounded-sm transform -rotate-1">
                                    <?php if (!empty($member['profile_photo'])): ?>
                                        <img src="<?= htmlspecialchars($member['profile_photo']) ?>" class="w-full h-full object-cover" alt="Foto">
                                    <?php else: ?>
                                        <div class="w-full h-full bg-gray-200 flex items-center justify-center text-gray-400">
                                            <i class="fas fa-user text-3xl"></i>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                
                                <!-- Info -->
                                <div class="text-white space-y-0.5 drop-shadow-md">
                                    <div class="font-bold text-sm leading-tight"><?= htmlspecialchars($member['name']) ?></div>
                                    <div class="text-xs opacity-90">N.º <span class="font-mono text-sm"><?= str_pad($member['id'], 5, '0', STR_PAD_LEFT) ?></span></div>
                                    <div class="text-[10px] opacity-80 uppercase tracking-wide">Validade: 05/02/2030</div>
                                </div>
                            </div>

                            <!-- Right Side: Logo, Category, Signature -->
                            <div class="flex flex-col items-end justify-between h-full w-1/2 text-right">
                                
                                <!-- Logo & Category -->
                                <div class="flex flex-col items-end">
                                    <img src="<?= img('logo.png') ?>" alt="Logo" class="w-16 h-16 object-contain drop-shadow-2xl mb-2">
                                    
                                    <div class="text-white text-[10px] uppercase tracking-wider opacity-90">Cartão de Sócio</div>
                                    
                                    <?php
                                    $categoryLabel = strtoupper($member['category']);
                                    $textClass = 'text-white';
                                    if (stripos($categoryLabel, 'OURO') !== false || stripos($categoryLabel, 'VIP') !== false) {
                                        $textClass = 'text-gold';
                                    } elseif (stripos($categoryLabel, 'PRATA') !== false) {
                                        $textClass = 'text-gray-300';
                                    } elseif (stripos($categoryLabel, 'BRONZE') !== false) {
                                        $textClass = 'text-orange-400';
                                    }
                                    ?>
                                    <div class="text-xl font-black <?= $textClass ?> tracking-wide"><?= $categoryLabel ?></div>
                                    <div class="flex gap-1 mt-1 justify-end">
                                        <i class="fas fa-star text-[8px] <?= $textClass ?>"></i>
                                        <i class="fas fa-star text-[8px] <?= $textClass ?>"></i>
                                        <i class="fas fa-star text-[8px] <?= $textClass ?>"></i>
                                    </div>
                                </div>

                                <!-- Signature Section -->
                                <div class="mt-auto pt-4">
                                    <div class="text-[8px] text-white/70 uppercase tracking-widest mb-1">O Presidente de Direcção</div>
                                    <div class="relative">
                                        <span class="font-signature text-white text-2xl opacity-90 -rotate-6 block pr-2">Carlos Hendrick</span>
                                        <!-- Underline effect -->
                                        <div class="w-full h-px bg-gradient-to-r from-transparent via-white/50 to-transparent mt-1"></div>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>

                <!-- Back Side -->
                <div class="absolute w-full h-full backface-hidden rotate-y-180 rounded-3xl overflow-hidden bg-white border border-gray-200 shadow-xl">
                    <div class="relative h-full p-6 flex flex-col items-center justify-center text-center bg-[url('<?= img('logo.png') ?>')] bg-no-repeat bg-center bg-contain bg-opacity-5">
                        
                        <div class="absolute top-6 w-full px-8">
                             <h3 class="text-xs font-bold text-gray-800 uppercase tracking-widest border-b-2 border-red-600 pb-2 inline-block">Termos de Uso</h3>
                        </div>

                        <div class="flex items-center justify-between w-full mt-10 px-2">
                            <div class="text-left w-2/3 pr-4 space-y-2">
                                <p class="text-[9px] text-gray-500 leading-relaxed">
                                    Este cartão é pessoal e intransmissível. A sua validade caduca se for extinta a relação jurídica laboral ou associativa.
                                </p>
                                <p class="text-[9px] text-gray-500 leading-relaxed">
                                    A utilização fraudulenta deste documento constitui infracção disciplinar grave.
                                </p>
                                <div class="mt-2">
                                    <p class="text-[9px] font-bold text-gray-700">Em caso de extravio contactar:</p>
                                    <p class="text-xs font-bold text-red-600">Tel: 928 000 000</p>
                                </div>
                            </div>
                            
                            <!-- QR Code -->
                            <div class="w-24 h-24 bg-white p-2 shadow-inner border border-gray-100 rounded-lg">
                                <img src="https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=MEMBER-<?= $member['id'] ?>" alt="QR Code" class="w-full h-full object-contain opacity-90">
                            </div>
                        </div>

                        <div class="absolute bottom-0 left-0 w-full h-10 bg-[#8B0000] flex items-center justify-center">
                            <p class="text-white/90 font-serif italic text-xs tracking-wider">1º De Agosto - Um Clube, Uma Nação</p>
                        </div>
                    </div>
                </div>

            </div>
        </div>
        
        <div class="mt-10 text-center">
            <a href="<?= url('member/dashboard') ?>" class="inline-flex items-center gap-2 px-6 py-3 bg-white rounded-full shadow-md text-gray-700 hover:text-red-600 hover:shadow-lg transition-all duration-300 text-sm font-medium">
                <i class="fas fa-arrow-left"></i> Voltar ao Painel
            </a>
        </div>

    </div>

</body>
</html>
