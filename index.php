<?php
require __DIR__.'/app/bootstrap.php';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    if (!hash_equals($_SESSION['csrf'],field('csrf'))) {
        http_response_code(403);
        exit('This form expired. Reload CampusCare and try again.');
    }
    $action=field('action');
    if ($action==='logout') {
        session_destroy();
        redirectTo('login');
    }
    require $user ? __DIR__.'/actions/complaints.php' : __DIR__.'/actions/auth.php';
    exit;
}
$view=$_GET['view']??'home';
if (!$user) $view=$setup?'setup':($view==='register'?'register':'login');
elseif (!in_array($view, $admin?['home','summary']:['home','new'],true)) $view='home';
$notice=$_SESSION['notice']??null;
unset($_SESSION['notice']);
$logo=is_file(__DIR__.'/assets/logo.png')?'assets/logo.png':'assets/seal.jpg';
require __DIR__.'/views/layout.php';
