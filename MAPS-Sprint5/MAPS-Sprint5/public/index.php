<?php
session_start();
require __DIR__.'/../src/db.php'; require __DIR__.'/../src/validation.php';
function e($v){return htmlspecialchars((string)$v,ENT_QUOTES,'UTF-8');}
function nullable($v){return $v===''?null:$v;}
$_SESSION['csrf'] ??= bin2hex(random_bytes(32));
$errors=[];$v=[];$rows=[];$sizes=[];$pdo=null;$notice=$_SESSION['notice']??'';unset($_SESSION['notice']);
$year=isset($_GET['year']) && is_string($_GET['year']) ? $_GET['year'] : '';
try {
 $pdo=db(); $sizes=$pdo->query('SELECT code FROM band_sizes ORDER BY code')->fetchAll(PDO::FETCH_COLUMN);
 if($_SERVER['REQUEST_METHOD']==='POST'){
  [$v,$errors]=validate($_POST,$sizes);
  if(!is_string($_POST['csrf']??null)||!hash_equals($_SESSION['csrf'],$_POST['csrf'])) $errors[]='Session expired. Reload and try again.';
  if(!$errors){
   $pdo->beginTransaction();
   $y=(int)substr($v['date'],0,4);
   $q=$pdo->prepare('SELECT id,day_number,capture_date FROM collection_days WHERE year=? AND (day_number=? OR capture_date=?) FOR UPDATE');$q->execute([$y,$v['day'],$v['date']]);$days=$q->fetchAll(PDO::FETCH_ASSOC);
   if($days){if(count($days)!==1||(int)$days[0]['day_number']!==(int)$v['day']||$days[0]['capture_date']!==$v['date']) throw new DomainException('This date or day number conflicts with an existing collection day. Verify your entry.');$day=$days[0]['id'];}
   else {$q=$pdo->prepare('INSERT INTO collection_days(year,day_number,capture_date) VALUES (?,?,?)');$q->execute([$y,$v['day'],$v['date']]);$day=$pdo->lastInsertId();}
   $q=$pdo->prepare('INSERT INTO species(name) VALUES (?) ON DUPLICATE KEY UPDATE id=LAST_INSERT_ID(id)');$q->execute([$v['species']]);$species=$pdo->lastInsertId();
   if($v['band_number']!==''){$q=$pdo->prepare('SELECT id FROM birds WHERE day_id=? AND net_id=? AND capture_time=? AND band_number=?');$q->execute([$day,$v['net'],$v['time'],$v['band_number']]);if($q->fetch())throw new DomainException('Possible duplicate capture. Review the existing record before submitting.');}
   $q=$pdo->prepare('INSERT INTO birds(day_id,net_id,species_id,capture_time,band_number,band_size,age,sex,weight_g,wing_mm) VALUES (?,?,?,?,?,?,?,?,?,?)');$q->execute([$day,$v['net'],$species,$v['time'],nullable($v['band_number']),nullable($v['band_size']),nullable($v['age']),nullable($v['sex']),nullable($v['weight_g']),nullable($v['wing_mm'])]);
   $id=$pdo->lastInsertId();$pdo->commit();$_SESSION['notice']='Record #'.$id.' saved successfully.';header('Location: index.php');exit;
  }
 }
} catch(Throwable $ex){if($pdo && $pdo->inTransaction())$pdo->rollBack();if($ex instanceof DomainException)$errors[]=$ex->getMessage();else{error_log($ex->getMessage());$errors[]='Database/server error. Check your local database setup and try again.';}}
if($pdo){try{$sql='SELECT b.*,d.year,d.day_number,d.capture_date,s.name FROM birds b JOIN collection_days d ON b.day_id=d.id JOIN species s ON b.species_id=s.id';$args=[];if($year!==''){$sql.=' WHERE d.year=?';$args[]=$year;}$q=$pdo->prepare($sql.' ORDER BY b.id DESC');$q->execute($args);$rows=$q->fetchAll(PDO::FETCH_ASSOC);}catch(Throwable $ex){error_log($ex->getMessage());$errors[]='Unable to retrieve records.';}}
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>MAPS Bird Records</title><link rel="stylesheet" href="style.css"></head><body>
<header><div class="wrap"><strong>MAPS | Bird Monitoring</strong><nav><a href="#entry">Bird entry</a><a href="#records">Records</a></nav></div></header><main class="wrap"><h1>Bird data management</h1><p>Working prototype • 13 nets • 8 collection days per season</p><p class="info">2024: No data collected. Historical data has not yet been imported; missing records are not evidence of zero birds.</p>
<?php if($notice):?><p class="success" role="status"><?=e($notice)?></p><?php endif;?><?php if($errors):?><div class="error" role="alert"><?php foreach($errors as $err):?><p><?=e($err)?></p><?php endforeach;?></div><?php endif;?>
<section id="entry"><h2>New bird record</h2><p>Fields marked * are required.</p><form method="post" action="index.php"><input type="hidden" name="csrf" value="<?=e($_SESSION['csrf'])?>"><div class="fields">
<?php foreach(['date'=>['Collection date *','date'],'time'=>['Capture time *','time']] as $k=>$f):?><label><?=e($f[0])?><input required type="<?=$f[1]?>" name="<?=$k?>" value="<?=e($v[$k]??'')?>"></label><?php endforeach;?>
<?php foreach(['day'=>['Collection day *',8],'net'=>['Net *',13]] as $k=>$f):?><label><?=e($f[0])?><select required name="<?=$k?>"><option value="">Choose</option><?php for($i=1;$i<=$f[1];$i++):?><option value="<?=$i?>" <?=($v[$k]??'')==(string)$i?'selected':''?>><?=ucfirst($k)?> <?=$i?></option><?php endfor;?></select></label><?php endforeach;?>
<?php foreach(['species'=>['Species *',100],'band_number'=>['Band number',50],'age'=>['Age',30],'sex'=>['Sex',30]] as $k=>$f):?><label><?=e($f[0])?><input name="<?=$k?>" maxlength="<?=$f[1]?>" <?=$k==='species'?'required':''?> value="<?=e($v[$k]??'')?>"></label><?php endforeach;?>
<label>Band size<select name="band_size"><option value="">Not specified</option><?php foreach($sizes as $s):?><option value="<?=e($s)?>" <?=($v['band_size']??'')===$s?'selected':''?>><?=e($s)?></option><?php endforeach;?></select><small>Options require client approval.</small></label>
<?php foreach(['weight_g'=>'Weight (g)','wing_mm'=>'Wing length (mm)'] as $k=>$label):?><label><?=$label?><input type="number" min="0.001" max="9999999.999" step="0.001" name="<?=$k?>" value="<?=e($v[$k]??'')?>"></label><?php endforeach;?></div><button>Save bird record</button></form></section>
<section id="records"><h2>Saved records</h2><form method="get" action="index.php#records"><label>Filter by year<select name="year"><option value="">All years</option><?php for($i=2016;$i<=2026;$i++):?><option value="<?=$i?>" <?=$year===(string)$i?'selected':''?>><?=$i?><?=$i===2024?' — No data collected':''?></option><?php endfor;?></select></label><button>Filter</button></form>
<?php if($year==='2024'):?><p>No data collected in 2024.</p><?php elseif(!$rows):?><p>No matching records found. Change the filter or add a record.</p><?php else:?><div class="table-scroll"><table><thead><tr><?php foreach(['ID','Date','Time','Day','Net','Species','Band','Size','Age','Sex','Weight (g)','Wing (mm)'] as $h):?><th><?=e($h)?></th><?php endforeach;?></tr></thead><tbody><?php foreach($rows as $r):?><tr><?php foreach(['id','capture_date','capture_time','day_number','net_id','name','band_number','band_size','age','sex','weight_g','wing_mm'] as $k):?><td><?=e($r[$k]??'—')?></td><?php endforeach;?></tr><?php endforeach;?></tbody></table></div><?php endif;?></section></main></body></html>
