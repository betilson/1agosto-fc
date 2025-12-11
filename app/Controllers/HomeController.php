<?php

namespace App\Controllers;

use App\Core\Controller;

class HomeController extends Controller
{
    public function index()
    {
        // Fetch featured game
        $gameModel = new \App\Models\Game();
        $featuredGame = $gameModel->getFeatured();

        // Fetch recent members (prioritize those with profile photos)
        $db = new \App\Core\Database();
        $conn = $db->connect();
        
        $stmt = $conn->prepare("
            SELECT m.*, u.name, u.email 
            FROM members m 
            JOIN users u ON m.user_id = u.id 
            WHERE m.status IN ('active', 'pending')
            ORDER BY 
                CASE WHEN m.profile_photo IS NOT NULL THEN 0 ELSE 1 END,
                m.id DESC 
            LIMIT 5
        ");
        $stmt->execute();
        $recentMembers = $stmt->fetchAll(\PDO::FETCH_ASSOC);
        
        // Get news for the home page
        $news = $this->getNewsData();
        
        // Fetch products for slider (Newest 8)
        $productModel = new \App\Models\Product();
        $products = $productModel->readAll();
        $products = array_slice($products, 0, 8); // Limit to 8 for slider

        $this->view('home', [
            'recentMembers' => $recentMembers, 
            'news' => $news,
            'featuredGame' => $featuredGame,
            'products' => $products
        ]);
    }

    public function about()
    {
        echo "About Page";
    }

    public function games()
    {
        $gameModel = new \App\Models\Game();
        $games = $gameModel->readAll();
        $this->view('games', ['games' => $games]);
    }

    public function calendar()
    {
        $gameModel = new \App\Models\Game();
        $games = $gameModel->readAll();
        $this->view('calendar', ['games' => $games, 'title' => 'Calendário de Jogos']);
    }

    public function results()
    {
        $gameModel = new \App\Models\Game();
        $allGames = $gameModel->readAll();
        
        // Filter for past games only
        $results = array_filter($allGames, function($game) {
            // Show if game is in the past OR if scores are set (even if technically in future)
            $hasScore = isset($game['score_home']) && isset($game['score_away']) && $game['score_home'] !== null;
            return strtotime($game['date_time']) < time() || $hasScore;
        });
        
        // Sort by date descending (most recent first)
        usort($results, function($a, $b) {
            return strtotime($b['date_time']) - strtotime($a['date_time']);
        });

        $this->view('results', ['games' => $results, 'title' => 'Resultados']);
    }

    public function news()
    {
        // First try to get news from database
        $newsModel = new \App\Models\News();
        $dbNews = $newsModel->readAll();
        
        // If database has news, use it; otherwise use fallback data
        if (!empty($dbNews)) {
            $news = $dbNews;
        } else {
            $news = $this->getNewsData();
        }
        
        $this->view('news', ['title' => 'Notícias', 'news' => $news]);
    }

    public function newsDetail($id)
    {
        // First try to get news from database
        $newsModel = new \App\Models\News();
        $dbNews = $newsModel->readAll();
        
        // If database has news, use it; otherwise use fallback data
        if (!empty($dbNews)) {
            $news = $dbNews;
        } else {
            $news = $this->getNewsData();
        }
        
        $article = null;
        
        foreach ($news as $item) {
            if ($item['id'] == $id) {
                $article = $item;
                break;
            }
        }
        
        if (!$article) {
            $this->redirect('/news');
            return;
        }
        
        // Get related news (exclude current)
        $related = array_filter($news, function($item) use ($id) {
            return $item['id'] != $id;
        });
        $related = array_slice($related, 0, 3);
        
        $this->view('news/detail', [
            'title' => $article['title'], 
            'article' => $article,
            'related' => $related
        ]);
    }

    private function getNewsData()
    {
        return [
            [
                'id' => 1,
                'title' => '1º de Agosto Assume Liderança Isolada do Girabola',
                'summary' => 'Militares vencem São Salvador do Zaire por 2-1 e chegam aos 26 pontos na 11ª jornada do campeonato nacional.',
                'content' => '
                    <p class="mb-4">O Clube Desportivo 1º de Agosto assumiu a liderança isolada do Girabola 2024/2025 após uma vitória importante sobre o São Salvador do Zaire por 2-1. O jogo, realizado no Estádio 11 de Novembro, foi marcado pela determinação da equipa militar em conquistar os três pontos.</p>
                    <p class="mb-4">Com este resultado, o 1º de Agosto soma agora 26 pontos, destacando-se no topo da tabela classificativa. A equipa demonstrou um futebol consistente e ofensivo, criando várias oportunidades de golo ao longo da partida.</p>
                    <p class="mb-4">O treinador elogiou a postura dos jogadores e destacou a importância de manter o foco nas próximas jornadas. "Foi uma vitória difícil mas merecida. O grupo está de parabéns pela entrega e dedicação", afirmou na conferência de imprensa.</p>
                    <p>A próxima jornada reserva mais um desafio importante para os militares, que procuram consolidar a sua posição na liderança e continuar a caminhada rumo ao título nacional.</p>
                ',
                'image_url' => img('jogar.webp'),
                'created_at' => '2024-11-24 18:30:00',
                'category' => 'Futebol',
                'author' => 'Redação 1º de Agosto'
            ],
            [
                'id' => 2,
                'title' => 'Vitória Convincente Sobre Sagrada Esperança: 3-1',
                'summary' => 'Com golos de Calebi, Mabilson e Moisés, o 1º de Agosto venceu o Sagrada Esperança e subiu para o segundo lugar com 14 pontos.',
                'content' => '
                    <p class="mb-4">Numa exibição de gala, o 1º de Agosto derrotou o Sagrada Esperança por 3-1, num jogo que confirmou o bom momento da equipa. Os golos foram apontados por Calebi, Mabilson e Moisés, que estiveram em destaque durante toda a partida.</p>
                    <p class="mb-4">A vitória permitiu aos militares subirem para o segundo lugar da classificação, com 14 pontos, aproximando-se do topo da tabela. O domínio do jogo foi evidente, com o 1º de Agosto a controlar a posse de bola e a criar as melhores oportunidades.</p>
                    <p>Os adeptos compareceram em bom número e apoiaram a equipa do primeiro ao último minuto, criando um ambiente fantástico no estádio.</p>
                ',
                'image_url' => img('novoj.webp'),
                'created_at' => '2024-10-27 20:15:00',
                'category' => 'Futebol',
                'author' => 'Desporto Nacional'
            ],
            [
                'id' => 3,
                'title' => 'Nova Direção Promete "Aquisições de Luxo" para 2024/2025',
                'summary' => 'General Gouveia de Sá Miranda anuncia reforços de grande nível para futebol, basquetebol e andebol visando conquistas africanas.',
                'content' => '
                    <p class="mb-4">A nova direção do 1º de Agosto, liderada pelo General Gouveia de Sá Miranda, anunciou planos ambiciosos para a temporada 2024/2025. O foco está no reforço das equipas principais de futebol, basquetebol e andebol com "aquisições de luxo".</p>
                    <p class="mb-4">O objetivo é claro: voltar a dominar as competições nacionais e ter uma presença forte nas competições africanas. "Queremos devolver o orgulho aos nossos adeptos e colocar o 1º de Agosto no lugar que merece, entre os grandes de África", declarou o presidente.</p>
                    <p>Além dos reforços, a direção planeia melhorias nas infraestruturas e na formação, garantindo o futuro sustentável do clube.</p>
                ',
                'image_url' => img('atletico2.webp'),
                'created_at' => '2024-04-15 14:00:00',
                'category' => 'Institucional',
                'author' => 'Gabinete de Comunicação'
            ],
            [
                'id' => 4,
                'title' => 'Reforços Chegam: Antonio Hossi, Isaac e Manu',
                'summary' => 'Clube anuncia contratação de três jogadores de destaque para fortalecer o plantel na temporada 2024/2025.',
                'content' => '
                    <p class="mb-4">O plantel de futebol do 1º de Agosto recebeu três reforços de peso: Antonio Hossi, Isaac e Manu. Os jogadores chegam para acrescentar qualidade e experiência à equipa, visando os objetivos da época.</p>
                    <p class="mb-4">Antonio Hossi, médio criativo, chega com a promessa de dinamizar o ataque. Isaac, defesa sólido, vem reforçar o setor recuado. Manu, avançado veloz, promete muitos golos.</p>
                    <p>Os novos reforços já treinam com a equipa e mostram-se entusiasmados com o projeto desportivo do clube.</p>
                ',
                'image_url' => img('formacao.webp'),
                'created_at' => '2024-07-10 16:45:00',
                'category' => 'Transferências',
                'author' => 'Redação Desportiva'
            ],
            [
                'id' => 5,
                'title' => 'Clássico Angolano: 1º de Agosto Vence Petro de Luanda',
                'summary' => 'Vitória por 1-0 no clássico adia celebração do título dos tricolores e mantém viva a disputa pelo Girabola.',
                'content' => '
                    <p class="mb-4">O maior clássico do futebol angolano terminou com a vitória do 1º de Agosto sobre o Petro de Luanda por 1-0. O golo solitário foi suficiente para garantir os três pontos e adiar a festa do título do rival.</p>
                    <p class="mb-4">Foi um jogo intenso, disputado palmo a palmo, com as duas equipas a procurarem a vitória. A defesa militar esteve impecável, anulando as investidas do ataque contrário.</p>
                    <p>Esta vitória moraliza a equipa para a reta final do campeonato e reafirma a competitividade do Girabola.</p>
                ',
                'image_url' => img('andebol.webp'),
                'created_at' => '2024-05-10 21:00:00',
                'category' => 'Futebol',
                'author' => 'Jornal de Angola'
            ],
            [
                'id' => 6,
                'title' => 'Empate Emocionante Contra Wiliete de Benguela: 2-2',
                'summary' => 'Militares empatam na 8ª jornada mas mantêm liderança do campeonato com 16 pontos conquistados.',
                'content' => '
                    <p class="mb-4">Numa jogo impróprio para cardíacos, o 1º de Agosto empatou a duas bolas com o Wiliete de Benguela. A partida foi marcada por alternâncias no marcador e muita emoção até ao apito final.</p>
                    <p class="mb-4">Apesar do empate, os militares conseguiram manter a liderança do campeonato, somando agora 16 pontos. O ponto conquistado fora de casa é valorizado, dada a dificuldade do adversário.</p>
                    <p>A equipa técnica destacou a capacidade de reação dos jogadores, que nunca desistiram de procurar o resultado positivo.</p>
                ',
                'image_url' => img('natacao.webp'),
                'created_at' => '2024-11-23 19:30:00',
                'category' => 'Futebol',
                'author' => 'Redação 1º de Agosto'
            ],
            [
                'id' => 7,
                'title' => 'Girabola 2024/2025: Início Oficial da 47ª Edição',
                'summary' => 'Campeonato nacional arranca em setembro com 1º de Agosto entre os favoritos ao título após investimentos na equipa.',
                'content' => '
                    <p class="mb-4">A 47ª edição do Girabola arrancou oficialmente, prometendo ser uma das mais disputadas dos últimos anos. O 1º de Agosto parte como um dos principais candidatos ao título, fruto do forte investimento realizado no plantel.</p>
                    <p class="mb-4">A cerimónia de abertura contou com a presença de várias personalidades do desporto nacional e marcou o início de uma maratona de jogos que vai apaixonar os angolanos.</p>
                    <p>O clube apela ao apoio massivo dos sócios e adeptos para empurrar a equipa rumo às vitórias.</p>
                ',
                'image_url' => img('home.webp'),
                'created_at' => '2024-09-13 10:00:00',
                'category' => 'Girabola',
                'author' => 'Federação Angolana de Futebol'
            ],
            [
                'id' => 8,
                'title' => 'César Cangué Marca no Empate Contra Académica do Lobito',
                'summary' => 'Empate a uma bola na 5ª jornada impede militares de assumirem liderança isolada do campeonato.',
                'content' => '
                    <p class="mb-4">César Cangué foi o autor do golo do 1º de Agosto no empate a uma bola frente à Académica do Lobito. O avançado mostrou oportunismo e faro de golo, garantindo um ponto importante para a equipa.</p>
                    <p class="mb-4">O resultado impediu os militares de se isolarem na liderança, mas mantém a equipa nos lugares cimeiros da tabela. O campeonato está muito equilibrado e cada ponto conta.</p>
                    <p>A equipa já prepara o próximo jogo com o objetivo de regressar às vitórias.</p>
                ',
                'image_url' => img('atletico.webp'),
                'created_at' => '2024-10-12 18:00:00',
                'category' => 'Futebol',
                'author' => 'Desporto Total'
            ],
            [
                'id' => 9,
                'title' => 'Basquetebol: Equipa Feminina Conquista Título Nacional',
                'summary' => 'Secção de basquetebol feminino do 1º de Agosto sagra-se campeã nacional pela 15ª vez consecutiva.',
                'content' => '
                    <p class="mb-4">A hegemonia continua! A equipa sénior feminina de basquetebol do 1º de Agosto conquistou o seu 15º título nacional consecutivo, confirmando o domínio absoluto na modalidade.</p>
                    <p class="mb-4">Numa final emocionante, as militares superaram as adversárias com uma exibição de classe e determinação. A festa do título foi rija, com as jogadoras a celebrarem mais uma conquista histórica para o clube.</p>
                    <p>A direção do clube parabenizou a equipa técnica e as atletas pelo feito extraordinário.</p>
                ',
                'image_url' => img('atletico2.webp'),
                'created_at' => '2024-06-20 17:30:00',
                'category' => 'Basquetebol',
                'author' => 'Secção de Basquetebol'
            ],
            [
                'id' => 10,
                'title' => 'Andebol Feminino Brilha em Competição Africana',
                'summary' => 'Equipa de andebol feminino representa Angola com distinção na Taça dos Clubes Campeões Africanos.',
                'content' => '
                    <p class="mb-4">As "Pérolas" do 1º de Agosto estão a brilhar na Taça dos Clubes Campeões Africanos de Andebol. A equipa tem demonstrado um nível exibicional altíssimo, vencendo os seus jogos com autoridade.</p>
                    <p class="mb-4">O objetivo é revalidar o título continental e trazer mais um troféu para a galeria do clube. O desempenho das atletas tem sido elogiado pela imprensa internacional.</p>
                    <p>Angola está bem representada por estas guerreiras que honram as cores nacionais.</p>
                ',
                'image_url' => img('andebol.webp'),
                'created_at' => '2024-08-05 15:00:00',
                'category' => 'Andebol',
                'author' => 'Confederação Africana de Andebol'
            ],
            [
                'id' => 11,
                'title' => 'Academia D\'Agosto: Formando os Campeões do Futuro',
                'summary' => 'Centro de formação do clube revela novos talentos que prometem brilhar no futebol angolano e internacional.',
                'content' => '
                    <p class="mb-4">A Academia do 1º de Agosto continua a ser uma referência na formação desportiva em Angola. Vários jovens talentos têm despontado nas equipas de base, prometendo um futuro brilhante para o clube.</p>
                    <p class="mb-4">O trabalho desenvolvido pelos treinadores da formação é fundamental para garantir a renovação dos plantéis principais. A aposta na prata da casa é uma prioridade estratégica da direção.</p>
                    <p>Em breve, veremos estes jovens craques a brilharem nos relvados do Girabola.</p>
                ',
                'image_url' => img('formacao.webp'),
                'created_at' => '2024-09-01 12:00:00',
                'category' => 'Formação',
                'author' => 'Departamento de Formação'
            ],
            [
                'id' => 12,
                'title' => 'Campanha de Novos Sócios 2024 Supera Expectativas',
                'summary' => 'Mais de 2.000 novos sócios juntam-se à família do 1º de Agosto, reforçando apoio ao clube mais titulado de Angola.',
                'content' => '
                    <p class="mb-4">A campanha de angariação de novos sócios lançada pelo 1º de Agosto tem sido um verdadeiro sucesso. Em poucos meses, mais de 2.000 adeptos formalizaram a sua ligação ao clube, tornando-se sócios.</p>
                    <p class="mb-4">Este crescimento da massa associativa é vital para a sustentabilidade financeira do clube e demonstra a força da marca 1º de Agosto. Os novos sócios beneficiam de várias vantagens exclusivas.</p>
                    <p>O clube agradece a confiança e promete continuar a trabalhar para dar alegrias a todos os seus associados.</p>
                ',
                'image_url' => img('home.webp'),
                'created_at' => '2024-03-15 11:00:00',
                'category' => 'Institucional',
                'author' => 'Departamento de Sócios'
            ]
        ];
    }

    public function dashboard()
    {
        session_start();
        if (!isset($_SESSION['user_id'])) {
            $this->redirect('/login');
        }

        // Fetch member data
        $db = new \App\Core\Database();
        $conn = $db->connect();

        $stmt = $conn->prepare("SELECT * FROM members WHERE user_id = :user_id");
        $stmt->bindParam(':user_id', $_SESSION['user_id']);
        $stmt->execute();
        $member = $stmt->fetch(\PDO::FETCH_ASSOC);

        if (!$member) {
            // Handle case where user exists but member profile doesn't
            echo "Member profile not found.";
            return;
        }


        $this->view('member/dashboard', ['member' => $member]);
    }



    public function categories()
    {
        $this->view('categories', ['title' => 'Categorias']);
    }

    public function shop()
    {
        $products = $this->getProducts();
        
        // Get unique categories for filter
        $categories = [];
        if (!empty($products)) {
            $categories = array_unique(array_column($products, 'category'));
            sort($categories);
        }

        $this->view('shop', [
            'title' => 'Loja Oficial',
            'products' => $products,
            'categories' => $categories
        ]);
    }

    public function cart()
    {
        $products = $this->getProducts();
        $this->view('cart/index', ['title' => 'Carrinho de Compras', 'products' => $products]);
    }

    public function checkout()
    {
        $this->view('cart/checkout', ['title' => 'Finalizar Compra']);
    }

    public function productDetail($id)
    {
        // Fetch product from database by ID
        $productModel = new \App\Models\Product();
        $product = $productModel->find($id);
        
        if (!$product) {
            $this->redirect('/shop');
            return;
        }
        
        // Get related products from same category
        $allProducts = $productModel->readAll();
        $relatedProducts = array_filter($allProducts, function($p) use ($product, $id) {
            return $p['category'] === $product['category'] && $p['id'] != $id;
        });
        $relatedProducts = array_slice($relatedProducts, 0, 4);
        
        $this->view('shop/product-detail', [
            'product' => $product,
            'relatedProducts' => $relatedProducts
        ]);
    }

    private function getProducts()
    {
        $productModel = new \App\Models\Product();
        return $productModel->readAll();
    }
}
