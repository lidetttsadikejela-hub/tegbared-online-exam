<?php
require_once 'session.php';
require_once 'csrf.php';
require_once 'db.php';
session_start_secure();
$adminCount=(int)$conn->query("SELECT COUNT(*) n FROM users WHERE role='admin'")->fetch_assoc()['n'];
if($adminCount>0 && ($_SESSION['role']??'')!=='admin'){header('Location: login.php');exit;}
$message='';
if($_SERVER['REQUEST_METHOD']==='POST'){
    if(!csrf_validate()){$message='Security token expired. Refresh this page and try again.';}
    else{$name=trim($_POST['full_name']??'');$email=trim($_POST['email']??'');$username=trim($_POST['username']??'');$pw=$_POST['password']??'';
        if(!$name||!filter_var($email,FILTER_VALIDATE_EMAIL)||!$username||strlen($pw)<8)$message='Complete all fields; password needs 8 characters.';
        else{$c=$conn->prepare('SELECT id FROM users WHERE email=? OR username=?');$c->bind_param('ss',$email,$username);$c->execute();if($c->get_result()->num_rows)$message='Email or username already exists.';else{$h=password_hash($pw,PASSWORD_DEFAULT);$role='admin';$s=$conn->prepare('INSERT INTO users(full_name,email,username,password_hash,role) VALUES(?,?,?,?,?)');$s->bind_param('sssss',$name,$email,$username,$h,$role);$s->execute();$message='Admin created.';}}
    }
}
?><!doctype html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Create Admin</title><link rel="stylesheet" href="style.css"></head><body><main class="auth"><h1>Create Admin</h1><div class="notice"><?=htmlspecialchars($message)?></div><form method="post"><?php csrf_field(); ?><label>Full name</label><input name="full_name" required><label>Email</label><input type="email" name="email" required><label>Username</label><input name="username" required><label>Password</label><input type="password" name="password" minlength="8" required><button>Create admin</button></form><p><a href="admin_dashboard.php">Back</a></p></main></body></html>