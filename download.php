<?php
$db=json_decode(@file_get_contents(__DIR__.'/data.json'),true) ?: ['items'=>[]];
$id=$_GET['id']??'';
foreach($db['items'] as &$x) if($x['id']===$id){
 $x['downloads']=intval($x['downloads'])+1;
 file_put_contents(__DIR__.'/data.json',json_encode($db,JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE));
 $f=__DIR__.'/uploads/'.$x['file'];
 if(!is_file($f)){http_response_code(404);exit('الملف غير موجود');}
 header('Content-Type: application/octet-stream');
 header('Content-Disposition: attachment; filename="'.basename($x['original']).'"');
 header('Content-Length: '.filesize($f)); readfile($f); exit;
}
http_response_code(404); echo 'الملف غير موجود';