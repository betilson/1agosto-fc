<?php
/**
 * Script para adicionar coluna profile_photo e cadastrar sócios de teste
 */

require_once 'app/Core/Database.php';

use App\Core\Database;

$db = new Database();
$conn = $db->connect();

echo "=== Configurando Sócios de Teste ===\n\n";

// 1. Adicionar coluna profile_photo se não existir
echo "1. Verificando coluna profile_photo...\n";
try {
    $stmt = $conn->query("SHOW COLUMNS FROM members LIKE 'profile_photo'");
    if ($stmt->rowCount() == 0) {
        echo "   Adicionando coluna profile_photo...\n";
        $conn->exec("ALTER TABLE members ADD COLUMN profile_photo VARCHAR(255) AFTER address");
        echo "   ✓ Coluna adicionada com sucesso!\n\n";
    } else {
        echo "   ✓ Coluna já existe!\n\n";
    }
} catch (PDOException $e) {
    echo "   ✗ Erro: " . $e->getMessage() . "\n\n";
}

// 2. Criar usuários e sócios de teste
echo "2. Cadastrando sócios de teste...\n";

$testMembers = [
    [
        'name' => 'João Silva',
        'email' => 'joao.silva@test.com',
        'category' => 'Ouro',
        'province' => 'Luanda',
        'municipality' => 'Luanda',
        'profile_photo' => 'https://i.pravatar.cc/150?img=12'
    ],
    [
        'name' => 'Maria Santos',
        'email' => 'maria.santos@test.com',
        'category' => 'Prata',
        'province' => 'Luanda',
        'municipality' => 'Viana',
        'profile_photo' => 'https://i.pravatar.cc/150?img=47'
    ],
    [
        'name' => 'Pedro Costa',
        'email' => 'pedro.costa@test.com',
        'category' => 'Bronze',
        'province' => 'Benguela',
        'municipality' => 'Benguela',
        'profile_photo' => 'https://i.pravatar.cc/150?img=33'
    ],
    [
        'name' => 'Ana Ferreira',
        'email' => 'ana.ferreira@test.com',
        'category' => 'VIP',
        'province' => 'Luanda',
        'municipality' => 'Talatona',
        'profile_photo' => 'https://i.pravatar.cc/150?img=45'
    ],
    [
        'name' => 'Carlos Mendes',
        'email' => 'carlos.mendes@test.com',
        'category' => 'Vermelho',
        'province' => 'Huíla',
        'municipality' => 'Lubango',
        'profile_photo' => 'https://i.pravatar.cc/150?img=68'
    ],
    [
        'name' => 'Sofia Alves',
        'email' => 'sofia.alves@test.com',
        'category' => 'Ouro',
        'province' => 'Luanda',
        'municipality' => 'Luanda',
        'profile_photo' => 'https://i.pravatar.cc/150?img=29'
    ],
    [
        'name' => 'Miguel Rodrigues',
        'email' => 'miguel.rodrigues@test.com',
        'category' => 'Prata',
        'province' => 'Benguela',
        'municipality' => 'Lobito',
        'profile_photo' => 'https://i.pravatar.cc/150?img=15'
    ]
];

$password = password_hash('password123', PASSWORD_DEFAULT);

foreach ($testMembers as $index => $member) {
    try {
        // Verificar se usuário já existe
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = :email");
        $stmt->execute(['email' => $member['email']]);
        
        if ($stmt->rowCount() > 0) {
            echo "   - {$member['name']}: já existe\n";
            continue;
        }
        
        // Criar usuário
        $stmt = $conn->prepare("
            INSERT INTO users (name, email, password, role) 
            VALUES (:name, :email, :password, 'member')
        ");
        $stmt->execute([
            'name' => $member['name'],
            'email' => $member['email'],
            'password' => $password
        ]);
        
        $userId = $conn->lastInsertId();
        
        // Criar membro
        $cardNumber = 'SOCIO-' . str_pad($userId, 6, '0', STR_PAD_LEFT);
        
        $stmt = $conn->prepare("
            INSERT INTO members (
                user_id, category, card_number, province, municipality, 
                address, status, quota_status, profile_photo
            ) VALUES (
                :user_id, :category, :card_number, :province, :municipality,
                :address, 'active', 'up_to_date', :profile_photo
            )
        ");
        
        $stmt->execute([
            'user_id' => $userId,
            'category' => $member['category'],
            'card_number' => $cardNumber,
            'province' => $member['province'],
            'municipality' => $member['municipality'],
            'address' => 'Rua Teste, Nº ' . ($index + 1),
            'profile_photo' => $member['profile_photo']
        ]);
        
        echo "   ✓ {$member['name']} ({$member['category']}) - Cartão: {$cardNumber}\n";
        
    } catch (PDOException $e) {
        echo "   ✗ Erro ao criar {$member['name']}: " . $e->getMessage() . "\n";
    }
}

echo "\n=== Concluído! ===\n";
echo "Acesse http://localhost/1AGOSTO/ para ver os novos sócios na página inicial.\n";
echo "Credenciais de login: email dos sócios | senha: password123\n";
