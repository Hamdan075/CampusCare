<?php
$title=['login'=>'Welcome back','setup'=>'Set up CampusCare','register'=>'Student registration'][$view];
?>
<section class="login">
<div class="hero">
<b class="eyebrow">FACILITIES &amp; MAINTENANCE</b>
<h1>A better campus<br>starts with <em>you.</em></h1>
<p>Report a facility issue and follow its progress from submission to resolution.</p>
<img src="assets/campus.svg" alt="">
</div>
<div class="panel auth">
<img src="<?= $logo ?>" width="70" height="70" alt="COMSATS">
<h2><?= $title ?></h2>
<p><?= ['login'=>'Sign in to your campus account.','register'=>'Create an account to report a campus issue.','setup'=>'First launch only. Create the local administrator account.'][$view] ?></p>
<form method="post" class="stack">
<?php formToken($view); if ($view!=='login'): ?>
<label>Full name<input name="name" autocomplete="name" maxlength="80" required></label>
<?php endif ?>
<label>Email address<input type="email" name="email" placeholder="you@example.edu.pk" maxlength="150" autocomplete="username" required></label>
<label>Password<input type="password" name="password" placeholder="At least 8 characters" autocomplete="<?= $view==='login'?'current':'new' ?>-password" minlength="8" maxlength="72" required></label>
<button><?= ['login'=>'Sign in','register'=>'Create student account','setup'=>'Create administrator'][$view] ?> &nbsp; →</button>
</form>
<?php if (!$setup): ?><p class="switch"><?= $view==='login'?'New student? <a href="?view=register">Create account</a>':'Already registered? <a href="index.php">Sign in</a>' ?></p><?php endif ?>
</div>
</section>
