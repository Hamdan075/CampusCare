<section class="panel">
<h2>By facility</h2>
<p><?= $percent ?>% resolved across all categories</p>
<?php foreach(CATEGORIES as $category): $value=$byCategory[$category]??0; ?>
<div class="bar"><span><?= e($category) ?></span>
<progress value="<?= $value ?>" max="<?= max(1,$total) ?>" aria-label="<?= e($category) ?>"></progress>
<b><?= $value ?></b></div>
<?php endforeach ?>
</section>
