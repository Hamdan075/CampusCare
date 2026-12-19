<section class="narrow">
<a href="index.php">← My complaints</a>
<h1>Report an issue</h1>
<form method="post" class="panel stack">
<?php formToken('submit') ?>
<label>Category<select name="category" required><option value="">Select a facility</option>
<?php foreach(CATEGORIES as $category): ?><option><?= e($category) ?></option><?php endforeach ?>
</select></label>
<label>Location<input name="location" maxlength="100" placeholder="e.g. A Block, Room 12" required></label>
<label>Description<textarea name="description" placeholder="What needs attention? Include details that will help staff find the problem." maxlength="1500" rows="6" required></textarea></label>
<button>Submit complaint &nbsp; →</button>
</form>
</section>
