# Script para atualizar o slider de produtos na home.php
import re

# Ler o arquivo original
with open(r'c:\xampp\htdocs\1AGOSTO\app\Views\home.php', 'r', encoding='utf-8') as f:
    content = f.read()

# Novo código do slider profissional com Swiper.js
new_slider_section = '''<!-- Shop Section -->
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
                <!-- Product 1 -->
                <div class="swiper-slide">
                    <div class="product-card-home">
                        <div class="relative bg-gray-50 h-72 flex items-center justify-center p-6 group">
                            <span class="absolute top-4 left-4 bg-gray-900 text-white text-[10px] font-bold px-3 py-1 rounded-full tracking-wider z-10">NOVO</span>
                            <img src="<?= url('assets/images/products/camisa1.webp') ?>" alt="Camisola Principal"
                                class="w-full h-full object-contain transform group-hover:scale-110 transition duration-500">
                        </div>
                        <div class="p-5">
                            <span class="text-xs font-bold text-red-600 uppercase tracking-wider bg-red-50 px-2 py-1 rounded-sm">Equipamentos</span>
                            <h3 class="font-bold text-gray-900 text-lg my-2">Camisola Principal 23/24</h3>
                            <div class="flex items-end justify-between mt-4">
                                <span class="text-2xl font-black text-red-600">15.000 Kz</span>
                                <button onclick="addToCart(1)" class="bg-red-600 hover:bg-red-700 text-white p-3 rounded-full transition transform hover:scale-110">
                                    <i class="fas fa-shopping-cart"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Product 2 -->
                <div class="swiper-slide">
                    <div class="product-card-home">
                        <div class="relative bg-gray-50 h-72 flex items-center justify-center p-6 group">
                            <span class="absolute top-4 left-4 bg-red-600 text-white text-[10px] font-bold px-3 py-1 rounded-full tracking-wider z-10">-20%</span>
                            <img src="<?= url('assets/images/products/kit2.webp') ?>" alt="Ténis de Corrida"
                                class="w-full h-full object-contain transform group-hover:scale-110 transition duration-500">
                        </div>
                        <div class="p-5">
                            <span class="text-xs font-bold text-red-600 uppercase tracking-wider bg-red-50 px-2 py-1 rounded-sm">Calçado</span>
                            <h3 class="font-bold text-gray-900 text-lg my-2">Ténis de Corrida D'Agosto</h3>
                            <div class="flex items-end justify-between mt-4">
                                <div>
                                    <div class="text-sm text-gray-400 line-through">56.000 Kz</div>
                                    <span class="text-2xl font-black text-red-600">45.000 Kz</span>
                                </div>
                                <button onclick="addToCart(2)" class="bg-red-600 hover:bg-red-700 text-white p-3 rounded-full transition transform hover:scale-110">
                                    <i class="fas fa-shopping-cart"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Product 3 -->
                <div class="swiper-slide">
                    <div class="product-card-home">
                        <div class="relative bg-gray-50 h-72 flex items-center justify-center p-6 group">
                            <img src="<?= url('assets/images/products/3.webp') ?>" alt="Bola Oficial"
                                class="w-full h-full object-contain transform group-hover:scale-110 transition duration-500">
                        </div>
                        <div class="p-5">
                            <span class="text-xs font-bold text-red-600 uppercase tracking-wider bg-red-50 px-2 py-1 rounded-sm">Acessórios</span>
                            <h3 class="font-bold text-gray-900 text-lg my-2">Bola Oficial Girabola</h3>
                            <div class="flex items-end justify-between mt-4">
                                <span class="text-2xl font-black text-red-600">12.000 Kz</span>
                                <button onclick="addToCart(3)" class="bg-red-600 hover:bg-red-700 text-white p-3 rounded-full transition transform hover:scale-110">
                                    <i class="fas fa-shopping-cart"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Product 4 -->
                <div class="swiper-slide">
                    <div class="product-card-home">
                        <div class="relative bg-gray-50 h-72 flex items-center justify-center p-6 group">
                            <img src="<?= url('assets/images/products/kit1.webp') ?>" alt="Kit Treino"
                                class="w-full h-full object-contain transform group-hover:scale-110 transition duration-500">
                        </div>
                        <div class="p-5">
                            <span class="text-xs font-bold text-red-600 uppercase tracking-wider bg-red-50 px-2 py-1 rounded-sm">Equipamentos</span>
                            <h3 class="font-bold text-gray-900 text-lg my-2">Kit Treino Completo</h3>
                            <div class="flex items-end justify-between mt-4">
                                <span class="text-2xl font-black text-red-600">25.000 Kz</span>
                                <button onclick="addToCart(4)" class="bg-red-600 hover:bg-red-700 text-white p-3 rounded-full transition transform hover:scale-110">
                                    <i class="fas fa-shopping-cart"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Product 5 -->
                <div class="swiper-slide">
                    <div class="product-card-home">
                        <div class="relative bg-gray-50 h-72 flex items-center justify-center p-6 group">
                            <span class="absolute top-4 left-4 bg-yellow-600 text-black text-[10px] font-bold px-3 py-1 rounded-full tracking-wider z-10">LIMITADO</span>
                            <img src="<?= url('assets/images/products/1.webp') ?>" alt="Cachecol Oficial"
                                class="w-full h-full object-contain transform group-hover:scale-110 transition duration-500">
                        </div>
                        <div class="p-5">
                            <span class="text-xs font-bold text-red-600 uppercase tracking-wider bg-red-50 px-2 py-1 rounded-sm">Colecionáveis</span>
                            <h3 class="font-bold text-gray-900 text-lg my-2">Cachecol Oficial</h3>
                            <div class="flex items-end justify-between mt-4">
                                <span class="text-2xl font-black text-red-600">8.000 Kz</span>
                                <button onclick="addToCart(5)" class="bg-red-600 hover:bg-red-700 text-white p-3 rounded-full transition transform hover:scale-110">
                                    <i class="fas fa-shopping-cart"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Product 6 -->
                <div class="swiper-slide">
                    <div class="product-card-home">
                        <div class="relative bg-gray-50 h-72 flex items-center justify-center p-6 group">
                            <img src="<?= url('assets/images/products/mochila.webp') ?>" alt="Mochila Desportiva"
                                class="w-full h-full object-contain transform group-hover:scale-110 transition duration-500">
                        </div>
                        <div class="p-5">
                            <span class="text-xs font-bold text-red-600 uppercase tracking-wider bg-red-50 px-2 py-1 rounded-sm">Equipamentos</span>
                            <h3 class="font-bold text-gray-900 text-lg my-2">Mochila Desportiva</h3>
                            <div class="flex items-end justify-between mt-4">
                                <span class="text-2xl font-black text-red-600">18.000 Kz</span>
                                <button onclick="addToCart(7)" class="bg-red-600 hover:bg-red-700 text-white p-3 rounded-full transition transform hover:scale-110">
                                    <i class="fas fa-shopping-cart"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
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
</script>'''

# Encontrar e substituir a seção do slider (linhas 255-552)
# Padrão: desde "<!-- Shop Section -->" até o final do script
pattern = r'<!-- Shop Section -->.*?</script>'
content = re.sub(pattern, new_slider_section, content, flags=re.DOTALL)

# Salvar o arquivo atualizado
with open(r'c:\xampp\htdocs\1AGOSTO\app\Views\home.php', 'w', encoding='utf-8') as f:
    f.write(content)

print("✅ Slider atualizado com sucesso!")
