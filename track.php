<?php
require __DIR__.'/config.php';
if($_SERVER['REQUEST_METHOD']!=='GET') respond(['ok'=>false,'message'=>'GET required.'],405);
$code=trim((string)($_GET['id']??''));
if($code==='') respond(['ok'=>false,'message'=>'Complaint ID is required.'],422);
$u=require_login();
$sql='SELECT c.complaint_code,c.category,c.subject,c.description,c.priority,c.status,c.admin_note,c.created_at,c.updated_at FROM complaints c WHERE c.complaint_code=?';
$params=[$code];
if(($u['role']??'')!=='admin') { $sql.=' AND c.user_id=?'; $params[]=$u['id']; }
$q=$pdo->prepare($sql);$q->execute($params);$item=$q->fetch();
if(!$item) respond(['ok'=>false,'message'=>'Complaint not found, or it does not belong to your account.'],404);
respond(['ok'=>true,'complaint'=>$item]);
