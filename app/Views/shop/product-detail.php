<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($product['name']) ?> - 1º de Agosto</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .image-zoom {
            transition: transform 0.3s ease;
        }
        .image-zoom:hover {
            transform: scale(1.05);
        }
        .size-option:hover {
            transform: translateY(-2px);
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .fade-in {
            animation: fadeIn 0.6s ease-out;
        }
    </style>
</head>
<body class="bg-gray-50">
    
    <!-- Breadcrumb -->
    <div class="bg-white border-b border-gray-200">
        <div class="container mx-auto px-4 md:px-6 py-4">
            <nav class="flex items-center space-x-2 text-sm">
                <a href="<?= url('/') ?>" class="text-gray-500 hover:text-red-600 transition">
                    <i class="fas fa-home"></i>
                </a>
                <i class="fas fa-chevron-right text-gray-400 text-xs"></i>
                <a href="<?= url('/shop') ?>" class="text-gray-500 hover:text-red-600 transition">Loja</a>
                <i class="fas fa-chevron-right text-gray-400 text-xs"></i>
                <span class="text-gray-900 font-medium"><?= htmlspecialchars($product['name']) ?></span>
            </nav>
        </div>
    </div>

    <!-- Product Detail Section -->
    <div class="container mx-auto px-4 md:px-6 py-8 md:py-12">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-12">
            
            <!-- Left: Image Gallery -->
            <div class="fade-in">
                <!-- Main Image -->
                <div class="bg-white rounded-2xl shadow-lg overflow-hidden mb-4 border border-gray-100">
                    <div class="aspect-square bg-gray-50 flex items-center justify-center p-8 relative group">
                        <?php if ($product['badge']): ?>
                            <span class="absolute top-4 left-4 bg-<?= $product['badge_color'] ?> text-white text-xs font-bold px-3 py-1.5 rounded-full z-10 shadow-lg">
                                <?= $product['badge'] ?>
                            </span>
                        <?php endif; ?>
                        <img id="mainImage" src="<?= img($product['image']) ?>" 
                             alt="<?= htmlspecialchars($product['name']) ?>"
                             class="w-full h-full object-contain image-zoom">
                    </div>
                </div>

                <!-- Thumbnail Gallery -->
                <div class="grid grid-cols-3 gap-3">
                    <?php foreach ($product['images'] as $index => $image): ?>
                        <button onclick="changeImage('<?= img($image) ?>')" 
                                class="bg-white rounded-lg overflow-hidden border-2 border-gray-200 hover:border-red-600 transition aspect-square">
                            <img src="<?= img($image) ?>" alt="Thumbnail <?= $index + 1 ?>" 
                                 class="w-full h-full object-contain p-2">
                        </button>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Right: Product Info -->
            <div class="fade-in">
                <!-- Category Badge -->
                <span class="inline-block bg-red-100 text-red-600 text-xs font-bold px-3 py-1 rounded-full mb-3 uppercase tracking-wider">
                    <?= htmlspecialchars($product['category']) ?>
                </span>

                <!-- Product Name -->
                <h1 class="text-3xl md:text-4xl font-black text-gray-900 mb-4 leading-tight">
                    <?= htmlspecialchars($product['name']) ?>
                </h1>

                <!-- Price -->
                <div class="mb-6">
                    <?php if ($product['old_price']): ?>
                        <div class="flex items-center gap-3 mb-1">
                            <span class="text-3xl font-black text-red-600">
                                <?= number_format($product['price'], 0, ',', '.') ?> Kz
                            </span>
                            <span class="text-xl text-gray-400 line-through">
                                <?= number_format($product['old_price'], 0, ',', '.') ?> Kz
                            </span>
                        </div>
                        <p class="text-sm text-green-600 font-semibold">
                            <i class="fas fa-tag mr-1"></i>
                            Poupa <?= number_format($product['old_price'] - $product['price'], 0, ',', '.') ?> Kz
                        </p>
                    <?php else: ?>
                        <span class="text-3xl font-black text-gray-900">
                            <?= number_format($product['price'], 0, ',', '.') ?> Kz
                        </span>
                    <?php endif; ?>
                </div>

                <!-- Stock Status -->
                <div class="mb-6 flex items-center gap-2">
                    <?php if ($product['stock'] > 0): ?>
                        <span class="flex items-center text-green-600 font-semibold text-sm">
                            <i class="fas fa-check-circle mr-2"></i>
                            Em Stock (<?= $product['stock'] ?> unidades)
                        </span>
                    <?php else: ?>
                        <span class="flex items-center text-red-600 font-semibold text-sm">
                            <i class="fas fa-times-circle mr-2"></i>
                            Esgotado
                        </span>
                    <?php endif; ?>
                </div>

                <!-- Description -->
                <div class="mb-6 pb-6 border-b border-gray-200">
                    <p class="text-gray-600 leading-relaxed">
                        <?= htmlspecialchars($product['description']) ?>
                    </p>
                </div>

                <!-- Size Selector -->
                <?php if (!empty($product['sizes'])): ?>
                    <div class="mb-6">
                        <label class="block text-sm font-bold text-gray-900 mb-3 uppercase tracking-wider">
                            Tamanho
                        </label>
                        <div class="grid grid-cols-5 gap-2">
                            <?php foreach ($product['sizes'] as $size): ?>
                                <button class="size-option border-2 border-gray-300 hover:border-red-600 rounded-lg py-3 text-sm font-bold text-gray-900 hover:bg-red-50 transition">
                                    <?= htmlspecialchars($size) ?>
                                </button>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- Color Selector -->
                <?php if (!empty($product['colors']) && count($product['colors']) > 1): ?>
                    <div class="mb-6">
                        <label class="block text-sm font-bold text-gray-900 mb-3 uppercase tracking-wider">
                            Cor
                        </label>
                        <div class="flex gap-2">
                            <?php foreach ($product['colors'] as $color): ?>
                                <button class="border-2 border-gray-300 hover:border-red-600 rounded-lg px-4 py-2 text-sm font-semibold text-gray-900 hover:bg-red-50 transition">
                                    <?= htmlspecialchars($color) ?>
                                </button>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- Quantity Selector -->
                <div class="mb-6">
                    <label class="block text-sm font-bold text-gray-900 mb-3 uppercase tracking-wider">
                        Quantidade
                    </label>
                    <div class="flex items-center gap-3">
                        <button onclick="decreaseQty()" class="w-12 h-12 bg-gray-100 hover:bg-gray-200 rounded-lg font-bold text-gray-900 transition">
                            <i class="fas fa-minus"></i>
                        </button>
                        <input type="number" id="quantity" value="1" min="1" max="<?= $product['stock'] ?>" 
                               class="w-20 h-12 text-center border-2 border-gray-300 rounded-lg font-bold text-gray-900 focus:border-red-600 focus:outline-none">
                        <button onclick="increaseQty()" class="w-12 h-12 bg-gray-100 hover:bg-gray-200 rounded-lg font-bold text-gray-900 transition">
                            <i class="fas fa-plus"></i>
                        </button>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="flex gap-3 mb-8">
                    <button class="flex-1 bg-gradient-to-r from-red-600 to-red-700 hover:from-red-700 hover:to-red-800 text-white font-bold py-4 px-6 rounded-xl shadow-lg transform hover:scale-105 transition uppercase tracking-wider">
                        <i class="fas fa-shopping-cart mr-2"></i>
                        Adicionar ao Carrinho
                    </button>
                    <button class="w-14 h-14 bg-gray-100 hover:bg-gray-200 rounded-xl flex items-center justify-center transition">
                        <i class="far fa-heart text-xl text-gray-600"></i>
                    </button>
                </div>

                <!-- Features -->
                <div class="bg-gray-50 rounded-xl p-6 border border-gray-200">
                    <h3 class="font-bold text-gray-900 mb-4 flex items-center">
                        <i class="fas fa-star text-yellow-500 mr-2"></i>
                        Características
                    </h3>
                    <ul class="space-y-2">
                        <?php foreach ($product['features'] as $feature): ?>
                            <li class="flex items-start text-sm text-gray-600">
                                <i class="fas fa-check text-green-600 mr-2 mt-1 flex-shrink-0"></i>
                                <span><?= htmlspecialchars($feature) ?></span>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>

                <!-- Shipping Info -->
                <div class="mt-6 grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="flex items-center gap-3 text-sm">
                        <i class="fas fa-truck text-red-600 text-xl"></i>
                        <div>
                            <p class="font-semibold text-gray-900">Envio Grátis</p>
                            <p class="text-gray-500 text-xs">Compras acima de 20.000 Kz</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-3 text-sm">
                        <i class="fas fa-undo text-red-600 text-xl"></i>
                        <div>
                            <p class="font-semibold text-gray-900">Devolução Fácil</p>
                            <p class="text-gray-500 text-xs">Até 30 dias</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-3 text-sm">
                        <i class="fas fa-shield-alt text-red-600 text-xl"></i>
                        <div>
                            <p class="font-semibold text-gray-900">Pagamento Seguro</p>
                            <p class="text-gray-500 text-xs">100% Protegido</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function changeImage(src) {
            document.getElementById('mainImage').src = src;
        }

        function increaseQty() {
            const input = document.getElementById('quantity');
            const max = parseInt(input.max);
            const current = parseInt(input.value);
            if (current < max) {
                input.value = current + 1;
            }
        }

        function decreaseQty() {
            const input = document.getElementById('quantity');
            const current = parseInt(input.value);
            if (current > 1) {
                input.value = current - 1;
            }
        }

        // Size selection
        document.querySelectorAll('.size-option').forEach(btn => {
            btn.addEventListener('click', function() {
                document.querySelectorAll('.size-option').forEach(b => {
                    b.classList.remove('border-red-600', 'bg-red-50');
                    b.classList.add('border-gray-300');
                });
                this.classList.remove('border-gray-300');
                this.classList.add('border-red-600', 'bg-red-50');
            });
        });
    </script>
</body>
</html>
