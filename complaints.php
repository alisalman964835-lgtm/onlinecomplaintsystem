<?php
require __DIR__.'/config.php';
$method=$_SERVER['REQUEST_METHOD'];
if($method==='POST') {
 $u=require_login(); $d=body();
 $category=clean_text($d['category']??'',80); $subject=clean_text($d['subject']??'',100);
 $description=clean_text($d['description']??'',1500); $priority=(string)($d['priority']??'Normal');
 $allowed=['Classroom / Infrastructure','Library','Laboratory Equipment','Faculty / Teaching','Examination','Hostel','Fees / Accounts','Cleanliness / Sanitation','Internet / Computer Lab','Other'];
 if(!in_array($category,$allowed,true)||strlen($subject)<1||mb_strlen($description)<10||!in_array($priority,['Normal','High','Urgent'],true)) respond(['ok'=>false,'message'=>'Check category, subject, description (10+ characters), and priority.'],422);
 $code='CMP-'.strtoupper(bin2hex(random_bytes(4)));
 $q=$pdo->prepare('INSERT INTO complaints(complaint_code,user_id,category,subject,description,priority) VALUES(?,?,?,?,?,?)');
 $q->execute([$code,$u['id'],$category,$subject,$description,$priority]);
 respond(['ok'=>true,'complaint_id'=>$code,'message'=>'Complaint submitted successfully. Save your Complaint ID.'],201);
}


// if($method==='GET') {
//  $u=require_login();
//  if(($u['role']??'')==='admin') {
//   $q=$pdo->query('SELECT c.complaint_code,c.category,c.subject,c.description,c.priority,c.status,c.admin_note,c.created_at,c.updated_at,u.full_name,u.registration_no,u.email FROM complaints c JOIN users u ON u.id=c.user_id ORDER BY c.created_at DESC');
//  } else {
//   $q=$pdo->prepare('SELECT complaint_code,category,subject,description,priority,status,admin_note,created_at,updated_at FROM complaints WHERE user_id=? ORDER BY created_at DESC');
//   $q->execute([$u['id']]);
//  }
//  respond(['ok'=>true,'complaints'=>$q->fetchAll()]);
// }




if ($method === 'GET') {
    $u = require_login();

    $id = trim((string)($_GET['complaint_id'] ?? ''));

    if ($id !== '') {
        if (($u['role'] ?? '') === 'admin') {
            $q = $pdo->prepare(
                'SELECT c.complaint_code, c.category, c.subject,
                        c.description, c.priority, c.status,
                        c.admin_note, c.created_at, c.updated_at,
                        u.full_name, u.registration_no, u.email
                 FROM complaints c
                 JOIN users u ON u.id = c.user_id
                 WHERE c.complaint_code = ?
                 LIMIT 1'
            );
            $q->execute([$id]);
        } else {
            $q = $pdo->prepare(
                'SELECT complaint_code, category, subject,
                        description, priority, status,
                        admin_note, created_at, updated_at
                 FROM complaints
                 WHERE complaint_code = ? AND user_id = ?
                 LIMIT 1'
            );
            $q->execute([$id, $u['id']]);
        }

        $complaint = $q->fetch();

        if (!$complaint) {
            respond([
                'ok' => false,
                'message' => 'Complaint not found.'
            ], 404);
        }

        respond([
            'ok' => true,
            'complaint' => $complaint
        ]);
    }

    if (($u['role'] ?? '') === 'admin') {
        $q = $pdo->query(
            'SELECT c.complaint_code, c.category, c.subject,
                    c.description, c.priority, c.status,
                    c.admin_note, c.created_at, c.updated_at,
                    u.full_name, u.registration_no, u.email
             FROM complaints c
             JOIN users u ON u.id = c.user_id
             ORDER BY c.created_at DESC'
        );
    } else {
        $q = $pdo->prepare(
            'SELECT complaint_code, category, subject,
                    description, priority, status,
                    admin_note, created_at, updated_at
             FROM complaints
             WHERE user_id = ?
             ORDER BY created_at DESC'
        );
        $q->execute([$u['id']]);
    }

    respond([
        'ok' => true,
        'complaints' => $q->fetchAll()
    ]);


// respond([
//     'ok' => true,
//     'debug_role' => $u['role'] ?? null,
//     'debug_user_id' => $u['id'] ?? null,
//     'complaints' => $q->fetchAll()
// ]);





}






respond(['ok'=>false,'message'=>'Method not allowed.'],405);
