<?php
/**
 * Session cart and checkout state service for Nu Corre.
 *
 * Enforces stock validation on the server before adding or updating items
 * (products with stock <= 0 cannot be added or purchased).
 */

require_once __DIR__ . '/catalog_service.php';

function nc_ensure_session(): void
{
    if (session_status() === PHP_SESSION_NONE && !headers_sent()) {
        session_start();
    }
    if (!isset($_SESSION['nc_cart']) || !is_array($_SESSION['nc_cart'])) {
        $_SESSION['nc_cart'] = [];
    }
    if (!isset($_SESSION['nc_cep'])) {
        $_SESSION['nc_cep'] = '';
    }
    if (!isset($_SESSION['nc_checkout']) || !is_array($_SESSION['nc_checkout'])) {
        $_SESSION['nc_checkout'] = [
            'payment_method' => 'pix',
            'cep' => '',
            'customer' => [],
        ];
    }
}

function nc_add_to_cart(int $productId, int $variationId, int $quantity = 1): array
{
    nc_ensure_session();

    if ($quantity < 1) {
        return ['ok' => false, 'message' => 'Quantidade inválida.'];
    }

    $product = nc_get_product_by_id($productId);
    if ($product === null || $product['id'] !== $productId) {
        return ['ok' => false, 'message' => 'Produto não encontrado.'];
    }

    $selectedVariation = null;
    foreach ($product['variations'] as $variation) {
        if ((int)$variation['id'] === $variationId) {
            $selectedVariation = $variation;
            break;
        }
    }

    if ($selectedVariation === null && !empty($product['variations'])) {
        foreach ($product['variations'] as $variation) {
            if ((int)$variation['stock'] > 0) {
                $selectedVariation = $variation;
                break;
            }
        }
    }

    if ($selectedVariation === null || (int)$selectedVariation['stock'] <= 0) {
        return ['ok' => false, 'message' => 'Produto sem estoque disponível para esta variação.'];
    }

    $key = $productId . '_' . $selectedVariation['id'];
    $currentQty = $_SESSION['nc_cart'][$key]['quantity'] ?? 0;
    $newQty = $currentQty + $quantity;

    if ($newQty > (int)$selectedVariation['stock']) {
        return [
            'ok' => false,
            'message' => 'Quantidade solicitada excede o estoque disponível (' . (int)$selectedVariation['stock'] . ' un.).',
        ];
    }

    $_SESSION['nc_cart'][$key] = [
        'key' => $key,
        'product_id' => $productId,
        'variation_id' => (int)$selectedVariation['id'],
        'name' => $product['name'],
        'price' => (float)$product['price'],
        'image' => $product['image'],
        'size' => $selectedVariation['size'],
        'color' => $selectedVariation['color'],
        'stock' => (int)$selectedVariation['stock'],
        'quantity' => $newQty,
    ];

    return ['ok' => true, 'message' => 'Produto adicionado ao carrinho!'];
}

function nc_update_cart_quantity(string $key, int $quantity): array
{
    nc_ensure_session();

    if (!isset($_SESSION['nc_cart'][$key])) {
        return ['ok' => false, 'message' => 'Item não encontrado no carrinho.'];
    }

    if ($quantity <= 0) {
        unset($_SESSION['nc_cart'][$key]);
        return ['ok' => true, 'message' => 'Item removido do carrinho.'];
    }

    $stock = (int)$_SESSION['nc_cart'][$key]['stock'];
    if ($quantity > $stock) {
        return ['ok' => false, 'message' => 'Estoque máximo disponível: ' . $stock . ' unidades.'];
    }

    $_SESSION['nc_cart'][$key]['quantity'] = $quantity;
    return ['ok' => true, 'message' => 'Quantidade atualizada.'];
}

function nc_remove_from_cart(string $key): void
{
    nc_ensure_session();
    unset($_SESSION['nc_cart'][$key]);
}

function nc_get_cart_items(): array
{
    nc_ensure_session();
    return array_values($_SESSION['nc_cart']);
}

function nc_get_cart_count(): int
{
    nc_ensure_session();
    $count = 0;
    foreach ($_SESSION['nc_cart'] as $item) {
        $count += (int)$item['quantity'];
    }
    return $count;
}

function nc_get_cart_totals(): array
{
    nc_ensure_session();
    $subtotal = 0.0;
    foreach ($_SESSION['nc_cart'] as $item) {
        $subtotal += ((float)$item['price']) * ((int)$item['quantity']);
    }

    $cep = trim((string)($_SESSION['nc_cep'] ?? ''));
    $shipping = 0.0;
    if ($subtotal > 0 && preg_match('/^\d{5}-?\d{3}$/', $cep)) {
        $shipping = $subtotal >= 250.0 ? 0.0 : 19.90;
    }

    return [
        'subtotal' => $subtotal,
        'shipping' => $shipping,
        'total' => $subtotal + $shipping,
        'has_items' => $subtotal > 0,
        'cep' => $cep,
    ];
}

function nc_set_cep(string $cep): void
{
    nc_ensure_session();
    $_SESSION['nc_cep'] = substr(trim($cep), 0, 12);
    $_SESSION['nc_checkout']['cep'] = $_SESSION['nc_cep'];
}

function nc_clear_cart(): void
{
    nc_ensure_session();
    $_SESSION['nc_cart'] = [];
}
