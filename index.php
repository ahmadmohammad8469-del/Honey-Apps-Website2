<?php
$db = json_decode(@file_get_contents(__DIR__.'/data.json'), true) ?: ['items'=>[]];
$q = trim($_GET['q'] ?? '');
$items = array_values(array_filter($db['items'], fn($x) => $q === '' || stripos($x['name'].' '.$x['description'].' '.$x['category'], $q) !== false));
?>
<!doctype html><html lang="ar" dir="rtl"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>مكتبتي</title><link rel="stylesheet" href="style.css"></head>
<body><header><div class="wrap nav"><a class="logo" href="index.php">📦 مكتبتي</a><a class="admin" href="admin/">لوحة التحكم</a></div></header>
<main class="wrap"><section class="hero"><h1>كل ملفاتك في مكان واحد</h1><p>ارفع تطبيقات، صور، فيديوهات، ملفات PDF، ZIP وأي ملفات أخرى.</p>
<form><input name="q" value="<?=htmlspecialchars($q)?>" placeholder="ابحث عن ملف..."></form></section>
<div class="grid"><?php foreach($items as $x): ?><article class="card">
<div class="thumb"><?php if(!empty($x['image'])): ?><img src="uploads/<?=htmlspecialchars($x['image'])?>" alt=""><?php else: ?><span>📦</span><?php endif; ?></div>
<div class="info"><h3><?=htmlspecialchars($x['name'])?></h3><span><?=htmlspecialchars($x['category'])?> · <?=htmlspecialchars($x['sizeText'])?></span><p><?=htmlspecialchars($x['description'])?></p><a class="btn" href="download.php?id=<?=urlencode($x['id'])?>">⬇ تحميل (<?=intval($x['downloads'])?>)</a></div>
</article><?php endforeach; ?><?php if(!$items): ?><p>لا توجد ملفات بعد.</p><?php endif; ?></div></main></body></html>