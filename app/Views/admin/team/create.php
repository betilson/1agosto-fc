<div class="container mx-auto pb-12">
    <!-- Header -->
    <div class="flex items-center justify-between mb-8">
        <div>
            <a href="<?= url('admin/team') ?>" class="text-gray-500 hover:text-red-600 transition mb-2 inline-block">
                <i class="fas fa-arrow-left mr-2"></i> Voltar ao Plantel
            </a>
            <h2 class="text-3xl font-black text-gray-900 tracking-tight">Novo Jogador</h2>
            <p class="text-gray-500 mt-1">Adicione um novo membro ao plantel</p>
        </div>
    </div>

    <!-- Form Card -->
    <div class="bg-white rounded-3xl shadow-xl border border-gray-100 overflow-hidden max-w-4xl mx-auto">
        <form action="<?= url('admin/team/store') ?>" method="POST" enctype="multipart/form-data" class="p-8 md:p-10">
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-10">
                <!-- Image Upload Section -->
                <div class="md:col-span-1">
                    <label class="block text-sm font-bold text-gray-700 mb-4">Foto do Jogador</label>
                    <div class="relative group">
                        <div class="w-full aspect-[3/4] bg-gray-50 rounded-2xl border-2 border-dashed border-gray-300 flex flex-col items-center justify-center overflow-hidden hover:border-red-400 hover:bg-red-50 transition-all cursor-pointer" onclick="document.getElementById('image').click()">
                            <img id="preview" src="#" alt="Preview" class="w-full h-full object-cover hidden">
                            <div id="placeholder" class="text-center p-6">
                                <div class="w-16 h-16 rounded-full bg-white border border-gray-200 flex items-center justify-center text-gray-400 mb-3 mx-auto shadow-sm">
                                    <i class="fas fa-camera text-2xl"></i>
                                </div>
                                <p class="text-sm font-bold text-gray-500">Clique para upload</p>
                                <p class="text-xs text-gray-400 mt-1">PNG, JPG até 5MB</p>
                            </div>
                        </div>
                        <input type="file" name="image" id="image" class="hidden" accept="image/*" onchange="previewImage(this)">
                    </div>
                </div>

                <!-- Form Fields -->
                <div class="md:col-span-2 space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="col-span-2">
                            <label class="block text-sm font-bold text-gray-700 mb-2">Nome Completo</label>
                            <input type="text" name="name" required 
                                class="w-full px-4 py-3 rounded-xl bg-gray-50 border-transparent focus:border-red-500 focus:bg-white focus:ring-0 transition-all font-medium"
                                placeholder="Ex: Mabululu">
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Posição</label>
                            <select name="position" required class="w-full px-4 py-3 rounded-xl bg-gray-50 border-transparent focus:border-red-500 focus:bg-white focus:ring-0 transition-all font-medium">
                                <option value="">Selecione...</option>
                                <option value="Guarda-Redes">Guarda-Redes</option>
                                <option value="Defesa">Defesa</option>
                                <option value="Médio">Médio</option>
                                <option value="Avançado">Avançado</option>
                                <option value="Equipa Técnica">Equipa Técnica</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Número da Camisola</label>
                            <input type="number" name="number" required 
                                class="w-full px-4 py-3 rounded-xl bg-gray-50 border-transparent focus:border-red-500 focus:bg-white focus:ring-0 transition-all font-medium"
                                placeholder="Ex: 10">
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Nacionalidade</label>
                            <input type="text" name="nationality" value="Angola"
                                class="w-full px-4 py-3 rounded-xl bg-gray-50 border-transparent focus:border-red-500 focus:bg-white focus:ring-0 transition-all font-medium">
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Data de Nascimento</label>
                            <input type="date" name="birth_date" 
                                class="w-full px-4 py-3 rounded-xl bg-gray-50 border-transparent focus:border-red-500 focus:bg-white focus:ring-0 transition-all font-medium">
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Altura (m)</label>
                            <input type="number" step="0.01" name="height" 
                                class="w-full px-4 py-3 rounded-xl bg-gray-50 border-transparent focus:border-red-500 focus:bg-white focus:ring-0 transition-all font-medium"
                                placeholder="Ex: 1.85">
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Peso (kg)</label>
                            <input type="number" step="0.1" name="weight" 
                                class="w-full px-4 py-3 rounded-xl bg-gray-50 border-transparent focus:border-red-500 focus:bg-white focus:ring-0 transition-all font-medium"
                                placeholder="Ex: 78.5">
                        </div>
                    </div>

                    <div class="pt-6 border-t border-gray-100 flex justify-end gap-4">
                        <a href="<?= url('admin/team') ?>" class="px-6 py-3 rounded-xl font-bold text-gray-500 hover:bg-gray-100 transition">
                            Cancelar
                        </a>
                        <button type="submit" class="px-8 py-3 bg-gradient-to-r from-red-600 to-red-700 text-white rounded-xl font-bold shadow-lg shadow-red-200 hover:shadow-red-300 hover:-translate-y-0.5 transition-all">
                            Salvar Jogador
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
function previewImage(input) {
    if (input.files && input.files[0]) {
        var reader = new FileReader();
        
        reader.onload = function(e) {
            document.getElementById('preview').src = e.target.result;
            document.getElementById('preview').classList.remove('hidden');
            document.getElementById('placeholder').classList.add('hidden');
        }
        
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
