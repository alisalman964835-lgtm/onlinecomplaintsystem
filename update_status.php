<?php
require __DIR__.'/config.php';
require_admin();
if($_SERVER['REQUEST_METHOD']!=='POST') respond(['ok'=>false,'message'=>'POST required.'],405);
$d=body(); $id=trim((string)($d['complaint_id']??'')); $status=(string)($d['status']??''); $note=clean_text($d['admin_note']??'',1000);
if(!$id||!in_array($status,['Pending','In Progress','Resolved','Rejected'],true)) respond(['ok'=>false,'message'=>'Invalid complaint ID or status.'],422);
$q=$pdo->prepare('UPDATE complaints SET status=?,admin_note=? WHERE complaint_code=?');
$q->execute([$status,$note?:null,$id]);
if(!$q->rowCount()) {
 $c=$pdo->prepare('SELECT id FROM complaints WHERE complaint_code=?');$c->execute([$id]);
 if(!$c->fetch()) respond(['ok'=>false,'message'=>'Complaint not found.'],404);
}
respond(['ok'=>true,'message'=>'Complaint status updated.']);
