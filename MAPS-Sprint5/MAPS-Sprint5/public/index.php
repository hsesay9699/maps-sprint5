<?php
session_start();
require __DIR__.'/../src/db.php';
require __DIR__.'/../src/validation.php';

function e($v){return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');}
function nullable($v){return $v==='' ? null : $v;}

$_SESSION['csrf'] ??= bin2hex(random_bytes(32));
$errors=[]; $v=[]; $rows=[]; $sizes=[]; $pdo=null;
$notice=$_SESSION['notice']??'';
unset($_SESSION['notice']);

$year=$_GET['year']??'';
$speciesFilter=$_GET['species']??'';
$netFilter=$_GET['net']??'';
$id=filter_input(INPUT_GET,'id',FILTER_VALIDATE_INT)?:0;
$mode=$_GET['mode']??'';
$editing=$mode==='edit';
$viewing=$mode==='view';
$record=null;
$loaded=false;

try {
    $pdo=db();
    $sizes=$pdo->query('SELECT code FROM band_sizes ORDER BY code')->fetchAll(PDO::FETCH_COLUMN);
    $sql='SELECT b.*,d.year,d.day_number,d.capture_date,s.name
          FROM birds b JOIN collection_days d ON b.day_id=d.id
          JOIN species s ON b.species_id=s.id';

    if($editing || $viewing){
        $q=$pdo->prepare($sql.' WHERE b.id=?');
        $q->execute([$id]);
        $record=$q->fetch(PDO::FETCH_ASSOC);
        if(!$record) throw new DomainException('Record not found.');
        $v=$record;
        $v['date']=$record['capture_date'];
        $v['time']=substr($record['capture_time'],0,5);
        $v['day']=$record['day_number'];
        $v['net']=$record['net_id'];
        $v['species']=$record['name'];
    }

    if($_SERVER['REQUEST_METHOD']==='POST' && !$viewing){
        [$v,$errors]=validate($_POST,$sizes);
        if(!is_string($_POST['csrf']??null) || !hash_equals($_SESSION['csrf'],$_POST['csrf']))
            $errors[]='Session expired. Reload and try again.';

        if(!$errors){
            $pdo->beginTransaction();
            $y=(int)substr($v['date'],0,4);
            $q=$pdo->prepare('SELECT id,day_number,capture_date FROM collection_days WHERE year=? AND (day_number=? OR capture_date=?) FOR UPDATE');
            $q->execute([$y,$v['day'],$v['date']]);
            $days=$q->fetchAll(PDO::FETCH_ASSOC);

            if($days){
                if(count($days)!==1 || (int)$days[0]['day_number']!==(int)$v['day'] || $days[0]['capture_date']!==$v['date'])
                    throw new DomainException('Date conflicts with an existing collection day.');
                $day=$days[0]['id'];
            }else{
                $q=$pdo->prepare('INSERT INTO collection_days(year,day_number,capture_date) VALUES (?,?,?)');
                $q->execute([$y,$v['day'],$v['date']]);
                $day=$pdo->lastInsertId();
            }

            $q=$pdo->prepare('INSERT INTO species(name) VALUES (?) ON DUPLICATE KEY UPDATE id=LAST_INSERT_ID(id)');
            $q->execute([$v['species']]);
            $species=$pdo->lastInsertId();

            if($v['band_number']!==''){
                $q=$pdo->prepare('SELECT id FROM birds WHERE day_id=? AND net_id=? AND capture_time=? AND band_number=? AND id<>?');
                $q->execute([$day,$v['net'],$v['time'],$v['band_number'],$editing?$id:0]);
                if($q->fetch()) throw new DomainException('Possible duplicate record.');
            }

            $args=[$day,$v['net'],$species,$v['time'],nullable($v['band_number']),
                nullable($v['band_size']),nullable($v['age']),nullable($v['sex']),
                nullable($v['weight_g']),nullable($v['wing_mm'])];

            if($editing){
                $q=$pdo->prepare('UPDATE birds SET day_id=?,net_id=?,species_id=?,capture_time=?,band_number=?,band_size=?,age=?,sex=?,weight_g=?,wing_mm=? WHERE id=?');
                $q->execute([...$args,$id]);
            }else{
                $q=$pdo->prepare('INSERT INTO birds(day_id,net_id,species_id,capture_time,band_number,band_size,age,sex,weight_g,wing_mm) VALUES (?,?,?,?,?,?,?,?,?,?)');
                $q->execute($args);
                $id=$pdo->lastInsertId();
            }

            $pdo->commit();
            $_SESSION['notice']=$editing?'Record updated successfully.':'Record saved successfully.';
            header('Location: index.php?mode=view&id='.$id);
            exit;
        }
    }

    $sql.=' WHERE 1=1';
    $args=[];
    if($year!==''){$sql.=' AND d.year=?';$args[]=$year;}
    if($speciesFilter!==''){$sql.=' AND s.name LIKE ?';$args[]='%'.$speciesFilter.'%';}
    if($netFilter!==''){$sql.=' AND b.net_id=?';$args[]=$netFilter;}
    $q=$pdo->prepare($sql.' ORDER BY b.id DESC');
    $q->execute($args);
    $rows=$q->fetchAll(PDO::FETCH_ASSOC);
    $loaded=true;

}catch(Throwable $ex){
    if($pdo && $pdo->inTransaction()) $pdo->rollBack();
    error_log($ex->getMessage());
    $errors[]=$ex instanceof DomainException?$ex->getMessage():'Database/server error. Please try again.';
}

$fields=['id'=>'ID','capture_date'=>'Date','capture_time'=>'Time',
'day_number'=>'Day','net_id'=>'Net','name'=>'Species','band_number'=>'Band',
'band_size'=>'Size/Status','age'=>'Age','sex'=>'Sex','weight_g'=>'Weight (g)','wing_mm'=>'Wing (mm)'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>MAPS Bird Records</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<header><div class="wrap">
<strong>MAPS | Bird Monitoring</strong>
<nav><a href="index.php#entry">Bird Entry</a> <a href="index.php#records">Records</a></nav>
</div></header>

<main class="wrap">
<h1>Bird Data Management</h1>
<p>13 nets | 8 collection days per season</p>
<p class="info">2024: No data collected. Missing records do not mean zero birds.</p>

<?php if($notice): ?>
<p class="success" role="status"><?=e($notice)?></p>
<?php endif; ?>

<?php foreach($errors as $err): ?>
<p class="error" role="alert"><?=e($err)?></p>
<?php endforeach; ?>

<?php if($viewing && $record): ?>
<section>
<h2>Bird Record #<?=e($id)?></h2>
<?php foreach($fields as $k=>$label): ?>
<p><strong><?=e($label)?>:</strong> <?=e($record[$k]??'Not specified')?></p>
<?php endforeach; ?>
<a href="index.php?mode=edit&id=<?=$id?>">Edit Record</a> |
<a href="index.php#records">Back to Records</a>
</section>
<?php endif; ?>

<?php if(!$viewing && (!$editing || $record)): ?>
<section id="entry">
<h2><?=$editing?'Edit Bird Record':'New Bird Record'?></h2>
<p>Fields marked * are required.</p>
<form method="post">
<input type="hidden" name="csrf" value="<?=e($_SESSION['csrf'])?>">
<div class="fields">

<?php foreach(['date'=>['Collection Date *','date'],'time'=>['Capture Time *','time']] as $k=>$f): ?>
<label><?=$f[0]?>
<input required type="<?=$f[1]?>" name="<?=$k?>" value="<?=e($v[$k]??'')?>">
</label>
<?php endforeach; ?>

<?php foreach(['day'=>8,'net'=>13] as $k=>$max): ?>
<label><?=ucfirst($k)?> *
<select required name="<?=$k?>">
<option value="">Choose</option>
<?php for($i=1;$i<=$max;$i++): ?>
<option value="<?=$i?>" <?=($v[$k]??'')==$i?'selected':''?>><?=$i?></option>
<?php endfor; ?>
</select></label>
<?php endforeach; ?>

<?php foreach(['species'=>'Species *','band_number'=>'Band Number','age'=>'Age','sex'=>'Sex'] as $k=>$label): ?>
<label><?=$label?>
<input name="<?=$k?>" <?=$k==='species'?'required':''?> value="<?=e($v[$k]??'')?>">
</label>
<?php endforeach; ?>

<label>Band Size/Status
<select name="band_size">
<option value="">Not specified</option>
<?php foreach($sizes as $s): ?>
<option value="<?=e($s)?>" <?=($v['band_size']??'')===$s?'selected':''?>><?=e($s)?></option>
<?php endforeach; ?>
</select></label>

<?php foreach(['weight_g'=>'Weight (g)','wing_mm'=>'Wing Length (mm)'] as $k=>$label): ?>
<label><?=$label?>
<input type="number" min="0.001" max="9999999.999" step="0.001" name="<?=$k?>" value="<?=e($v[$k]??'')?>">
</label>
<?php endforeach; ?>

</div>
<button><?=$editing?'Save Changes':'Save Bird Record'?></button>
<?php if($editing): ?>
<a href="index.php#records">Cancel</a>
<?php endif; ?>
</form></section>
<?php endif; ?>

<section id="records">
<h2>Saved Records</h2>
<form method="get" action="index.php#records">
<div class="fields">
<label>Year
<select name="year">
<option value="">All Years</option>
<?php for($i=2016;$i<=2026;$i++): ?>
<option value="<?=$i?>" <?=$year==(string)$i?'selected':''?>><?=$i?><?=$i===2024?' - No data collected':''?></option>
<?php endfor; ?>
</select></label>

<label>Species
<input name="species" value="<?=e($speciesFilter)?>">
</label>

<label>Net
<select name="net">
<option value="">All Nets</option>
<?php for($i=1;$i<=13;$i++): ?>
<option value="<?=$i?>" <?=$netFilter==(string)$i?'selected':''?>><?=$i?></option>
<?php endfor; ?>
</select></label>
</div>
<button>Search Records</button>
<a href="index.php#records">Clear Filters</a>
</form>

<?php if($year==='2024'): ?>
<p>No data collected in 2024.</p>
<?php elseif(!$loaded): ?>
<p>Records are currently unavailable.</p>
<?php elseif(!$rows): ?>
<p>No matching records found.</p>
<?php else: ?>
<div class="table-scroll">
<table>
<thead><tr>
<?php foreach($fields as $label): ?>
<th><?=e($label)?></th>
<?php endforeach; ?>
<th>Actions</th>
</tr></thead>
<tbody>
<?php foreach($rows as $r): ?>
<tr>
<?php foreach($fields as $k=>$label): ?>
<td><?=e($r[$k]??'-')?></td>
<?php endforeach; ?>
<td>
<a href="index.php?mode=view&id=<?=$r['id']?>">View</a> |
<a href="index.php?mode=edit&id=<?=$r['id']?>">Edit</a>
</td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
</div>
<?php endif; ?>
</section>
</main>
</body>
</html>
