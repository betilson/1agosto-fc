// Shopping Cart System for Member Dashboard
let cart = [];

// Add item to cart
function addToCart(month, amount) {
    const item = {
        id: Date.now(),
        month: month,
        amount: parseFloat(amount)
    };
    
    // Check if item already in cart
    const exists = cart.find(i => i.month === month);
    if (exists) {
        alert('Este mês já está no carrinho!');
        return;
    }
    
    cart.push(item);
    updateCartDisplay();
    openPaymentModal();
}

// Remove item from cart
function removeFromCart(itemId) {
    cart = cart.filter(item => item.id !== itemId);
    updateCartDisplay();
    
    if (cart.length === 0) {
        closePaymentModal();
    }
}

// Update cart display
function updateCartDisplay() {
    const cartItems = document.getElementById('cart-items');
    const cartSubtotal = document.getElementById('cart-subtotal');
    const cartTotal = document.getElementById('cart-total');
    
    if (cart.length === 0) {
        cartItems.innerHTML = `
            <div class="text-center py-8 text-gray-500">
                <i class="fas fa-shopping-cart text-4xl mb-3 opacity-30"></i>
                <p>Carrinho vazio</p>
            </div>
        `;
        cartSubtotal.textContent = '0,00 Kz';
        cartTotal.textContent = '0,00 Kz';
        return;
    }
    
    let total = 0;
    cartItems.innerHTML = '';
    
    cart.forEach(item => {
        total += item.amount;
        cartItems.innerHTML += `
            <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg border border-gray-200">
                <div class="flex-1">
                    <p class="font-bold text-gray-900">${item.month}</p>
                    <p class="text-sm text-gray-600">${formatCurrency(item.amount)}</p>
                </div>
                <button onclick="removeFromCart(${item.id})" class="text-red-600 hover:text-red-800 p-2">
                    <i class="fas fa-trash"></i>
                </button>
            </div>
        `;
    });
    
    cartSubtotal.textContent = formatCurrency(total);
    cartTotal.textContent = formatCurrency(total);
}

// Proceed to checkout
function proceedToCheckout() {
    if (cart.length === 0) {
        alert('Carrinho vazio!');
        return;
    }
    
    // Update checkout summary
    const checkoutSummary = document.getElementById('checkout-summary');
    const checkoutTotal = document.getElementById('checkout-total');
    
    let total = 0;
    checkoutSummary.innerHTML = '';
    
    cart.forEach(item => {
        total += item.amount;
        checkoutSummary.innerHTML += `
            <div class="flex justify-between text-gray-700">
                <span>${item.month}</span>
                <span class="font-semibold">${formatCurrency(item.amount)}</span>
            </div>
        `;
    });
    
    checkoutTotal.textContent = formatCurrency(total);
    
    // Switch views
    document.getElementById('cart-view').classList.add('hidden');
    document.getElementById('checkout-view').classList.remove('hidden');
    document.getElementById('cart-title').textContent = 'Finalizar Pagamento';
}

// Back to cart
function backToCart() {
    document.getElementById('checkout-view').classList.add('hidden');
    document.getElementById('cart-view').classList.remove('hidden');
    document.getElementById('cart-title').textContent = 'Carrinho de Compras';
}

// Confirm payment
function confirmPayment() {
    const paymentMethod = document.querySelector('input[name="payment_method"]:checked');
    
    if (!paymentMethod) {
        alert('Por favor, selecione um método de pagamento!');
        return;
    }
    
    if (cart.length === 0) {
        alert('Carrinho vazio!');
        return;
    }
    
    // Prepare form data
    const formData = new FormData();
    formData.append('payment_method', paymentMethod.value);
    formData.append('items', JSON.stringify(cart));
    formData.append('total', cart.reduce((sum, item) => sum + item.amount, 0));
    
    // Submit payment
    fetch('<?= url("member/pay") ?>', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('Pagamento processado com sucesso!');
            cart = [];
            closePaymentModal();
            location.reload(); // Reload to update payment history
        } else {
            alert('Erro ao processar pagamento: ' + (data.message || 'Erro desconhecido'));
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Erro ao processar pagamento. Por favor, tente novamente.');
    });
}

// Pay specific month (called from pending payments)
function paySpecific(month, amount) {
    cart = []; // Clear cart
    addToCart(month, amount);
}

// Format currency
function formatCurrency(value) {
    return new Intl.NumberFormat('pt-AO', {
        style: 'decimal',
        minimumFractionDigits: 2,
        maximumFractionDigits: 2
    }).format(value) + ' Kz';
}

// Update payment method card selection visual
document.addEventListener('DOMContentLoaded', function() {
    const paymentMethods = document.querySelectorAll('input[name="payment_method"]');
    paymentMethods.forEach(radio => {
        radio.addEventListener('change', function() {
            document.querySelectorAll('.payment-method-card').forEach(card => {
                card.classList.remove('border-green-500', 'bg-green-50');
                card.classList.add('border-gray-200');
            });
            if (this.checked) {
                this.closest('.payment-method-card').classList.remove('border-gray-200');
                this.closest('.payment-method-card').classList.add('border-green-500', 'bg-green-50');
            }
        });
    });
    
    // Trigger initial selection
    const checkedMethod = document.querySelector('input[name="payment_method"]:checked');
    if (checkedMethod) {
        checkedMethod.dispatchEvent(new Event('change'));
    }
});
