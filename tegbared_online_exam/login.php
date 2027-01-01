<?php
require_once 'session.php';
require_once 'csrf.php';
require_once 'db.php';
session_start_secure();
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_validate()) {
        $message = 'Security token expired. Refresh this page and try again.';
    } else {
        $login = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';
        $stmt = $conn->prepare('SELECT id,student_id,full_name,username,password_hash,role FROM users WHERE username=? OR student_id=? LIMIT 1');
        $stmt->bind_param('ss', $login, $login);
        $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();
        if ($user && password_verify($password, $user['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = (int)$user['id'];
            $_SESSION['student_id'] = $user['student_id'] ?? '';
            $_SESSION['full_name'] = $user['full_name'];
            $_SESSION['role'] = $user['role'];
            $dest = ['student' => 'student_dashboard.php', 'teacher' => 'teacher.php', 'admin' => 'admin_dashboard.php'];
            header('Location: ' . $dest[$user['role']]);
            exit;
        }
        $message = 'Incorrect username / Student ID or password.';
    }
}
?><!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Login</title><link rel="stylesheet" href="style.css"></head><body><main class="auth"><h1>Welcome Back</h1><p>Hawassa Tegbareid Online Examination System</p><?php if($message):?><div class="notice error"><?=htmlspecialchars($message)?></div><?php endif;?><form method="post"><?php csrf_field(); ?><label>Username or Student ID</label><input name="username" required autofocus><label>Password</label><input type="password" name="password" required><button>Login</button></form><p><a href="register.php">Register as student</a> · <a href="index.php">Home</a></p></main></body></html>