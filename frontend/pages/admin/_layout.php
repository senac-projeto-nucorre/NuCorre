<?php
// Shared view only; direct requests must not expose any data.
if (!isset($adminId,$page,$title)) { http_response_code(404); exit; }
function crm_e($v): string { return nc_admin_e($v); }
function crm_money($v): string { return nc_format_brl((float)$v); }
function crm_selected($a,$b): string { return (string)$a===(string)$b?' selected':''; }
function crm_status($status): string { return ['ativo'=>'Ativo','inativo'=>'Inativo','vip'=>'VIP'][$status]??$status; }
function crm_metric($number,$label): void { ?>
    <div class="metric"><strong><?= crm_e($number) ?></strong><span><?= crm_e($label) ?></span></div>
<?php }
function crm_header(string $page,string $title): void { ?>
<!doctype html><html lang="pt-BR"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title><?= crm_e($title) ?> | NuCorre</title>
<link rel="stylesheet" href="../../css/admin.css"></head><body>
<header class="crm-header"><div><strong>NuCorre - CRM</strong><span>relacionamento com cliente</span></div><nav aria-label="Administração"><a class="<?= $page==='clientes'?'current':'' ?>" href="controle_clientes.php">Clientes</a><a class="<?= $page==='produtos'?'current':'' ?>" href="cadastro_produtos.php">Produtos</a><a href="../../index.php">Loja</a><a href="../login.php">Minha conta</a></nav></header>
<main class="crm-main"><h1><?= crm_e($title) ?></h1>
<?php $flash=nc_admin_take_flash(); if($flash): ?><div role="status" class="flash <?= $flash[0]==='error'?'error':'success' ?>"><?= crm_e($flash[1]) ?></div><?php endif; }
function crm_footer(): void { ?></main></body></html><?php }
function crm_client_fields(array $c=[],bool $new=false): void { ?>
<label>Nome<input name="nome" maxlength="100" required value="<?= crm_e($c['nome']??'') ?>"></label>
<label>E-mail<input type="email" name="email" maxlength="120" required value="<?= crm_e($c['email']??'') ?>"></label>
<label>Cidade<input name="cidade" maxlength="100" value="<?= crm_e($c['cidade']??'') ?>"></label>
<label>Telefone<input type="tel" name="telefone" maxlength="20" value="<?= crm_e($c['telefone']??'') ?>"></label>
<?php if($new): ?><label>Senha inicial<input type="password" name="senha" minlength="8" maxlength="72" autocomplete="new-password" required></label><?php endif; ?>
<label>Status<select name="status"><?php foreach(['ativo','inativo','vip'] as $status): ?><option value="<?= $status ?>"<?= crm_selected($c['crm_status']??'ativo',$status) ?>><?= crm_status($status) ?></option><?php endforeach; ?></select></label>
<?php }
