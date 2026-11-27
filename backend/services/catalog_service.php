<?php
/**
 * Catalog service for Nu Corre.
 *
 * Uses MySQL via PDO when backend/config/database.php is configured,
 * and falls back to clearly marked seed data matching database/database.sql
 * so the frontend renders cleanly in local preview environments.
 */

function nc_get_pdo(): ?PDO
{
    static $pdo = null;
    static $attempted = false;

    if ($attempted) {
        return $pdo;
    }
    $attempted = true;

    $configPath = __DIR__ . '/../config/database.php';
    if (!file_exists($configPath)) {
        return null;
    }

    $config = require $configPath;
    $dsn = sprintf(
        'mysql:host=%s;port=%s;dbname=%s;charset=%s',
        $config['host'] ?? 'localhost',
        $config['port'] ?? '3306',
        $config['database'] ?? 'nu_corre',
        $config['charset'] ?? 'utf8mb4'
    );

    try {
        $pdo = new PDO($dsn, $config['username'] ?? 'root', $config['password'] ?? '', [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
    } catch (PDOException $exception) {
        $pdo = null;
    }

    return $pdo;
}

/**
 * Clearly marked seed catalog derived from database/database.sql and frontend/assets/images/.
 */
function nc_seed_products(): array
{
    return [
        1 => [
            'id' => 1,
            'name' => 'Camiseta Dry Fit Preta',
            'price' => 89.90,
            'category_slug' => 'camisas',
            'category_name' => 'Camisetas e Regatas',
            'brand' => 'Nike',
            'image' => 'assets/images/01_roupa_esportiva_preta_410x414.svg',
            'description' => 'Camiseta esportiva em tecido Dry Fit respirável, ideal para treinos de alta intensidade e corridas urbanas.',
            'info' => 'Tecido leve com controle térmico e secagem rápida, proporcionando conforto durante todo o treino.',
            'extra_info' => 'Combina facilmente com bermudas esportivas, calças jogger e tênis de corrida para compor um visual versátil.',
            'variations' => [
                ['id' => 101, 'size' => 'P', 'color' => 'Preto', 'stock' => 14],
                ['id' => 102, 'size' => 'M', 'color' => 'Preto', 'stock' => 30],
                ['id' => 103, 'size' => 'G', 'color' => 'Preto', 'stock' => 32],
                ['id' => 104, 'size' => 'GG', 'color' => 'Preto', 'stock' => 6],
            ],
        ],
        2 => [
            'id' => 2,
            'name' => 'Camiseta Compressão Azul',
            'price' => 99.90,
            'category_slug' => 'camisas',
            'category_name' => 'Camisetas e Regatas',
            'brand' => 'Under Armour',
            'image' => 'assets/images/02_roupa_esportiva_azul_410x414.svg',
            'description' => 'Camiseta de ajuste anatômico que acompanha os movimentos do corpo em academia e treinos funcionais.',
            'info' => 'Malha elástica de alta compressão que auxilia na estabilidade muscular e reduz o atrito.',
            'extra_info' => 'Costuras reforçadas para maior durabilidade em lavagens frequentes e uso contínuo.',
            'variations' => [
                ['id' => 201, 'size' => 'P', 'color' => 'Azul Marinho', 'stock' => 7],
                ['id' => 202, 'size' => 'M', 'color' => 'Azul Marinho', 'stock' => 31],
                ['id' => 203, 'size' => 'G', 'color' => 'Azul Marinho', 'stock' => 12],
                ['id' => 204, 'size' => 'GG', 'color' => 'Azul Marinho', 'stock' => 0],
            ],
        ],
        3 => [
            'id' => 3,
            'name' => 'Tênis de Corrida Impulso',
            'price' => 349.90,
            'category_slug' => 'calcados',
            'category_name' => 'Calçados',
            'brand' => 'Nike',
            'image' => 'assets/images/tenis_preto.svg',
            'description' => 'Tênis esportivo com entressola de amortecimento responsivo e cabedal respirável para treinos diários.',
            'info' => 'Solado emborrachado de alta aderência para asfalto e esteira, com estrutura leve.',
            'extra_info' => 'Indicado para corridas, caminhadas e treinos funcionais em diferentes intensidades.',
            'variations' => [
                ['id' => 301, 'size' => '39', 'color' => 'Preto', 'stock' => 16],
                ['id' => 302, 'size' => '40', 'color' => 'Preto', 'stock' => 22],
                ['id' => 303, 'size' => '41', 'color' => 'Preto', 'stock' => 30],
                ['id' => 304, 'size' => '42', 'color' => 'Preto', 'stock' => 19],
            ],
        ],
        4 => [
            'id' => 4,
            'name' => 'Jaqueta Esportiva Cinza',
            'price' => 249.90,
            'category_slug' => 'agasalhos',
            'category_name' => 'Agasalhos',
            'brand' => 'Adidas',
            'image' => 'assets/images/05_jaqueta_cinza_410x250.svg',
            'description' => 'Moletom esportivo com zíper frontal e listras clássicas nas mangas para aquecimento e pós-treino.',
            'info' => 'Gola alta com fechamento completo e bolsos laterais para praticidade no dia a dia.',
            'extra_info' => 'Tecido macio que mantém o conforto térmico sem perder a mobilidade.',
            'variations' => [
                ['id' => 401, 'size' => 'P', 'color' => 'Cinza', 'stock' => 15],
                ['id' => 402, 'size' => 'M', 'color' => 'Cinza', 'stock' => 13],
                ['id' => 403, 'size' => 'G', 'color' => 'Cinza', 'stock' => 40],
            ],
        ],
        5 => [
            'id' => 5,
            'name' => 'Jaqueta Corta-Vento Verde',
            'price' => 189.90,
            'category_slug' => 'agasalhos',
            'category_name' => 'Agasalhos',
            'brand' => 'Nike',
            'image' => 'assets/images/06_jaqueta_verde_410x250.svg',
            'description' => 'Jaqueta corta-vento leve com capuz ajustável para treinos ao ar livre em dias de vento.',
            'info' => 'Proteção contra vento leve com tecido de secagem rápida e caimento esportivo.',
            'extra_info' => 'Design bicolor em verde militar e preto, fácil de dobrar e carregar na mochila.',
            'variations' => [
                ['id' => 501, 'size' => 'P', 'color' => 'Verde', 'stock' => 28],
                ['id' => 502, 'size' => 'M', 'color' => 'Verde', 'stock' => 39],
                ['id' => 503, 'size' => 'G', 'color' => 'Verde', 'stock' => 16],
            ],
        ],
        6 => [
            'id' => 6,
            'name' => 'Jaqueta Térmica Preta',
            'price' => 299.90,
            'category_slug' => 'agasalhos',
            'category_name' => 'Agasalhos',
            'brand' => 'Nike',
            'image' => 'assets/images/05_jaqueta_preta_410x250.svg',
            'description' => 'Casaco térmico esportivo para corridas noturnas e treinos em temperaturas amenas.',
            'info' => 'Acabamento resistente com detalhes refletivos discretos e zíper reforçado.',
            'extra_info' => 'Ideal para uso urbano e esportivo antes e depois das atividades físicas.',
            'variations' => [
                ['id' => 601, 'size' => 'P', 'color' => 'Preto', 'stock' => 36],
                ['id' => 602, 'size' => 'M', 'color' => 'Preto', 'stock' => 6],
                ['id' => 603, 'size' => 'G', 'color' => 'Preto', 'stock' => 40],
            ],
        ],
        7 => [
            'id' => 7,
            'name' => 'Bermuda Adidas Listras',
            'price' => 79.90,
            'category_slug' => 'bermudas',
            'category_name' => 'Shorts e Bermudas',
            'brand' => 'Adidas',
            'image' => 'assets/images/bermuda_adidas_936x600.svg',
            'description' => 'Bermuda esportiva leve com cós elástico, cordão de ajuste e três listras laterais clássicas.',
            'info' => 'As bermudas são peças práticas e confortáveis, ideais para compor looks leves e descontraídos em diferentes ocasiões.',
            'extra_info' => 'Combinam facilmente com camisetas, camisas e tênis, oferecendo versatilidade para composições casuais e esportivas.',
            'variations' => [
                ['id' => 701, 'size' => 'P', 'color' => 'Preto', 'stock' => 14],
                ['id' => 702, 'size' => 'M', 'color' => 'Preto', 'stock' => 27],
                ['id' => 703, 'size' => 'G', 'color' => 'Preto', 'stock' => 35],
                ['id' => 704, 'size' => 'GG', 'color' => 'Preto', 'stock' => 18],
            ],
        ],
        8 => [
            'id' => 8,
            'name' => 'Short Corrida Preto',
            'price' => 99.90,
            'category_slug' => 'bermudas',
            'category_name' => 'Shorts e Bermudas',
            'brand' => 'Nike',
            'image' => 'assets/images/07_bermuda_preta_330x212.svg',
            'description' => 'Short de corrida em microfibra leve com bolsos laterais e excelente ventilação.',
            'info' => 'Modelagem solta que favorece a amplitude da passada em treinos de velocidade.',
            'extra_info' => 'Cós elástico macio que garante firmeza sem apertar a cintura.',
            'variations' => [
                ['id' => 801, 'size' => 'P', 'color' => 'Preto', 'stock' => 22],
                ['id' => 802, 'size' => 'M', 'color' => 'Preto', 'stock' => 27],
                ['id' => 803, 'size' => 'G', 'color' => 'Preto', 'stock' => 36],
            ],
        ],
        9 => [
            'id' => 9,
            'name' => 'Camiseta Corrida Vinho',
            'price' => 109.90,
            'category_slug' => 'camisas',
            'category_name' => 'Camisetas e Regatas',
            'brand' => 'Nike',
            'image' => 'assets/images/12_camiseta_vinho_330x212.svg',
            'description' => 'Camiseta esportiva leve com toque macio e proteção solar para treinos externos.',
            'info' => 'Tecido tecnológico de rápida absorção do suor para manter o corpo seco.',
            'extra_info' => 'Visual moderno em tom vinho com caimento regular confortável.',
            'variations' => [
                ['id' => 901, 'size' => 'P', 'color' => 'Vinho', 'stock' => 15],
                ['id' => 902, 'size' => 'M', 'color' => 'Vinho', 'stock' => 20],
                ['id' => 903, 'size' => 'G', 'color' => 'Vinho', 'stock' => 21],
            ],
        ],
        10 => [
            'id' => 10,
            'name' => 'Camiseta Treino Listras',
            'price' => 79.90,
            'category_slug' => 'camisas',
            'category_name' => 'Camisetas e Regatas',
            'brand' => 'Adidas',
            'image' => 'assets/images/11_camiseta_preta_330x212.svg',
            'description' => 'Camiseta preta com listras nos ombros e malha respirável para academia e uso casual.',
            'info' => 'Construção leve e resistente com ótimo caimento para o dia a dia.',
            'extra_info' => 'Fácil de combinar com bermudas de treino ou calças esportivas.',
            'variations' => [
                ['id' => 1001, 'size' => 'P', 'color' => 'Preto', 'stock' => 18],
                ['id' => 1002, 'size' => 'M', 'color' => 'Preto', 'stock' => 30],
                ['id' => 1003, 'size' => 'G', 'color' => 'Preto', 'stock' => 11],
            ],
        ],
        11 => [
            'id' => 11,
            'name' => 'Bermuda Azul Marinho',
            'price' => 74.90,
            'category_slug' => 'bermudas',
            'category_name' => 'Shorts e Bermudas',
            'brand' => 'Adidas',
            'image' => 'assets/images/08_bermuda_azul_330x212.svg',
            'description' => 'Bermuda esportiva azul marinho com listras brancas e tecido de secagem rápida.',
            'info' => 'Ideal para treinos funcionais, futebol society e caminhadas.',
            'extra_info' => 'Bolsos laterais profundos e cordão interno para ajuste seguro.',
            'variations' => [
                ['id' => 1101, 'size' => 'P', 'color' => 'Azul Marinho', 'stock' => 9],
                ['id' => 1102, 'size' => 'M', 'color' => 'Azul Marinho', 'stock' => 24],
                ['id' => 1103, 'size' => 'G', 'color' => 'Azul Marinho', 'stock' => 39],
            ],
        ],
        12 => [
            'id' => 12,
            'name' => 'Tênis Casual Branco',
            'price' => 259.90,
            'category_slug' => 'calcados',
            'category_name' => 'Calçados',
            'brand' => 'Adidas',
            'image' => 'assets/images/tenis_branco.svg',
            'description' => 'Tênis branco com entressola macia e design versátil para corrida leve e lifestyle.',
            'info' => 'Cabedal em mesh respirável com reforço no calcanhar para maior estabilidade.',
            'extra_info' => 'Estilo urbano e esportivo para acompanhar sua rotina dentro e fora da academia.',
            'variations' => [
                ['id' => 1201, 'size' => '38', 'color' => 'Branco', 'stock' => 33],
                ['id' => 1202, 'size' => '39', 'color' => 'Branco', 'stock' => 36],
                ['id' => 1203, 'size' => '40', 'color' => 'Branco', 'stock' => 12],
                ['id' => 1204, 'size' => '41', 'color' => 'Branco', 'stock' => 7],
            ],
        ],
        13 => [
            'id' => 13,
            'name' => 'Luva de Treino Pro',
            'price' => 59.90,
            'category_slug' => 'acessorios',
            'category_name' => 'Acessórios',
            'brand' => 'New Balance',
            'image' => 'assets/images/luva_treino.svg',
            'description' => 'Luva acolchoada para musculação e cross training com munhequeira ajustável.',
            'info' => 'Palma antiderrapante que oferece firmeza na pegada e proteção contra calos.',
            'extra_info' => 'Fechamento em velcro reforçado para maior segurança no punho.',
            'variations' => [
                ['id' => 1301, 'size' => 'U', 'color' => 'Preto', 'stock' => 17],
            ],
        ],
        14 => [
            'id' => 14,
            'name' => 'Regata Treino Preta',
            'price' => 59.90,
            'category_slug' => 'camisas',
            'category_name' => 'Camisetas e Regatas',
            'brand' => 'Under Armour',
            'image' => 'assets/images/regata_preta.svg',
            'description' => 'Regata esportiva leve com recorte anatômico para máxima ventilação durante os exercícios.',
            'info' => 'Malha de secagem rápida que evita o acúmulo de umidade.',
            'extra_info' => 'Ideal para treinos de força, corrida e atividades ao ar livre.',
            'variations' => [
                ['id' => 1401, 'size' => 'P', 'color' => 'Preto', 'stock' => 21],
                ['id' => 1402, 'size' => 'M', 'color' => 'Preto', 'stock' => 15],
                ['id' => 1403, 'size' => 'G', 'color' => 'Preto', 'stock' => 35],
            ],
        ],
        15 => [
            'id' => 15,
            'name' => 'Tênis Puma Velocity',
            'price' => 319.90,
            'category_slug' => 'calcados',
            'category_name' => 'Calçados',
            'brand' => 'Puma',
            'image' => 'assets/images/tenis_puma.svg',
            'description' => 'Tênis de corrida leve com solado branco contrastante e ótimo retorno de energia.',
            'info' => 'Cabedal respirável sem costuras aparentes para ajuste confortável.',
            'extra_info' => 'Desenvolvido para rodagens diárias, caminhadas e treinos funcionais.',
            'variations' => [
                ['id' => 1501, 'size' => '39', 'color' => 'Preto', 'stock' => 14],
                ['id' => 1502, 'size' => '40', 'color' => 'Preto', 'stock' => 28],
                ['id' => 1503, 'size' => '41', 'color' => 'Preto', 'stock' => 16],
            ],
        ],
        16 => [
            'id' => 16,
            'name' => 'Calça Jogger Treino',
            'price' => 199.90,
            'category_slug' => 'calcas',
            'category_name' => 'Calças e Leggings',
            'brand' => 'Nike',
            'image' => 'assets/images/06_camisa_esportiva_640x300.svg',
            'description' => 'Calça jogger esportiva com modelagem afunilada e tecido flexível para treinos e aquecimento.',
            'info' => 'Cós com cordão interno e bolsos com zíper para guardar seus itens essenciais.',
            'extra_info' => 'Combina com jaquetas corta-vento e tênis de corrida.',
            'variations' => [
                ['id' => 1601, 'size' => 'P', 'color' => 'Preto', 'stock' => 16],
                ['id' => 1602, 'size' => 'M', 'color' => 'Preto', 'stock' => 36],
                ['id' => 1603, 'size' => 'G', 'color' => 'Preto', 'stock' => 19],
            ],
        ],
    ];
}

function nc_format_brl(float $value): string
{
    return 'R$ ' . number_format($value, 2, ',', '.');
}

function nc_map_category_slug(string $categoryName): string
{
    $lower = mb_strtolower($categoryName, 'UTF-8');
    if (str_contains($lower, 'camis') || str_contains($lower, 'regat') || str_contains($lower, 'top')) {
        return 'camisas';
    }
    if (str_contains($lower, 'calç') && !str_contains($lower, 'calçad')) {
        return 'calcas';
    }
    if (str_contains($lower, 'bermud') || str_contains($lower, 'short')) {
        return 'bermudas';
    }
    if (str_contains($lower, 'agasalh')) {
        return 'agasalhos';
    }
    if (str_contains($lower, 'calçad')) {
        return 'calcados';
    }
    return 'acessorios';
}

function nc_get_all_products(): array
{
    $pdo = nc_get_pdo();
    if ($pdo === null) {
        return nc_seed_products();
    }

    try {
        $sql = 'SELECT p.cod_produto, p.nome, p.descricao, p.preco, p.imagem_url,
                       c.nome AS categoria_nome, m.nome AS marca_nome
                FROM produto p
                JOIN categoria c ON c.cod_categoria = p.fk_cod_categoria
                JOIN marca m ON m.cod_marca = p.fk_cod_marca
                WHERE p.ativo = 1
                ORDER BY p.cod_produto ASC';
        $stmt = $pdo->query($sql);
        $rows = $stmt->fetchAll();

        if (empty($rows)) {
            return nc_seed_products();
        }

        $seedMap = nc_seed_products();
        $products = [];
        foreach ($rows as $row) {
            $id = (int)$row['cod_produto'];
            $image = $row['imagem_url'];
            if (empty($image) || !file_exists(__DIR__ . '/../../frontend/' . ltrim((string)$image, '/'))) {
                $image = $seedMap[$id]['image'] ?? 'assets/images/01_roupa_esportiva_preta_410x414.svg';
            }

            $varStmt = $pdo->prepare(
                'SELECT cod_variacao, tamanho, cor, quantidade_estoque
                 FROM produto_variacao
                 WHERE fk_cod_produto = :id
                 ORDER BY cod_variacao ASC'
            );
            $varStmt->execute([':id' => $id]);
            $variations = [];
            foreach ($varStmt->fetchAll() as $v) {
                $variations[] = [
                    'id' => (int)$v['cod_variacao'],
                    'size' => $v['tamanho'],
                    'color' => $v['cor'],
                    'stock' => (int)$v['quantidade_estoque'],
                ];
            }

            $products[$id] = [
                'id' => $id,
                'name' => $row['nome'],
                'price' => (float)$row['preco'],
                'category_slug' => nc_map_category_slug((string)$row['categoria_nome']),
                'category_name' => $row['categoria_nome'],
                'brand' => $row['marca_nome'],
                'image' => $image,
                'description' => $row['descricao'] ?? '',
                'info' => $seedMap[$id]['info'] ?? 'Peça desenvolvida com materiais esportivos de alto desempenho e ótimo caimento.',
                'extra_info' => $seedMap[$id]['extra_info'] ?? 'Disponível para envio rápido e retirada conforme estoque.',
                'variations' => $variations,
            ];
        }

        return $products;
    } catch (PDOException $exception) {
        return nc_seed_products();
    }
}

function nc_get_home_sections(): array
{
    $products = nc_get_all_products();
    return [
        'top_row' => [
            $products[1] ?? reset($products),
            $products[3] ?? reset($products),
            $products[2] ?? reset($products),
        ],
        'showcase_grid' => [
            ['image' => 'assets/images/tenis_branco.svg', 'alt' => 'Tênis esportivo branco', 'href' => 'pages/buscar.php?categoria=tudo&q=T%C3%AAnis'],
            ['image' => 'assets/images/tenis_preto.svg', 'alt' => 'Tênis esportivo preto', 'href' => 'pages/produto.php?id=3'],
            ['image' => 'assets/images/06_camisa_esportiva_640x300.svg', 'alt' => 'Camisa esportiva preta', 'href' => 'pages/buscar.php?categoria=camisas'],
            ['image' => 'assets/images/07_bermuda_preta2_330x212.svg', 'alt' => 'Bermuda esportiva preta', 'href' => 'pages/buscar.php?categoria=bermudas'],
        ],
        'jackets_row' => [
            $products[4] ?? reset($products),
            $products[5] ?? reset($products),
            $products[6] ?? reset($products),
        ],
    ];
}

function nc_search_products(string $query = '', string $category = 'tudo'): array
{
    $all = nc_get_all_products();
    $queryNorm = mb_strtolower(trim($query), 'UTF-8');
    $categoryNorm = mb_strtolower(trim($category), 'UTF-8');

    $filtered = array_filter($all, static function (array $product) use ($queryNorm, $categoryNorm): bool {
        if ($categoryNorm !== '' && $categoryNorm !== 'tudo' && $product['category_slug'] !== $categoryNorm) {
            return false;
        }
        if ($queryNorm !== '') {
            $haystack = mb_strtolower(
                $product['name'] . ' ' . $product['brand'] . ' ' . $product['category_name'] . ' ' . $product['description'],
                'UTF-8'
            );
            return str_contains($haystack, $queryNorm);
        }
        return true;
    });

    // When default 'tudo' with empty search, prioritize the 6 cards matching the search wireframe layout
    if ($queryNorm === '' && ($categoryNorm === '' || $categoryNorm === 'tudo')) {
        $featuredOrder = [8, 3, 9, 10, 11, 12, 1, 2, 7, 4, 5, 6];
        $ordered = [];
        foreach ($featuredOrder as $fid) {
            if (isset($filtered[$fid])) {
                $ordered[] = $filtered[$fid];
                unset($filtered[$fid]);
            }
        }
        foreach ($filtered as $rest) {
            $ordered[] = $rest;
        }
        return $ordered;
    }

    return array_values($filtered);
}

function nc_get_product_by_id(int $id): ?array
{
    $all = nc_get_all_products();
    return $all[$id] ?? ($all[7] ?? null);
}

function nc_get_related_products(int $excludeId): array
{
    $all = nc_get_all_products();
    $preferredIds = [13, 14, 15];
    $related = [];
    foreach ($preferredIds as $pid) {
        if ($pid !== $excludeId && isset($all[$pid])) {
            $related[] = $all[$pid];
        }
    }
    foreach ($all as $product) {
        if (count($related) >= 3) {
            break;
        }
        if ($product['id'] !== $excludeId && !in_array($product, $related, true)) {
            $related[] = $product;
        }
    }
    return array_slice($related, 0, 3);
}
