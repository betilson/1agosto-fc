<?php
// Get products from controller
// Get products from controller (passed as $products)
// $products is now passed from HomeController
?>

<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Loja Oficial' ?> - 1º de Agosto</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        * {
            font-family: 'Inter', sans-serif;
        }
        
        .hero-section {
            background: linear-gradient(135deg, rgba(220, 38, 38, 0.95) 0%, rgba(153, 27, 27, 0.95) 100%), 
                        url('<?= url('assets/img/background.webp') ?>');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            position: relative;
        }
        
        .hero-section::before {
            content: '';
            position: absolute;
            inset: 0;
            background: radial-gradient(circle at top right, rgba(255, 255, 255, 0.1) 0%, transparent 60%);
        }
        
        .product-card {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            background: white;
            border-radius: 20px;
            overflow: hidden;
            position: relative;
            border: 1px solid #e5e7eb;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
        }
        
        .product-card::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, rgba(220, 38, 38, 0.02) 0%, rgba(153, 27, 27, 0.02) 100%);
            opacity: 0;
            transition: opacity 0.3s ease;
            z-index: 1;
            border-radius: 20px;
        }
        
        .product-card:hover::before {
            opacity: 1;
        }
        
        .product-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 24px rgba(0, 0, 0, 0.08), 
                        0 0 0 1px rgba(220, 38, 38, 0.08);
            border-color: rgba(220, 38, 38, 0.15);
        }
        
        .product-image-container {
            position: relative;
            height: 280px;
            overflow: hidden;
            background: linear-gradient(135deg, #ffffff 0%, #f9fafb 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        
        .product-image {
            width: 100%;
            height: 100%;
            object-fit: contain;
            transition: transform 0.5s cubic-bezier(0.4, 0, 0.2, 1);
            filter: drop-shadow(0 8px 16px rgba(0, 0, 0, 0.08));
        }
        
        .product-card:hover .product-image {
            transform: scale(1.08);
        }
        
        @media (max-width: 768px) {
            .product-card {
                border-radius: 16px;
            }
            
            .product-card:hover {
                transform: translateY(-4px);
            }
            
            .product-image-container {
                height: 220px;
                padding: 15px;
            }
        }
        
        .product-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(to top, rgba(0, 0, 0, 0.7) 0%, transparent 60%);
            opacity: 0;
            transition: opacity 0.4s ease;
            display: flex;
            align-items: flex-end;
            justify-content: center;
            padding: 20px;
            z-index: 2;
        }
        
        .product-card:hover .product-overlay {
            opacity: 1;
        }
        
        .quick-view-btn {
            transform: translateY(20px);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        .product-card:hover .quick-view-btn {
            transform: translateY(0);
        }
        
        .badge {
            position: absolute;
            top: 20px;
            right: 20px;
            z-index: 3;
            padding: 8px 20px;
            border-radius: 100px;
            font-weight: 800;
            font-size: 11px;
            letter-spacing: 1px;
            text-transform: uppercase;
            color: white;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2),
                        0 0 0 3px rgba(255, 255, 255, 0.3);
            backdrop-filter: blur(10px);
        }
        
        .filter-btn {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            border-radius: 100px;
            padding: 12px 28px;
            font-weight: 600;
            border: 2px solid #e5e7eb;
            background: white;
            color: #4b5563;
        }
        
        .filter-btn:hover {
            border-color: #dc2626;
            color: #dc2626;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(220, 38, 38, 0.15);
        }
        
        .filter-btn.active {
            background: linear-gradient(135deg, #dc2626 0%, #991b1b 100%);
            color: white;
            border-color: #dc2626;
            box-shadow: 0 4px 16px rgba(220, 38, 38, 0.3);
        }
        
        .price-tag {
            font-size: 22px;
            font-weight: 800;
            background: linear-gradient(135deg, #dc2626 0%, #991b1b 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            letter-spacing: -0.3px;
        }
        
        @media (max-width: 768px) {
            .price-tag {
                font-size: 20px;
            }
        }
        
        .add-to-cart-btn {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            background: linear-gradient(135deg, #dc2626 0%, #991b1b 100%);
            box-shadow: 0 6px 16px rgba(220, 38, 38, 0.35);
        }
        
        .add-to-cart-btn:hover {
            transform: scale(1.15) rotate(8deg);
            box-shadow: 0 10px 25px rgba(220, 38, 38, 0.5);
        }
        
        .floating-cart {
            position: fixed;
            bottom: 32px;
            right: 32px;
            z-index: 50;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        .floating-cart:hover {
            transform: scale(1.1);
        }
        
        .cart-badge {
            position: absolute;
            top: -8px;
            right: -8px;
            background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%);
            color: #000;
            width: 32px;
            height: 32px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            font-size: 14px;
            box-shadow: 0 4px 12px rgba(251, 191, 36, 0.5);
            animation: pulse 2s infinite;
        }
        
        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.1); }
        }
        
        .category-badge {
            display: inline-block;
            padding: 6px 14px;
            background: linear-gradient(135deg, #f3f4f6 0%, #e5e7eb 100%);
            border-radius: 100px;
            font-size: 11px;
            font-weight: 700;
            color: #6b7280;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            border: 1px solid #e5e7eb;
        }
        
        .product-info {
            position: relative;
            z-index: 2;
        }
        
        body {
            background: #f9fafb;
        }
        
        /* Mobile Responsive Styles */
        @media (max-width: 768px) {
            .hero-section {
                padding-top: 2rem;
                padding-bottom: 2rem;
            }
            
            .badge {
                top: 12px;
                right: 12px;
                padding: 6px 14px;
                font-size: 10px;
            }
            
            .filter-btn {
                padding: 10px 20px;
                font-size: 14px;
            }
            
            .category-badge {
                font-size: 10px;
                padding: 5px 12px;
            }
            
            .add-to-cart-btn {
                padding: 12px !important;
            }
            
            .floating-cart button {
                width: 64px !important;
                height: 64px !important;
            }
            
            .floating-cart {
                bottom: 20px;
                right: 20px;
            }
            
            .cart-badge {
                width: 28px;
                height: 28px;
                font-size: 12px;
            }
            
            .quick-view-btn {
                padding: 10px 20px !important;
                font-size: 14px;
            }
        }
        
        @media (max-width: 640px) {
            .product-info {
                padding: 16px !important;
            }
            
            .product-card h3 {
                font-size: 16px !important;
                min-height: 48px !important;
            }
        }
    </style>
</head>
<body>
    <!-- Hero Section with Background -->
    <section class="hero-section text-white py-12 relative">
        <div class="container mx-auto px-4 relative z-10">
            <div class="max-w-4xl mx-auto text-center">
                <div class="inline-block mb-3 px-4 py-1.5 bg-white/20 backdrop-blur-sm rounded-full text-xs font-semibold">
                    <i class="fas fa-star text-yellow-400 mr-1.5"></i>
                    Produtos Oficiais
                </div>
                <h1 class="text-4xl md:text-5xl font-black mb-3 leading-tight">
                    Loja Oficial
                    <span class="block text-yellow-400">1º de Agosto</span>
                </h1>
                <p class="text-base md:text-lg text-red-100 font-light mb-4">
                    Qualidade premium, tradição e paixão em cada produto
                </p>
                <div class="flex flex-wrap gap-2 justify-center text-sm">
                    <div class="bg-white/10 backdrop-blur-sm px-4 py-2 rounded-full">
                        <i class="fas fa-shipping-fast mr-1.5"></i>
                        Entrega Rápida
                    </div>
                    <div class="bg-white/10 backdrop-blur-sm px-4 py-2 rounded-full">
                        <i class="fas fa-shield-alt mr-1.5"></i>
                        Produtos Originais
                    </div>
                    <div class="bg-white/10 backdrop-blur-sm px-4 py-2 rounded-full">
                        <i class="fas fa-award mr-1.5"></i>
                        Qualidade Garantida
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Filters Section -->
    <section class="bg-white shadow-lg sticky top-0 z-40 border-b border-gray-200">
        <div class="container mx-auto px-4 py-4">
            <div class="flex flex-wrap gap-3 justify-center items-center">
                <button onclick="filterProducts('all')" class="filter-btn active">
                    <i class="fas fa-th mr-2"></i>
                    Todos os Produtos
                </button>
                <?php foreach ($categories as $category): ?>
                <button onclick="filterProducts('<?= strtolower($category) ?>')" class="filter-btn">
                    <?php
                    $icons = [
                        'Equipamentos' => 'fa-tshirt',
                        'Calçado' => 'fa-shoe-prints',
                        'Acessórios' => 'fa-hat-cowboy',
                        'Colecionáveis' => 'fa-gem'
                    ];
                    $icon = $icons[$category] ?? 'fa-tag';
                    ?>
                    <i class="fas <?= $icon ?> mr-2"></i>
                    <?= $category ?>
                </button>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Products Grid -->
    <section class="py-16">
        <div class="container mx-auto px-4">
            <div id="products-grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
                <?php foreach ($products as $product): ?>
                <div class="product-card" data-category="<?= strtolower($product['category']) ?>">
                    <!-- Product Image -->
                    <div class="product-image-container">
                        <?php 
                            $imgUrl = !empty($product['image']) ? url('assets/img/' . $product['image']) : url('assets/img/default_product.png');
                        ?>
                        <img src="<?= $imgUrl ?>" 
                             alt="<?= htmlspecialchars($product['name']) ?>" 
                             class="product-image">
                        
                        <?php if (!empty($product['badge'])): ?>
                        <div class="badge <?= $product['badge_color'] ?? 'bg-red-600' ?>">
                            <?= $product['badge'] ?>
                        </div>
                        <?php endif; ?>

                        <!-- Overlay on Hover -->
                        <div class="product-overlay">
                            <a href="<?= url('shop/product/' . $product['id']) ?>" 
                               class="quick-view-btn bg-white text-red-600 px-8 py-3 rounded-full font-bold shadow-xl hover:bg-red-600 hover:text-white transition-all">
                                <i class="fas fa-eye mr-2"></i>
                                Ver Detalhes
                            </a>
                        </div>
                    </div>

                    <!-- Product Info -->
                    <div class="product-info p-6">
                        <div class="category-badge mb-3">
                            <?= $product['category'] ?>
                        </div>
                        
                        <h3 class="text-lg font-bold text-gray-900 mb-3 line-clamp-2 min-h-[56px]">
                            <?= htmlspecialchars($product['name']) ?>
                        </h3>
                        
                        <div class="flex items-end justify-between">
                            <div>
                                <?php if ($product['old_price']): ?>
                                <div class="text-sm text-gray-400 line-through font-medium">
                                    <?= number_format((float)$product['old_price'], 2, ',', '.') ?> Kz
                                </div>
                                <?php endif; ?>
                                <div class="price-tag">
                                    <?= number_format($product['price'], 2, ',', '.') ?> Kz
                                </div>
                            </div>
                            
                            <button onclick="addToCart(<?= $product['id'] ?>)" 
                                    class="add-to-cart-btn text-white p-4 rounded-full">
                                <i class="fas fa-shopping-cart text-lg"></i>
                            </button>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

            <!-- No Results Message -->
            <div id="no-results" class="hidden text-center py-20">
                <div class="inline-block p-8 bg-white rounded-3xl shadow-xl">
                    <i class="fas fa-search text-7xl text-gray-300 mb-6"></i>
                    <h3 class="text-3xl font-bold text-gray-600 mb-3">Nenhum produto encontrado</h3>
                    <p class="text-gray-500 text-lg">Tente selecionar outra categoria</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Floating Shopping Cart -->
    <div class="floating-cart">
        <button onclick="toggleCart()" class="bg-gradient-to-br from-red-600 to-red-800 hover:from-red-700 hover:to-red-900 text-white w-20 h-20 rounded-full shadow-2xl flex items-center justify-center transition-all">
            <i class="fas fa-shopping-cart text-3xl"></i>
            <span id="cart-count" class="cart-badge">0</span>
        </button>
    </div>

    <script>
        // Filter Products
        function filterProducts(category) {
            const products = document.querySelectorAll('.product-card');
            const noResults = document.getElementById('no-results');
            const filterBtns = document.querySelectorAll('.filter-btn');
            let visibleCount = 0;

            // Update active button
            filterBtns.forEach(btn => btn.classList.remove('active'));
            event.target.classList.add('active');

            // Filter products with animation
            products.forEach((product, index) => {
                if (category === 'all' || product.dataset.category === category) {
                    product.style.display = 'block';
                    setTimeout(() => {
                        product.style.opacity = '1';
                        product.style.transform = 'translateY(0)';
                    }, index * 50);
                    visibleCount++;
                } else {
                    product.style.opacity = '0';
                    product.style.transform = 'translateY(20px)';
                    setTimeout(() => {
                        product.style.display = 'none';
                    }, 300);
                }
            });

            // Show/hide no results message
            setTimeout(() => {
                noResults.classList.toggle('hidden', visibleCount > 0);
            }, 300);
        }

        // Shopping Cart
        let cart = JSON.parse(localStorage.getItem('cart')) || [];
        updateCartCount();

        function addToCart(productId) {
            cart.push(productId);
            localStorage.setItem('cart', JSON.stringify(cart));
            updateCartCount();
            
            // Show notification with animation
            showNotification('Produto adicionado ao carrinho!');
        }

        function updateCartCount() {
            const count = cart.length;
            document.getElementById('cart-count').textContent = count;
            
            if (count > 0) {
                document.getElementById('cart-count').style.display = 'flex';
            }
        }

        function toggleCart() {
            window.location.href = '<?= url('cart') ?>';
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

        // Initialize products with fade-in animation
        document.addEventListener('DOMContentLoaded', () => {
            const products = document.querySelectorAll('.product-card');
            products.forEach((product, index) => {
                product.style.opacity = '0';
                product.style.transform = 'translateY(20px)';
                setTimeout(() => {
                    product.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
                    product.style.opacity = '1';
                    product.style.transform = 'translateY(0)';
                }, index * 100);
            });
        });
    </script>
</body>
</html>
