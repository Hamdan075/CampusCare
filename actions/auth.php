<?php
$email=strtolower(field('email'));
$password=is_string($_POST['password']??null)?$_POST['password']:'';
if ($action==='login' && !$setup) {
    $record=queryDb('SELECT id,password_hash FROM users WHERE email=?',[$email])->fetch();
    if (!$record || !password_verify($password,$record['password_hash'])) {
        redirectTo('login','Incorrect email or password.','error');
    }
    $id=$record['id'];
} elseif ($action===($setup?'setup':'register')) {
    $name=field('name');
    if ($name==='' || mb_strlen($name)>80 || !filter_var($email,FILTER_VALIDATE_EMAIL)
        || strlen($email)>150 || strlen(trim($password))<8 || strlen($password)>72) {
        redirectTo($action,'Enter a name, valid email and password of 8 to 72 bytes.','error');
    }
    try {
        queryDb('INSERT INTO users(name,email,password_hash,role) VALUES(?,?,?,?)',
            [$name,$email,password_hash($password,PASSWORD_DEFAULT),$setup?'admin':'student']);
    } catch (PDOException $ex) {
        if ($ex->errorInfo[1]!==1062) throw $ex;
        redirectTo('register','Email already registered. Sign in instead.','error');
    }
    $id=$db->lastInsertId();
} else {
    redirectTo('login','Please sign in again.','error');
}
session_regenerate_id(true);
$_SESSION=['uid'=>$id,'csrf'=>bin2hex(random_bytes(32))];
redirectTo('home');
