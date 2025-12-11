# 👥 Usuários de Teste

## 🔐 Credenciais de Acesso

### 1. ADMINISTRADOR
- **Email**: `admin@1agosto.com`
- **Senha**: `admin123`
- **Função**: Administrador
- **Acesso**: Dashboard administrativo completo

### 2. MEMBRO/SÓCIO
- **Email**: `socio@1agosto.com`
- **Senha**: `socio123`
- **Função**: Membro
- **Nome**: João Silva
- **Nº Cartão**: 1AGOSTO-2024-00001
- **Categoria**: Sócio Regular
- **Telefone**: +244 923 456 789
- **Província**: Luanda
- **Município**: Maianga
- **Morada**: Rua da Missão, Nº 123
- **Status**: Ativo
- **Quota**: Paga

## 📋 Como Usar

### Opção 1: Executar Script SQL
1. Abra o phpMyAdmin
2. Selecione a base de dados `1agosto_db`
3. Vá para a aba "SQL"
4. Copie e cole o conteúdo do arquivo `create_test_users.sql`
5. Clique em "Executar"

### Opção 2: Usar Script PHP
Execute o comando no terminal:
```bash
php create_test_users.php
```

## 🧪 Testar Login

1. Acesse: `http://localhost/1AGOSTO/login`
2. Use as credenciais acima
3. **Admin** será redirecionado para `/admin/dashboard`
4. **Membro** será redirecionado para `/member/dashboard`

## ⚠️ Notas Importantes

- As senhas estão com hash bcrypt (seguro)
- Estes usuários são apenas para teste
- Em produção, crie usuários com senhas fortes
- O membro já tem quota paga e status ativo
