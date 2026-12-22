<?php
require __DIR__.'/config.php';
if($_SERVER['REQUEST_METHOD']!=='POST') respond(['ok'=>false,'message'=>'POST required.'],405);
$d=body(); $name=clean_text($d['name']??'',100); $email=filter_var(trim((string)($d['email']??'')),FILTER_VALIDATE_EMAIL); $message=clean_text($d['message']??'',3000);
if(!$name||!$email||mb_strlen($message)<5) respond(['ok'=>false,'message'=>'Enter a name, valid email and message (at least 5 characters).'],422);
$q=$pdo->prepare('INSERT INTO contact_messages(name,email,message) VALUES(?,?,?)');$q->execute([$name,$email,$message]);
respond(['ok'=>true,'message'=>'Your message has been saved for college support.']);
