<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Clube Desportivo 1º de Agosto</title>
    
    <!-- PWA Meta Tags -->
    <link rel="manifest" href="<?= url('manifest.json') ?>">
    <meta name="theme-color" content="#dc2626">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="apple-mobile-web-app-title" content="1º Agosto">
    <link rel="apple-touch-icon" href="<?= url('public/icons/icon-152x152.png') ?>">
    <meta name="msapplication-TileImage" content="<?= url('public/icons/icon-144x144.png') ?>">
    <meta name="msapplication-TileColor" content="#dc2626">
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }

        .text-gold {
            color: #C5A059;
        }

        .bg-gold {
            background-color: #C5A059;
        }

        .border-gold {
            border-color: #C5A059;
        }
    </style>
</head>

<body class="bg-gray-50 font-inter">
    <!-- Navigation -->
    <nav class="bg-white shadow-md fixed w-full z-50 transition-all duration-300" id="navbar">
        <div class="container mx-auto px-4 md:px-6">
            <div class="flex justify-between items-center h-20">
                <!-- Logo -->
                <div class="flex-shrink-0 flex items-center">
                    <a href="<?= url('/') ?>" class="flex items-center gap-3 group">
                        <img class="h-12 w-auto drop-shadow-md transform group-hover:scale-105 transition duration-300"
                            src="<?= img('logo.png') ?>" alt="1º de Agosto">
                        <div class="hidden md:block">
                            <span class="block text-red-600 font-black italic text-lg leading-none tracking-tighter">1º
                                DE
                                AGOSTO</span>
                            <span
                                class="block text-gray-400 text-[10px] font-bold uppercase tracking-widest leading-none">D'Agosto</span>
                        </div>
                    </a>
                </div>

                <!-- Desktop Menu -->
                <div class="hidden md:flex items-center space-x-8">
                    <a href="<?= url('/') ?>"
                        class="text-gray-800 hover:text-red-600 font-bold text-sm uppercase tracking-wide transition relative group">
                        Início
                        <span
                            class="absolute bottom-[-4px] left-0 w-0 h-0.5 bg-red-600 transition-all duration-300 group-hover:w-full"></span>
                    </a>
                    <a href="<?= url('games') ?>"
                        class="text-gray-600 hover:text-red-600 font-bold text-sm uppercase tracking-wide transition relative group">
                        Jogos
                        <span
                            class="absolute bottom-[-4px] left-0 w-0 h-0.5 bg-red-600 transition-all duration-300 group-hover:w-full"></span>
                    </a>
                    <a href="<?= url('news') ?>"
                        class="text-gray-600 hover:text-red-600 font-bold text-sm uppercase tracking-wide transition relative group">
                        Notícias
                        <span
                            class="absolute bottom-[-4px] left-0 w-0 h-0.5 bg-red-600 transition-all duration-300 group-hover:w-full"></span>
                    </a>
                    <a href="<?= url('categories') ?>"
                        class="text-gray-600 hover:text-red-600 font-bold text-sm uppercase tracking-wide transition relative group">
                        Categorias
                        <span
                            class="absolute bottom-[-4px] left-0 w-0 h-0.5 bg-red-600 transition-all duration-300 group-hover:w-full"></span>
                    </a>
                    <a href="<?= url('shop') ?>"
                        class="text-gray-600 hover:text-red-600 font-bold text-sm uppercase tracking-wide transition relative group">
                        Loja
                        <span
                            class="absolute bottom-[-4px] left-0 w-0 h-0.5 bg-red-600 transition-all duration-300 group-hover:w-full"></span>
                    </a>
                </div>

                <!-- Right Side Actions -->
                <div class="hidden md:flex items-center space-x-4">
                    <a href="<?= url('login') ?>"
                        class="text-sm font-bold text-gray-600 hover:text-red-600 transition px-4 py-2">
                        Entrar
                    </a>
                    <a href="<?= url('register') ?>"
                        class="bg-red-600 hover:bg-red-700 text-white text-sm font-bold py-2.5 px-6 rounded-full transition shadow-md hover:shadow-lg transform hover:-translate-y-0.5 flex items-center gap-2">
                        <i class="fas fa-user-plus text-xs"></i> Ser Sócio
                    </a>
                </div>

                <!-- Mobile Menu Button -->
                <div class="md:hidden flex items-center">
                    <button id="mobile-menu-btn" class="text-gray-800 hover:text-red-600 focus:outline-none p-2">
                        <i class="fas fa-bars text-2xl"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div id="mobile-menu" class="hidden md:hidden bg-white border-t border-gray-100 absolute w-full shadow-xl">
            <div class="px-4 pt-2 pb-6 space-y-1">
                <a href="<?= url('/') ?>"
                    class="block px-3 py-3 text-base font-bold text-red-600 bg-red-50 rounded-md">Início</a>
                <a href="<?= url('games') ?>"
                    class="block px-3 py-3 text-base font-bold text-gray-600 hover:text-red-600 hover:bg-gray-50 rounded-md transition">Jogos</a>
                <a href="<?= url('news') ?>"
                    class="block px-3 py-3 text-base font-bold text-gray-600 hover:text-red-600 hover:bg-gray-50 rounded-md transition">Notícias</a>
                <a href="<?= url('categories') ?>"
                    class="block px-3 py-3 text-base font-bold text-gray-600 hover:text-red-600 hover:bg-gray-50 rounded-md transition">Categorias</a>
                <a href="<?= url('shop') ?>"
                    class="block px-3 py-3 text-base font-bold text-gray-600 hover:text-red-600 hover:bg-gray-50 rounded-md transition">Loja</a>
                <div class="pt-4 mt-4 border-t border-gray-100 flex flex-col gap-3">
                    <a href="<?= url('login') ?>"
                        class="block text-center px-4 py-3 text-base font-bold text-gray-600 hover:text-red-600 border border-gray-200 rounded-md">Entrar</a>
                    <a href="<?= url('register') ?>"
                        class="block text-center px-4 py-3 text-base font-bold text-white bg-red-600 hover:bg-red-700 rounded-md shadow-md">Ser
                        Sócio</a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content Injection -->
    <main class="pt-20 min-h-screen">
        <?php if (isset($content)) {
            echo $content;
        } else {
            include $viewPath;
        } ?>
    </main>

    <!-- Footer -->
    <footer class="bg-[#111111] text-white pt-16 pb-8 border-t border-red-900">
        <div class="container mx-auto px-6">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-12 mb-12">
                <!-- Column 1: Brand -->
                <div class="col-span-1 md:col-span-1">
                    <h3 class="text-lg font-bold mb-6 text-white">Clube Desportivo 1º de Agosto</h3>
                    <p class="text-gray-400 text-sm leading-relaxed mb-6">
                        Fundado em 1 de Agosto de 1977. O orgulho da nação e o maior clube de Angola.
                    </p>
                    <div class="flex space-x-4">
                        <a href="#"
                            class="w-8 h-8 rounded-full bg-gray-800 flex items-center justify-center text-gray-400 hover:bg-red-600 hover:text-white transition"><i
                                class="fab fa-facebook-f"></i></a>
                        <a href="#"
                            class="w-8 h-8 rounded-full bg-gray-800 flex items-center justify-center text-gray-400 hover:bg-red-600 hover:text-white transition"><i
                                class="fab fa-twitter"></i></a>
                        <a href="#"
                            class="w-8 h-8 rounded-full bg-gray-800 flex items-center justify-center text-gray-400 hover:bg-red-600 hover:text-white transition"><i
                                class="fab fa-instagram"></i></a>
                        <a href="#"
                            class="w-8 h-8 rounded-full bg-gray-800 flex items-center justify-center text-gray-400 hover:bg-red-600 hover:text-white transition"><i
                                class="fab fa-youtube"></i></a>
                    </div>
                </div>

                <!-- Column 2: Contactos -->
                <div>
                    <h3 class="text-lg font-bold mb-6 text-white">Contactos</h3>
                    <ul class="space-y-4 text-sm text-gray-400">
                        <li class="flex items-start gap-3">
                            <i class="fas fa-map-marker-alt mt-1 text-red-600"></i>
                            <span>Maianga, Luanda - Angola</span>
                        </li>
                        <li class="flex items-center gap-3">
                            <i class="fas fa-envelope text-red-600"></i>
                            <a href="mailto:geral@1agosto.com" class="hover:text-white transition">geral@1agosto.com</a>
                        </li>
                        <li class="flex items-center gap-3">
                            <i class="fas fa-phone text-red-600"></i>
                            <span>+244 923 000 000</span>
                        </li>
                    </ul>
                </div>

                <!-- Column 3: Links Rápidos -->
                <div>
                    <h3 class="text-lg font-bold mb-6 text-white">Links Rápidos</h3>
                    <ul class="space-y-3 text-sm text-gray-400">
                        <li><a href="#" class="hover:text-red-500 transition flex items-center gap-2"><i
                                    class="fas fa-chevron-right text-xs"></i> Sobre Nós</a></li>
                        <li><a href="#" class="hover:text-red-500 transition flex items-center gap-2"><i
                                    class="fas fa-chevron-right text-xs"></i> Palmarés</a></li>
                        <li><a href="#" class="hover:text-red-500 transition flex items-center gap-2"><i
                                    class="fas fa-chevron-right text-xs"></i> Política de Privacidade</a></li>
                        <li><a href="#" class="hover:text-red-500 transition flex items-center gap-2"><i
                                    class="fas fa-chevron-right text-xs"></i> Termos de Uso</a></li>
                    </ul>
                </div>

                <!-- Column 4: Newsletter (Mini) -->
                <div>
                    <h3 class="text-lg font-bold mb-6 text-white">Newsletter</h3>
                    <p class="text-gray-400 text-sm mb-4">Receba as últimas novidades do clube.</p>
                    <form class="flex flex-col gap-2">
                        <input type="email" placeholder="Seu email"
                            class="bg-gray-800 text-white text-sm px-4 py-2 rounded focus:outline-none focus:ring-1 focus:ring-red-600">
                        <button type="submit"
                            class="bg-red-600 hover:bg-red-700 text-white text-sm font-bold py-2 rounded transition">Subscrever</button>
                    </form>
                </div>
            </div>

            <div class="border-t border-gray-800 pt-8 text-center">
                <p class="text-gray-500 text-sm">
                    &copy; 2024 Clube Desportivo 1º de Agosto. Todos os direitos reservados.
                </p>
            </div>
        </div>
    </footer>

    <script>
        document.getElementById('mobile-menu-btn').addEventListener('click', function () {
            var menu = document.getElementById('mobile-menu');
            menu.classList.toggle('hidden');
        });
    </script>

    <!-- PWA: Install Handler -->
    <script src="/public/js/pwa-install.js"></script>

</body>

</html>