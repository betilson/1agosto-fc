<?php
require_once __DIR__ . '/app/Config/config.php';
require_once __DIR__ . '/app/Core/Database.php';
require_once __DIR__ . '/app/Models/Product.php';

use App\Core\Database;
use App\Models\Product;

// Connect to database
$db = new Database();
$conn = $db->connect();

// Truncate table
echo "Clearing products table...\n";
$conn->exec("TRUNCATE TABLE products");
echo "Table cleared.\n";

$productsData = [
    [
        'name' => 'Camisola Principal 23/24',
        'category' => 'Equipamentos',
        'price' => 15000,
        'old_price' => null,
        'image' => 'camisa1.webp',
        'badge' => 'NOVO',
        'badge_color' => 'gray-900',
        'description' => 'Camisola oficial do 1º de Agosto para a temporada 2023/24. Fabricada com tecnologia Dri-FIT para máximo conforto e performance. Design exclusivo que representa a história e tradição do clube.',
        'features' => [
            'Tecnologia Dri-FIT para absorção de suor',
            'Tecido respirável e leve',
            'Corte atlético moderno',
            'Escudo bordado do clube',
            'Gola em V reforçada'
        ],
        'sizes' => ['S', 'M', 'L', 'XL', 'XXL'],
        'colors' => ['Vermelho/Preto'],
        'stock' => 50,
        'images' => ['camisa1.webp', 'camisa1.webp', 'camisa1.webp']
    ],
    [
        'name' => 'Ténis de Corrida D\'Agosto',
        'category' => 'Calçado',
        'price' => 45000,
        'old_price' => 56000,
        'image' => 'kit2.webp',
        'badge' => '-20%',
        'badge_color' => 'red-600',
        'description' => 'Ténis de corrida de alta performance com design inspirado nas cores do clube. Ideal para treinos e uso diário.',
        'features' => [
            'Sola em borracha antiderrapante',
            'Amortecimento Air Cushion',
            'Malha respirável',
            'Logo do clube em relevo',
            'Palmilha removível'
        ],
        'sizes' => ['38', '39', '40', '41', '42', '43', '44', '45'],
        'colors' => ['Vermelho/Preto', 'Preto/Dourado'],
        'stock' => 30,
        'images' => ['kit2.webp', 'kit2.webp', 'kit2.webp']
    ],
    [
        'name' => 'Bola Oficial Girabola',
        'category' => 'Acessórios',
        'price' => 12000,
        'old_price' => null,
        'image' => '3.webp',
        'badge' => null,
        'badge_color' => null,
        'description' => 'Bola oficial utilizada no campeonato Girabola. Certificada pela FIFA com tecnologia de última geração.',
        'features' => [
            'Certificação FIFA Quality Pro',
            'Costura térmica',
            'Câmara de látex',
            'Design aerodinâmico',
            'Resistente à água'
        ],
        'sizes' => ['Tamanho 5'],
        'colors' => ['Branco/Vermelho'],
        'stock' => 100,
        'images' => ['3.webp', '3.webp', '3.webp']
    ],
    [
        'name' => 'Kit Treino Completo',
        'category' => 'Equipamentos',
        'price' => 25000,
        'old_price' => null,
        'image' => 'kit1.webp',
        'badge' => null,
        'badge_color' => null,
        'description' => 'Kit completo de treino incluindo camisola, calção e meias. Perfeito para treinos e aquecimentos.',
        'features' => [
            'Conjunto de 3 peças',
            'Tecido de secagem rápida',
            'Elástico ajustável no calção',
            'Meias com reforço',
            'Logo bordado'
        ],
        'sizes' => ['S', 'M', 'L', 'XL', 'XXL'],
        'colors' => ['Vermelho/Preto', 'Preto/Vermelho'],
        'stock' => 40,
        'images' => ['kit1.webp', 'kit1.webp', 'kit1.webp']
    ],
    [
        'name' => 'Cachecol Oficial',
        'category' => 'Colecionáveis',
        'price' => 8000,
        'old_price' => null,
        'image' => '1.webp',
        'badge' => 'LIMITADO',
        'badge_color' => 'yellow-600',
        'description' => 'Cachecol oficial do 1º de Agosto. Edição limitada comemorativa. Material premium e design exclusivo.',
        'features' => [
            'Edição limitada',
            'Tecido acrílico premium',
            'Franjas nas pontas',
            'Logo jacquard',
            'Comprimento: 140cm'
        ],
        'sizes' => ['Único'],
        'colors' => ['Vermelho/Preto'],
        'stock' => 20,
        'images' => ['1.webp', '1.webp', '1.webp']
    ],
    [
        'name' => 'Boné Oficial',
        'category' => 'Acessórios',
        'price' => 6500,
        'old_price' => null,
        'image' => '1.webp',
        'badge' => null,
        'badge_color' => null,
        'description' => 'Boné oficial do 1º de Agosto com bordado de alta qualidade. Design moderno e confortável para uso diário.',
        'features' => [
            'Bordado de alta qualidade',
            'Aba curva ajustável',
            'Material respirável',
            'Fecho ajustável traseiro',
            'Logo bordado frontal'
        ],
        'sizes' => ['Único'],
        'colors' => ['Vermelho/Preto', 'Preto'],
        'stock' => 60,
        'images' => ['1.webp', '1.webp', '1.webp']
    ],
    [
        'name' => 'Mochila Desportiva',
        'category' => 'Equipamentos',
        'price' => 18000,
        'old_price' => null,
        'image' => 'mochila.webp', // Fixed image
        'badge' => null,
        'badge_color' => null,
        'description' => 'Mochila desportiva espaçosa com múltiplos compartimentos. Ideal para treinos, viagens e uso diário.',
        'features' => [
            'Capacidade: 30 litros',
            'Compartimento para laptop',
            'Bolso térmico para garrafa',
            'Alças acolchoadas',
            'Material resistente à água'
        ],
        'sizes' => ['Único'],
        'colors' => ['Vermelho/Preto', 'Preto'],
        'stock' => 35,
        'images' => ['mochila.webp', 'mochila.webp', 'mochila.webp'] // Fixed images
    ],
    [
        'name' => 'Garrafa Reutilizável',
        'category' => 'Acessórios',
        'price' => 4500,
        'old_price' => null,
        'image' => '1.webp',
        'badge' => 'SUSTENTÁVEL',
        'badge_color' => 'green-600',
        'description' => 'Garrafa reutilizável ecológica com logo do clube. Mantém bebidas frias por 24h e quentes por 12h.',
        'features' => [
            'Capacidade: 750ml',
            'Aço inoxidável',
            'Isolamento térmico duplo',
            'Livre de BPA',
            'Tampa à prova de vazamento'
        ],
        'sizes' => ['750ml'],
        'colors' => ['Vermelho', 'Preto', 'Branco'],
        'stock' => 80,
        'images' => ['1.webp', '1.webp', '1.webp']
    ]
];

foreach ($productsData as $data) {
    $product = new Product();
    $product->name = $data['name'];
    $product->category = $data['category'];
    $product->price = $data['price'];
    $product->old_price = $data['old_price'];
    $product->image = $data['image'];
    $product->badge = $data['badge'];
    $product->badge_color = $data['badge_color'];
    $product->description = $data['description'];
    $product->features = $data['features'];
    $product->sizes = $data['sizes'];
    $product->colors = $data['colors'];
    $product->stock = $data['stock'];
    $product->images = $data['images'];
    
    if ($product->create()) {
        echo "Created: " . $product->name . "\n";
    } else {
        echo "Failed: " . $product->name . "\n";
    }
}
echo "Reset and seed complete.\n";
