<?php
// Reports page for admin
?>
<div class="page-header">
    <div>
        <h1 class="page-title">Relatórios</h1>
        <p class="page-subtitle">Exporte relatórios detalhados em PDF para análise e arquivo.</p>
    </div>
    <a href="<?= url('admin/dashboard') ?>" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i>
        <span>Voltar</span>
    </a>
</div>

<!-- Report Categories -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    
    <!-- Sócios Report -->
    <div class="admin-card group hover:shadow-xl transition-all duration-300">
        <div class="admin-card-body">
            <div class="flex items-center gap-4 mb-4">
                <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-blue-500 to-blue-600 flex items-center justify-center text-white shadow-lg">
                    <i class="fas fa-users text-2xl"></i>
                </div>
                <div>
                    <h3 class="text-lg font-bold text-gray-900">Sócios</h3>
                    <p class="text-sm text-gray-500">Lista completa de sócios</p>
                </div>
            </div>
            <p class="text-sm text-gray-600 mb-4">Relatório detalhado com informações de todos os sócios registados, incluindo dados pessoais e status.</p>
            <a href="<?= url('admin/reports/members') ?>" target="_blank" class="btn btn-primary w-full">
                <i class="fas fa-file-pdf"></i>
                Exportar PDF
            </a>
        </div>
    </div>

    <!-- Receitas Report -->
    <div class="admin-card group hover:shadow-xl transition-all duration-300">
        <div class="admin-card-body">
            <div class="flex items-center gap-4 mb-4">
                <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-green-500 to-green-600 flex items-center justify-center text-white shadow-lg">
                    <i class="fas fa-chart-line text-2xl"></i>
                </div>
                <div>
                    <h3 class="text-lg font-bold text-gray-900">Receitas Mensais</h3>
                    <p class="text-sm text-gray-500">Receitas e quotas pagas</p>
                </div>
            </div>
            <p class="text-sm text-gray-600 mb-4">Resumo financeiro mensal com todas as quotas pagas e receitas do clube.</p>
            <a href="<?= url('admin/reports/revenue') ?>" target="_blank" class="btn btn-primary w-full">
                <i class="fas fa-file-pdf"></i>
                Exportar PDF
            </a>
        </div>
    </div>

    <!-- Vendas Loja Report -->
    <div class="admin-card group hover:shadow-xl transition-all duration-300">
        <div class="admin-card-body">
            <div class="flex items-center gap-4 mb-4">
                <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-purple-500 to-purple-600 flex items-center justify-center text-white shadow-lg">
                    <i class="fas fa-shopping-bag text-2xl"></i>
                </div>
                <div>
                    <h3 class="text-lg font-bold text-gray-900">Vendas Loja</h3>
                    <p class="text-sm text-gray-500">Catálogo e stock</p>
                </div>
            </div>
            <p class="text-sm text-gray-600 mb-4">Relatório de produtos da loja, níveis de stock e categorias disponíveis.</p>
            <a href="<?= url('admin/reports/shop') ?>" target="_blank" class="btn btn-primary w-full">
                <i class="fas fa-file-pdf"></i>
                Exportar PDF
            </a>
        </div>
    </div>

    <!-- Jogos Report -->
    <div class="admin-card group hover:shadow-xl transition-all duration-300">
        <div class="admin-card-body">
            <div class="flex items-center gap-4 mb-4">
                <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-orange-500 to-orange-600 flex items-center justify-center text-white shadow-lg">
                    <i class="fas fa-futbol text-2xl"></i>
                </div>
                <div>
                    <h3 class="text-lg font-bold text-gray-900">Jogos</h3>
                    <p class="text-sm text-gray-500">Calendário e resultados</p>
                </div>
            </div>
            <p class="text-sm text-gray-600 mb-4">Calendário completo de jogos com resultados e próximas partidas.</p>
            <a href="<?= url('admin/reports/games') ?>" target="_blank" class="btn btn-primary w-full">
                <i class="fas fa-file-pdf"></i>
                Exportar PDF
            </a>
        </div>
    </div>

    <!-- Facturas Bancárias Report -->
    <div class="admin-card group hover:shadow-xl transition-all duration-300">
        <div class="admin-card-body">
            <div class="flex items-center gap-4 mb-4">
                <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-red-500 to-red-600 flex items-center justify-center text-white shadow-lg">
                    <i class="fas fa-file-invoice-dollar text-2xl"></i>
                </div>
                <div>
                    <h3 class="text-lg font-bold text-gray-900">Facturas Bancárias</h3>
                    <p class="text-sm text-gray-500">Cobranças enviadas</p>
                </div>
            </div>
            <p class="text-sm text-gray-600 mb-4">Relatório de facturas enviadas aos bancos para desconto em folha.</p>
            <a href="<?= url('admin/reports/bank-invoices') ?>" target="_blank" class="btn btn-primary w-full">
                <i class="fas fa-file-pdf"></i>
                Exportar PDF
            </a>
        </div>
    </div>

    <!-- Pagamentos Report -->
    <div class="admin-card group hover:shadow-xl transition-all duration-300">
        <div class="admin-card-body">
            <div class="flex items-center gap-4 mb-4">
                <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-teal-500 to-teal-600 flex items-center justify-center text-white shadow-lg">
                    <i class="fas fa-money-check-alt text-2xl"></i>
                </div>
                <div>
                    <h3 class="text-lg font-bold text-gray-900">Histórico de Pagamentos</h3>
                    <p class="text-sm text-gray-500">Pagamentos recebidos</p>
                </div>
            </div>
            <p class="text-sm text-gray-600 mb-4">Histórico completo de todos os pagamentos de quotas recebidos.</p>
            <a href="<?= url('admin/reports/payments') ?>" target="_blank" class="btn btn-primary w-full">
                <i class="fas fa-file-pdf"></i>
                Exportar PDF
            </a>
        </div>
    </div>

    <!-- Plantel Report -->
    <div class="admin-card group hover:shadow-xl transition-all duration-300">
        <div class="admin-card-body">
            <div class="flex items-center gap-4 mb-4">
                <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-indigo-500 to-indigo-600 flex items-center justify-center text-white shadow-lg">
                    <i class="fas fa-running text-2xl"></i>
                </div>
                <div>
                    <h3 class="text-lg font-bold text-gray-900">Plantel</h3>
                    <p class="text-sm text-gray-500">Jogadores do clube</p>
                </div>
            </div>
            <p class="text-sm text-gray-600 mb-4">Lista completa de jogadores da equipa principal com posições e números.</p>
            <a href="<?= url('admin/reports/players') ?>" target="_blank" class="btn btn-primary w-full">
                <i class="fas fa-file-pdf"></i>
                Exportar PDF
            </a>
        </div>
    </div>

    <!-- Administradores Report -->
    <div class="admin-card group hover:shadow-xl transition-all duration-300">
        <div class="admin-card-body">
            <div class="flex items-center gap-4 mb-4">
                <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-gray-600 to-gray-700 flex items-center justify-center text-white shadow-lg">
                    <i class="fas fa-user-shield text-2xl"></i>
                </div>
                <div>
                    <h3 class="text-lg font-bold text-gray-900">Administradores</h3>
                    <p class="text-sm text-gray-500">Gestores da plataforma</p>
                </div>
            </div>
            <p class="text-sm text-gray-600 mb-4">Lista de administradores com permissões de acesso à plataforma.</p>
            <a href="<?= url('admin/reports/admins') ?>" target="_blank" class="btn btn-primary w-full">
                <i class="fas fa-file-pdf"></i>
                Exportar PDF
            </a>
        </div>
    </div>

    <!-- Relatório Geral -->
    <div class="admin-card group hover:shadow-xl transition-all duration-300 border-2 border-red-200">
        <div class="admin-card-body">
            <div class="flex items-center gap-4 mb-4">
                <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-red-600 to-red-700 flex items-center justify-center text-white shadow-lg">
                    <i class="fas fa-file-alt text-2xl"></i>
                </div>
                <div>
                    <h3 class="text-lg font-bold text-gray-900">Relatório Geral</h3>
                    <p class="text-sm text-gray-500">Resumo completo</p>
                </div>
            </div>
            <p class="text-sm text-gray-600 mb-4">Relatório executivo com resumo de todas as áreas do clube.</p>
            <a href="<?= url('admin/reports/general') ?>" target="_blank" class="btn btn-primary w-full bg-gradient-to-r from-red-600 to-red-700">
                <i class="fas fa-file-pdf"></i>
                Exportar PDF Completo
            </a>
        </div>
    </div>
</div>

<!-- Info Section -->
<div class="mt-8 p-6 bg-gradient-to-r from-gray-50 to-gray-100 rounded-2xl border border-gray-200">
    <div class="flex items-start gap-4">
        <div class="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center flex-shrink-0">
            <i class="fas fa-info-circle text-blue-600"></i>
        </div>
        <div>
            <h4 class="font-semibold text-gray-900 mb-1">Sobre os Relatórios</h4>
            <p class="text-sm text-gray-600">
                Todos os relatórios são gerados em tempo real com os dados actuais do sistema. 
                Os ficheiros PDF são optimizados para impressão e podem ser guardados para arquivo. 
                Para melhor visualização, recomendamos abrir os PDFs num leitor dedicado.
            </p>
        </div>
    </div>
</div>
