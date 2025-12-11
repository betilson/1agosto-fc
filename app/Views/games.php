<!-- Hero Section -->
<section class="relative bg-gray-900 text-white overflow-hidden">
    <!-- Background Image with Overlay -->
    <div class="absolute inset-0 z-0">
        <img src="<?= img('jogos.webp') ?>" alt="Background" class="w-full h-full object-cover opacity-40" loading="eager" decoding="async">
        <div class="absolute inset-0 bg-gradient-to-r from-black via-transparent to-black opacity-80"></div>
        <div class="absolute inset-0 bg-gradient-to-t from-black via-transparent to-transparent opacity-90"></div>
    </div>

    <div class="container mx-auto px-4 md:px-6 relative z-10 py-16 md:py-24">
        <div class="max-w-4xl mx-auto text-center">
            <span
                class="inline-block bg-yellow-600 text-black text-xs font-bold px-3 py-1 uppercase tracking-wider mb-4 rounded-sm">Calendário</span>
            <h1 class="text-4xl md:text-5xl lg:text-6xl font-black italic leading-tight mb-4">
                JOGOS E RESULTADOS
            </h1>
            <p class="text-lg text-gray-300 mb-8">
                Acompanhe todos os jogos do 1º de Agosto em todas as competições
            </p>
        </div>
    </div>
</section>

<!-- Games Section -->
<section class="py-16 bg-gray-50">
    <div class="container mx-auto px-4 md:px-6">
        <!-- Tabs -->
        <div class="flex justify-center mb-12 border-b border-gray-200">
            <button class="px-6 py-3 font-bold text-red-600 border-b-2 border-red-600">Próximos Jogos</button>
            <a href="<?= url('results') ?>" class="px-6 py-3 font-bold text-gray-600 hover:text-red-600 transition">Resultados</a>
        </div>

        <!-- Próximos Jogos -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-12">
            
            <?php if (empty($games)): ?>
                <div class="col-span-1 md:col-span-3 text-center py-12">
                    <div class="inline-block p-4 rounded-full bg-gray-100 mb-4 text-gray-400">
                        <i class="fas fa-calendar-times text-4xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-2">Nenhum jogo agendado</h3>
                    <p class="text-gray-500">Fique atento, o calendário será atualizado em breve.</p>
                </div>
            <?php else: ?>
                <?php foreach ($games as $game): ?>
                <div class="bg-white border border-gray-200 rounded-2xl overflow-hidden shadow-sm hover:shadow-lg transition-all duration-300 hover:-translate-y-2">
                    <div class="bg-gradient-to-r from-gray-800 to-gray-900 p-4 text-white">
                        <div class="flex justify-between items-center">
                            <span class="text-xs font-bold uppercase tracking-wider flex items-center gap-2">
                                <i class="fas fa-trophy text-yellow-500"></i> <?= htmlspecialchars($game['sport_category']) ?>
                            </span>
                            <!-- <span class="bg-red-600 text-white text-xs font-bold px-3 py-1 rounded-full">Jornada 15</span> -->
                        </div>
                    </div>
                    <div class="p-6">
                        <div class="flex justify-between items-center mb-6">
                            <!-- Home Team -->
                            <div class="text-center flex-1">
                                <img src="<?= img('logo.png') ?>" alt="1º de Agosto"
                                    class="h-16 w-16 mx-auto mb-2 object-contain">
                                <span class="block text-sm font-bold">1º de Agosto</span>
                            </div>

                            <!-- VS -->
                            <div class="text-center px-4">
                                <span class="text-2xl font-black text-red-600 italic">VS</span>
                            </div>

                            <!-- Away Team -->
                            <div class="text-center flex-1">
                                <?php if (!empty($game['image_url']) && $game['image_url'] != 'default_game.jpg'): ?>
                                    <div class="h-16 w-16 mx-auto mb-2 rounded-full overflow-hidden flex items-center justify-center bg-white">
                                        <img src="<?= url('public/assets/img/' . $game['image_url']) ?>" alt="Oponente"
                                            class="h-full w-full object-contain">
                                    </div>
                                <?php else: ?>
                                    <div class="h-16 w-16 mx-auto mb-2 rounded-full bg-gray-100 flex items-center justify-center text-gray-400 font-bold text-xl ring-2 ring-gray-600">
                                        <?= substr($game['opponent'], 0, 1) ?>
                                    </div>
                                <?php endif; ?>
                                <span class="block text-sm font-bold"><?= htmlspecialchars($game['opponent']) ?></span>
                            </div>
                        </div>

                        <div class="text-center border-t border-gray-100 pt-4 mb-4">
                            <p class="text-sm text-gray-600 mb-2"><i class="far fa-calendar-alt mr-2 text-red-600"></i><?= date('d/m/Y', strtotime($game['date_time'])) ?></p>
                            <p class="text-sm text-gray-600 mb-2"><i class="far fa-clock mr-2 text-red-600"></i><?= date('H:i', strtotime($game['date_time'])) ?></p>
                            <p class="text-xs text-gray-500"><i class="fas fa-map-marker-alt mr-1 text-red-600"></i><?= htmlspecialchars($game['location']) ?></p>
                        </div>

                        <!-- Ticket Status Badge -->
                        <div class="mb-4 text-center">
                            <span class="inline-flex items-center gap-2 bg-green-100 text-green-700 text-xs font-bold px-3 py-1.5 rounded-full">
                                <i class="fas fa-check-circle"></i> Bilhetes Disponíveis
                            </span>
                        </div>

                        <!-- Buy Tickets Button -->
                        <button onclick="openTicketModal('1º de Agosto vs <?= htmlspecialchars($game['opponent']) ?>', '<?= date('d/m/Y', strtotime($game['date_time'])) ?>', '<?= date('H:i', strtotime($game['date_time'])) ?>')" 
                                class="w-full bg-gradient-to-r from-red-600 to-red-700 hover:from-red-700 hover:to-red-800 text-white font-bold py-3 px-6 rounded-xl shadow-lg hover:shadow-xl transition-all transform hover:scale-105">
                            <i class="fas fa-ticket-alt mr-2"></i> Comprar Bilhetes
                        </button>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <!-- CTA -->
        <div class="text-center">
            <a href="<?= url('calendar') ?>"
                class="inline-flex items-center gap-3 bg-gradient-to-r from-gray-800 to-gray-900 hover:from-gray-900 hover:to-black text-white font-bold py-4 px-10 rounded-full shadow-xl hover:shadow-2xl transition-all hover:scale-105">
                <i class="far fa-calendar-alt"></i>
                Ver Calendário Completo
            </a>
        </div>
    </div>
</section>

<!-- Ticket Purchase Modal -->
<div id="ticketModal" class="fixed inset-0 bg-black bg-opacity-50 backdrop-blur-sm z-50 hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl shadow-2xl max-w-2xl w-full max-h-[90vh] overflow-y-auto transform transition-all">
        <!-- Modal Header -->
        <div class="bg-gradient-to-r from-red-600 to-red-700 text-white p-6 rounded-t-3xl">
            <div class="flex justify-between items-start">
                <div>
                    <h2 class="text-2xl font-black mb-2" id="modalGameTitle">Comprar Bilhetes</h2>
                    <p class="text-red-100 text-sm" id="modalGameInfo"></p>
                </div>
                <button onclick="closeTicketModal()" class="text-white hover:text-red-200 transition">
                    <i class="fas fa-times text-2xl"></i>
                </button>
            </div>
        </div>

        <!-- Modal Body -->
        <div class="p-6">
            <!-- Sector Selection -->
            <div class="mb-6">
                <label class="block text-sm font-bold text-gray-900 mb-3 uppercase tracking-wider">
                    <i class="fas fa-chair mr-2 text-red-600"></i> Escolha o Setor
                </label>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <!-- Geral -->
                    <div class="sector-option border-2 border-gray-300 rounded-xl p-4 cursor-pointer hover:border-red-600 transition" onclick="selectSector('geral', 2000)">
                        <div class="text-center">
                            <i class="fas fa-users text-3xl text-gray-600 mb-2"></i>
                            <h4 class="font-bold text-gray-900 mb-1">Geral</h4>
                            <p class="text-2xl font-black text-red-600">2.000 Kz</p>
                            <p class="text-xs text-gray-500 mt-1">Por pessoa</p>
                        </div>
                    </div>

                    <!-- Arquibancada -->
                    <div class="sector-option border-2 border-gray-300 rounded-xl p-4 cursor-pointer hover:border-red-600 transition" onclick="selectSector('arquibancada', 5000)">
                        <div class="text-center">
                            <i class="fas fa-couch text-3xl text-gray-600 mb-2"></i>
                            <h4 class="font-bold text-gray-900 mb-1">Arquibancada</h4>
                            <p class="text-2xl font-black text-red-600">5.000 Kz</p>
                            <p class="text-xs text-gray-500 mt-1">Por pessoa</p>
                        </div>
                    </div>

                    <!-- Camarote -->
                    <div class="sector-option border-2 border-gray-300 rounded-xl p-4 cursor-pointer hover:border-red-600 transition" onclick="selectSector('camarote', 15000)">
                        <div class="text-center">
                            <i class="fas fa-crown text-3xl text-yellow-500 mb-2"></i>
                            <h4 class="font-bold text-gray-900 mb-1">Camarote VIP</h4>
                            <p class="text-2xl font-black text-red-600">15.000 Kz</p>
                            <p class="text-xs text-gray-500 mt-1">Por pessoa</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quantity Selection -->
            <div class="mb-6">
                <label class="block text-sm font-bold text-gray-900 mb-3 uppercase tracking-wider">
                    <i class="fas fa-ticket-alt mr-2 text-red-600"></i> Quantidade de Bilhetes
                </label>
                <div class="flex items-center gap-4">
                    <button onclick="decreaseQuantity()" class="w-12 h-12 bg-gray-100 hover:bg-gray-200 rounded-lg font-bold text-gray-900 transition">
                        <i class="fas fa-minus"></i>
                    </button>
                    <input type="number" id="ticketQuantity" value="1" min="1" max="10" 
                           class="w-24 h-12 text-center border-2 border-gray-300 rounded-lg font-bold text-gray-900 focus:border-red-600 focus:outline-none">
                    <button onclick="increaseQuantity()" class="w-12 h-12 bg-gray-100 hover:bg-gray-200 rounded-lg font-bold text-gray-900 transition">
                        <i class="fas fa-plus"></i>
                    </button>
                </div>
            </div>

            <!-- Order Summary -->
            <div class="bg-gray-50 rounded-xl p-6 mb-6">
                <h3 class="font-bold text-gray-900 mb-4 flex items-center">
                    <i class="fas fa-receipt text-red-600 mr-2"></i>
                    Resumo do Pedido
                </h3>
                <div class="space-y-2 mb-4">
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-600">Setor:</span>
                        <span class="font-bold text-gray-900" id="summarySection">-</span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-600">Quantidade:</span>
                        <span class="font-bold text-gray-900" id="summaryQuantity">1</span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-600">Preço Unitário:</span>
                        <span class="font-bold text-gray-900" id="summaryUnitPrice">-</span>
                    </div>
                </div>
                <div class="border-t border-gray-200 pt-4">
                    <div class="flex justify-between items-center">
                        <span class="text-lg font-bold text-gray-900">Total:</span>
                        <span class="text-3xl font-black text-red-600" id="summaryTotal">0 Kz</span>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex gap-4">
                <button onclick="closeTicketModal()" class="flex-1 bg-gray-200 hover:bg-gray-300 text-gray-900 font-bold py-4 px-6 rounded-xl transition">
                    Cancelar
                </button>
                <button onclick="confirmPurchase()" class="flex-1 bg-gradient-to-r from-red-600 to-red-700 hover:from-red-700 hover:to-red-800 text-white font-bold py-4 px-6 rounded-xl shadow-lg hover:shadow-xl transition transform hover:scale-105">
                    <i class="fas fa-check-circle mr-2"></i> Confirmar Compra
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    let selectedSector = null;
    let sectorPrice = 0;

    function openTicketModal(gameTitle, date, time) {
        document.getElementById('modalGameTitle').textContent = gameTitle;
        document.getElementById('modalGameInfo').textContent = `${date} às ${time}`;
        document.getElementById('ticketModal').classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    }

    function closeTicketModal() {
        document.getElementById('ticketModal').classList.add('hidden');
        document.body.style.overflow = 'auto';
        // Reset selections
        selectedSector = null;
        sectorPrice = 0;
        document.getElementById('ticketQuantity').value = 1;
        document.querySelectorAll('.sector-option').forEach(el => {
            el.classList.remove('border-red-600', 'bg-red-50');
            el.classList.add('border-gray-300');
        });
        updateSummary();
    }

    function selectSector(sector, price) {
        selectedSector = sector;
        sectorPrice = price;
        
        // Update UI
        document.querySelectorAll('.sector-option').forEach(el => {
            el.classList.remove('border-red-600', 'bg-red-50');
            el.classList.add('border-gray-300');
        });
        event.currentTarget.classList.remove('border-gray-300');
        event.currentTarget.classList.add('border-red-600', 'bg-red-50');
        
        updateSummary();
    }

    function increaseQuantity() {
        const input = document.getElementById('ticketQuantity');
        if (parseInt(input.value) < 10) {
            input.value = parseInt(input.value) + 1;
            updateSummary();
        }
    }

    function decreaseQuantity() {
        const input = document.getElementById('ticketQuantity');
        if (parseInt(input.value) > 1) {
            input.value = parseInt(input.value) - 1;
            updateSummary();
        }
    }

    function updateSummary() {
        const quantity = parseInt(document.getElementById('ticketQuantity').value);
        const total = sectorPrice * quantity;
        
        document.getElementById('summarySection').textContent = selectedSector ? selectedSector.charAt(0).toUpperCase() + selectedSector.slice(1) : '-';
        document.getElementById('summaryQuantity').textContent = quantity;
        document.getElementById('summaryUnitPrice').textContent = sectorPrice > 0 ? `${sectorPrice.toLocaleString()} Kz` : '-';
        document.getElementById('summaryTotal').textContent = total > 0 ? `${total.toLocaleString()} Kz` : '0 Kz';
    }

    function confirmPurchase() {
        if (!selectedSector) {
            alert('Por favor, selecione um setor!');
            return;
        }
        
        const quantity = parseInt(document.getElementById('ticketQuantity').value);
        const total = sectorPrice * quantity;
        
        // Show success notification
        showNotification(`Compra confirmada! ${quantity} bilhete(s) - Total: ${total.toLocaleString()} Kz`);
        closeTicketModal();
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
                    <div class="text-green-100 text-sm">Obrigado pela sua compra!</div>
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

    // Update summary when quantity changes
    document.getElementById('ticketQuantity').addEventListener('input', updateSummary);
</script>