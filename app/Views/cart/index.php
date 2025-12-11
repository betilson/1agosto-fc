<!-- Hero Section -->
<section class="relative bg-gray-900 text-white overflow-hidden">
    <div class="absolute inset-0 z-0">
        <img src="<?= img('home.webp') ?>" alt="Background" class="w-full h-full object-cover opacity-40">
        <div class="absolute inset-0 bg-gradient-to-r from-black via-transparent to-black opacity-80"></div>
    </div>
    <div class="container mx-auto px-4 md:px-6 relative z-10 py-12">
        <h1 class="text-3xl md:text-4xl font-black italic leading-tight mb-2">
            CARRINHO DE COMPRAS
        </h1>
        <p class="text-gray-300">Finalize a sua encomenda</p>
    </div>
</section>

<!-- Cart Section -->
<section class="py-12 bg-gray-50 min-h-[60vh]">
    <div class="container mx-auto px-4 md:px-6">
        
        <!-- Empty Cart State (Hidden by default) -->
        <div id="empty-cart" class="hidden text-center py-16">
            <div class="w-24 h-24 bg-gray-200 rounded-full flex items-center justify-center mx-auto mb-6">
                <i class="fas fa-shopping-cart text-4xl text-gray-400"></i>
            </div>
            <h2 class="text-2xl font-bold text-gray-900 mb-4">O seu carrinho está vazio</h2>
            <p class="text-gray-600 mb-8">Parece que ainda não adicionou nenhum produto.</p>
            <a href="<?= url('shop') ?>" class="inline-flex items-center gap-2 bg-red-600 hover:bg-red-700 text-white font-bold py-3 px-8 rounded-full transition shadow-lg hover:shadow-xl hover:-translate-y-1">
                <i class="fas fa-arrow-left"></i> Voltar à Loja
            </a>
        </div>

        <!-- Cart Content -->
        <div id="cart-content" class="hidden grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            <!-- Cart Items List -->
            <div class="lg:col-span-2 space-y-4" id="cart-items-container">
                <!-- Items will be injected here by JS -->
            </div>

            <!-- Order Summary -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 sticky top-24">
                    <h3 class="text-lg font-bold text-gray-900 mb-6 border-b border-gray-100 pb-4">Resumo do Pedido</h3>
                    
                    <div class="space-y-3 mb-6">
                        <div class="flex justify-between text-gray-600">
                            <span>Subtotal</span>
                            <span id="subtotal">0 Kz</span>
                        </div>
                        <div class="flex justify-between text-gray-600">
                            <span>Envio</span>
                            <span class="text-green-600 font-bold">Grátis</span>
                        </div>
                    </div>
                    
                    <div class="flex justify-between items-center text-xl font-black text-gray-900 mb-8 pt-4 border-t border-gray-100">
                        <span>Total</span>
                        <span id="total" class="text-red-600">0 Kz</span>
                    </div>
                    
                    <a href="<?= url('checkout') ?>" class="block w-full bg-gradient-to-r from-red-600 to-red-800 hover:from-red-700 hover:to-red-900 text-white text-center font-bold py-4 rounded-xl shadow-lg hover:shadow-xl transition-all transform hover:scale-[1.02] uppercase tracking-wider text-sm">
                        Finalizar Compra <i class="fas fa-check ml-2"></i>
                    </a>
                    
                    <div class="mt-6 flex items-center justify-center gap-4 text-gray-400 text-2xl">
                        <i class="fab fa-cc-visa hover:text-blue-600 transition"></i>
                        <i class="fab fa-cc-mastercard hover:text-red-500 transition"></i>
                        <i class="fas fa-money-bill-wave hover:text-green-600 transition"></i>
                    </div>
                </div>
            </div>
        </div>

    </div>
</section>

<script>
    // Pass PHP products to JS
    const products = <?= json_encode($products) ?>;
    
    document.addEventListener('DOMContentLoaded', () => {
        renderCart();
    });

    function renderCart() {
        const cart = JSON.parse(localStorage.getItem('cart')) || [];
        const emptyCart = document.getElementById('empty-cart');
        const cartContent = document.getElementById('cart-content');
        const container = document.getElementById('cart-items-container');
        
        if (cart.length === 0) {
            emptyCart.classList.remove('hidden');
            cartContent.classList.add('hidden');
            return;
        }

        emptyCart.classList.add('hidden');
        cartContent.classList.remove('hidden');
        cartContent.classList.add('grid'); // Restore grid class

        container.innerHTML = '';
        let subtotal = 0;

        // Group cart items by ID to count quantities
        const cartItems = {};
        cart.forEach(id => {
            cartItems[id] = (cartItems[id] || 0) + 1;
        });

        Object.entries(cartItems).forEach(([id, quantity]) => {
            const product = products.find(p => p.id == id);
            if (!product) return;

            subtotal += product.price * quantity;

            const itemHtml = `
                <div class="bg-white rounded-xl p-4 shadow-sm border border-gray-100 flex gap-4 items-center transition hover:shadow-md">
                    <div class="w-24 h-24 bg-gray-50 rounded-lg flex-shrink-0 flex items-center justify-center p-2">
                        <img src="<?= IMG_URL ?>/${product.image}" alt="${product.name}" class="w-full h-full object-contain">
                    </div>
                    
                    <div class="flex-grow">
                        <div class="flex justify-between items-start mb-1">
                            <div>
                                <span class="text-xs font-bold text-red-600 uppercase tracking-wider">${product.category}</span>
                                <h3 class="font-bold text-gray-900 text-lg leading-tight">${product.name}</h3>
                            </div>
                            <button onclick="removeFromCart(${product.id})" class="text-gray-400 hover:text-red-600 transition p-2">
                                <i class="fas fa-trash-alt"></i>
                            </button>
                        </div>
                        
                        <div class="flex justify-between items-end mt-2">
                            <div class="flex items-center gap-3 bg-gray-50 rounded-lg p-1">
                                <button onclick="updateQuantity(${product.id}, -1)" class="w-8 h-8 flex items-center justify-center text-gray-600 hover:bg-white hover:shadow-sm rounded-md transition font-bold">-</button>
                                <span class="text-sm font-bold w-4 text-center">${quantity}</span>
                                <button onclick="updateQuantity(${product.id}, 1)" class="w-8 h-8 flex items-center justify-center text-gray-600 hover:bg-white hover:shadow-sm rounded-md transition font-bold">+</button>
                            </div>
                            <div class="text-right">
                                <div class="text-xs text-gray-500">${new Intl.NumberFormat('pt-AO').format(product.price)} Kz / un</div>
                                <div class="font-black text-lg text-gray-900">${new Intl.NumberFormat('pt-AO').format(product.price * quantity)} Kz</div>
                            </div>
                        </div>
                    </div>
                </div>
            `;
            container.innerHTML += itemHtml;
        });

        document.getElementById('subtotal').textContent = new Intl.NumberFormat('pt-AO').format(subtotal) + ' Kz';
        document.getElementById('total').textContent = new Intl.NumberFormat('pt-AO').format(subtotal) + ' Kz';
    }

    function updateQuantity(productId, change) {
        let cart = JSON.parse(localStorage.getItem('cart')) || [];
        
        if (change > 0) {
            cart.push(productId);
        } else {
            // Remove one instance of the product
            const index = cart.indexOf(productId);
            if (index > -1) {
                cart.splice(index, 1);
            }
        }
        
        localStorage.setItem('cart', JSON.stringify(cart));
        renderCart();
        
        // Update cart count in header if it exists
        if (typeof updateCartCount === 'function') {
            updateCartCount();
        }
    }

    function removeFromCart(productId) {
        let cart = JSON.parse(localStorage.getItem('cart')) || [];
        // Remove all instances of this product
        cart = cart.filter(id => id != productId);
        
        localStorage.setItem('cart', JSON.stringify(cart));
        renderCart();
        
        if (typeof updateCartCount === 'function') {
            updateCartCount();
        }
    }
</script>
