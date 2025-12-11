<?php

/**
 * Script para verificar o caminho da foto de perfil
 */

require_once __DIR__ . '/app/Config/config.php';
require_once __DIR__ . '/app/Core/Database.php';

use App\Core\Database;

echo "===========================================\n";
echo "  Verificando Foto de Perfil\n";
echo "===========================================\n\n";

try {
    $db = new Database();
    $conn = $db->connect();
    
    // Verificar membro
    echo "1. Verificando dados do membro...\n";
    $stmt = $conn->prepare("
        SELECT m.*, u.name, u.email 
        FROM members m 
        JOIN users u ON m.user_id = u.id 
        WHERE u.email = 'socio@1agosto.com'
    ");
    $stmt->execute();
    $member = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$member) {
        echo "   ❌ Membro não encontrado!\n";
        exit(1);
    }
    
    echo "   ✅ Membro encontrado!\n";
    echo "   👤 Nome: {$member['name']}\n";
    echo "   📧 Email: {$member['email']}\n";
    echo "   📷 Foto no BD: " . ($member['profile_photo'] ? $member['profile_photo'] : 'NULL') . "\n\n";
    
    // Verificar se o arquivo existe
    if ($member['profile_photo']) {
        echo "2. Verificando arquivo físico...\n";
        
        // Caminho relativo do BD
        $relativePath = $member['profile_photo'];
        echo "   📁 Caminho no BD: {$relativePath}\n";
        
        // Caminho absoluto esperado
        $absolutePath = __DIR__ . '/public/' . $relativePath;
        echo "   📁 Caminho absoluto: {$absolutePath}\n";
        
        if (file_exists($absolutePath)) {
            echo "   ✅ Arquivo existe!\n";
            echo "   📊 Tamanho: " . filesize($absolutePath) . " bytes\n\n";
        } else {
            echo "   ❌ Arquivo NÃO existe!\n\n";
            
            // Verificar outros possíveis caminhos
            echo "3. Verificando caminhos alternativos...\n";
            $altPath1 = __DIR__ . '/' . $relativePath;
            $altPath2 = __DIR__ . '/assets/' . $relativePath;
            
            echo "   Testando: {$altPath1}\n";
            if (file_exists($altPath1)) {
                echo "   ✅ Encontrado aqui!\n\n";
            } else {
                echo "   ❌ Não encontrado\n\n";
            }
        }
        
        // Mostrar URL que será gerada
        echo "4. URL gerada pela função url()...\n";
        echo "   🌐 URL: " . url($relativePath) . "\n\n";
        
    } else {
        echo "2. ⚠️  Nenhuma foto cadastrada no banco de dados.\n\n";
    }
    
    // Listar arquivos na pasta uploads
    echo "5. Verificando pasta de uploads...\n";
    $uploadDir = __DIR__ . '/public/uploads/profiles/';
    
    if (is_dir($uploadDir)) {
        echo "   ✅ Pasta existe: {$uploadDir}\n";
        $files = scandir($uploadDir);
        $files = array_diff($files, ['.', '..']);
        
        if (count($files) > 0) {
            echo "   📁 Arquivos encontrados:\n";
            foreach ($files as $file) {
                echo "      - {$file}\n";
            }
        } else {
            echo "   ⚠️  Pasta vazia\n";
        }
    } else {
        echo "   ❌ Pasta não existe: {$uploadDir}\n";
    }
    
    echo "\n===========================================\n";
    echo "  Diagnóstico Completo\n";
    echo "===========================================\n\n";
    
} catch (Exception $e) {
    echo "\n❌ ERRO: " . $e->getMessage() . "\n\n";
    exit(1);
}
