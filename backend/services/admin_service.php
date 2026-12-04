<?php
require_once __DIR__ . '/cart_service.php';

function nc_admin_require(): int {
    nc_ensure_session();
    header('Cache-Control: no-store');
    if (nc_user_id() === null) {
        header('Location: ../login.php?necessario=1'); exit;
    }
    if (($_SESSION['nc_user']['role'] ?? '') !== 'administrador') {
        http_response_code(403); exit('Acesso restrito a administradores.');
    }
    return nc_user_id();
}
function nc_admin_e($value): string {
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
function nc_admin_text($value, int $max, string $label, bool $required = true): string {
    if (!is_string($value)) throw new DomainException('Campo inválido: ' . $label);
    $value = trim($value);
    if (($required && $value === '') || mb_strlen($value, 'UTF-8') > $max) throw new DomainException('Confira o campo ' . $label . '.');
    return $value;
}
function nc_admin_int($value, int $min, int $max, string $label): int {
    $n = filter_var($value, FILTER_VALIDATE_INT, ['options'=>['min_range'=>$min,'max_range'=>$max]]);
    if ($n === false) throw new DomainException('Confira o campo ' . $label . '.');
    return $n;
}
function nc_admin_price($value): string {
    $value = is_string($value) ? str_replace(',', '.', trim($value)) : '';
    if (!preg_match('/^\d{1,8}(?:\.\d{1,2})?$/D', $value) || (float)$value <= 0) throw new DomainException('Informe um preço válido, maior que zero.');
    return number_format((float)$value, 2, '.', '');
}
function nc_admin_flash(string $type, string $message): void { $_SESSION['nc_admin_flash'] = [$type, $message]; }
function nc_admin_take_flash(): ?array { $f = $_SESSION['nc_admin_flash'] ?? null; unset($_SESSION['nc_admin_flash']); return $f; }
function nc_admin_redirect(string $url): void { header('Location: ' . $url, true, 303); exit; }
function nc_admin_error(Throwable $e): string {
    if ($e instanceof DomainException) return $e->getMessage();
    error_log((string)$e);
    if ($e instanceof PDOException && ($e->errorInfo[1] ?? 0) == 1062) return 'Já existe um registro com esses dados (e-mail ou nome/marca).';
    return 'Não foi possível salvar. Confira a configuração e o log de erros do Apache.';
}
function nc_admin_clients(PDO $pdo): array {
    return $pdo->query("SELECT u.cod_usuario,u.nome,u.email,u.telefone,u.ativo,c.cidade,COALESCE(c.vip,0) AS vip,
        CASE WHEN u.ativo=0 THEN 'inativo' WHEN c.vip=1 THEN 'vip' ELSE 'ativo' END AS crm_status,
        COALESCE(p.total,0) AS total_gasto
        FROM usuario u LEFT JOIN crm_cliente c ON c.fk_cod_usuario=u.cod_usuario
        LEFT JOIN (SELECT fk_cod_usuario,SUM(valor_total) AS total FROM pedido WHERE status IN ('pago','em_separacao','enviado','entregue') GROUP BY fk_cod_usuario) p ON p.fk_cod_usuario=u.cod_usuario
        WHERE u.tipo='cliente' ORDER BY u.nome,u.cod_usuario")->fetchAll();
}
function nc_admin_client_status($status): array {
    if (!in_array($status,['ativo','inativo','vip'],true)) throw new DomainException('Status inválido.');
    return [$status==='inativo'?0:1,$status==='vip'?1:0];
}
function nc_admin_save_client(PDO $pdo, array $data, ?int $id = null): int {
    $name = nc_admin_text($data['nome'] ?? '',100,'nome');
    $email = nc_admin_text($data['email'] ?? '',120,'e-mail');
    if (!filter_var($email,FILTER_VALIDATE_EMAIL)) throw new DomainException('E-mail inválido.');
    $city = nc_admin_text($data['cidade'] ?? '',100,'cidade',false);
    $phone = nc_admin_text($data['telefone'] ?? '',20,'telefone',false);
    [$active,$vip] = nc_admin_client_status($data['status'] ?? '');
    $hash = null;
    if ($id === null) {
        $password = $data['senha'] ?? '';
        if (!is_string($password) || strlen($password)<8 || strlen($password)>72 || str_contains($password,chr(0))) throw new DomainException('Use uma senha inicial de 8 a 72 bytes.');
        $hash = password_hash($password,PASSWORD_DEFAULT);
    }
    $pdo->beginTransaction();
    try {
        if ($id === null) {
            $pdo->prepare("INSERT INTO usuario(nome,email,senha_hash,telefone,tipo,ativo) VALUES (?,?,?,?,'cliente',?)")->execute([$name,$email,$hash,$phone?:null,$active]);
            $id = (int)$pdo->lastInsertId();
        } else {
            nc_admin_lock_client($pdo,$id);
            $pdo->prepare("UPDATE usuario SET nome=?,email=?,telefone=?,ativo=? WHERE cod_usuario=? AND tipo='cliente'")->execute([$name,$email,$phone?:null,$active,$id]);
        }
        $pdo->prepare('INSERT INTO crm_cliente(fk_cod_usuario,cidade,vip) VALUES (?,?,?) ON DUPLICATE KEY UPDATE cidade=VALUES(cidade),vip=VALUES(vip)')->execute([$id,$city?:null,$vip]);
        $pdo->commit(); return $id;
    } catch (Throwable $e) { if ($pdo->inTransaction()) $pdo->rollBack(); throw $e; }
}
function nc_admin_lock_client(PDO $pdo, int $id): void {
    $s = $pdo->prepare("SELECT cod_usuario FROM usuario WHERE cod_usuario=? AND tipo='cliente' FOR UPDATE"); $s->execute([$id]);
    if (!$s->fetchColumn()) throw new DomainException('Cliente não encontrado.');
}
function nc_admin_note(PDO $pdo,int $id,int $admin,array $data): void {
    $note=nc_admin_text($data['mensagem']??'',1000,'histórico');
    $pdo->beginTransaction();
    try {
        nc_admin_lock_client($pdo,$id);
        $pdo->prepare('INSERT INTO crm_historico(fk_cod_cliente,fk_cod_admin,mensagem) VALUES (?,?,?)')->execute([$id,$admin,$note]);
        $pdo->commit();
    } catch (Throwable $e) { if ($pdo->inTransaction()) $pdo->rollBack(); throw $e; }
}
function nc_admin_history(PDO $pdo,int $id): array {
    $s=$pdo->prepare('SELECT h.mensagem,h.data_registro,u.nome AS admin FROM crm_historico h JOIN usuario u ON u.cod_usuario=h.fk_cod_admin WHERE h.fk_cod_cliente=? ORDER BY h.data_registro DESC,h.cod_historico DESC'); $s->execute([$id]); return $s->fetchAll();
}
function nc_admin_orders(PDO $pdo,int $id): array {
    $s=$pdo->prepare('SELECT p.cod_pedido,p.data_pedido,p.status,p.valor_total,pc.cep,pc.cliente_json FROM pedido p LEFT JOIN pedido_checkout pc ON pc.fk_cod_pedido=p.cod_pedido WHERE p.fk_cod_usuario=? ORDER BY p.data_pedido DESC,p.cod_pedido DESC'); $s->execute([$id]); return $s->fetchAll();
}
function nc_admin_products(PDO $pdo): array {
    return $pdo->query('SELECT p.cod_produto,p.nome,p.preco,p.ativo,c.nome AS categoria,m.nome AS marca,p.fk_cod_categoria,COALESCE(v.estoque,0) AS estoque FROM produto p JOIN categoria c ON c.cod_categoria=p.fk_cod_categoria JOIN marca m ON m.cod_marca=p.fk_cod_marca LEFT JOIN (SELECT fk_cod_produto,SUM(quantidade_estoque) AS estoque FROM produto_variacao GROUP BY fk_cod_produto) v ON v.fk_cod_produto=p.cod_produto ORDER BY p.cod_produto DESC')->fetchAll();
}
function nc_admin_upload(array $file): ?string {
    if (($file['error']??UPLOAD_ERR_NO_FILE)===UPLOAD_ERR_NO_FILE) return null;
    if (($file['error']??null)!==UPLOAD_ERR_OK || !is_uploaded_file($file['tmp_name']) || $file['size']>5*1024*1024) throw new DomainException('Foto inválida ou maior que 5 MB.');
    $types=['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp'];
    $info=@getimagesize($file['tmp_name']);
    $mime=(new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
    if (!$info || !isset($types[$mime]) || $info['mime']!==$mime || $info[0]>6000 || $info[1]>6000) throw new DomainException('Envie uma imagem JPG, PNG ou WebP válida (até 6000 px por lado).');
    $path='assets/images/admin_'.bin2hex(random_bytes(16)).'.'.$types[$mime];
    if (!move_uploaded_file($file['tmp_name'],__DIR__.'/../../frontend/'.$path)) throw new DomainException('Não foi possível salvar a imagem. Confira a permissão da pasta assets/images.');
    return $path;
}
function nc_admin_create_product(PDO $pdo,int $admin,array $data,array $file): int {
    $name=nc_admin_text($data['nome']??'',120,'nome');
    $desc=nc_admin_text($data['descricao']??'',2000,'descrição',false);
    $color=nc_admin_text($data['cor']??'',30,'cor');
    $price=nc_admin_price($data['preco']??'');
    $category=nc_admin_int($data['categoria']??null,1,2147483647,'categoria');
    $brand=nc_admin_int($data['marca']??null,1,2147483647,'marca');
    $stock=nc_admin_int($data['estoque']??null,0,1000000,'estoque por tamanho');
    $allowed=['PP','P','M','G','GG','XG','36','37','38','39','40','41','42','43','44','U'];
    $sizes=$data['tamanhos']??[];
    if (!is_array($sizes) || !$sizes || count($sizes)>count($allowed)) throw new DomainException('Selecione ao menos um tamanho.');
    foreach($sizes as $size) if (!in_array($size,$allowed,true)) throw new DomainException('Tamanho inválido.');
    $sizes=array_unique($sizes);
    $image=null;
    try {
        $pdo->beginTransaction();
        $image=nc_admin_upload($file);
        $pdo->prepare('INSERT INTO produto(nome,descricao,preco,fk_cod_categoria,fk_cod_marca,fk_cod_usuario_cadastro,imagem_url) VALUES (?,?,?,?,?,?,?)')->execute([$name,$desc?:null,$price,$category,$brand,$admin,$image]);
        $id=(int)$pdo->lastInsertId();
        $s=$pdo->prepare('INSERT INTO produto_variacao(fk_cod_produto,sku,tamanho,cor,quantidade_estoque) VALUES (?,?,?,?,?)');
        foreach($sizes as $size) $s->execute([$id,'NC-'.$id.'-'.$size,$size,$color,$stock]);
        $pdo->commit(); return $id;
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) $pdo->rollBack();
        if ($image!==null) @unlink(__DIR__.'/../../frontend/'.$image);
        throw $e;
    }
}
function nc_admin_update_product(PDO $pdo,int $id,array $data): void {
    $price=nc_admin_price($data['preco']??'');
    $active=nc_admin_int($data['ativo']??null,0,1,'status');
    $pdo->beginTransaction();
    try {
        $s=$pdo->prepare('SELECT cod_produto FROM produto WHERE cod_produto=? FOR UPDATE'); $s->execute([$id]);
        if (!$s->fetchColumn()) throw new DomainException('Produto não encontrado.');
        $pdo->prepare('UPDATE produto SET preco=?,ativo=? WHERE cod_produto=? AND (preco<>? OR ativo<>?)')->execute([$price,$active,$id,$price,$active]);
        $pdo->commit();
    } catch (Throwable $e) { if ($pdo->inTransaction()) $pdo->rollBack(); throw $e; }
}
