<?php
require_once __DIR__.'/../../../backend/services/admin_service.php';
$adminId=nc_admin_require(); $pdo=nc_get_pdo(); $page='produtos'; $title='Cadastro de produtos';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    try {
        $action=$_POST['action']??'';
        if ($action==='create') { $id=nc_admin_create_product($pdo,$adminId,$_POST,$_FILES['foto']??[]); nc_admin_flash('success','Produto cadastrado. Código: '.$id.'. Já está disponível na busca da loja.'); }
        elseif ($action==='update') { $id=nc_admin_int($_POST['id']??null,1,2147483647,'produto'); nc_admin_update_product($pdo,$id,$_POST); nc_admin_flash('success','Alterações processadas.'); }
        else throw new DomainException('Ação inválida.');
    } catch (Throwable $e) { nc_admin_flash('error',nc_admin_error($e)); }
    nc_admin_redirect('cadastro_produtos.php');
}
$products=nc_admin_products($pdo); $categories=$pdo->query('SELECT cod_categoria,nome FROM categoria ORDER BY nome')->fetchAll(); $brands=$pdo->query('SELECT cod_marca,nome FROM marca ORDER BY nome')->fetchAll();
$q=trim(is_string($_GET['q']??null)?$_GET['q']:''); $category=filter_var($_GET['categoria']??0,FILTER_VALIDATE_INT)?:0;
$filtered=array_filter($products,fn($p)=>(!$category||(int)$p['fk_cod_categoria']===$category)&&($q===''||mb_stripos($p['nome'],$q,0,'UTF-8')!==false));
$active=array_filter($products,fn($p)=>(bool)$p['ativo']); $stock=array_sum(array_column($active,'estoque')); $low=count(array_filter($active,fn($p)=>(int)$p['estoque']<=5));
require __DIR__.'/_layout.php'; crm_header($page,$title);
?>
<div class="metrics"><?php crm_metric(count($active),'Produtos ativos'); crm_metric(count($categories),'Categorias cadastradas'); crm_metric($stock,'Unidades em estoque (ativos)'); crm_metric($low,'Produtos com estoque baixo (≤ 5)'); ?></div>
<form class="toolbar" method="get"><input name="q" aria-label="Buscar produto" placeholder="Buscar produtos por nome" value="<?= crm_e($q) ?>"><select name="categoria" aria-label="Categoria"><option value="0">Todas as categorias</option><?php foreach($categories as $c): ?><option value="<?= (int)$c['cod_categoria'] ?>"<?= crm_selected($category,$c['cod_categoria']) ?>><?= crm_e($c['nome']) ?></option><?php endforeach; ?></select><button class="outline">Buscar</button></form>
<div class="split products"><div class="table-wrap"><table><thead><tr><th>Produtos cadastrados</th><th>Estoque</th><th>Categoria</th><th>Status</th><th>Preço unitário</th></tr></thead><tbody>
<?php foreach($filtered as $p): ?><tr><td><details><summary><?= crm_e($p['nome']) ?></summary><form class="inline-edit" method="post"><?= nc_csrf_field() ?><input type="hidden" name="action" value="update"><input type="hidden" name="id" value="<?= (int)$p['cod_produto'] ?>"><small><?= crm_e($p['marca']) ?> · #<?= (int)$p['cod_produto'] ?></small><label>Preço (R$)<input name="preco" type="number" min="0.01" max="99999999.99" step="0.01" value="<?= crm_e($p['preco']) ?>" required></label><label>Status<select name="ativo"><option value="1"<?= crm_selected($p['ativo'],1) ?>>Ativo</option><option value="0"<?= crm_selected($p['ativo'],0) ?>>Inativo</option></select></label><button>Salvar</button><?php if($p['ativo']): ?><a href="../produto.php?id=<?= (int)$p['cod_produto'] ?>">Ver na loja</a><?php endif; ?></form></details></td><td><?= (int)$p['estoque'] ?></td><td><?= crm_e($p['categoria']) ?></td><td><span class="status <?= $p['ativo']?'ativo':'inativo' ?>"><?= $p['ativo']?'Ativo':'Inativo' ?></span></td><td><?= crm_money($p['preco']) ?></td></tr><?php endforeach; ?>
<?php if(!$filtered): ?><tr><td colspan="5">Nenhum produto encontrado.</td></tr><?php endif; ?></tbody></table></div>
<aside class="panel"><small class="eyebrow">NOVO ITEM</small><h2>Cadastrar novo produto</h2><form method="post" enctype="multipart/form-data"><?= nc_csrf_field() ?><input type="hidden" name="action" value="create">
<label>Nome do produto<input name="nome" maxlength="120" placeholder="Ex: Regata Dry-fit Velocity" required></label>
<label>Categoria<select name="categoria" required><option value="">Selecione</option><?php foreach($categories as $c): ?><option value="<?= (int)$c['cod_categoria'] ?>"><?= crm_e($c['nome']) ?></option><?php endforeach; ?></select></label>
<label>Marca<select name="marca" required><option value="">Selecione</option><?php foreach($brands as $b): ?><option value="<?= (int)$b['cod_marca'] ?>"><?= crm_e($b['nome']) ?></option><?php endforeach; ?></select></label>
<div class="two"><label>Preço (R$)<input name="preco" type="number" min="0.01" max="99999999.99" step="0.01" placeholder="189.90" required></label><label>Estoque por tamanho<input name="estoque" type="number" min="0" max="1000000" value="0" required></label></div>
<label>Cor<input name="cor" maxlength="30" placeholder="Preto" required></label>
<fieldset><legend>Tamanhos disponíveis</legend><div class="sizes"><?php foreach(['PP','P','M','G','GG','XG','36','37','38','39','40','41','42','43','44','U'] as $size): ?><label><input type="checkbox" name="tamanhos[]" value="<?= $size ?>"><?= $size ?></label><?php endforeach; ?></div></fieldset>
<label>Descrição curta<textarea name="descricao" maxlength="2000" placeholder="Tecido respirável, modelagem ergonômica..."></textarea></label>
<label>Foto do produto<input type="file" name="foto" accept="image/jpeg,image/png,image/webp"><small>JPG, PNG ou WebP · até 5 MB</small></label><button>Cadastrar produto</button></form></aside></div>
<?php crm_footer(); ?>
