<section class="banner">
<div><b class="eyebrow"><?= $admin?'ADMINISTRATOR':'STUDENT' ?> &nbsp; / &nbsp; CAMPUSCARE</b>
<h1><?= $view==='summary'?'Complaint summary':'Welcome, '.e(explode(' ',$user['name'])[0]) ?></h1>
<p><?= $view==='summary'?'All campus records as of '.date('j M Y, g:i a').' PKT':($admin?'Review campus reports and update their status.':'Report a campus issue or check your latest updates.') ?></p></div>
<?php if (!$admin): ?><a class="button" href="?view=new">＋ New complaint</a>
<?php elseif ($view==='summary'): ?><button id="print">Print summary</button><?php endif ?>
</section>
<div class="stats">
<?php foreach (['Total complaints'=>$total]+array_replace(array_fill_keys(STATUSES,0),$counts) as $label=>$count): ?>
<div class="panel"><span><?= e($label) ?></span><strong><?= $count ?></strong></div>
<?php endforeach ?>
</div>
<?php require __DIR__.($view==='summary'?'/summary.php':'/list.php'); ?>
