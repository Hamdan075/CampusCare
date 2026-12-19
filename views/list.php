<section class="panel">
<div class="toolbar"><h2><?= $admin?'All complaints':'My complaints' ?></h2>
<?php if ($total): ?>
<select id="filter" aria-label="Filter complaints by status"><option value="">All statuses</option>
<?php foreach(STATUSES as $s): ?><option><?= e($s) ?></option><?php endforeach ?></select>
<?php endif ?></div>
<?php foreach($rows as $row): ?>
<details data-status="<?= e($row['status']) ?>">
<summary>
<span class="number">#<?= str_pad($row['id'],4,'0',STR_PAD_LEFT) ?></span>
<span><strong><?= e($row['category']) ?></strong><small><?= e($row['location']) ?></small></span>
<time><?= date('d M Y',strtotime($row['created_at'])) ?></time>
<span class="pill s<?= array_search($row['status'],STATUSES,true) ?>"><?= e($row['status']) ?></span>
</summary>
<div class="info">
<?php if ($admin): ?><strong><?= e($row['name']) ?> · <?= e($row['email']) ?></strong><?php endif ?>
<p><?= nl2br(e($row['description'])) ?></p>
<small>Last updated <?= date('j M Y, g:i a',strtotime($row['updated_at'])) ?> PKT</small>
<?php if ($admin): ?>
<form method="post" class="update">
<?php formToken('update') ?>
<input type="hidden" name="id" value="<?= $row['id'] ?>">
<select name="status" aria-label="Status for complaint <?= $row['id'] ?>">
<?php foreach(STATUSES as $s): ?><option <?= $s===$row['status']?'selected':'' ?>><?= e($s) ?></option><?php endforeach ?>
</select><button>Save status</button>
</form>
<?php endif ?>
</div></details>
<?php endforeach ?>
<p id="empty" <?= $total?'hidden':'' ?>><?= $total?'No complaints match this status.':($admin?'New student complaints will appear here.':'You have no complaints yet. Select New complaint to get started.') ?></p>
</section>
