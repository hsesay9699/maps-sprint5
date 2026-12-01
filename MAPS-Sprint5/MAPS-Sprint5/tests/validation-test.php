<?php
require __DIR__.'/../src/validation.php';
$base=['date'=>'2026-05-20','time'=>'08:30','day'=>'1','net'=>'3','species'=>'American Robin'];
$cases=['valid'=>[[],true],'blank species'=>[['species'=>''],false],'2024'=>[['date'=>'2024-05-20'],false],'bad date'=>[['date'=>'2026-02-30'],false],'bad net'=>[['net'=>'14'],false],'bad day'=>[['day'=>'9'],false],'negative weight'=>[['weight_g'=>'-2'],false],'bad measurement'=>[['wing_mm'=>'abc'],false],'bad band size'=>[['band_size'=>'unapproved'],false],'bad time'=>[['time'=>'25:00'],false],'historical date'=>[['date'=>'2016-05-20'],true]];
$fail=0;foreach($cases as $name=>[$patch,$expected]){[, $errors]=validate(array_replace($base,$patch),[]);$ok=(!$errors)===$expected;echo ($ok?'PASS':'FAIL')." $name\n";if(!$ok)$fail++;}exit($fail?1:0);
