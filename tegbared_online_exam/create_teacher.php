<?php
require_once 'session.php';
require_once 'csrf.php';
require_once 'db.php';
session_start_secure();
if(($_SESSION['role']??'')!=='admin'){header('Location: login.php');exit;}
$message='';
if($_SERVER['REQUEST_METHOD']==='POST'){
    if(!csrf_validate()){$message='Security token expired. Refresh this page and try again.';}
    else{$name=trim($_POST['full_name']??'');$email=trim($_POST['email']??'');$username=trim($_POST['username']??'');$password=$_POST['password']??'';
        if(!$name||!filter_var($email,FILTER_VALIDATE_EMAIL)||!$username||strlen($password)<8)$message='Enter valid details. Password must be at least 8 characters.';
        else{$q=$conn->prepare('SELECT id FROM users WHERE email=? OR username=?');$q->bind_param('ss',$email,$username);$q->execute();if($q->get_result()->num_rows)$message='Email or username already exists.';else{$hash=password_hash($password,PASSWORD_DEFAULT);$role='teacher';$s=$conn->prepare('INSERT INTO users(full_name,email,username,password_hash,role) VALUES(?,?,?,?,?)');$s->bind_param('sssss',$name,$email,$username,$hash,$role);$s->execute();$message='Teacher account created successfully.';}}
    }
}
?><!doctype html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Create Teacher</title><link rel="stylesheet" href="style.css"></head><body><main class="auth"><h1>Create Teacher</h1><?php if($message):?><div class="notice"><?=htmlspecialchars($message)?></div><?php endif;?><form method="post"><?php csrf_field(); ?><label>Full name</label><input name="full_name" required><label>Email</label><input type="email" name="email" required><label>Username</label><input name="username" required><label>Password</label><input type="password" name="password" minlength="8" required><button>Create Teacher</button></form><p><a href="admin_dashboard.php">Back to Admin</a></p></main></body></html>