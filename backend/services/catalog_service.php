<?php
require_once __DIR__ . "/../config/connection.php";

function nc_product_image(?string $image): string {
    $image = ltrim((string)$image, "/");
    return preg_match("~^assets/images/[a-zA-Z0-9_.-]+$~D", $image) && is_file(__DIR__."/../../frontend/".$image) ? $image : "assets/images/01_roupa_esportiva_preta_410x414.svg";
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

        $products = [];
        foreach ($rows as $row) {
            $id = (int)$row['cod_produto'];
            $image = nc_product_image($row['imagem_url']);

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
                'info' => 'Peça desenvolvida com materiais esportivos de alto desempenho e ótimo caimento.',
                'extra_info' => 'Disponível para envio rápido e retirada conforme estoque.',
                'variations' => $variations,
            ];
        }

        return $products;
    } catch (PDOException $exception) {
        error_log($exception->getMessage()); http_response_code(503); exit('Catálogo indisponível. Confira a importação do banco.');
    }
}

function nc_get_home_sections(): array
{
    $products = nc_get_all_products();
    return [
        'top_row' => array_values(array_filter([
            $products[7] ?? null,
            $products[2] ?? null,
            $products[8] ?? null,
        ])),
        'showcase_grid' => [
            ['image' => 'assets/images/tenis_branco.svg', 'alt' => 'Tênis esportivo branco', 'href' => 'pages/buscar.php?categoria=tudo&q=T%C3%AAnis'],
            ['image' => 'assets/images/tenis_preto.svg', 'alt' => 'Tênis esportivo preto', 'href' => 'pages/produto.php?id=2'],
            ['image' => 'assets/images/06_camisa_esportiva_640x300.svg', 'alt' => 'Camisa esportiva preta', 'href' => 'pages/buscar.php?categoria=camisas'],
            ['image' => 'assets/images/07_bermuda_preta2_330x212.svg', 'alt' => 'Bermuda esportiva preta', 'href' => 'pages/buscar.php?categoria=bermudas'],
        ],
        'jackets_row' => array_values(array_filter([
            $products[10] ?? null,
            $products[11] ?? null,
            $products[12] ?? null,
        ])),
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
        $featuredOrder = [1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12];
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
    return $all[$id] ?? null;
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