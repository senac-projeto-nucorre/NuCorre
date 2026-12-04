<?php
/** Persistent cart and checkout. The session identifies the user; MySQL stores the data. */
require_once __DIR__ . '/catalog_service.php';

function nc_ensure_session(): void
{
    static $ready = false;
    if ($ready) return;
    if (session_status() === PHP_SESSION_NONE) {
        ini_set('session.use_strict_mode', '1');
        session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax', 'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off']);
        session_start();
    }
    $ready = true;
    unset($_SESSION['nc_cart'], $_SESSION['nc_cep'], $_SESSION['nc_checkout']); // discard legacy session-only state
    $_SESSION['nc_csrf'] ??= bin2hex(random_bytes(32));
    if (!empty($_SESSION['nc_user']['id'])) {
        $pdo = nc_get_pdo();
        $stmt = $pdo->prepare('SELECT cod_usuario, nome, email, tipo FROM usuario WHERE cod_usuario = ? AND ativo = 1');
        $stmt->execute([(int)$_SESSION['nc_user']['id']]);
        $user = $stmt->fetch();
        if (!$user) unset($_SESSION['nc_user']);
        else {
            $_SESSION['nc_user'] = ['id'=>(int)$user['cod_usuario'], 'name'=>$user['nome'], 'email'=>$user['email'], 'role'=>$user['tipo']];
            $pdo->exec('SET @usuario_logado = ' . (int)$user['cod_usuario']);
        }
    }
    if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST' && !hash_equals($_SESSION['nc_csrf'], (string)($_POST['csrf'] ?? ''))) {
        http_response_code(403);
        exit('Solicitação inválida. Volte à página e tente novamente.');
    }
}
function nc_csrf_field(): string {
    nc_ensure_session();
    return '<input type="hidden" name="csrf" value="' . htmlspecialchars($_SESSION['nc_csrf'], ENT_QUOTES, 'UTF-8') . '">';
}
function nc_user_id(): ?int { nc_ensure_session(); return isset($_SESSION['nc_user']['id']) ? (int)$_SESSION['nc_user']['id'] : null; }
function nc_require_login(): void {
    if (nc_user_id() === null) { header('Location: login.php?necessario=1'); exit; }
}
function nc_cart_id(): ?int {
    $user = nc_user_id();
    if ($user === null) return null;
    $pdo = nc_get_pdo();
    $pdo->prepare('INSERT INTO carrinho (fk_cod_usuario) VALUES (?) ON DUPLICATE KEY UPDATE cod_carrinho = cod_carrinho')->execute([$user]);
    $stmt = $pdo->prepare('SELECT cod_carrinho FROM carrinho WHERE fk_cod_usuario = ?');
    $stmt->execute([$user]);
    return (int)$stmt->fetchColumn();
}
function nc_cart_rows(int $id, bool $lock = false): array {
    $stmt = nc_get_pdo()->prepare('SELECT p.cod_produto AS product_id, v.cod_variacao AS variation_id, p.nome AS name, p.preco AS price, p.imagem_url AS image, v.tamanho AS size, v.cor AS color, CASE WHEN p.ativo = 1 THEN v.quantidade_estoque ELSE 0 END AS stock, i.quantidade AS quantity FROM item_carrinho i JOIN produto_variacao v ON v.cod_variacao = i.fk_cod_variacao JOIN produto p ON p.cod_produto = v.fk_cod_produto WHERE i.fk_cod_carrinho = ? ORDER BY v.cod_variacao' . ($lock ? ' FOR UPDATE' : ''));
    $stmt->execute([$id]);
    $items = $stmt->fetchAll();
    foreach ($items as &$item) {
        $item['key'] = $item['product_id'] . '_' . $item['variation_id'];
        $item['image'] = nc_product_image($item['image']);
    }
    return $items;
}
function nc_get_cart_items(): array { $id = nc_cart_id(); return $id === null ? [] : nc_cart_rows($id); }
function nc_get_cart_count(): int { return array_sum(array_column(nc_get_cart_items(), 'quantity')); }
function nc_lock_cart(PDO $pdo, int $id): void {
    $stmt = $pdo->prepare('SELECT cod_carrinho FROM carrinho WHERE cod_carrinho = ? FOR UPDATE'); $stmt->execute([$id]); $stmt->fetchColumn();
}
function nc_cart_change(int $productId, int $variationId, int $quantity, string $action): array {
    $id = nc_cart_id();
    if ($id === null) return ['ok'=>false,'message'=>'Entre na sua conta para usar o carrinho.'];
    $pdo = nc_get_pdo();
    try {
        $pdo->beginTransaction(); nc_lock_cart($pdo, $id);
        $stmt = $pdo->prepare('SELECT v.quantidade_estoque, p.ativo FROM produto_variacao v JOIN produto p ON p.cod_produto = v.fk_cod_produto WHERE v.cod_variacao = ? AND p.cod_produto = ? FOR UPDATE');
        $stmt->execute([$variationId,$productId]); $v = $stmt->fetch();
        if (!$v) throw new DomainException('Variação não encontrada.');
        $stmt = $pdo->prepare('SELECT quantidade FROM item_carrinho WHERE fk_cod_carrinho = ? AND fk_cod_variacao = ?');
        $stmt->execute([$id,$variationId]); $current = $stmt->fetchColumn();
        if ($action !== 'add' && $current === false) throw new DomainException('Item não encontrado no carrinho.');
        if ($action === 'add' && $quantity < 1) throw new DomainException('Quantidade inválida.');
        $new = $action === 'add' ? (int)$current + $quantity : $quantity;
        if ($new <= 0) {
            $pdo->prepare('DELETE FROM item_carrinho WHERE fk_cod_carrinho = ? AND fk_cod_variacao = ?')->execute([$id,$variationId]);
        } else {
            if (!(int)$v['ativo'] || $new > (int)$v['quantidade_estoque']) throw new DomainException('Quantidade solicitada indisponível em estoque.');
            $pdo->prepare('INSERT INTO item_carrinho (fk_cod_carrinho,fk_cod_variacao,quantidade) VALUES (?,?,?) ON DUPLICATE KEY UPDATE quantidade = VALUES(quantidade)')->execute([$id,$variationId,$new]);
        }
        $pdo->commit();
        return ['ok'=>true,'message'=>$new <= 0 ? 'Item removido do carrinho.' : ($action === 'add' ? 'Produto adicionado ao carrinho!' : 'Quantidade atualizada.')];
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) $pdo->rollBack();
        if (!$e instanceof DomainException) error_log($e->getMessage());
        return ['ok'=>false,'message'=>$e instanceof DomainException ? $e->getMessage() : 'Não foi possível atualizar o carrinho. Tente novamente.'];
    }
}
function nc_add_to_cart(int $productId,int $variationId,int $quantity=1): array { return nc_cart_change($productId,$variationId,$quantity,'add'); }
function nc_update_cart_quantity(string $key,int $quantity): array {
    if (!preg_match('/^(\d+)_(\d+)$/D',$key,$m)) return ['ok'=>false,'message'=>'Item inválido.'];
    return nc_cart_change((int)$m[1],(int)$m[2],$quantity,'update');
}
function nc_remove_from_cart(string $key): array { return nc_update_cart_quantity($key,0); }
function nc_checkout_state(): array {
    $default = ['cep'=>'','payment_method'=>'pix','customer'=>[]];
    $id = nc_cart_id(); if ($id === null) return $default;
    $stmt = nc_get_pdo()->prepare('SELECT cep, metodo, cliente_json FROM checkout_carrinho WHERE fk_cod_carrinho = ?'); $stmt->execute([$id]); $row = $stmt->fetch();
    return $row ? ['cep'=>$row['cep'],'payment_method'=>$row['metodo'],'customer'=>json_decode($row['cliente_json'] ?? '[]',true) ?: []] : $default;
}
function nc_save_checkout(string $field, $value): void {
    $id = nc_cart_id(); if ($id === null) return;
    $columns = ['cep'=>'cep','payment_method'=>'metodo','customer'=>'cliente_json'];
    if (!isset($columns[$field])) throw new InvalidArgumentException('Campo inválido.');
    $column = $columns[$field];
    if ($field === 'customer') $value = json_encode($value, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
    $pdo = nc_get_pdo();
    try {
        $pdo->beginTransaction(); nc_lock_cart($pdo,$id);
        $pdo->prepare("INSERT INTO checkout_carrinho (fk_cod_carrinho,$column) VALUES (?,?) ON DUPLICATE KEY UPDATE $column = VALUES($column)")->execute([$id,$value]);
        $pdo->commit();
    } catch (Throwable $e) { if ($pdo->inTransaction()) $pdo->rollBack(); throw $e; }
}
function nc_set_cep(string $cep): void { $cep = trim($cep); if ($cep === '' || preg_match('/^\d{5}-?\d{3}$/D',$cep)) nc_save_checkout('cep',$cep); }
function nc_totals_for(array $items,string $cep): array {
    $cents=0; foreach ($items as $item) $cents += (int)round((float)$item['price']*100)*(int)$item['quantity'];
    $shipping = $cents > 0 && $cents < 25000 && preg_match('/^\d{5}-?\d{3}$/D',$cep) ? 1990 : 0;
    return ['subtotal'=>$cents/100,'shipping'=>$shipping/100,'total'=>($cents+$shipping)/100,'has_items'=>count($items)>0,'cep'=>$cep];
}
function nc_get_cart_totals(): array { return nc_totals_for(nc_get_cart_items(), nc_checkout_state()['cep']); }
/** Creates a pending order, never declares a real payment. Existing trigger debits stock. */
function nc_place_order(string $method,int $installments=1): array {
    $user = nc_user_id(); $id = nc_cart_id();
    if ($user === null || $id === null) return ['ok'=>false,'message'=>'Entre na sua conta.'];
    $pdo = nc_get_pdo();
    try {
        $pdo->beginTransaction(); nc_lock_cart($pdo,$id);
        $items = nc_cart_rows($id,true);
        // Fetch checkout directly: avoid cart upsert inside this transaction.
        $stmt=$pdo->prepare('SELECT cep,metodo,cliente_json FROM checkout_carrinho WHERE fk_cod_carrinho=?'); $stmt->execute([$id]); $state=$stmt->fetch();
        if (!$items) throw new DomainException('Seu carrinho está vazio.');
        if (!$state || $state['metodo'] !== $method) throw new DomainException('Selecione a forma de pagamento novamente.');
        if (!in_array($method,['pix','cartao'],true) || $installments<1 || $installments>12) throw new DomainException('Forma de pagamento inválida.');
        if ($method==='cartao' && empty(json_decode($state['cliente_json'] ?? '[]',true)['email'])) throw new DomainException('Preencha os dados de contato antes de continuar.');
        foreach ($items as $item) if ((int)$item['quantity'] > (int)$item['stock']) throw new DomainException('Estoque alterado. Revise seu carrinho.');
        $totals=nc_totals_for($items,$state['cep']);
        $pdo->prepare("INSERT INTO pedido (fk_cod_usuario,status,valor_total,observacao) VALUES (?,'pendente',?,'Pagamento demonstrativo; aguardando confirmação')")->execute([$user,$totals['total']]);
        $order=(int)$pdo->lastInsertId();
        $stmt=$pdo->prepare('INSERT INTO item_pedido (fk_cod_pedido,fk_cod_variacao,quantidade,preco_unitario) VALUES (?,?,?,?)');
        foreach ($items as $item) $stmt->execute([$order,$item['variation_id'],$item['quantity'],$item['price']]);
        $pdo->prepare('INSERT INTO pedido_checkout (fk_cod_pedido,metodo,parcelas,cep,frete,cliente_json) VALUES (?,?,?,?,?,?)')->execute([$order,$method,$installments,$state['cep'],$totals['shipping'],$method==='cartao' ? $state['cliente_json'] : null]);
        $pdo->prepare('DELETE FROM item_carrinho WHERE fk_cod_carrinho=?')->execute([$id]);
        $pdo->prepare('DELETE FROM checkout_carrinho WHERE fk_cod_carrinho=?')->execute([$id]);
        $pdo->commit(); return ['ok'=>true,'id'=>$order];
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) $pdo->rollBack();
        if (!$e instanceof DomainException) error_log($e->getMessage());
        return ['ok'=>false,'message'=>$e instanceof DomainException ? $e->getMessage() : 'Não foi possível registrar o pedido. Seu carrinho foi preservado.'];
    }
}