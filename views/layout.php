<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>CampusCare · COMSATS Sahiwal</title>
<link rel="icon" href="<?= $logo ?>">
<link rel="stylesheet" href="assets/style.css">
<script defer src="assets/app.js"></script>
</head>
<body>
<header><div class="wrap top">
<a class="brand" href="index.php"><img width="54" height="54" src="<?= $logo ?>" alt="COMSATS seal">
<span>COMSATS University Islamabad<small>Sahiwal Campus</small></span></a>
<?php if ($user): ?>
<nav><a <?= $view==='home'?'aria-current="page"':'' ?> href="index.php">Complaints</a>
<?php if ($admin): ?><a <?= $view==='summary'?'aria-current="page"':'' ?> href="?view=summary">Summary</a><?php endif ?></nav>
<form method="post"><?php formToken('logout') ?><button class="ghost">Sign out</button></form>
<?php else: ?><span class="tag">CampusCare</span><?php endif ?>
</div></header>
<main class="wrap">
<?php if ($notice): ?><p role="alert" class="notice <?= e($notice[0]) ?>"><?= e($notice[1]) ?></p><?php endif ?>
<?php
if (!$user) require __DIR__.'/auth.php';
elseif ($view==='new') require __DIR__.'/new.php';
else {
    require __DIR__.'/../app/reports.php';
    require __DIR__.'/dashboard.php';
}
?>
</main>
<footer class="wrap">CampusCare &nbsp; / &nbsp; Sahiwal Campus &nbsp; · &nbsp; Local student project</footer>
</body></html>
