<?php
function validate(array $p, array $sizes): array {
    $v=[]; foreach(['date','time','day','net','species','band_number','band_size','age','sex','weight_g','wing_mm'] as $k) $v[$k]=is_string($p[$k]??null)?trim($p[$k]):'';
    $errors=[];
    $date=DateTimeImmutable::createFromFormat('!Y-m-d',$v['date']);
    if (!$date || $date->format('Y-m-d')!==$v['date'] || !in_array((int)$date->format('Y'),[2016,2017,2018,2019,2020,2021,2022,2023,2025,2026],true)) $errors[]='Enter a valid collection date in 2016–2023, 2025 or 2026. No data was collected in 2024.';
    if (!preg_match('/^(?:[01][0-9]|2[0-3]):[0-5][0-9]$/D',$v['time'])) $errors[]='Enter a valid time.';
    foreach(['day'=>8,'net'=>13] as $k=>$max) if (!ctype_digit($v[$k]) || (int)$v[$k]<1 || (int)$v[$k]>$max) $errors[]="Choose $k 1–$max.";
    if ($v['species']==='' || strlen($v['species'])>100) $errors[]='Enter a species name (1–100 bytes).';
    foreach(['band_number'=>50,'age'=>30,'sex'=>30] as $k=>$max) if(strlen($v[$k])>$max) $errors[]="$k is too long.";
    if ($v['band_size']!=='' && !in_array($v['band_size'],$sizes,true)) $errors[]='Choose an approved band size.';
    foreach(['weight_g','wing_mm'] as $k) if($v[$k]!=='' && (!preg_match('/^\d{1,7}(?:\.\d{1,3})?$/D',$v[$k]) || (float)$v[$k]<=0)) $errors[]="$k must be positive, with up to three decimal places.";
    return [$v,$errors];
}
