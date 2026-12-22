<?php
// Run once from a local XAMPP browser, then DELETE this file.
// Change these credentials before creating the admin.
require __DIR__.'/api/config.php';
$email='admin@college.local';
$password='ChangeMe@123';
$name='College Administrator';
$reg='ADMIN-001';
try {
 $q=$pdo->prepare("INSERT INTO users(full_name,registration_no,email,password_hash,role) VALUES(?,?,?,?, 'admin')");
 $q->execute([$name,$reg,$email,password_hash($password,PASSWORD_DEFAULT)]);
 echo "Admin created. Login ID: admin@college.local | Password: ChangeMe@123<br>Now DELETE create_admin.php and change the password after first login (password-change page is not included in this student project).";
} catch(PDOException $e) { http_response_code(409); echo "Admin creation failed; this registration/email may already exist. Delete this file if an admin already exists."; }
