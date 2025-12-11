<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Finalizar Compra' ?> - 1º de Agosto</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .step {
            transition: all 0.3s ease;
        }
        .step.active {
            background: linear-gradient(135deg, #dc2626 0%, #991b1b 100%);
            color: white;
        }
        .step.completed {
            background: #10b981;
            color: white;
        }
        .form-section {
            display: none;
        }
        .form-section.active {
            display: block;
            animation: fadeIn 0.3s ease;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body class="bg-gray-50">
    <!-- Header -->
    <section class="bg-gradient-to-r from-red-600 to-red-800 text-white py-12">
        <div class="container mx-auto px-4">
            <div class="flex items-center gap-4 mb-4">
                <a href="<?= url('cart') ?>" class="text-white hover:text-red-200 transition-colors">
                    <i class="fas fa-arrow-left text-2xl"></i>
                </a>
                <h1 class="text-4xl font-bold">Finalizar Compra</h1>
            </div>
            <p class="text-red-100">Complete seus dados para finalizar o pedido</p>
        </div>
    </section>

    <!-- Progress Steps -->
    <section class="bg-white shadow-sm py-6">
        <div class="container mx-auto px-4">
            <div class="flex items-center justify-center gap-4 max-w-3xl mx-auto">
                <div class="step active flex items-center justify-center w-12 h-12 rounded-full font-bold" data-step="1">
                    1
                </div>
                <div class="flex-1 h-1 bg-gray-300" id="progress-1"></div>
                <div class="step flex items-center justify-center w-12 h-12 rounded-full font-bold bg-gray-300" data-step="2">
                    2
                </div>
                <div class="flex-1 h-1 bg-gray-300" id="progress-2"></div>
                <div class="step flex items-center justify-center w-12 h-12 rounded-full font-bold bg-gray-300" data-step="3">
                    3
                </div>
            </div>
            <div class="flex justify-between max-w-3xl mx-auto mt-2 text-sm font-semibold">
                <span class="text-red-600">Dados Pessoais</span>
                <span class="text-gray-500">Entrega</span>
                <span class="text-gray-500">Pagamento</span>
            </div>
        </div>
    </section>

    <!-- Checkout Form -->
    <section class="py-12">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Form -->
                <div class="lg:col-span-2">
                    <div class="bg-white rounded-xl shadow-md p-8">
                        <form id="checkout-form">
                            <!-- Step 1: Personal Information -->
                            <div class="form-section active" data-section="1">
                                <h2 class="text-2xl font-bold mb-6">Dados Pessoais</h2>
                                
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <div>
                                        <label class="block text-sm font-semibold mb-2">Nome Completo *</label>
                                        <input type="text" id="full-name" required class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:border-red-600">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-semibold mb-2">Email *</label>
                                        <input type="email" id="email" required class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:border-red-600">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-semibold mb-2">Telefone *</label>
                                        <input type="tel" id="phone" required class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:border-red-600">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-semibold mb-2">NIF (Opcional)</label>
                                        <input type="text" id="nif" class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:border-red-600">
                                    </div>
                                </div>

                                <div class="mt-8 flex justify-end">
                                    <button type="button" onclick="nextStep(2)" class="bg-red-600 hover:bg-red-700 text-white px-8 py-3 rounded-lg font-semibold transition-colors">
                                        Continuar <i class="fas fa-arrow-right ml-2"></i>
                                    </button>
                                </div>
                            </div>

                            <!-- Step 2: Delivery Information -->
                            <div class="form-section" data-section="2">
                                <h2 class="text-2xl font-bold mb-6">Informações de Entrega</h2>
                                
                                <div class="space-y-6">
                                    <div>
                                        <label class="block text-sm font-semibold mb-2">Endereço Completo *</label>
                                        <input type="text" id="address" required class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:border-red-600">
                                    </div>
                                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                                        <div>
                                            <label class="block text-sm font-semibold mb-2">Província *</label>
                                            <select id="province" required class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:border-red-600">
                                                <option value="">Selecione</option>
                                                <option value="Luanda">Luanda</option>
                                                <option value="Benguela">Benguela</option>
                                                <option value="Huíla">Huíla</option>
                                                <option value="Huambo">Huambo</option>
                                                <option value="Cabinda">Cabinda</option>
                                                <option value="Cunene">Cunene</option>
                                                <option value="Namibe">Namibe</option>
                                                <option value="Bié">Bié</option>
                                                <option value="Moxico">Moxico</option>
                                                <option value="Cuando Cubango">Cuando Cubango</option>
                                                <option value="Uíge">Uíge</option>
                                                <option value="Zaire">Zaire</option>
                                                <option value="Malanje">Malanje</option>
                                                <option value="Lunda Norte">Lunda Norte</option>
                                                <option value="Lunda Sul">Lunda Sul</option>
                                                <option value="Bengo">Bengo</option>
                                                <option value="Cuanza Norte">Cuanza Norte</option>
                                                <option value="Cuanza Sul">Cuanza Sul</option>
                                            </select>
                                        </div>
                                        <div>
                                            <label class="block text-sm font-semibold mb-2">Município *</label>
                                            <input type="text" id="municipality" required class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:border-red-600">
                                        </div>
                                        <div>
                                            <label class="block text-sm font-semibold mb-2">Bairro *</label>
                                            <input type="text" id="neighborhood" required class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:border-red-600">
                                        </div>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-semibold mb-2">Observações (Opcional)</label>
                                        <textarea id="notes" rows="3" class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:border-red-600" placeholder="Ex: Ponto de referência, instruções especiais..."></textarea>
                                    </div>
                                </div>

                                <div class="mt-8 flex justify-between">
                                    <button type="button" onclick="prevStep(1)" class="bg-gray-300 hover:bg-gray-400 text-gray-800 px-8 py-3 rounded-lg font-semibold transition-colors">
                                        <i class="fas fa-arrow-left mr-2"></i> Voltar
                                    </button>
                                    <button type="button" onclick="nextStep(3)" class="bg-red-600 hover:bg-red-700 text-white px-8 py-3 rounded-lg font-semibold transition-colors">
                                        Continuar <i class="fas fa-arrow-right ml-2"></i>
                                    </button>
                                </div>
                            </div>

                            <!-- Step 3: Payment -->
                            <div class="form-section" data-section="3">
                                <h2 class="text-2xl font-bold mb-6">Método de Pagamento</h2>
                                
                                <div class="space-y-4">
                                    <!-- Payment Method Options -->
                                    <div class="border-2 border-gray-300 rounded-lg p-4 cursor-pointer hover:border-red-600 transition-colors" onclick="selectPayment('multicaixa')">
                                        <label class="flex items-center cursor-pointer">
                                            <input type="radio" name="payment-method" value="multicaixa" class="w-5 h-5 text-red-600">
                                            <div class="ml-4 flex-1">
                                                <div class="flex items-center justify-between">
                                                    <span class="font-semibold text-lg">Multicaixa Express</span>
                                                    <i class="fas fa-mobile-alt text-2xl text-red-600"></i>
                                                </div>
                                                <p class="text-sm text-gray-500 mt-1">Pagamento via Multicaixa Express</p>
                                            </div>
                                        </label>
                                    </div>

                                    <div class="border-2 border-gray-300 rounded-lg p-4 cursor-pointer hover:border-red-600 transition-colors" onclick="selectPayment('transfer')">
                                        <label class="flex items-center cursor-pointer">
                                            <input type="radio" name="payment-method" value="transfer" class="w-5 h-5 text-red-600">
                                            <div class="ml-4 flex-1">
                                                <div class="flex items-center justify-between">
                                                    <span class="font-semibold text-lg">Transferência Bancária</span>
                                                    <i class="fas fa-university text-2xl text-blue-600"></i>
                                                </div>
                                                <p class="text-sm text-gray-500 mt-1">Transferência para conta bancária</p>
                                            </div>
                                        </label>
                                    </div>

                                    <div class="border-2 border-gray-300 rounded-lg p-4 cursor-pointer hover:border-red-600 transition-colors" onclick="selectPayment('cash')">
                                        <label class="flex items-center cursor-pointer">
                                            <input type="radio" name="payment-method" value="cash" class="w-5 h-5 text-red-600">
                                            <div class="ml-4 flex-1">
                                                <div class="flex items-center justify-between">
                                                    <span class="font-semibold text-lg">Pagamento na Entrega</span>
                                                    <i class="fas fa-money-bill-wave text-2xl text-green-600"></i>
                                                </div>
                                                <p class="text-sm text-gray-500 mt-1">Pague em dinheiro ao receber</p>
                                            </div>
                                        </label>
                                    </div>
                                </div>

                                <div class="mt-8 flex justify-between">
                                    <button type="button" onclick="prevStep(2)" class="bg-gray-300 hover:bg-gray-400 text-gray-800 px-8 py-3 rounded-lg font-semibold transition-colors">
                                        <i class="fas fa-arrow-left mr-2"></i> Voltar
                                    </button>
                                    <button type="button" onclick="completeOrder()" class="bg-green-600 hover:bg-green-700 text-white px-8 py-3 rounded-lg font-semibold transition-colors">
                                        <i class="fas fa-check-circle mr-2"></i> Finalizar Pedido
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Order Summary (Sticky) -->
                <div class="lg:col-span-1">
                    <div class="bg-white rounded-xl shadow-md p-6 sticky top-4">
                        <h2 class="text-2xl font-bold mb-6">Resumo do Pedido</h2>
                        
                        <!-- Products Summary -->
                        <div id="order-items" class="space-y-3 mb-6 max-h-64 overflow-y-auto">
                            <!-- Items will be loaded here -->
                        </div>

                        <div class="border-t pt-4 space-y-3">
                            <div class="flex justify-between text-gray-600">
                                <span>Subtotal</span>
                                <span id="summary-subtotal">0,00 Kz</span>
                            </div>
                            <div class="flex justify-between text-gray-600">
                                <span>Entrega</span>
                                <span id="summary-shipping">Grátis</span>
                            </div>
                            <div class="border-t pt-3 flex justify-between text-xl font-bold">
                                <span>Total</span>
                                <span id="summary-total" class="text-red-600">0,00 Kz</span>
                            </div>
                        </div>

                        <!-- Security Badge -->
                        <div class="mt-6 pt-6 border-t">
                            <div class="flex items-center gap-3 text-sm text-gray-600">
                                <i class="fas fa-lock text-green-600 text-xl"></i>
                                <span>Pagamento 100% seguro e protegido</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script>
        // Product data
        const products = [
            { id: 1, name: 'Camisola Principal 23/24', price: 15000, image: 'camisa1.webp' },
            { id: 2, name: 'Ténis de Corrida D\'Agosto', price: 45000, image: 'kit2.webp' },
            { id: 3, name: 'Bola Oficial Girabola', price: 12000, image: '3.webp' },
            { id: 4, name: 'Kit Treino Completo', price: 25000, image: 'kit1.webp' },
            { id: 5, name: 'Cachecol Oficial', price: 8000, image: '1.webp' },
            { id: 6, name: 'Boné Oficial', price: 6500, image: '1.webp' },
            { id: 7, name: 'Mochila Desportiva', price: 18000, image: 'kit1.webp' },
            { id: 8, name: 'Garrafa Reutilizável', price: 4500, image: '1.webp' }
        ];

        let cart = JSON.parse(localStorage.getItem('cart')) || [];
        let currentStep = 1;

        // Initialize
        displayOrderSummary();

        function displayOrderSummary() {
            if (cart.length === 0) {
                window.location.href = '<?= url('shop') ?>';
                return;
            }

            const orderItems = document.getElementById('order-items');
            const cartItems = {};
            
            cart.forEach(productId => {
                cartItems[productId] = (cartItems[productId] || 0) + 1;
            });

            let html = '';
            let subtotal = 0;

            Object.entries(cartItems).forEach(([productId, quantity]) => {
                const product = products.find(p => p.id == productId);
                if (!product) return;

                const itemTotal = product.price * quantity;
                subtotal += itemTotal;

                html += `
                    <div class="flex items-center gap-3 text-sm">
                        <img src="<?= url('assets/images/products/') ?>${product.image}" 
                             alt="${product.name}" 
                             class="w-12 h-12 object-cover rounded">
                        <div class="flex-1">
                            <div class="font-semibold">${product.name}</div>
                            <div class="text-gray-500">${quantity}x ${formatPrice(product.price)} Kz</div>
                        </div>
                    </div>
                `;
            });

            orderItems.innerHTML = html;
            document.getElementById('summary-subtotal').textContent = formatPrice(subtotal) + ' Kz';
            document.getElementById('summary-total').textContent = formatPrice(subtotal) + ' Kz';
        }

        function nextStep(step) {
            // Validate current step
            if (!validateStep(currentStep)) {
                return;
            }

            // Hide current section
            document.querySelector(`.form-section[data-section="${currentStep}"]`).classList.remove('active');
            
            // Update step indicators
            document.querySelector(`.step[data-step="${currentStep}"]`).classList.remove('active');
            document.querySelector(`.step[data-step="${currentStep}"]`).classList.add('completed');
            document.getElementById(`progress-${currentStep}`).classList.add('bg-green-500');
            
            // Show next section
            currentStep = step;
            document.querySelector(`.form-section[data-section="${step}"]`).classList.add('active');
            document.querySelector(`.step[data-step="${step}"]`).classList.add('active');

            // Scroll to top
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }

        function prevStep(step) {
            // Hide current section
            document.querySelector(`.form-section[data-section="${currentStep}"]`).classList.remove('active');
            document.querySelector(`.step[data-step="${currentStep}"]`).classList.remove('active');
            
            // Show previous section
            currentStep = step;
            document.querySelector(`.form-section[data-section="${step}"]`).classList.add('active');
            document.querySelector(`.step[data-step="${step}"]`).classList.remove('completed');
            document.querySelector(`.step[data-step="${step}"]`).classList.add('active');
            
            if (step < 3) {
                document.getElementById(`progress-${step}`).classList.remove('bg-green-500');
            }

            // Scroll to top
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }

        function validateStep(step) {
            if (step === 1) {
                const fullName = document.getElementById('full-name').value.trim();
                const email = document.getElementById('email').value.trim();
                const phone = document.getElementById('phone').value.trim();

                if (!fullName || !email || !phone) {
                    showNotification('Por favor, preencha todos os campos obrigatórios', 'error');
                    return false;
                }

                if (!isValidEmail(email)) {
                    showNotification('Por favor, insira um email válido', 'error');
                    return false;
                }
            }

            if (step === 2) {
                const address = document.getElementById('address').value.trim();
                const province = document.getElementById('province').value;
                const municipality = document.getElementById('municipality').value.trim();
                const neighborhood = document.getElementById('neighborhood').value.trim();

                if (!address || !province || !municipality || !neighborhood) {
                    showNotification('Por favor, preencha todos os campos de entrega', 'error');
                    return false;
                }
            }

            return true;
        }

        function isValidEmail(email) {
            return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
        }

        function selectPayment(method) {
            document.querySelectorAll('input[name="payment-method"]').forEach(radio => {
                radio.checked = radio.value === method;
            });
        }

        function completeOrder() {
            const paymentMethod = document.querySelector('input[name="payment-method"]:checked');
            
            if (!paymentMethod) {
                showNotification('Por favor, selecione um método de pagamento', 'error');
                return;
            }

            // Collect all form data
            const orderData = {
                personal: {
                    fullName: document.getElementById('full-name').value,
                    email: document.getElementById('email').value,
                    phone: document.getElementById('phone').value,
                    nif: document.getElementById('nif').value
                },
                delivery: {
                    address: document.getElementById('address').value,
                    province: document.getElementById('province').value,
                    municipality: document.getElementById('municipality').value,
                    neighborhood: document.getElementById('neighborhood').value,
                    notes: document.getElementById('notes').value
                },
                payment: {
                    method: paymentMethod.value
                },
                items: cart,
                total: document.getElementById('summary-total').textContent
            };

            // Save order (in real app, send to server)
            console.log('Order Data:', orderData);

            // Clear cart
            localStorage.removeItem('cart');

            // Show success message
            showSuccessModal();
        }

        function showSuccessModal() {
            const modal = document.createElement('div');
            modal.className = 'fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50';
            modal.innerHTML = `
                <div class="bg-white rounded-2xl p-8 max-w-md mx-4 text-center">
                    <div class="w-20 h-20 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-check text-4xl text-green-600"></i>
                    </div>
                    <h2 class="text-3xl font-bold mb-4">Pedido Confirmado!</h2>
                    <p class="text-gray-600 mb-8">
                        Seu pedido foi recebido com sucesso. Você receberá um email de confirmação em breve.
                    </p>
                    <div class="space-y-3">
                        <a href="<?= url('/') ?>" class="block bg-red-600 hover:bg-red-700 text-white py-3 rounded-lg font-semibold transition-colors">
                            Voltar à Página Inicial
                        </a>
                        <a href="<?= url('shop') ?>" class="block bg-gray-200 hover:bg-gray-300 text-gray-800 py-3 rounded-lg font-semibold transition-colors">
                            Continuar Comprando
                        </a>
                    </div>
                </div>
            `;
            document.body.appendChild(modal);
        }

        function formatPrice(price) {
            return price.toLocaleString('pt-AO', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        }

        function showNotification(message, type = 'success') {
            const colors = {
                success: 'bg-green-500',
                error: 'bg-red-500',
                warning: 'bg-yellow-500'
            };

            const notification = document.createElement('div');
            notification.className = `fixed top-8 right-8 ${colors[type]} text-white px-6 py-4 rounded-lg shadow-2xl z-50`;
            notification.innerHTML = `
                <div class="flex items-center gap-3">
                    <i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-circle'} text-2xl"></i>
                    <span class="font-semibold">${message}</span>
                </div>
            `;
            document.body.appendChild(notification);
            
            setTimeout(() => {
                notification.style.transform = 'translateX(400px)';
                setTimeout(() => notification.remove(), 300);
            }, 3000);
        }
    </script>
</body>
</html>
