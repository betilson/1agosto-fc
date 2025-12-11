# Admin UI Design System

Este documento resume os utilitários e componentes adotados nas páginas administrativas para manter o layout consistente, moderno e responsivo.

## Estrutura Principal
- **`page-header`**: cabeçalho flexível para título e ações.
- **`admin-card`**: contêiner base com bordas suaves e sombra leve.
  - `admin-card-header`
  - `admin-card-body`
- **`stat-card`** / **`stat-icon`**: cartões de estatísticas com ícones destacados.

## Formulários
- **Contêineres**: `form-group`
- **Rótulos**: `form-label`
- **Campos**: `form-input`, `form-select`, `form-textarea`, `form-file`, `form-checkbox`
- **Mensagens auxiliares**: `form-helper`
- **Mensagens de erro**: `form-error`

## Botões
- **Base**: `btn`
- **Variantes**: `btn-primary`, `btn-secondary`, `btn-success`, `btn-warning`, `btn-danger`, `btn-outline`
- **Tamanhos**: `btn-sm`, `btn-lg`, `btn-icon`
- **Ações rápidas**: `action-btn`, `action-btn-view`, `action-btn-edit`, `action-btn-delete`

## Tabelas, Badges e Estados
- **Tabelas**: `admin-table`
- **Badges**: `badge`, `badge-success`, `badge-warning`, `badge-danger`, `badge-info`, `badge-gray`
- **Estados vazios**: `empty-state`, `empty-state-icon`

## Outros Utilitários
- **Animações**: `animate-fade-in`
- **Navbar/Sidebar**: `.nav-link` com estados padronizados

## Convenções Gerais
- Todas as páginas utilizam `page-header` para título e botões de ação.
- Listagens e formulários ficam dentro de `admin-card`.
- Ações de linha usam `action-btn` com os ícones Font Awesome.
- Responsividade garantida com grids (`grid-cols-*`, `md:flex-row`, etc.) e `overflow-x-auto` em tabelas.

## Checklist de Novas Páginas
1. Inserir cabeçalho com `page-header`.
2. Envolver conteúdo principal em `admin-card`.
3. Utilizar componentes de formulário conforme necessidade.
4. Aplicar `admin-table` para listagens tabulares.
5. Incluir `empty-state` para listas vazias.
6. Revisar comportamento em breakpoints (mobile, tablet, desktop).

> Qualquer novo componente deve seguir essa nomenclatura para permanecer consistente com o restante do painel administrativo.
