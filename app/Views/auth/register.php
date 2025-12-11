<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registo - 1º de Agosto</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>

<body class="bg-gray-50">
    <div class="min-h-screen flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-2xl w-full space-y-8 bg-white p-10 rounded-xl shadow-lg">
            <div class="text-center">
                <img class="mx-auto h-20 w-auto" src="<?= img('logo.png') ?>" alt="1º de Agosto">
                <h2 class="mt-6 text-center text-3xl font-extrabold text-gray-900">
                    Torne-se Sócio
                </h2>
                <p class="mt-2 text-center text-sm text-gray-600">
                    Faça parte da família D'Agosto
                </p>
            </div>

            <?php if (isset($error)): ?>
            <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg text-sm">
                <i class="fas fa-exclamation-circle mr-2"></i>
                <?= htmlspecialchars($error) ?>
            </div>
            <?php endif; ?>

            <form class="mt-8 space-y-6" action="<?= url('register') ?>" method="POST">
                <div class="rounded-md shadow-sm -space-y-px">

                    <!-- Dados Pessoais -->
                    <div class="mb-6">
                        <h3 class="text-lg font-medium leading-6 text-gray-900 mb-4 border-b pb-2">Dados Pessoais</h3>
                        <div class="grid grid-cols-1 gap-y-6 gap-x-4 sm:grid-cols-6">
                            <div class="sm:col-span-6">
                                <label for="name" class="block text-sm font-medium text-gray-700">Nome Completo</label>
                                <div class="mt-1 relative rounded-md shadow-sm">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <i class="fas fa-user text-gray-400"></i>
                                    </div>
                                    <input type="text" name="name" id="name" required
                                        class="focus:ring-red-500 focus:border-red-500 block w-full pl-10 sm:text-sm border-gray-300 rounded-md py-3 border"
                                        placeholder="Seu nome completo">
                                </div>
                            </div>

                            <div class="sm:col-span-3">
                                <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                                <div class="mt-1 relative rounded-md shadow-sm">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <i class="fas fa-envelope text-gray-400"></i>
                                    </div>
                                    <input type="email" name="email" id="email" required
                                        class="focus:ring-red-500 focus:border-red-500 block w-full pl-10 sm:text-sm border-gray-300 rounded-md py-3 border"
                                        placeholder="seu.email@exemplo.com">
                                </div>
                            </div>

                            <div class="sm:col-span-3">
                                <label for="phone" class="block text-sm font-medium text-gray-700">Telefone</label>
                                <div class="mt-1 relative rounded-md shadow-sm">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <span class="text-gray-500 sm:text-sm">+244</span>
                                    </div>
                                    <input type="tel" name="phone" id="phone" required
                                        class="focus:ring-red-500 focus:border-red-500 block w-full pl-16 sm:text-sm border-gray-300 rounded-md py-3 border"
                                        placeholder="900 000 000">
                                </div>
                            </div>

                            <div class="sm:col-span-3">
                                <label for="password" class="block text-sm font-medium text-gray-700">Senha</label>
                                <div class="mt-1 relative rounded-md shadow-sm">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <i class="fas fa-lock text-gray-400"></i>
                                    </div>
                                    <input type="password" name="password" id="password" required
                                        class="focus:ring-red-500 focus:border-red-500 block w-full pl-10 sm:text-sm border-gray-300 rounded-md py-3 border"
                                        placeholder="********">
                                </div>
                            </div>

                            <div class="sm:col-span-3">
                                <label for="confirm_password" class="block text-sm font-medium text-gray-700">Confirmar
                                    Senha</label>
                                <div class="mt-1 relative rounded-md shadow-sm">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <i class="fas fa-lock text-gray-400"></i>
                                    </div>
                                    <input type="password" name="confirm_password" id="confirm_password" required
                                        class="focus:ring-red-500 focus:border-red-500 block w-full pl-10 sm:text-sm border-gray-300 rounded-md py-3 border"
                                        placeholder="********">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Dados de Sócio -->
                    <div class="mb-6">
                        <h3 class="text-lg font-medium leading-6 text-gray-900 mb-4 border-b pb-2">Dados de Sócio</h3>
                        <div class="grid grid-cols-1 gap-y-6 gap-x-4 sm:grid-cols-6">
                            <div class="sm:col-span-3">
                                <label for="category" class="block text-sm font-medium text-gray-700">Categoria de
                                    Sócio</label>
                                <select id="category" name="category" onchange="togglePublicFields()"
                                    class="mt-1 block w-full py-3 px-3 border border-gray-300 bg-white rounded-md shadow-sm focus:outline-none focus:ring-red-500 focus:border-red-500 sm:text-sm">
                                    <option value="">Selecione...</option>
                                    <option value="Oficiais Generais">Oficiais Generais</option>
                                    <option value="Oficiais Superiores">Oficiais Superiores</option>
                                    <option value="Oficiais Capitães">Oficiais Capitães</option>
                                    <option value="Oficiais Subalternos">Oficiais Subalternos</option>
                                    <option value="Sargento">Sargento</option>
                                    <option value="Civil">Civil</option>
                                </select>
                            </div>

                            <!-- Civil Field -->
                            <div id="civilFields" class="sm:col-span-3 hidden">
                                <label for="bi" class="block text-sm font-medium text-gray-700">Bilhete de Identidade (BI)</label>
                                <div class="mt-1 relative rounded-md shadow-sm">
                                    <input type="text" name="bi" id="biInput"
                                        class="focus:ring-red-500 focus:border-red-500 block w-full sm:text-sm border-gray-300 rounded-md py-3 border px-3"
                                        placeholder="Número do BI">
                                </div>
                            </div>

                            <!-- Military Fields -->
                            <div id="militaryFieldsWrapper" class="contents hidden">
                                <div class="sm:col-span-3">
                                    <label for="nip" class="block text-sm font-medium text-gray-700">NIP</label>
                                    <div class="mt-1 relative rounded-md shadow-sm">
                                        <input type="text" name="nip" id="nipInput"
                                            class="focus:ring-red-500 focus:border-red-500 block w-full sm:text-sm border-gray-300 rounded-md py-3 border px-3"
                                            placeholder="NIP">
                                    </div>
                                </div>
                                <div class="sm:col-span-3">
                                    <label for="military_rank" class="block text-sm font-medium text-gray-700">Patente</label>
                                    <div class="mt-1 relative rounded-md shadow-sm">
                                        <select name="military_rank" id="rankInput"
                                            class="focus:ring-red-500 focus:border-red-500 block w-full sm:text-sm border-gray-300 rounded-md py-3 border px-3 bg-white">
                                            <option value="">Selecione a Patente</option>
                                            <optgroup label="Oficiais Generais">
                                                <option value="General de Exército">General de Exército</option>
                                                <option value="General">General</option>
                                                <option value="General de Aviação">General de Aviação</option>
                                                <option value="Almirante da Armada">Almirante da Armada</option>
                                                <option value="Tenente-General">Tenente-General</option>
                                                <option value="Vice-Almirante">Vice-Almirante</option>
                                                <option value="Brigadeiro">Brigadeiro</option>
                                                <option value="Contra-Almirante">Contra-Almirante</option>
                                            </optgroup>
                                            <optgroup label="Oficiais Superiores">
                                                <option value="Coronel">Coronel</option>
                                                <option value="Capitão de Mar e Guerra">Capitão de Mar e Guerra</option>
                                                <option value="Tenente-Coronel">Tenente-Coronel</option>
                                                <option value="Capitão de Fragata">Capitão de Fragata</option>
                                                <option value="Major">Major</option>
                                                <option value="Capitão de Corveta">Capitão de Corveta</option>
                                            </optgroup>
                                            <optgroup label="Oficiais Capitães">
                                                <option value="Capitão">Capitão</option>
                                                <option value="Tenente de Navio">Tenente de Navio</option>
                                            </optgroup>
                                            <optgroup label="Oficiais Subalternos">
                                                <option value="Tenente">Tenente</option>
                                                <option value="Tenente de Fragata">Tenente de Fragata</option>
                                                <option value="Subtenente">Subtenente</option>
                                                <option value="Tenente de Corveta">Tenente de Corveta</option>
                                                <option value="Aspirante">Aspirante</option>
                                                <option value="Guarda-Marinha">Guarda-Marinha</option>
                                            </optgroup>
                                            <optgroup label="Sargentos">
                                                <option value="Sargento-Maior">Sargento-Maior</option>
                                                <option value="Sargento-Chefe">Sargento-Chefe</option>
                                                <option value="Sargento-Ajudante">Sargento-Ajudante</option>
                                                <option value="Primeiro-Sargento">Primeiro-Sargento</option>
                                                <option value="Segundo-Sargento">Segundo-Sargento</option>
                                                <option value="Sub-Sargento">Sub-Sargento</option>
                                                <option value="Furriel">Furriel</option>
                                                <option value="Segundo-Furriel">Segundo-Furriel</option>
                                            </optgroup>
                                            <optgroup label="Praças">
                                                <option value="Cabo">Cabo</option>
                                                <option value="Soldado">Soldado</option>
                                                <option value="Grumete">Grumete</option>
                                            </optgroup>
                                        </select>
                                    </div>
                                </div>
                                <div class="sm:col-span-3">
                                    <label for="unit" class="block text-sm font-medium text-gray-700">Unidade</label>
                                    <div class="mt-1 relative rounded-md shadow-sm">
                                        <select name="unit" id="unitInput"
                                            class="focus:ring-red-500 focus:border-red-500 block w-full sm:text-sm border-gray-300 rounded-md py-3 border px-3 bg-white">
                                            <option value="">Selecione a Unidade</option>
                                            <option value="Estado Maior General">Estado Maior General (EMG)</option>
                                            <option value="Exército">Exército (Comando)</option>
                                            <option value="Força Aérea Nacional">Força Aérea Nacional (FAN)</option>
                                            <option value="Marinha de Guerra Angolana">Marinha de Guerra Angolana (MGA)</option>
                                            <option value="Casa Militar do PR">Casa Militar do Presidente da República</option>
                                            <option value="UGP">Unidade da Guarda Presidencial (UGP)</option>
                                            <option value="USS">Unidade de Segurança de Estado (USS)</option>
                                            <option value="RM Luanda">Região Militar Luanda</option>
                                            <option value="RM Norte">Região Militar Norte</option>
                                            <option value="RM Centro">Região Militar Centro</option>
                                            <option value="RM Sul">Região Militar Sul</option>
                                            <option value="RM Leste">Região Militar Leste</option>
                                            <option value="RM Cabinda">Região Militar Cabinda</option>
                                            <option value="ISTM">Instituto Superior Técnico Militar (ISTM)</option>
                                            <option value="ESG">Escola Superior de Guerra (ESG)</option>
                                            <option value="AMEX">Academia Militar do Exército (AMEX)</option>
                                            <option value="Comando da Policia Militar">Comando da Polícia Militar</option>
                                            <option value="Outra">Outra</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="sm:col-span-3">
                                <label for="card_type" class="block text-sm font-medium text-gray-700">Tipo de Cartão</label>
                                <select id="card_type" name="card_type"
                                    class="mt-1 block w-full py-3 px-3 border border-gray-300 bg-white rounded-md shadow-sm focus:outline-none focus:ring-red-500 focus:border-red-500 sm:text-sm">
                                    <option value="Ouro">Ouro</option>
                                    <option value="Prata">Prata</option>
                                    <option value="Bronze">Bronze</option>
                                    <option value="Vermelho">Vermelho</option>
                                    <option value="VIP">VIP</option>
                                </select>
                            </div>

                            <div class="sm:col-span-3">
                                <label for="province" class="block text-sm font-medium text-gray-700">Província</label>
                                <select id="province" name="province"
                                    class="mt-1 block w-full py-3 px-3 border border-gray-300 bg-white rounded-md shadow-sm focus:outline-none focus:ring-red-500 focus:border-red-500 sm:text-sm">
                                    <option value="">Selecione a Província</option>
                                </select>
                            </div>

                            <div class="sm:col-span-3">
                                <label for="municipality"
                                    class="block text-sm font-medium text-gray-700">Município</label>
                                <select id="municipality" name="municipality" disabled
                                    class="mt-1 block w-full py-3 px-3 border border-gray-300 bg-white rounded-md shadow-sm focus:outline-none focus:ring-red-500 focus:border-red-500 sm:text-sm">
                                    <option value="">Selecione a Província Primeiro</option>
                                </select>
                            </div>

                            <div class="sm:col-span-6">
                                <label for="address" class="block text-sm font-medium text-gray-700">Endereço
                                    Completo</label>
                                <div class="mt-1">
                                    <textarea id="address" name="address" rows="3"
                                        class="shadow-sm focus:ring-red-500 focus:border-red-500 block w-full sm:text-sm border border-gray-300 rounded-md p-3"
                                        placeholder="Rua, Bairro, Nº da Casa"></textarea>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

                <div>
                    <button type="submit"
                        class="group relative w-full flex justify-center py-3 px-4 border border-transparent text-sm font-bold rounded-md text-white bg-red-600 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 transition duration-150 ease-in-out uppercase tracking-wider shadow-md hover:shadow-lg">
                        <span class="absolute left-0 inset-y-0 flex items-center pl-3">
                            <i class="fas fa-check text-red-400 group-hover:text-red-300"></i>
                        </span>
                        Confirmar Registo
                    </button>
                </div>

                <div class="text-center mt-4">
                    <p class="text-sm text-gray-600">
                        Já tem uma conta?
                        <a href="<?= url('login') ?>" class="font-medium text-red-600 hover:text-red-500 transition">
                            Fazer Login
                        </a>
                    </p>
                    <div class="mt-4">
                        <a href="<?= url('/') ?>"
                            class="text-xs text-gray-500 hover:text-gray-700 transition flex items-center justify-center gap-2">
                            <i class="fas fa-arrow-left"></i> Voltar ao site
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <script>
        const angolaData = {
            "Bengo": ["Ambriz", "Bula Atumba", "Dande", "Dembos", "Nambuangongo", "Pango Aluquém"],
            "Benguela": ["Baía Farta", "Balombo", "Benguela", "Bocoio", "Caimbambo", "Catumbela", "Chongoroi", "Cubal", "Ganda", "Lobito"],
            "Bié": ["Andulo", "Camacupa", "Catabola", "Chinguar", "Chitembo", "Cuemba", "Cunhinga", "Cuito", "Nharea"],
            "Cabinda": ["Belize", "Buco-Zau", "Cabinda", "Cacongo"],
            "Cuando Cubango": ["Calai", "Cuangar", "Cuchi", "Cuito Cuanavale", "Dirico", "Mavinga", "Menongue", "Nancova", "Rivungo"],
            "Cuanza Norte": ["Ambaca", "Banga", "Bolongongo", "Cambambe", "Cazengo", "Golungo Alto", "Gonguembo", "Lucala", "Quiculungo", "Samba Caju"],
            "Cuanza Sul": ["Amboim", "Cassongue", "Cela", "Conda", "Ebo", "Libolo", "Mussende", "Porto Amboim", "Quibala", "Quilenda", "Seles", "Sumbe"],
            "Cunene": ["Cahama", "Cuanhama", "Curoca", "Cuvelai", "Namacunde", "Ombadja"],
            "Huambo": ["Bailundo", "Caála", "Catchiungo", "Chinjenje", "Ecunha", "Huambo", "Londuimbali", "Longonjo", "Mungo", "Tchicala-Tcholohanga", "Tchindjenje", "Ucuma"],
            "Huíla": ["Caconda", "Cacula", "Caluquembe", "Chiange", "Chibia", "Chicomba", "Chipindo", "Cuvango", "Humpata", "Jamba", "Lubango", "Matala", "Quilengues", "Quipungo"],
            "Luanda": ["Belas", "Cacuaco", "Cazenga", "Ícolo e Bengo", "Luanda", "Quiçama", "Talatona", "Viana", "Kilamba Kiaxi"],
            "Lunda Norte": ["Cambulo", "Capenda-Camulemba", "Caungula", "Chitato", "Cuango", "Cuilo", "Lóvua", "Lubalo", "Lucapa", "Xá-Muteba"],
            "Lunda Sul": ["Cacolo", "Dala", "Muconda", "Saurimo"],
            "Malanje": ["Cacuso", "Calandula", "Cambundi-Catembo", "Cangandala", "Caombo", "Cuaba Nzogo", "Cunda-Dia-Baze", "Luquembo", "Malanje", "Marimba", "Massango", "Mucari", "Quela", "Quirima"],
            "Moxico": ["Alto Zambeze", "Bundas", "Camanongue", "Léua", "Luacano", "Luau", "Luchazes", "Lumeje", "Moxico"],
            "Namibe": ["Bibala", "Camacuio", "Moçâmedes", "Tômbua", "Virei"],
            "Uíge": ["Alto Cauale", "Ambuíla", "Bembe", "Buengas", "Bungo", "Cangola", "Damba", "Macocola", "Milunga", "Mucaba", "Negage", "Puri", "Quimbele", "Quitexe", "Songo", "Uíge", "Zombo"],
            "Zaire": ["Cuimba", "M'Banza Kongo", "Noqui", "N'Zeto", "Soyo", "Tomboco"]
        };

        const provinceSelect = document.getElementById('province');
        const municipalitySelect = document.getElementById('municipality');

        // Populate Provinces
        for (const province in angolaData) {
            const option = document.createElement('option');
            option.value = province;
            option.textContent = province;
            provinceSelect.appendChild(option);
        }

        // Handle Change
        provinceSelect.addEventListener('change', function () {
            const selectedProvince = this.value;

            // Clear municipalities
            municipalitySelect.innerHTML = '<option value="">Selecione o Município</option>';

            if (selectedProvince && angolaData[selectedProvince]) {
                municipalitySelect.disabled = false;
                angolaData[selectedProvince].forEach(municipality => {
                    const option = document.createElement('option');
                    option.value = municipality;
                    option.textContent = municipality;
                    municipalitySelect.appendChild(option);
                });
            } else {
                municipalitySelect.disabled = true;
                municipalitySelect.innerHTML = '<option value="">Selecione a Província Primeiro</option>';
            }
        });

        function togglePublicFields() {
            const category = document.getElementById('category').value;
            const civilFields = document.getElementById('civilFields');
            const militaryFieldsWrapper = document.getElementById('militaryFieldsWrapper');
            const biInput = document.getElementById('biInput');
            const nipInput = document.getElementById('nipInput');
            const rankInput = document.getElementById('rankInput');
            const unitInput = document.getElementById('unitInput');

            // Reset visibility
            civilFields.classList.add('hidden');
            if (militaryFieldsWrapper) militaryFieldsWrapper.classList.add('hidden'); // Use classList for wrapper too if checking 'contents' vs 'hidden'

            // In Tailwind, 'hidden' overrides display. 'contents' makes it behave like children are direct children of grid.
            // But we can just toggle 'hidden'. Note: 'contents' + 'hidden' might behave weirdly depending on priority.
            // Better to remove 'contents' and add 'hidden', or just toggle 'hidden' if it overrides.
            // Let's safe bet: toggle hidden.
            militaryFieldsWrapper.classList.add('hidden');
            // Remove 'contents' when hidden to avoid layout issues? No, 'hidden' is display:none.

            if (category === 'Civil') {
                civilFields.classList.remove('hidden');
                biInput.setAttribute('required', 'required');
                nipInput.removeAttribute('required');
                rankInput.removeAttribute('required');
                unitInput.removeAttribute('required');
            } else if (category && category !== '') {
                // Military
                militaryFieldsWrapper.classList.remove('hidden');
                biInput.removeAttribute('required');
                nipInput.setAttribute('required', 'required');
                rankInput.setAttribute('required', 'required');
                unitInput.setAttribute('required', 'required');
            } else {
                // Nothing selected
                biInput.removeAttribute('required');
                nipInput.removeAttribute('required');
                rankInput.removeAttribute('required');
                unitInput.removeAttribute('required');
            }
        }
        
        // Run on load
        togglePublicFields();
        
    </script>
</body>

</html>