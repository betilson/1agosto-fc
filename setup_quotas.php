<?php
/**
 * Database Migration: Create Quotas Tables
 * Run this file once to create the necessary tables for quota management
 */

require_once __DIR__ . '/app/Config/config.php';
require_once __DIR__ . '/app/Core/Database.php';

use App\Core\Database;

$db = new Database();
$conn = $db->connect();

try {
    // Create quotas table
    $conn->exec("
        CREATE TABLE IF NOT EXISTS quotas (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(100) NOT NULL,
            category VARCHAR(100) NOT NULL,
            card_type ENUM('Ouro','Prata','Bronze','Vermelho','VIP') NOT NULL,
            amount DECIMAL(10,2) NOT NULL,
            description TEXT,
            is_active TINYINT(1) DEFAULT 1,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci
    ");
    echo "✅ Tabela 'quotas' criada com sucesso!\n";

    // Create member_quotas table
    $conn->exec("
        CREATE TABLE IF NOT EXISTS member_quotas (
            id INT AUTO_INCREMENT PRIMARY KEY,
            member_id INT NOT NULL,
            quota_id INT NOT NULL,
            month VARCHAR(20) NOT NULL,
            year INT NOT NULL,
            amount DECIMAL(10,2) NOT NULL,
            status ENUM('pending','paid') DEFAULT 'pending',
            due_date DATE,
            paid_date DATE NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (member_id) REFERENCES members(id) ON DELETE CASCADE,
            FOREIGN KEY (quota_id) REFERENCES quotas(id) ON DELETE CASCADE,
            UNIQUE KEY unique_member_month (member_id, month, year)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci
    ");
    echo "✅ Tabela 'member_quotas' criada com sucesso!\n";

    // Insert default quotas based on existing categories
    $defaultQuotas = [
        ['Cota Oficiais Generais - Ouro', 'Oficiais Generais', 'Ouro', 10000.00, 'Cota mensal para sócios da categoria Oficiais Generais com cartão Ouro'],
        ['Cota Oficiais Superiores - Prata', 'Oficiais Superiores', 'Prata', 7500.00, 'Cota mensal para sócios da categoria Oficiais Superiores com cartão Prata'],
        ['Cota Oficiais Capitães - Prata', 'Oficiais Capitães', 'Prata', 7500.00, 'Cota mensal para sócios da categoria Oficiais Capitães com cartão Prata'],
        ['Cota Oficiais Subalternos - Bronze', 'Oficiais Subalternos', 'Bronze', 5000.00, 'Cota mensal para sócios da categoria Oficiais Subalternos com cartão Bronze'],
        ['Cota Civil - Vermelho', 'Civil', 'Vermelho', 5000.00, 'Cota mensal para sócios da categoria Civil com cartão Vermelho'],
        ['Cota VIP', 'VIP', 'VIP', 15000.00, 'Cota mensal para sócios VIP'],
    ];

    $stmt = $conn->prepare("INSERT INTO quotas (name, category, card_type, amount, description) VALUES (?, ?, ?, ?, ?)");
    
    foreach ($defaultQuotas as $quota) {
        try {
            $stmt->execute($quota);
        } catch (PDOException $e) {
            // Ignore duplicates
        }
    }
    echo "✅ Cotas padrão inseridas com sucesso!\n";

    echo "\n🎉 Migração concluída com sucesso!\n";

} catch (PDOException $e) {
    echo "❌ Erro: " . $e->getMessage() . "\n";
}
