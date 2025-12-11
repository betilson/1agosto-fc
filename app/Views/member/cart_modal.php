<!-- Shopping Cart & Checkout Modal -->
<div id="paymentModal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
    <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
        <div class="fixed inset-0 bg-gray-900 bg-opacity-75 transition-opacity backdrop-blur-sm" aria-hidden="true" onclick="closePaymentModal()"></div>
        <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
        <div class="inline-block align-bottom bg-white rounded-2xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-2xl sm:w-full">
            <!-- Header -->
            <div class="bg-gradient-to-r from-green-600 to-green-800 px-6 py-4 flex justify-between items-center">
                <h3 class="text-xl font-bold text-white flex items-center">
                    <i class="fas fa-shopping-cart mr-3"></i> 
                    <span id="cart-title">Carrinho de Compras</span>
                </h3>
                <button onclick="closePaymentModal()" class="text-white hover:text-gray-200 transition">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>

            <!-- Cart View -->
            <div id="cart-view" class="p-6">
                <div class="mb-6">
                    <h4 class="text-lg font-bold text-gray-900 mb-4 flex items-center">
                        <i class="fas fa-list text-green-600 mr-2"></i> Itens no Carrinho
                    </h4>
                    <div id="cart-items" class="space-y-3">
                        <!-- Cart items will be added here dynamically -->
                    </div>
                </div>

                <!-- Cart Summary -->
                <div class="border-t border-gray-200 pt-4">
                    <div class="flex justify-between items-center mb-2">
                        <span class="text-gray-600">Subtotal:</span>
                        <span id="cart-subtotal" class="font-bold text-gray-900">0,00 Kz</span>
                    </div>
                    <div class="flex justify-between items-center mb-4">
                        <span class="text-lg font-bold text-gray-900">Total:</span>
                        <span id="cart-total" class="text-2xl font-black text-green-600">0,00 Kz</span>
                    </div>
                    <button onclick="proceedToCheckout()" class="w-full bg-gradient-to-r from-green-600 to-green-700 text-white font-bold py-3 rounded-lg hover:from-green-700 hover:to-green-800 transition shadow-lg transform hover:scale-105">
                        <i class="fas fa-credit-card mr-2"></i> Finalizar Compra
                    </button>
                </div>
            </div>

            <!-- Checkout View -->
            <div id="checkout-view" class="p-6 hidden">
                <div class="mb-6">
                    <h4 class="text-lg font-bold text-gray-900 mb-4 flex items-center">
                        <i class="fas fa-credit-card text-green-600 mr-2"></i> Método de Pagamento
                    </h4>
                    
                    <!-- Payment Methods -->
                    <div class="space-y-3">
                        <!-- Multicaixa Express -->
                        <label class="payment-method-card flex items-center p-4 border-2 border-gray-200 rounded-lg cursor-pointer hover:border-green-500 transition">
                            <input type="radio" name="payment_method" value="multicaixa" class="w-5 h-5 text-green-600 focus:ring-green-500" checked>
                            <div class="ml-4 flex-1">
                                <div class="flex items-center justify-between">
                                    <span class="font-bold text-gray-900">Multicaixa Express</span>
                                    <i class="fas fa-mobile-alt text-2xl text-blue-600"></i>
                                </div>
                                <p class="text-sm text-gray-500 mt-1">Pagamento via referência Multicaixa</p>
                            </div>
                        </label>

                        <!-- TPA (Cartão) -->
                        <label class="payment-method-card flex items-center p-4 border-2 border-gray-200 rounded-lg cursor-pointer hover:border-green-500 transition">
                            <input type="radio" name="payment_method" value="tpa" class="w-5 h-5 text-green-600 focus:ring-green-500">
                            <div class="ml-4 flex-1">
                                <div class="flex items-center justify-between">
                                    <span class="font-bold text-gray-900">TPA (Cartão)</span>
                                    <i class="fas fa-credit-card text-2xl text-green-600"></i>
                                </div>
                                <p class="text-sm text-gray-500 mt-1">Pagamento com cartão de débito/crédito</p>
                            </div>
                        </label>

                        <!-- Transferência Bancária -->
                        <label class="payment-method-card flex items-center p-4 border-2 border-gray-200 rounded-lg cursor-pointer hover:border-green-500 transition">
                            <input type="radio" name="payment_method" value="transfer" class="w-5 h-5 text-green-600 focus:ring-green-500">
                            <div class="ml-4 flex-1">
                                <div class="flex items-center justify-between">
                                    <span class="font-bold text-gray-900">Transferência Bancária</span>
                                    <i class="fas fa-university text-2xl text-purple-600"></i>
                                </div>
                                <p class="text-sm text-gray-500 mt-1">Transferência para conta do clube</p>
                            </div>
                        </label>
                    </div>
                </div>

                <!-- Order Summary -->
                <div class="bg-gray-50 rounded-lg p-4 mb-6">
                    <h5 class="font-bold text-gray-900 mb-3">Resumo do Pedido</h5>
                    <div id="checkout-summary" class="space-y-2 text-sm">
                        <!-- Summary items will be added here -->
                    </div>
                    <div class="border-t border-gray-300 mt-3 pt-3">
                        <div class="flex justify-between items-center">
                            <span class="font-bold text-gray-900">Total a Pagar:</span>
                            <span id="checkout-total" class="text-xl font-black text-green-600">0,00 Kz</span>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="flex gap-3">
                    <button onclick="backToCart()" class="flex-1 px-6 py-3 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 font-medium transition">
                        <i class="fas fa-arrow-left mr-2"></i> Voltar
                    </button>
                    <button onclick="confirmPayment()" class="flex-1 px-6 py-3 bg-gradient-to-r from-green-600 to-green-700 text-white rounded-lg hover:from-green-700 hover:to-green-800 font-bold shadow-lg transform hover:scale-105 transition">
                        <i class="fas fa-check mr-2"></i> Confirmar Pagamento
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
