<?php
require __DIR__.'/config.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') respond(['ok'=>false,'message'=>'POST required.'],405);
$d=body(); $id=trim((string)($d['login_id']??'')); $password=(string)($d['password']??'');
$q=$pdo->prepare('SELECT id,full_name,registration_no,email,role,password_hash FROM users WHERE registration_no=? OR email=? LIMIT 1');
$q->execute([$id,$id]); $u=$q->fetch();
if(!$u || !password_verify($password,$u['password_hash'])) respond(['ok'=>false,'message'=>'Invalid login details.'],401);


$_SESSION = [];


session_regenerate_id(true);
unset($u['password_hash']); $_SESSION['user']=$u;
respond(['ok'=>true,'user'=>$u,'message'=>'Login successful.']);
