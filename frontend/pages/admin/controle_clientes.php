<?php
require_once __DIR__.'/../../../backend/services/admin_service.php';
$adminId=nc_admin_require(); $pdo=nc_get_pdo();
$page='clientes'; $title='Controle de clientes';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $id=null;
    try {
        $action=$_POST['action']??'';
        if ($action==='create') { $id=nc_admin_save_client($pdo,$_POST); nc_admin_flash('success','Cliente cadastrado com sucesso.'); }
        elseif ($action==='update' || $action==='note') {
            $id=nc_admin_int($_POST['id']??null,1,2147483647,'cliente');
            if ($action==='update') { nc_admin_save_client($pdo,$_POST,$id); nc_admin_flash('success','Cliente atualizado.'); }
            else { nc_admin_note($pdo,$id,$adminId,$_POST); nc_admin_flash('success','Histórico registrado.'); }
        } else throw new DomainException('Ação inválida.');
    } catch (Throwable $e) { nc_admin_flash('error',nc_admin_error($e)); }
    nc_admin_redirect('controle_clientes.php'.($id?'?id='.$id:($action==='create'?'?novo=1':'')));
}
try { $clients=nc_admin_clients($pdo); } catch (PDOException $e) { error_log((string)$e); http_response_code(503); exit('CRM indisponível. Confira se a migração 003_admin_crm.sql foi importada.'); }
$q=trim(is_string($_GET['q']??null)?$_GET['q']:'');
$status=$_GET['status']??''; if(!in_array($status,['ativo','inativo','vip'],true)) $status='';
$selectedId=filter_var($_GET['id']??null,FILTER_VALIDATE_INT); $new=isset($_GET['novo']);
$filtered=array_values(array_filter($clients,fn($c)=>($status===''||$c['crm_status']===$status)&&($q===''||mb_stripos($c['nome'].' '.$c['email'],$q,0,'UTF-8')!==false)));
$selected=null; foreach($clients as $c) if((int)$c['cod_usuario']===$selectedId) $selected=$c;
if(!$selected && !$new && $filtered) $selected=$filtered[0];
$revenue=array_sum(array_column($clients,'total_gasto')); $inactive=count(array_filter($clients,fn($c)=>!$c['ativo']));
$notes=$selected&&!$new?nc_admin_history($pdo,(int)$selected['cod_usuario']):[];
$orders=$selected&&!$new?nc_admin_orders($pdo,(int)$selected['cod_usuario']):[];
if ($selected && !$new && !$selected['cidade']) {
    foreach ($orders as $order) {
        $contact=json_decode($order['cliente_json']??'null',true);
        if (is_array($contact) && !empty($contact['cidade']) && is_string($contact['cidade'])) { $selected['cidade']=$contact['cidade']; break; }
    }
}
require __DIR__.'/_layout.php'; crm_header($page,$title);
?>
<div class="metrics"><?php crm_metric(count($clients),'Clientes cadastrados'); crm_metric(crm_money($revenue),'Receita total confirmada'); crm_metric(crm_money($clients?$revenue/count($clients):0),'Gasto médio por cliente'); crm_metric($inactive,'Clientes inativos'); ?></div>
<form class="toolbar" method="get"><input name="q" aria-label="Buscar cliente" placeholder="Buscar por nome ou e-mail" value="<?= crm_e($q) ?>"><select name="status" aria-label="Filtrar status"><option value="">Todos os status</option><?php foreach(['ativo','inativo','vip'] as $s): ?><option value="<?= $s ?>"<?= crm_selected($status,$s) ?>><?= crm_status($s) ?></option><?php endforeach; ?></select><button class="outline">Buscar</button><a class="button outline" href="?novo=1">Novo cliente</a></form>
<div class="split clients"><div class="table-wrap"><table><thead><tr><th>Cliente</th><th>Status</th><th>Total gasto</th></tr></thead><tbody>
<?php foreach($filtered as $c): ?><tr class="<?= !$new&&$selected&&$selected['cod_usuario']===$c['cod_usuario']?'chosen':'' ?>"><td><a href="?<?= crm_e(http_build_query(['q'=>$q,'status'=>$status,'id'=>$c['cod_usuario']])) ?>"><?= crm_e($c['nome']) ?></a></td><td><span class="status <?= crm_e($c['crm_status']) ?>"><?= crm_status($c['crm_status']) ?></span></td><td><?= crm_money($c['total_gasto']) ?></td></tr><?php endforeach; ?>
<?php if(!$filtered): ?><tr><td colspan="3">Nenhum cliente encontrado.</td></tr><?php endif; ?></tbody></table></div>
<aside class="panel">
<?php if($new): ?><h2>Novo cliente</h2><form method="post"><?= nc_csrf_field() ?><input type="hidden" name="action" value="create"><?php crm_client_fields([],true); ?><a class="button dark" href="controle_clientes.php">Cancelar</a><button>Salvar cliente</button></form>
<?php elseif($selected): $id=(int)$selected['cod_usuario']; ?>
<h2><?= crm_e($selected['nome']) ?></h2><p>E-mail: <?= crm_e($selected['email']) ?><br>Cidade: <?= crm_e($selected['cidade']?:'Não informada') ?><br>Telefone: <?= crm_e($selected['telefone']?:'Não informado') ?><br>Total gasto: <?= crm_money($selected['total_gasto']) ?></p>
<h3>Histórico</h3><div class="history"><?php foreach($notes as $n): ?><p><small><?= crm_e($n['data_registro']) ?> · <?= crm_e($n['admin']) ?></small><br><?= nl2br(crm_e($n['mensagem'])) ?></p><?php endforeach; ?><?php if(!$notes): ?><p>Sem registros de atendimento.</p><?php endif; ?></div>
<form method="post"><?= nc_csrf_field() ?><input type="hidden" name="action" value="note"><input type="hidden" name="id" value="<?= $id ?>"><label class="sr-only" for="mensagem">Anotação</label><textarea id="mensagem" name="mensagem" maxlength="1000" required placeholder="Escreva uma observação sobre o cliente"></textarea><button>Registrar no histórico</button></form>
<details><summary>Pedidos (<?= count($orders) ?>)</summary><div class="history"><?php foreach($orders as $o): ?><p>Pedido #<?= (int)$o['cod_pedido'] ?> · <?= crm_e($o['status']) ?><br><?= crm_money($o['valor_total']) ?> · <?= crm_e($o['data_pedido']) ?><?php if($o['cep']): ?><br>CEP: <?= crm_e($o['cep']) ?><?php endif; ?></p><?php endforeach; ?><?php if(!$orders): ?><p>Nenhum pedido.</p><?php endif; ?></div></details>
<details><summary>Editar cliente</summary><form method="post"><?= nc_csrf_field() ?><input type="hidden" name="action" value="update"><input type="hidden" name="id" value="<?= $id ?>"><?php crm_client_fields($selected); ?><button>Salvar alterações</button></form></details>
<?php else: ?><p>Selecione um cliente ou cadastre um novo.</p><?php endif; ?>
</aside></div>
<?php crm_footer(); ?>
