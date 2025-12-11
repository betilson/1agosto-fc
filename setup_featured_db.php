<?php
require_once 'app/Core/Database.php';

use App\Core\Database;

try {
    $db = new Database();
    $conn = $db->connect();

    // Create table
    $sql = "CREATE TABLE IF NOT EXISTS featured_pages (
        id INT AUTO_INCREMENT PRIMARY KEY,
        page_name VARCHAR(50) NOT NULL UNIQUE,
        background_image VARCHAR(255),
        title VARCHAR(100),
        subtitle VARCHAR(255)
    )";
    $conn->exec($sql);
    echo "Table 'featured_pages' created or already exists.\n";

    // Seed data
    $pages = [
        [
            'page_name' => 'home',
            'background_image' => '/1AGOSTO/assets/img/home.webp',
            'title' => 'BEM-VINDO AO 1º DE AGOSTO',
            'subtitle' => 'O Clube Central das Forças Armadas Angolanas'
        ],
        [
            'page_name' => 'games',
            'background_image' => '/1AGOSTO/assets/img/jogar.webp',
            'title' => 'JOGOS E RESULTADOS',
            'subtitle' => 'Acompanhe o desempenho das nossas equipas'
        ],
        [
            'page_name' => 'news',
            'background_image' => '/1AGOSTO/assets/img/jogar.webp',
            'title' => 'NOTÍCIAS',
            'subtitle' => 'Fique por dentro de tudo o que acontece no clube'
        ],
        [
            'page_name' => 'categories',
            'background_image' => '/1AGOSTO/assets/img/categoria.webp',
            'title' => 'CATEGORIAS E MODALIDADES',
            'subtitle' => 'Conheça todas as modalidades desportivas'
        ],
        [
            'page_name' => 'shop',
            'background_image' => '/1AGOSTO/assets/img/loja.webp',
            'title' => 'LOJA OFICIAL',
            'subtitle' => 'Vista as cores do seu clube do coração'
        ]
    ];

    $stmt = $conn->prepare("INSERT IGNORE INTO featured_pages (page_name, background_image, title, subtitle) VALUES (:page_name, :background_image, :title, :subtitle)");

    foreach ($pages as $page) {
        $stmt->execute($page);
    }

    echo "Default pages seeded successfully.\n";

} catch (PDOException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
