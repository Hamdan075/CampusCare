<?php
if (!in_array($_SERVER['REMOTE_ADDR'] ?? '', ['127.0.0.1','::1','::ffff:127.0.0.1'], true)) {
    http_response_code(403);
    exit('CampusCare is configured for localhost only.');
}
header("Content-Security-Policy: default-src 'self'; base-uri 'none'; frame-ancestors 'none'; form-action 'self'");
header('Cache-Control: no-store');
session_name('CUI_CAMPUSCARE');
session_start(['cookie_httponly'=>true,'cookie_samesite'=>'Strict','use_strict_mode'=>true]);
$_SESSION['csrf'] ??= bin2hex(random_bytes(32));
date_default_timezone_set('Asia/Karachi');

const CATEGORIES = ['Classroom','Laboratory','Furniture','Electricity','Internet'];
const STATUSES = ['Pending','In Progress','Resolved'];
function e($s) { return htmlspecialchars((string)$s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function field($key) { return is_string($_POST[$key] ?? null) ? trim($_POST[$key]) : ''; }
function redirectTo($page, $message='', $type='success') {
    if ($message) $_SESSION['notice'] = [$type,$message];
    header('Location: index.php?view='.$page, true, 303);
    exit;
}
function formToken($action) {
    echo '<input type="hidden" name="csrf" value="'.e($_SESSION['csrf']).'">';
    echo '<input type="hidden" name="action" value="'.e($action).'">';
}
function queryDb($sql, $args=[]) {
    global $db;
    $stmt=$db->prepare($sql);
    $stmt->execute($args);
    return $stmt;
}
set_exception_handler(function(Throwable $error) {
    error_log($error->getMessage());
    http_response_code(500);
    echo '<h2>CampusCare could not complete this request.</h2><p>Check MySQL in XAMPP and config/database.php. See the PHP error log for details.</p>';
});
$config=require __DIR__.'/../config/database.php';
$db=new PDO("mysql:host={$config['host']};port={$config['port']};charset=utf8mb4",
    $config['user'],$config['password'],[
    PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES=>false
]);
try {
    $db->exec('USE cui_campuscare');
    $db->query('SELECT 1 FROM users, complaints LIMIT 0');
} catch (PDOException $ex) {
    if (!in_array($ex->errorInfo[1], [1049,1146], true)) throw $ex;
    foreach (explode(';',file_get_contents(__DIR__.'/../database/schema.sql')) as $sql) {
        if (trim($sql)!=='') $db->exec($sql);
    }
}
$db->exec("SET time_zone='+05:00'");
$user=queryDb('SELECT id,name,email,role FROM users WHERE id=?', [$_SESSION['uid']??0])->fetch();
$admin=$user && $user['role']==='admin';
$setup=!$user && !queryDb("SELECT 1 FROM users WHERE role='admin' LIMIT 1")->fetchColumn();
