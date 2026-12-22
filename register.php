<?php
require __DIR__.'/config.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') respond(['ok'=>false,'message'=>'POST required.'],405);
$d=body();
$name=clean_text($d['name']??'',100);
$reg=clean_text($d['registration_no']??'',50);
$email=filter_var(trim((string)($d['email']??'')), FILTER_VALIDATE_EMAIL);
$mobile=clean_text($d['mobile']??'',20);
$password=(string)($d['password']??'');
if(!$name || !$reg || !$email || strlen($password)<8) respond(['ok'=>false,'message'=>'Enter name, registration number, valid email and a password of at least 8 characters.'],422);
try {
 $q=$pdo->prepare('INSERT INTO users(full_name,registration_no,email,mobile,password_hash) VALUES(?,?,?,?,?)');
 $q->execute([$name,$reg,$email,$mobile?:null,password_hash($password,PASSWORD_DEFAULT)]);
 respond(['ok'=>true,'message'=>'Registration successful. Please log in.']);
} catch(PDOException $e) {
 if($e->getCode()==='23000') respond(['ok'=>false,'message'=>'Registration number or email is already registered.'],409);
 respond(['ok'=>false,'message'=>'Could not create account.'],500);
}
